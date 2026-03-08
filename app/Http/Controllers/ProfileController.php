<?php

namespace App\Http\Controllers;

use App\Models\QuizAnswer;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Generate and persist a unique share token.
     */
    private function ensureShareToken(User $user): string
    {
        if (! empty($user->profile_share_token)) {
            return $user->profile_share_token;
        }

        do {
            $token = Str::lower(Str::random(24));
        } while (User::where('profile_share_token', $token)->exists());

        $user->profile_share_token = $token;
        $user->save();

        return $token;
    }

    /**
     * Hiển thị trang hồ sơ cá nhân.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $attemptsCount = $user->quizAttempts()->count();
        $submissionsCount = $user->submissions()->count();
        $masteredCards = QuizAnswer::query()
            ->whereHas('attempt', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->where('is_correct', true)
            ->count();

        $averageAccuracy = (int) round((float) ($user->quizAttempts()->avg('score') ?? 0));
        $totalXp = (int) (($masteredCards * 35) + ($submissionsCount * 120) + ($attemptsCount * 25));

        $badges = collect([
            [
                'title' => 'Speed Demon',
                'subtitle' => 'Làm quiz nhanh',
                'icon' => '⚡',
                'achieved' => $attemptsCount >= 5,
            ],
            [
                'title' => '7 Day Streak',
                'subtitle' => 'Học đều đặn',
                'icon' => '📅',
                'achieved' => ($user->streak_count ?? 0) >= 7,
            ],
            [
                'title' => 'Mastered Mind',
                'subtitle' => 'Nắm chắc kiến thức',
                'icon' => '🧠',
                'achieved' => $masteredCards >= 25,
            ],
            [
                'title' => 'Top Accuracy',
                'subtitle' => 'Độ chính xác cao',
                'icon' => '🏆',
                'achieved' => $averageAccuracy >= 85 && $attemptsCount >= 3,
            ],
        ]);

        $badgesEarned = (int) $badges->where('achieved', true)->count();

        $profileStats = [
            'mastered_cards' => $masteredCards,
            'total_xp' => $totalXp,
            'badges_earned' => $badgesEarned,
            'average_accuracy' => $averageAccuracy,
            'attempts_count' => $attemptsCount,
            'submissions_count' => $submissionsCount,
            'study_streak' => $user->streak_count ?? 0,
        ];

        $shareToken = $this->ensureShareToken($user);
        $shareUrl = route('profile.public', ['token' => $shareToken]);

        return view('profile.index', compact('user', 'profileStats', 'badges', 'shareUrl'));
    }

    /**
     * Cập nhật thông tin cá nhân.
     */
    public function updatePersonal(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'avatar' => ['nullable', 'image', 'max:4096'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if ($request->hasFile('avatar')) {
            if ($user->avatar_path) {
                Storage::disk('public')->delete($user->avatar_path);
            }

            $user->avatar_path = $request->file('avatar')->store('avatars', 'public');
        }

        $user->save();

        return redirect()->route('profile')->with('success', 'Đã cập nhật thông tin cá nhân.');
    }

    /**
     * Cập nhật cài đặt thông báo.
     */
    public function updateNotifications(Request $request): RedirectResponse
    {
        $user = $request->user();

        $user->notify_email = $request->boolean('notify_email');
        $user->notify_study_reminder = $request->boolean('notify_study_reminder');
        $user->save();

        return redirect()->route('profile')->with('success', 'Đã cập nhật cài đặt thông báo.');
    }

    /**
     * Cập nhật bảo mật tài khoản.
     */
    public function updateSecurity(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Mật khẩu hiện tại không đúng.'])
                ->withInput();
        }

        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('profile')->with('success', 'Đổi mật khẩu thành công.');
    }

    /**
     * Cập nhật gói dịch vụ.
     */
    public function updateSubscription(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'plan_type' => ['required', Rule::in(['free', 'pro'])],
        ]);

        $user->plan_type = $validated['plan_type'];
        $user->save();

        return redirect()->route('profile')->with('success', 'Đã cập nhật gói dịch vụ.');
    }

    /**
     * Làm mới liên kết chia sẻ hồ sơ.
     */
    public function regenerateShareLink(Request $request): RedirectResponse
    {
        $user = $request->user();
        $user->profile_share_token = null;
        $this->ensureShareToken($user);

        return redirect()->route('profile')->with('success', 'Đã tạo liên kết chia sẻ mới.');
    }

    /**
     * Hiển thị hồ sơ công khai qua link chia sẻ.
     */
    public function public(string $token): View
    {
        $user = User::where('profile_share_token', $token)->firstOrFail();

        return view('profile.public', [
            'user' => $user,
        ]);
    }
}

