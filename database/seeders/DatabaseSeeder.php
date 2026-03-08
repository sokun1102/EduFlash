<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Quiz;
use App\Models\Question;
use App\Models\Option;
use App\Models\Assignment;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Test Student',
            'email' => 'student@example.com',
        ]);

        $coursesData = [
            [
                'title' => 'Khóa học Laravel Cơ Bản',
                'description' => 'Học các khái niệm nền tảng của Laravel và xây dựng ứng dụng MVC hoàn chỉnh.',
                'level' => 'beginner',
                'lessons' => [
                    ['title' => 'Giới thiệu Laravel', 'content' => 'Kiến trúc thư mục, lifecycle request và công cụ Artisan.'],
                    ['title' => 'Routing và Controller', 'content' => 'Định nghĩa routes, route model binding và tổ chức controller.'],
                    ['title' => 'Blade Template', 'content' => 'Layout, component, include và best practices khi viết view.'],
                ],
                'assignment' => ['lesson_index' => 2, 'title' => 'Tạo trang danh sách khóa học', 'description' => 'Xây dựng trang blade hiển thị danh sách khóa học có phân trang.'],
                'quiz' => [
                    'title' => 'Quiz Laravel Nền Tảng',
                    'description' => 'Kiểm tra kiến thức căn bản về MVC và Blade.',
                    'questions' => [
                        ['content' => 'Laravel là framework của ngôn ngữ nào?', 'options' => ['PHP', 'Python', 'Go'], 'correct' => 0],
                        ['content' => 'Blade thuộc tầng nào trong MVC?', 'options' => ['Model', 'Controller', 'View'], 'correct' => 2],
                        ['content' => 'Lệnh tạo migration trong Laravel là?', 'options' => ['php artisan make:migration', 'php artisan migrate:create', 'php migration new'], 'correct' => 0],
                        ['content' => 'Eloquent dùng để làm gì?', 'options' => ['Tạo giao diện', 'ORM thao tác database', 'Render CSS'], 'correct' => 1],
                        ['content' => 'Route model binding giúp gì?', 'options' => ['Tự map URL vào model', 'Mã hóa mật khẩu', 'Build frontend'], 'correct' => 0],
                    ],
                ],
            ],
            [
                'title' => 'ReactJS Từ Zero',
                'description' => 'Nắm vững component, state, hooks và cách xây dựng UI hiện đại.',
                'level' => 'beginner',
                'lessons' => [
                    ['title' => 'JSX và Component', 'content' => 'Cấu trúc component function và props cơ bản.'],
                    ['title' => 'State và Event', 'content' => 'Sử dụng useState và xử lý tương tác người dùng.'],
                    ['title' => 'useEffect thực chiến', 'content' => 'Fetch API và lifecycle trong React.'],
                ],
                'assignment' => ['lesson_index' => 1, 'title' => 'Xây dựng Todo App', 'description' => 'Tạo ứng dụng todo gồm thêm/sửa/xoá task bằng React hooks.'],
                'quiz' => [
                    'title' => 'Quiz React Căn Bản',
                    'description' => 'Ôn tập component, state và hook.',
                    'questions' => [
                        ['content' => 'Hook nào dùng để lưu state?', 'options' => ['useState', 'useEffect', 'useMemo'], 'correct' => 0],
                        ['content' => 'Props trong React có thể?', 'options' => ['Thay đổi trực tiếp', 'Chỉ đọc', 'Không dùng được'], 'correct' => 1],
                        ['content' => 'Hook nào dùng để xử lý side effect?', 'options' => ['useRef', 'useEffect', 'useContext'], 'correct' => 1],
                        ['content' => 'Key trong list render có tác dụng gì?', 'options' => ['Trang trí UI', 'Giúp React nhận diện phần tử', 'Tăng dung lượng state'], 'correct' => 1],
                        ['content' => 'JSX thực chất được biên dịch thành gì?', 'options' => ['HTML thuần', 'React.createElement', 'CSS module'], 'correct' => 1],
                    ],
                ],
            ],
            [
                'title' => 'MySQL Cho Người Mới',
                'description' => 'Học thiết kế cơ sở dữ liệu, truy vấn SQL và tối ưu dữ liệu.',
                'level' => 'beginner',
                'lessons' => [
                    ['title' => 'Thiết kế bảng dữ liệu', 'content' => 'Primary key, foreign key và chuẩn hóa dữ liệu.'],
                    ['title' => 'SELECT nâng cao', 'content' => 'WHERE, JOIN, GROUP BY và subquery.'],
                    ['title' => 'Index và tối ưu', 'content' => 'Tăng hiệu năng truy vấn với index phù hợp.'],
                ],
                'assignment' => ['lesson_index' => 0, 'title' => 'Thiết kế DB LMS', 'description' => 'Vẽ sơ đồ bảng courses, lessons, quizzes, attempts và submissions.'],
                'quiz' => [
                    'title' => 'Quiz SQL Cơ Bản',
                    'description' => 'Kiểm tra kiến thức truy vấn dữ liệu.',
                    'questions' => [
                        ['content' => 'JOIN dùng để làm gì?', 'options' => ['Nối dữ liệu nhiều bảng', 'Xoá bảng', 'Tạo index'], 'correct' => 0],
                        ['content' => 'Mệnh đề nào dùng để gom nhóm?', 'options' => ['ORDER BY', 'GROUP BY', 'HAVING ONLY'], 'correct' => 1],
                        ['content' => 'Primary key có tính chất nào?', 'options' => ['Có thể trùng', 'Không được null và duy nhất', 'Chỉ dùng cho text'], 'correct' => 1],
                        ['content' => 'Mệnh đề nào dùng để lọc sau GROUP BY?', 'options' => ['WHERE', 'HAVING', 'LIMIT'], 'correct' => 1],
                        ['content' => 'Index giúp cải thiện điều gì?', 'options' => ['Tăng tốc truy vấn', 'Giảm dung lượng ảnh', 'Tạo API'], 'correct' => 0],
                    ],
                ],
            ],
            [
                'title' => 'UI/UX Design Fundamentals',
                'description' => 'Nâng cao tư duy thiết kế giao diện và trải nghiệm người dùng.',
                'level' => 'intermediate',
                'lessons' => [
                    ['title' => 'Nguyên tắc thị giác', 'content' => 'Contrast, hierarchy, spacing và typography.'],
                    ['title' => 'Wireframe và Prototype', 'content' => 'Quy trình chuyển từ ý tưởng sang bản mẫu tương tác.'],
                    ['title' => 'Usability Testing', 'content' => 'Cách kiểm thử và cải thiện trải nghiệm người dùng.'],
                ],
                'assignment' => ['lesson_index' => 1, 'title' => 'Thiết kế màn hình Dashboard', 'description' => 'Tạo wireframe dashboard học tập theo phong cách EduFlash.'],
                'quiz' => [
                    'title' => 'Quiz UI/UX',
                    'description' => 'Đánh giá hiểu biết về nguyên tắc thiết kế.',
                    'questions' => [
                        ['content' => 'Nguyên tắc nào giúp người dùng quét nội dung tốt hơn?', 'options' => ['Hierarchy', 'Animation', '3D Effect'], 'correct' => 0],
                        ['content' => 'Usability testing nhằm mục đích gì?', 'options' => ['Trang trí UI', 'Kiểm tra tính dễ dùng', 'Viết code nhanh'], 'correct' => 1],
                        ['content' => 'Whitespace trong UI giúp gì?', 'options' => ['Tăng sự rõ ràng và dễ đọc', 'Làm ứng dụng nặng hơn', 'Không có tác dụng'], 'correct' => 0],
                        ['content' => 'Wireframe thường dùng ở giai đoạn nào?', 'options' => ['Khi đã release', 'Giai đoạn lên ý tưởng', 'Khi viết migration'], 'correct' => 1],
                        ['content' => 'Tính nhất quán trong thiết kế nhằm mục tiêu gì?', 'options' => ['Giảm khả năng học của user', 'Tăng trải nghiệm và khả năng dự đoán', 'Làm giao diện rối hơn'], 'correct' => 1],
                    ],
                ],
            ],
            [
                'title' => 'Python Data Analysis',
                'description' => 'Phân tích dữ liệu với pandas, numpy và trực quan hoá bằng matplotlib.',
                'level' => 'intermediate',
                'lessons' => [
                    ['title' => 'DataFrame cơ bản', 'content' => 'Đọc, lọc và biến đổi dữ liệu với pandas.'],
                    ['title' => 'Xử lý dữ liệu thiếu', 'content' => 'Kỹ thuật clean data và chuẩn hóa dữ liệu.'],
                    ['title' => 'Data Visualization', 'content' => 'Biểu đồ line/bar/histogram phục vụ báo cáo.'],
                ],
                'assignment' => ['lesson_index' => 2, 'title' => 'Báo cáo dữ liệu bán hàng', 'description' => 'Phân tích dataset bán hàng và xuất ra dashboard trực quan.'],
                'quiz' => [
                    'title' => 'Quiz Data Analysis',
                    'description' => 'Ôn tập xử lý và trực quan dữ liệu.',
                    'questions' => [
                        ['content' => 'Thư viện nào phổ biến để xử lý bảng dữ liệu?', 'options' => ['pandas', 'flask', 'pytest'], 'correct' => 0],
                        ['content' => 'Hàm nào thường dùng để xem vài dòng đầu?', 'options' => ['head()', 'tailwind()', 'peek()'], 'correct' => 0],
                        ['content' => 'Giá trị thiếu trong pandas thường kiểm tra bằng?', 'options' => ['isnull()', 'isempty()', 'invalid()'], 'correct' => 0],
                        ['content' => 'Biểu đồ nào phù hợp so sánh theo nhóm?', 'options' => ['Bar chart', 'Scatter với 1 điểm', 'Heat CPU chart'], 'correct' => 0],
                        ['content' => 'Numpy mạnh nhất ở điểm nào?', 'options' => ['Xử lý mảng số hiệu năng cao', 'Thiết kế UI', 'Quản lý route'], 'correct' => 0],
                    ],
                ],
            ],
            [
                'title' => 'Luyện thi TOEIC 900+',
                'description' => 'Tập trung từ vựng, nghe hiểu và chiến lược làm bài TOEIC hiệu quả.',
                'level' => 'advanced',
                'lessons' => [
                    ['title' => 'Từ vựng chủ điểm', 'content' => 'Business, finance, logistics và nhân sự.'],
                    ['title' => 'Kỹ năng Listening', 'content' => 'Chiến thuật nghe nhanh và nhận diện bẫy.'],
                    ['title' => 'Kỹ năng Reading', 'content' => 'Quản lý thời gian và kỹ thuật skim/scan.'],
                ],
                'assignment' => ['lesson_index' => 0, 'title' => 'Bộ flashcard TOEIC', 'description' => 'Tạo 60 flashcard từ vựng theo chủ đề kinh tế - tài chính.'],
                'quiz' => [
                    'title' => 'Mini Test TOEIC',
                    'description' => 'Bài test nhanh đánh giá trình độ hiện tại.',
                    'questions' => [
                        ['content' => 'Từ "ephemeral" gần nghĩa nhất với?', 'options' => ['lasting', 'short-lived', 'important'], 'correct' => 1],
                        ['content' => 'Trong email thương mại, "regarding" nghĩa là?', 'options' => ['liên quan đến', 'rất tiếc', 'xác nhận'], 'correct' => 0],
                        ['content' => 'Part 7 trong TOEIC chủ yếu kiểm tra kỹ năng nào?', 'options' => ['Listening', 'Reading comprehension', 'Pronunciation'], 'correct' => 1],
                        ['content' => 'Từ "deadline" nghĩa là gì?', 'options' => ['Kỳ nghỉ', 'Hạn chót', 'Tiền lương'], 'correct' => 1],
                        ['content' => 'Cụm "look forward to" đi với dạng nào?', 'options' => ['V-ing', 'To + V', 'V2'], 'correct' => 0],
                    ],
                ],
            ],
        ];

        foreach ($coursesData as $index => $courseData) {
            $course = Course::create([
                'title' => $courseData['title'],
                'description' => $courseData['description'],
                'level' => $courseData['level'],
                'status' => 'published',
            ]);

            if ($index < 4) {
                $course->students()->attach($user->id);
            }

            $createdLessons = [];
            foreach ($courseData['lessons'] as $lessonIndex => $lessonData) {
                $createdLessons[] = Lesson::create([
                    'course_id' => $course->id,
                    'title' => $lessonData['title'],
                    'content' => $lessonData['content'],
                    'order' => $lessonIndex + 1,
                ]);
            }

            $assignmentLesson = $createdLessons[$courseData['assignment']['lesson_index']] ?? $createdLessons[0];
            Assignment::create([
                'lesson_id' => $assignmentLesson->id,
                'title' => $courseData['assignment']['title'],
                'description' => $courseData['assignment']['description'],
                'due_date' => now()->addDays(7 + $index),
            ]);

            $quiz = Quiz::create([
                'course_id' => $course->id,
                'title' => $courseData['quiz']['title'],
                'description' => $courseData['quiz']['description'],
            ]);

            foreach ($courseData['quiz']['questions'] as $questionData) {
                $question = Question::create([
                    'quiz_id' => $quiz->id,
                    'content' => $questionData['content'],
                ]);

                foreach ($questionData['options'] as $optionIndex => $optionContent) {
                    Option::create([
                        'question_id' => $question->id,
                        'content' => $optionContent,
                        'is_correct' => $optionIndex === $questionData['correct'],
                    ]);
                }
            }
        }
    }
}
