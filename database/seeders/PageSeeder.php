<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;

class PageSeeder extends Seeder
{
    /**
     * Seed the 14 standard static pages without overwriting existing edits.
     */
    public function run(): void
    {
        $pages = [
            // 1. Các trang pháp lý cơ bản
            [
                'title' => 'Điều khoản sử dụng',
                'slug' => 'dieu-khoan-su-dung',
                'version' => '1.0',
                'meta_title' => 'Điều khoản sử dụng | Terms of Use',
                'meta_description' => 'Quy định điều khoản và điều kiện khi truy cập và sử dụng hệ thống website tự viện.',
                'content' => '<h2>1. Chấp nhận điều khoản</h2><p>Khi truy cập và sử dụng website này, quý vị đồng ý tuân thủ các Điều khoản sử dụng (Terms of Use) được nêu tại đây cùng các quy định pháp luật hiện hành.</p><h2>2. Quyền và trách nhiệm người dùng</h2><p>Người dùng cam kết sử dụng nội dung trên website đúng mục đích tu học, tìm hiểu Phật pháp và thông tin hoạt động của tự viện; không thực hiện hành vi gây gián đoạn, xâm nhập hoặc phát tán nội dung vi phạm pháp luật.</p><h2>3. Thay đổi điều khoản</h2><p>Ban quản trị có quyền cập nhật điều khoản sử dụng theo từng phiên bản để phù hợp với thực tế vận hành.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách bảo mật',
                'slug' => 'chinh-sach-bao-mat',
                'version' => '1.0',
                'meta_title' => 'Chính sách bảo mật | Privacy Policy',
                'meta_description' => 'Cam kết bảo mật thông tin cá nhân của Phật tử, thiện tín và người truy cập.',
                'content' => '<h2>1. Mục đích thu thập thông tin</h2><p>Chính sách bảo mật (Privacy Policy) giải thích cách chúng tôi thu thập, sử dụng và bảo vệ thông tin khi quý vị đăng ký khóa tu, nhận bản tin email hoặc phát tâm công đức.</p><h2>2. Bảo mật và chia sẻ dữ liệu</h2><p>Mọi thông tin cá nhân được lưu trữ an toàn và chỉ sử dụng cho mục đích liên hệ, tổ chức Phật sự của tự viện. Chúng tôi không mua bán hoặc chia sẻ dữ liệu cho bên thứ ba trái phép.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách Cookie',
                'slug' => 'chinh-sach-cookie',
                'version' => '1.0',
                'meta_title' => 'Chính sách Cookie | Cookie Policy',
                'meta_description' => 'Thông tin về việc sử dụng Cookie để duy trì phiên làm việc và tối ưu trải nghiệm.',
                'content' => '<h2>1. Cookie là gì</h2><p>Cookie là các tệp nhỏ được lưu trên trình duyệt nhằm ghi nhớ tùy chọn ngôn ngữ, trạng thái đăng nhập và hỗ trợ bảo mật phiên truy cập (Cookie Policy).</p><h2>2. Quản lý Cookie</h2><p>Quý vị có thể tùy chỉnh hoặc xóa cookie trong cài đặt trình duyệt bất kỳ lúc nào; tuy nhiên một số tính năng đăng nhập có thể bị ảnh hưởng nếu tắt cookie thiết yếu.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Tuyên bố miễn trừ trách nhiệm',
                'slug' => 'tuyen-bo-mien-tru-trach-nhiem',
                'version' => '1.0',
                'meta_title' => 'Tuyên bố miễn trừ trách nhiệm | Disclaimer',
                'meta_description' => 'Giới hạn trách nhiệm đối với nội dung tham khảo và liên kết ngoài trên website.',
                'content' => '<h2>1. Phạm vi thông tin</h2><p>Các bài viết, pháp âm, kinh điển và tài liệu trên website được biên tập phục vụ mục đích tham khảo, tu học và truyền thông Phật sự (Disclaimer).</p><h2>2. Giới hạn trách nhiệm</h2><p>Chúng tôi luôn nỗ lực kiểm chứng độ chính xác của thông tin nhưng không chịu trách nhiệm đối với thiệt hại gián tiếp phát sinh từ sự cố kỹ thuật khách quan hoặc nội dung tại các liên kết ngoài.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách bản quyền',
                'slug' => 'chinh-sach-ban-quyen',
                'version' => '1.0',
                'meta_title' => 'Chính sách bản quyền | Copyright Policy',
                'meta_description' => 'Quy định về quyền sở hữu trí tuệ, trích dẫn kinh sách, hình ảnh và pháp âm.',
                'content' => '<h2>1. Quyền sở hữu nội dung</h2><p>Tất cả bài viết, hình ảnh, âm thanh và thiết kế thuộc quyền quản lý của tự viện hoặc được cấp phép sử dụng hợp pháp (Copyright Policy).</p><h2>2. Quy tắc trích dẫn</h2><p>Khi chia sẻ lại tư liệu cho mục đích hoằng pháp phi thương mại, vui lòng giữ nguyên nội dung gốc và ghi rõ nguồn.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách xử lý khiếu nại',
                'slug' => 'chinh-sach-xu-ly-khieu-nai',
                'version' => '1.0',
                'meta_title' => 'Chính sách xử lý khiếu nại | Complaint Policy',
                'meta_description' => 'Quy trình tiếp nhận, xác minh và phản hồi các góp ý, khiếu nại của người dùng.',
                'content' => '<h2>1. Kênh tiếp nhận</h2><p>Quý vị có thể gửi phản ánh hoặc khiếu nại (Complaint Policy) qua email hoặc số điện thoại liên hệ chính thức của bổn tự.</p><h2>2. Thời hạn xử lý</h2><p>Ban quản trị sẽ tiếp nhận, xác minh thông tin và phản hồi trong thời gian sớm nhất trên tinh thần tôn trọng và minh bạch.</p>',
                'is_active' => true,
                'is_system' => true,
            ],

            // 2. Các chính sách bổ sung
            [
                'title' => 'Chính sách bảo vệ dữ liệu cá nhân',
                'slug' => 'chinh-sach-bao-ve-du-lieu-ca-nhan',
                'version' => '1.0',
                'meta_title' => 'Chính sách bảo vệ dữ liệu cá nhân | Personal Data Protection Policy',
                'meta_description' => 'Nguyên tắc thu thập, xử lý, mã hóa và bảo vệ dữ liệu cá nhân theo quy định.',
                'content' => '<h2>1. Nguyên tắc xử lý dữ liệu</h2><p>Việc thu thập và xử lý dữ liệu cá nhân (Personal Data Protection Policy) tuân thủ nguyên tắc minh bạch, đúng mục đích và có sự đồng ý của chủ thể dữ liệu.</p><h2>2. Quyền của chủ thể dữ liệu</h2><p>Quý vị có quyền yêu cầu xem, chỉnh sửa hoặc hủy đăng ký/xóa thông tin cá nhân khỏi hệ thống bất kỳ lúc nào.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách lưu trữ dữ liệu',
                'slug' => 'chinh-sach-luu-tru-du-lieu',
                'version' => '1.0',
                'meta_title' => 'Chính sách lưu trữ dữ liệu | Data Retention Policy',
                'meta_description' => 'Thời hạn lưu trữ hồ sơ, nhật ký hệ thống và quy trình xóa bỏ dữ liệu hết hạn.',
                'content' => '<h2>1. Thời hạn lưu trữ</h2><p>Dữ liệu hồ sơ Phật tử, công đức, đăng ký khóa tu và nhật ký hoạt động được lưu trữ trong thời hạn cần thiết phục vụ quản lý và kiểm toán (Data Retention Policy).</p><h2>2. Hủy và ẩn danh dữ liệu</h2><p>Khi hết nhu cầu lưu trữ hoặc có yêu cầu hợp lệ, dữ liệu sẽ được xóa an toàn hoặc ẩn danh hóa.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách cộng đồng',
                'slug' => 'chinh-sach-cong-dong',
                'version' => '1.0',
                'meta_title' => 'Chính sách cộng đồng | Community Guidelines',
                'meta_description' => 'Chuẩn mực ứng xử hòa ái, tôn trọng lẫn nhau trong cộng đồng Phật tử trực tuyến.',
                'content' => '<h2>1. Tinh thần giao lưu</h2><p>Cộng đồng khuyến khích sự trao đổi hòa nhã, tôn trọng, giữ gìn chánh ngữ và hòa hợp (Community Guidelines).</p><h2>2. Hành vi không được phép</h2><p>Nghiêm cấm ngôn từ xúc phạm, chia rẽ tôn giáo, spam hoặc quảng cáo trái phép.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách nội dung',
                'slug' => 'chinh-sach-noi-dung',
                'version' => '1.0',
                'meta_title' => 'Chính sách nội dung | Content Policy',
                'meta_description' => 'Tiêu chuẩn biên tập, kiểm duyệt và xuất bản nội dung trên website.',
                'content' => '<h2>1. Tiêu chuẩn xuất bản</h2><p>Mọi tin tức, sự kiện, pháp âm và tài liệu (Content Policy) phải phù hợp giáo lý, thuần phong mỹ tục và quy định pháp luật.</p><h2>2. Kiểm duyệt</h2><p>Nội dung trước khi công khai đều qua quy trình kiểm duyệt của ban biên tập tự viện.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách bình luận',
                'slug' => 'chinh-sach-binh-luan',
                'version' => '1.0',
                'meta_title' => 'Chính sách bình luận | Comment Policy',
                'meta_description' => 'Quy định khi gửi bình luận, chia sẻ cảm nghĩ dưới các bài viết và pháp âm.',
                'content' => '<h2>1. Nội dung bình luận</h2><p>Bình luận (Comment Policy) cần mang tính xây dựng, lịch sự và liên quan trực tiếp đến chủ đề bài viết.</p><h2>2. Kiểm duyệt bình luận</h2><p>Ban quản trị có quyền từ chối hoặc ẩn các bình luận chứa liên kết rác, ngôn từ thiếu chuẩn mực hoặc thông tin sai lệch.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách sử dụng hình ảnh',
                'slug' => 'chinh-sach-su-dung-hinh-anh',
                'version' => '1.0',
                'meta_title' => 'Chính sách sử dụng hình ảnh | Image Usage Policy',
                'meta_description' => 'Quy định về sử dụng hình ảnh sự kiện, khóa tu và quyền riêng tư hình ảnh.',
                'content' => '<h2>1. Hình ảnh sự kiện</h2><p>Hình ảnh ghi nhận tại các buổi lễ và khóa tu (Image Usage Policy) được dùng để lưu niệm và truyền thông Phật sự.</p><h2>2. Yêu cầu gỡ hình ảnh</h2><p>Nếu cá nhân có mong muốn ẩn hoặc gỡ hình ảnh có mặt mình, vui lòng liên hệ ban quản trị để được hỗ trợ kịp thời.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách liên kết bên thứ ba',
                'slug' => 'chinh-sach-lien-ket-ben-thu-ba',
                'version' => '1.0',
                'meta_title' => 'Chính sách liên kết bên thứ ba | Third-Party Links Policy',
                'meta_description' => 'Thông báo về các đường dẫn tới trang web hoặc dịch vụ của bên thứ ba.',
                'content' => '<h2>1. Liên kết tham khảo</h2><p>Website có thể dẫn liên kết tới các trang thông tin hoặc nền tảng của bên thứ ba (Third-Party Links Policy) nhằm hỗ trợ tra cứu.</p><h2>2. Phạm vi kiểm soát</h2><p>Chúng tôi không kiểm soát chính sách bảo mật và nội dung của các trang bên ngoài; quý vị nên đọc kỹ điều khoản tại trang đích.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
            [
                'title' => 'Chính sách tiếp nhận và gỡ bỏ nội dung',
                'slug' => 'chinh-sach-tiep-nhan-va-go-bo-noi-dung',
                'version' => '1.0',
                'meta_title' => 'Chính sách tiếp nhận và gỡ bỏ nội dung | Content Removal Policy',
                'meta_description' => 'Quy trình gửi yêu cầu báo cáo vi phạm bản quyền hoặc đề nghị gỡ bỏ nội dung.',
                'content' => '<h2>1. Tiếp nhận yêu cầu</h2><p>Nếu phát hiện nội dung xâm phạm quyền lợi hợp pháp hoặc bản quyền (Content Removal Policy), quý vị vui lòng gửi thông tin chi tiết kèm liên kết tới ban quản trị.</p><h2>2. Xử lý gỡ bỏ</h2><p>Sau khi xác minh tính xác thực, nội dung vi phạm sẽ được tạm ẩn hoặc gỡ bỏ kịp thời.</p>',
                'is_active' => true,
                'is_system' => true,
            ],
        ];

        foreach ($pages as $page) {
            Page::query()->firstOrCreate(
                ['slug' => $page['slug']],
                $page
            );
        }

        Cache::forget('pages:public:all');
    }
}
