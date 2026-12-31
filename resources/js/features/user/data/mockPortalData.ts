import type {
    ClientAbbotItem,
    ClientAchievementItem,
    ClientAnnouncementItem,
    ClientBuddhismPostItem,
    ClientBuddhistGroupItem,
    ClientBuddhistProfile,
    ClientCharityActivityItem,
    ClientCommentItem,
    ClientDharmaVoiceItem,
    ClientDonationFundItem,
    ClientDonationRecord,
    ClientFaqItem,
    ClientGalleryItem,
    ClientHeroItem,
    ClientMonasticItem,
    ClientMyRetreatRecord,
    ClientNewsItem,
    ClientRefugePeriodItem,
    ClientRetreatItem,
    ClientScriptureItem,
    ClientSelectOption,
    ClientTempleEventItem,
    ClientTempleInfo,
    ClientTempleRuleItem,
    ClientUserSessionRecord,
    ClientVolunteerAssignmentRecord,
    ClientVolunteerTeamItem,
} from '@/features/user/types';

export const MOCK_TEMPLE_INFO: ClientTempleInfo = {
    name: 'Thiền Viện Trúc Lâm An Lạc',
    sect: 'Phật giáo Bắc Tông · Thiền phái Trúc Lâm Yên Tử',
    address: 'Số 108 Đường Hương Sen, Phường An Hòa, Thành phố Huế',
    founding_year: 1998,
    slogan: 'Phụng sự chúng sinh là thiết thực cúng dường chư Phật',
    orientation_slogan: 'Từ bi · Trí tuệ · Hòa hợp · Phụng sự',
    future_direction_title: 'Định hướng Hoằng pháp & Tu học giai đoạn 2025 – 2030',
    orientation_content:
        'Xây dựng đạo tràng tu học thanh tịnh, ứng dụng công nghệ số trong quản trị tự viện, lan tỏa chánh pháp và đồng hành cùng các hoạt động thiện nguyện vì cộng đồng.',
    description:
        'Ngôi già lam thanh tịnh nương tựa bên dòng sông Hương, là nơi quy hướng tu học của chư Tăng Ni và hàng ngàn Phật tử gần xa.',
    history:
        'Được khai sơn kiến lập vào năm 1998 bởi Hòa thượng Thích Minh Tâm, trải qua gần ba thập kỷ trùng tu và phát triển, Thiền viện đã trở thành trung tâm sinh hoạt văn hóa tâm linh và hoằng pháp tiêu biểu.',
    open_hours: '05:00',
    close_hours: '21:00',
    phone: '0234 388 9108',
    email: 'vanphong@thienvienanlac.vn',
    contact_person: 'Đại đức Thích Chánh Niệm (Tri sự)',
    bank_account_name: 'CHUA THIEN VIEN TRUC LAM AN LAC',
    bank_account_number: '1088 6868 9999',
    bank_name: 'Vietcombank – Chi nhánh Thừa Thiên Huế',
    facebook_url: 'https://facebook.com',
    youtube_url: 'https://youtube.com',
    zalo_url: 'https://zalo.me',
};

export const MOCK_ANNOUNCEMENTS: ClientAnnouncementItem[] = [
    {
        id: 1,
        title: 'Thông báo Mở cổng Đăng ký Quy y Tam Bảo Khóa Mùa Xuân',
        message:
            'Kính mời quý thiện nam tín nữ hoan hỷ đăng ký tham dự Lễ Truyền Tam Quy Ngũ Giới diễn ra vào ngày Rằm tháng Giêng tại Chánh điện.',
        type: 'event',
        actionLabel: 'Đăng ký Quy y',
        routeKey: 'refuge-registration',
    },
    {
        id: 2,
        title: 'Tuyển Tình nguyện viên Ban Hộ tự & Trai soạn Đại lễ Phật Đản',
        message:
            'Quý Phật tử phát tâm phụng sự công quả xin vui lòng đăng ký trực tuyến trước ngày 10 âm lịch để Ban Tổ chức sắp xếp phân công.',
        type: 'info',
        actionLabel: 'Đăng ký Phụng sự',
        routeKey: 'volunteer-registration',
    },
];

export const MOCK_HEROES: ClientHeroItem[] = [
    {
        id: 1,
        title: 'Trở về Nương tựa Tam Bảo — Nuôi dưỡng Tâm Từ Bi & Tỉnh thức',
        subtitle:
            'Cổng thông tin Phật tử chính thức của Thiền Viện Trúc Lâm An Lạc. Kết nối lịch tu học, pháp âm khai thị, đăng ký khóa tu và minh bạch công đức.',
        badge: 'Đạo tràng Thanh tịnh · Phụng sự Nhân sinh',
        imageUrl:
            'https://images.unsplash.com/photo-1545569341-9eb8b30979d9?auto=format&fit=crop&w=1400&q=80',
        primaryCtaLabel: 'Đăng ký Quy y Tam Bảo',
        primaryRoute: 'refuge-registration',
        secondaryCtaLabel: 'Xem Lịch Khóa tu',
        secondaryRoute: 'ritual-retreat',
    },
    {
        id: 2,
        title: 'Kho Tàng Pháp Âm & Kinh Sách Phật Học Trực Tuyến',
        subtitle:
            'Lắng nghe thời pháp thoại sâu sắc từ chư Tôn đức và tải miễn phí các bộ kinh điển Việt dịch chuẩn xác.',
        badge: 'Văn hóa Phật giáo Việt Nam',
        imageUrl:
            'https://images.unsplash.com/photo-1508672019048-805c876b67e2?auto=format&fit=crop&w=1400&q=80',
        primaryCtaLabel: 'Nghe Pháp âm ngay',
        primaryRoute: 'dharma-voice',
        secondaryCtaLabel: 'Tìm hiểu Tự viện',
        secondaryRoute: 'introduction',
    },
];

export const MOCK_ABBOT: ClientAbbotItem = {
    id: 1,
    dharma_name: 'Thích Minh Tuệ',
    full_name: 'Nguyễn Văn Minh',
    han_nom_name: '釋明慧',
    rank_title: 'Thượng tọa · Viện chủ Trụ trì',
    tenure: '2012 – Nay',
    biography:
        'Thượng tọa xuất gia năm 1992, tốt nghiệp Học viện Phật giáo Việt Nam tại Huế và hoàn thành chương trình Tiến sĩ Phật học tại Ấn Độ. Ngài tận tâm hướng dẫn các khóa thiền tập và công tác từ thiện xã hội.',
    message:
        'Mỗi bước chân chánh niệm giữa đời thường chính là một đóa sen nở giữa lòng nhân thế.',
    avatar:
        'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=80',
};

export const MOCK_TEMPLE_RULES: ClientTempleRuleItem[] = [
    {
        id: 1,
        code: 'NQ-01',
        title: 'Trang phục và oai nghi khi lễ Phật',
        category: 'Oai nghi',
        content:
            'Quý Phật tử khi đến chùa lễ Phật hoặc tham dự khóa tu vui lòng mặc trang phục kín đáo, trang nhã (áo tràng lam hoặc quần áo dài lịch sự). Giữ gìn sự im lặng trang nghiêm trong khuôn viên Chánh điện và Thiền đường.',
        is_mandatory: true,
    },
    {
        id: 2,
        code: 'NQ-02',
        title: 'Giữ gìn vệ sinh và bảo vệ cảnh quan tự viện',
        category: 'Cảnh quan',
        content:
            'Không xả rác, không hái hoa bẻ cành trong khuôn viên chùa. Hạn chế mang đồ nhựa dùng một lần; khuyến khích sử dụng bình nước cá nhân.',
        is_mandatory: true,
    },
    {
        id: 3,
        code: 'NQ-03',
        title: 'Quy định thắp hương và cúng dường',
        category: 'Nghi lễ',
        content:
            'Mỗi người chỉ thắp một nén hương tâm thành kính tại lư hương ngoài sân trước khi vào Chánh điện để bảo đảm an toàn phòng cháy chữa cháy và không khí thanh tịnh.',
        is_mandatory: true,
    },
    {
        id: 4,
        code: 'NQ-04',
        title: 'Nội quy tham dự Khóa tu Nội trú',
        category: 'Tu học',
        content:
            'Thiền sinh tham dự khóa tu cần gửi điện thoại tại Ban Quản chúng, tuân thủ thời khóa chuông bảng từ 04:30 sáng đến 21:30 tối và thực hành ăn cơm trong chánh niệm.',
        is_mandatory: false,
    },
];

export const MOCK_ACHIEVEMENTS: ClientAchievementItem[] = [
    {
        id: 1,
        year: '2024',
        title: 'Bằng Tuyên dương Công đức Hoạt động Từ thiện Xã hội',
        issuer: 'Ban Trị sự GHPGVN Tỉnh Thừa Thiên Huế',
        description:
            'Ghi nhận đóng góp xây dựng 12 ngôi nhà Đại đoàn kết và trao tặng hơn 3.500 phần quà cho bà con vùng lũ miền Trung.',
    },
    {
        id: 2,
        year: '2022',
        title: 'Cơ sở Tự viện Xanh – Sạch – Đẹp Tiêu biểu',
        issuer: 'Sở Văn hóa & Thể thao',
        description:
            'Bảo tồn kiến trúc gỗ truyền thống kết hợp không gian vườn thiền sinh thái bền vững.',
    },
    {
        id: 3,
        year: '2019',
        title: 'Trung tâm Hoằng pháp Cộng đồng Xuất sắc',
        issuer: 'Ban Hoằng pháp Trung ương',
        description:
            'Tổ chức đều đặn 24 khóa tu Một Ngày An Lạc và khóa tu Mùa Hè cho thanh thiếu niên mỗi năm.',
    },
];

export const MOCK_NEWS: ClientNewsItem[] = [
    {
        id: 1,
        category_id: 1,
        category_name: 'Phật sự Tự viện',
        title: 'Đại lễ Cầu an Đầu Xuân và Khai pháp Hội Dược Sư tại Chánh điện',
        slug: 'dai-le-cau-an-dau-xuan-khai-phap-hoi-duoc-su',
        summary:
            'Hơn 1.200 Phật tử gần xa đã vân tập về Thiền viện trong không khí trang nghiêm để tụng kinh Dược Sư, cầu nguyện quốc thái dân an.',
        content:
            'Sáng ngày mùng 8 tháng Giêng, trong tiếng chuông trống Bát-nhã trầm hùng, chư Tôn đức Tăng Ni cùng đông đảo quý Phật tử đã trang nghiêm cử hành Đại lễ Khai pháp Hội Dược Sư Thất Châu.\n\nTại buổi lễ, Thượng tọa Trụ trì đã có thời pháp thoại ngắn sách tấn đại chúng về ý nghĩa của việc chuyển hóa thân tâm, nuôi dưỡng lòng từ bi và thực hành hạnh bố thí trong năm mới.\n\nSau nghi thức niêm hương bạch Phật, toàn thể đạo tràng đồng thanh trì tụng Kinh Dược Sư Bổn Nguyện Công Đức và dùng cơm chay thân mật tại Trai đường.',
        author_name: 'Ban Truyền thông Tự viện',
        priority_level: 1,
        priority_label: 'Tiêu điểm',
        is_featured: true,
        is_breaking: true,
        allow_comment: true,
        view_count: 2480,
        share_count: 194,
        comment_count: 18,
        like_count: 342,
        published_at: '15/02/2026',
        thumbnail:
            'https://images.unsplash.com/photo-1528164344705-47542687000d?auto=format&fit=crop&w=900&q=80',
        tags: ['Đại lễ', 'Dược Sư', 'Cầu an'],
    },
    {
        id: 2,
        category_id: 2,
        category_name: 'Khóa tu & Sinh hoạt',
        title: 'Tổng kết Khóa tu Mùa Hè "Ươm Mầm Từ Bi" dành cho Thanh thiếu niên',
        slug: 'tong-ket-khoa-tu-mua-he-uom-mam-tu-bi',
        summary:
            'Ba ngày tu học tràn đầy năng lượng tỉnh thức giúp 250 bạn trẻ rèn luyện lòng biết ơn cha mẹ và kỹ năng sống chánh niệm.',
        content:
            'Khóa tu Mùa Hè năm nay với chủ đề "Ươm Mầm Từ Bi" đã khép lại trong niềm xúc động sâu sắc của quý phụ huynh và các em khóa sinh.\n\nTrong suốt khóa tu, các em được học oai nghi, thực tập thiền hành dưới rặng thông, nghe chia sẻ về chữ Hiếu và tham gia đêm hoa đăng tri ân đấng sinh thành.',
        author_name: 'ĐĐ. Thích Chánh Niệm',
        priority_level: 2,
        priority_label: 'Nổi bật',
        is_featured: true,
        is_breaking: false,
        allow_comment: true,
        view_count: 1850,
        share_count: 128,
        comment_count: 24,
        like_count: 279,
        published_at: '09/02/2026',
        thumbnail:
            'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?auto=format&fit=crop&w=900&q=80',
        tags: ['Khóa tu Mùa Hè', 'Thanh thiếu niên'],
    },
    {
        id: 3,
        category_id: 3,
        category_name: 'Từ thiện Xã hội',
        title: 'Chuyến xe Nghĩa tình trao 400 phần quà Xuân tại vùng cao A Lưới',
        slug: 'chuyen-xe-nghia-tinh-trao-qua-xuan-a-luoi',
        summary:
            'Đoàn Từ thiện Thiền viện cùng quý mạnh thường quân đã trực tiếp đến thăm hỏi và trao nhu yếu phẩm cho các hộ gia đình khó khăn.',
        content:
            'Với tinh thần tương thân tương ái, đoàn thiện nguyện gồm 35 Phật tử và chư Tăng đã vượt đèo mang theo 400 phần quà gồm gạo, chăn ấm và học bổng cho các em học sinh vùng cao.',
        author_name: 'Ban Từ thiện Xã hội',
        priority_level: 2,
        priority_label: 'Tin mới',
        is_featured: false,
        is_breaking: false,
        allow_comment: true,
        view_count: 1320,
        share_count: 95,
        comment_count: 11,
        like_count: 215,
        published_at: '02/02/2026',
        thumbnail:
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=80',
        tags: ['Từ thiện', 'A Lưới', 'Công đức'],
    },
    {
        id: 4,
        category_id: 1,
        category_name: 'Phật sự Tự viện',
        title: 'Lịch Thuyết giảng Định kỳ Tối Thứ Bảy hằng tuần tại Giảng đường',
        slug: 'lich-thuyet-giang-dinh-ky-toi-thu-bay',
        summary:
            'Thông báo thời khóa tụng kinh, ngồi thiền và nghe pháp thoại vào lúc 19:00 tối Thứ Bảy hàng tuần dành cho cư sĩ tại gia.',
        content:
            'Nhằm tạo duyên lành cho quý Phật tử bận rộn công việc hành chính trong tuần có cơ hội về chùa tu tập, Thiền viện duy trì thời khóa sinh hoạt định kỳ vào tối Thứ Bảy hàng tuần.',
        author_name: 'Văn phòng Tự viện',
        priority_level: 3,
        priority_label: 'Thông báo',
        is_featured: false,
        is_breaking: false,
        allow_comment: true,
        view_count: 980,
        share_count: 64,
        comment_count: 7,
        like_count: 140,
        published_at: '26/01/2026',
        thumbnail:
            'https://images.unsplash.com/photo-1519817650390-64a93db51149?auto=format&fit=crop&w=900&q=80',
        tags: ['Thời khóa', 'Thuyết giảng'],
    },
];

export const MOCK_COMMENTS: ClientCommentItem[] = [
    {
        id: 1,
        author_name: 'Nguyễn Thị Thanh Hương',
        dharma_name: 'Diệu Tâm',
        avatar_text: 'DT',
        content:
            'A Di Đà Phật! Con xin tri ân quý Thầy và Ban Tổ chức đã tạo điều kiện để đại chúng có một buổi lễ thật trang nghiêm và ấm áp.',
        created_at: '2 giờ trước',
        likes: 14,
        status: 'approved',
        replies: [
            {
                id: 101,
                author_name: 'Ban Truyền thông Tự viện',
                avatar_text: 'BT',
                content:
                    'Chúc đạo hữu Diệu Tâm luôn thân tâm an lạc, tinh tấn tu học.',
                created_at: '1 giờ trước',
                likes: 5,
                status: 'approved',
            },
        ],
    },
    {
        id: 2,
        author_name: 'Trần Minh Quang',
        dharma_name: 'Thiện Đức',
        avatar_text: 'TĐ',
        content:
            'Xin hỏi khóa tu tháng sau mình có thể đăng ký trực tiếp trên cổng thông tin này luôn phải không ạ?',
        created_at: 'Hôm qua',
        likes: 8,
        status: 'approved',
    },
];

export const MOCK_DHARMA_VOICES: ClientDharmaVoiceItem[] = [
    {
        id: 1,
        category_id: 1,
        category_name: 'Thiền học Ứng dụng',
        monastic_name: 'TT. Thích Minh Tuệ',
        title: 'An Lạc Trong Từng Hơi Thở Chánh Niệm',
        slug: 'an-lac-trong-tung-hoi-tho-chanh-niem',
        description:
            'Hướng dẫn phương pháp quán niệm hơi thở giúp hóa giải căng thẳng và tìm lại sự bình yên nội tâm giữa nhịp sống hiện đại.',
        content:
            'Khi tâm ta rong ruổi theo quá khứ hay lo âu về tương lai, hơi thở chính là sợi dây neo vững chắc đưa ta trở về với giây phút hiện tại...',
        type: 'audio',
        type_label: 'Pháp âm Audio',
        duration_formatted: '42:15',
        view_count: 4210,
        is_featured: true,
        published_at: '12/02/2026',
        thumbnail:
            'https://images.unsplash.com/photo-1508672019048-805c876b67e2?auto=format&fit=crop&w=800&q=80',
    },
    {
        id: 2,
        category_id: 2,
        category_name: 'Kinh điển Giảng giải',
        monastic_name: 'ĐĐ. Thích Chánh Niệm',
        title: 'Ý Nghĩa Tứ Diệu Đế Trong Đời Sống Cư Sĩ',
        slug: 'y-nghia-tu-dieu-de-trong-doi-song-cu-si',
        description:
            'Phân tích sâu sắc bốn chân lý nhiệm mầu của đức Phật và cách áp dụng vào gia đình, công việc hàng ngày.',
        content:
            'Tứ Diệu Đế không phải là triết lý bi quan mà là con đường nhận diện khổ đau để chuyển hóa thành an vui giải thoát...',
        type: 'video',
        type_label: 'Video Pháp thoại',
        duration_formatted: '58:40',
        view_count: 3190,
        is_featured: true,
        published_at: '05/02/2026',
        thumbnail:
            'https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?auto=format&fit=crop&w=800&q=80',
    },
    {
        id: 3,
        category_id: 3,
        category_name: 'Tùy bút Phật pháp',
        monastic_name: 'SC. Thích Nữ Tuệ An',
        title: 'Thực Tập Lắng Nghe Sâu Để Yêu Thương Đúng Cách',
        slug: 'thuc-tap-lang-nghe-sau-de-yeu-thuong',
        description:
            'Bài viết chia sẻ về hạnh lắng nghe của Bồ-tát Quán Thế Âm trong gia đình và cộng đồng.',
        content:
            'Lắng nghe không chỉ bằng đôi tai, mà bằng cả trái tim không phán xét. Khi ta đủ tĩnh lặng để lắng nghe, người đối diện tự khắc được chữa lành...',
        type: 'text',
        type_label: 'Bài giảng Văn bản',
        duration_formatted: '8 phút đọc',
        view_count: 1640,
        is_featured: false,
        published_at: '28/01/2026',
        thumbnail:
            'https://images.unsplash.com/photo-1470252649378-9c29740c9fa8?auto=format&fit=crop&w=800&q=80',
    },
];

export const MOCK_SCRIPTURES: ClientScriptureItem[] = [
    {
        id: 1,
        category_id: 1,
        category_name: 'Kinh Tụng Hằng Ngày',
        title: 'Nghi Thức Tụng Niệm Hằng Ngày (Phật giáo Bắc Tông)',
        slug: 'nghi-thuc-tung-niem-hang-ngay',
        author: 'HT. Thích Trí Tịnh (dịch)',
        translator: 'Ban Biên tập Kinh sách',
        summary:
            'Tổng hợp nghi thức công phu khuya, công phu chiều, Kinh Phổ Môn, Kinh A Di Đà và Sám Hối Sáu Căn.',
        content:
            'Kính bạch chư Tôn đức và quý Phật tử, bản kinh tụng được trình bày rõ ràng, có phân nhịp chuông mõ giúp đạo hữu dễ dàng hành trì tại gia.',
        pdf_file_size: '4.2 MB',
        pdf_page_count: 148,
        download_count: 5820,
        view_count: 9140,
        is_featured: true,
        cover_image:
            'https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=600&q=80',
    },
    {
        id: 2,
        category_id: 2,
        category_name: 'Kinh Điển Đại Thừa',
        title: 'Kinh Kim Cang Bát-nhã Ba-la-mật-đa',
        slug: 'kinh-kim-cang-bat-nha',
        author: 'Ngài Cưu-ma-la-thập (Hán dịch)',
        translator: 'HT. Thích Minh Châu',
        summary:
            'Bộ kinh cốt lõi của Bát-nhã hệ giúp hành giả quán chiếu tánh Không và phá trừ chấp ngã.',
        content:
            'Ưng vô sở trụ nhi sinh kỳ tâm — Hãy phát khởi tâm Bồ-đề thanh tịnh mà không vướng mắc vào bất kỳ hình tướng nào.',
        pdf_file_size: '2.8 MB',
        pdf_page_count: 86,
        download_count: 3410,
        view_count: 6210,
        is_featured: true,
        cover_image:
            'https://images.unsplash.com/photo-1512820790803-83ca734da794?auto=format&fit=crop&w=600&q=80',
    },
    {
        id: 3,
        category_id: 3,
        category_name: 'Luật Nghi & Sơ Tâm',
        title: 'Tam Quy Ngũ Giới & Oai Nghi Người Phật Tử Tại Gia',
        slug: 'tam-quy-ngu-gioi-oai-nghi-phat-tu',
        author: 'TT. Thích Minh Tuệ',
        translator: 'Thiền Viện Trúc Lâm An Lạc',
        summary:
            'Tài liệu căn bản dành cho quý Phật tử mới phát tâm Quy y Tam Bảo tìm hiểu ý nghĩa năm giới quý báu.',
        content:
            'Năm giới không phải là sự ràng buộc mà là năm hàng rào bảo vệ hạnh phúc và phẩm giá cho chính mình và gia đình.',
        pdf_file_size: '1.9 MB',
        pdf_page_count: 54,
        download_count: 4650,
        view_count: 7890,
        is_featured: false,
        cover_image:
            'https://images.unsplash.com/photo-1532012197267-da84d127e765?auto=format&fit=crop&w=600&q=80',
    },
];

export const MOCK_RETREATS: ClientRetreatItem[] = [
    {
        id: 1,
        retreat_category_id: 1,
        category_name: 'Khóa tu Một Ngày An Lạc',
        retreat_name: 'Khóa tu Một Ngày An Lạc — Kỳ Tháng 3/2026',
        slug: 'khoa-tu-mot-ngay-an-lac-thang-3-2026',
        description:
            'Thực tập thiền tọa, thiền hành, nghe pháp thoại và dùng cơm chánh niệm trong một ngày trọn vẹn.',
        content:
            'Thời khóa bắt đầu từ 06:30 sáng đến 17:00 chiều. Ban Tổ chức chuẩn bị sẵn tọa cụ, áo tràng mượn (nếu chưa có) và hai bữa cơm chay thanh tịnh.',
        start_time_formatted: '15/03/2026 · 06:30',
        end_time_formatted: '15/03/2026 · 17:00',
        location: 'Thiền đường Bát Nhã',
        max_participants: 200,
        current_participants: 156,
        fee_amount: 0,
        status: 'upcoming',
        status_label: 'Đang mở đăng ký',
        thumbnail:
            'https://images.unsplash.com/photo-1506126613408-eca07ce68773?auto=format&fit=crop&w=900&q=80',
    },
    {
        id: 2,
        retreat_category_id: 2,
        category_name: 'Khóa tu Thiền Tứ Niệm Xứ',
        retreat_name: 'Khóa Thiền Tập 3 Ngày — Trở Về Hơi Thở',
        slug: 'khoa-thien-tap-3-ngay-tro-ve-hoi-tho',
        description:
            'Khóa tu nội trú 3 ngày dành cho thiền sinh muốn thực hành chuyên sâu tĩnh lặng và quán chiếu thân tâm.',
        content:
            'Thiền sinh thực hành tịnh khẩu trong suốt 3 ngày tu học dưới sự hướng dẫn trực tiếp của Thượng tọa Viện chủ.',
        start_time_formatted: '27/03/2026 · 07:00',
        end_time_formatted: '29/03/2026 · 16:30',
        location: 'Khu Nội viện Thiền tập',
        max_participants: 80,
        current_participants: 74,
        fee_amount: 300000,
        status: 'upcoming',
        status_label: 'Sắp đủ chỗ',
        thumbnail:
            'https://images.unsplash.com/photo-1518241353330-0f7941c2d9b5?auto=format&fit=crop&w=900&q=80',
    },
];

export const MOCK_EVENTS: ClientTempleEventItem[] = [
    {
        id: 1,
        event_category_id: 1,
        category_name: 'Đại lễ Truyền thống',
        title: 'Đại lễ Kỷ niệm Đức Quán Thế Âm Bồ-tát Đản Sinh (19/02 ÂL)',
        slug: 'dai-le-quan-the-am-bo-tat-dan-sinh',
        event_type: 'Đại lễ',
        description:
            'Nghi thức Lễ Ngũ Bách Danh, thắp nến hoa đăng cầu nguyện hòa bình và phát cơm chay miễn phí.',
        start_date_formatted: '06/04/2026 · 18:00',
        end_date_formatted: '06/04/2026 · 21:30',
        location: 'Sân Lễ Đài Chánh Điện',
        contact_person: 'ĐĐ. Thích Chánh Niệm',
        contact_phone: '0234 388 9108',
        current_participants: 420,
        max_participants: 800,
        requires_registration: true,
        is_featured: true,
        status: 'upcoming',
        status_label: 'Sắp diễn ra',
        thumbnail:
            'https://images.unsplash.com/photo-1528164344705-47542687000d?auto=format&fit=crop&w=900&q=80',
    },
    {
        id: 2,
        event_category_id: 2,
        category_name: 'Sinh hoạt Đạo tràng',
        title: 'Đêm Thiền Trà & Chia Sẻ Phật Pháp Cho Người Trẻ',
        slug: 'dem-thien-tra-va-chia-se-phat-phap',
        event_type: 'Thiền trà',
        description:
            'Không gian đối thoại nhẹ nhàng bên chén trà sen, tháo gỡ những trăn trở về cuộc sống và định hướng tương lai.',
        start_date_formatted: '21/03/2026 · 19:30',
        end_date_formatted: '21/03/2026 · 21:15',
        location: 'Trà thất Vô Ưu',
        contact_person: 'SC. Thích Nữ Tuệ An',
        contact_phone: '0905 108 108',
        current_participants: 45,
        max_participants: 60,
        requires_registration: true,
        is_featured: false,
        status: 'upcoming',
        status_label: 'Đang mở đăng ký',
        thumbnail:
            'https://images.unsplash.com/photo-1544787219-7f47ccb76574?auto=format&fit=crop&w=900&q=80',
    },
];

export const MOCK_MONASTICS: ClientMonasticItem[] = [
    {
        id: 1,
        dharma_name: 'Thích Minh Tuệ',
        full_name: 'Nguyễn Văn Minh',
        han_nom_name: '釋明慧',
        lineage_sect: 'Thiền phái Trúc Lâm Yên Tử',
        teacher_name: 'HT. Thích Minh Tâm',
        gender: 'male',
        gender_label: 'Tăng',
        role_at_temple: 'Viện chủ Trụ trì',
        rank_title: 'Thượng tọa',
        is_current: true,
        is_deceased: false,
        ordination_date: '1992',
        precept_date: '1996',
        education_level: 'Tiến sĩ Phật học',
        biography:
            'Thượng tọa chăm lo toàn diện công tác hoằng pháp, điều hành các khóa thiền và hướng dẫn Phật tử tu tập.',
        avatar:
            'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&w=400&q=80',
    },
    {
        id: 2,
        dharma_name: 'Thích Chánh Niệm',
        full_name: 'Lê Hoàng Nam',
        han_nom_name: '釋正念',
        lineage_sect: 'Thiền phái Trúc Lâm Yên Tử',
        teacher_name: 'TT. Thích Minh Tuệ',
        gender: 'male',
        gender_label: 'Tăng',
        role_at_temple: 'Tri sự · Trưởng Ban Hoằng pháp',
        rank_title: 'Đại đức',
        is_current: true,
        is_deceased: false,
        ordination_date: '2008',
        precept_date: '2011',
        education_level: 'Thạc sĩ Phật học',
        biography:
            'Phụ trách điều phối các khóa tu, lễ hội truyền thống và hướng dẫn thanh thiếu niên Phật tử.',
        avatar:
            'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=400&q=80',
    },
    {
        id: 3,
        dharma_name: 'Thích Nữ Tuệ An',
        full_name: 'Trần Thị Thu',
        han_nom_name: '釋女慧安',
        lineage_sect: 'Thiền phái Trúc Lâm Yên Tử',
        teacher_name: 'NT. Thích Nữ Như Hoa',
        gender: 'female',
        gender_label: 'Ni',
        role_at_temple: 'Phụ trách Ban Từ thiện & Trai đường',
        rank_title: 'Sư cô',
        is_current: true,
        is_deceased: false,
        ordination_date: '2012',
        precept_date: '2015',
        education_level: 'Cử nhân Phật học',
        biography:
            'Tận tụy với công tác thiện nguyện vùng sâu vùng xa và chăm lo đời sống ẩm thực chay thanh tịnh cho các khóa tu.',
        avatar:
            'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=400&q=80',
    },
    {
        id: 4,
        dharma_name: 'Thích Minh Tâm',
        full_name: 'Phạm Văn Tâm',
        han_nom_name: '釋明心',
        lineage_sect: 'Thiền phái Trúc Lâm Yên Tử',
        teacher_name: 'HT. Thích Thanh Từ',
        gender: 'male',
        gender_label: 'Tăng',
        role_at_temple: 'Hòa thượng Khai sơn',
        rank_title: 'Hòa thượng',
        is_current: false,
        is_deceased: true,
        ordination_date: '1965',
        precept_date: '1969',
        education_level: 'Cao đẳng Phật học',
        biography:
            'Ngài là bậc Tôn túc khai sơn kiến lập Thiền viện năm 1998, trọn đời phụng sự Đạo pháp và Dân tộc.',
        avatar:
            'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=400&q=80',
    },
];

export const MOCK_GALLERY: ClientGalleryItem[] = [
    {
        id: 1,
        category_id: 1,
        category_name: 'Kiến trúc Tự viện',
        title: 'Toàn cảnh Chánh điện trong sương sớm',
        description: 'Mái ngói cổ kính hòa quyện cùng hàng thông xanh mát.',
        media_type: 'image',
        image_url:
            'https://images.unsplash.com/photo-1545569341-9eb8b30979d9?auto=format&fit=crop&w=1000&q=80',
        taken_at: '10/02/2026',
        photographer: 'Phật tử Minh Nhật',
    },
    {
        id: 2,
        category_id: 2,
        category_name: 'Đại lễ & Nghi lễ',
        title: 'Đêm Hoa đăng Cầu nguyện Quốc thái Dân an',
        description: 'Ánh nến lung linh lan tỏa năng lượng bình an.',
        media_type: 'image',
        image_url:
            'https://images.unsplash.com/photo-1528164344705-47542687000d?auto=format&fit=crop&w=1000&q=80',
        taken_at: '15/01/2026',
        photographer: 'Ban Truyền thông',
    },
    {
        id: 3,
        category_id: 3,
        category_name: 'Khóa tu & Thiền tập',
        title: 'Thiền hành dưới rặng trúc thanh tịnh',
        description: 'Đại chúng bước đi chậm rãi trong chánh niệm.',
        media_type: 'image',
        image_url:
            'https://images.unsplash.com/photo-1508672019048-805c876b67e2?auto=format&fit=crop&w=1000&q=80',
        taken_at: '20/01/2026',
        photographer: 'Phật tử Diệu Hoa',
    },
    {
        id: 4,
        category_id: 4,
        category_name: 'Hoạt động Từ thiện',
        title: 'Trao quà Xuân Nghĩa tình tại A Lưới',
        description: 'Nụ cười ấm áp của bà con vùng cao ngày cận Tết.',
        media_type: 'image',
        image_url:
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=1000&q=80',
        taken_at: '02/02/2026',
        photographer: 'Ban Từ thiện',
    },
];

export const MOCK_DONATION_FUNDS: ClientDonationFundItem[] = [
    {
        id: 1,
        fund_name: 'Quỹ Trùng tu Chánh điện & Cảnh quan',
        description: 'Bảo dưỡng mái ngói cổ, sơn thếp tượng Phật và chăm sóc vườn thiền.',
        target_amount: 500000000,
        current_amount: 365000000,
        donors_count: 248,
        is_active: true,
    },
    {
        id: 2,
        fund_name: 'Quỹ Từ thiện & Học bổng Ươm Mầm',
        description: 'Hỗ trợ học sinh nghèo hiếu học và cứu trợ đồng bào thiên tai.',
        target_amount: 300000000,
        current_amount: 242500000,
        donors_count: 312,
        is_active: true,
    },
    {
        id: 3,
        fund_name: 'Quỹ Ấn tống Kinh sách & Trai tăng',
        description: 'In ấn miễn phí kinh sách phổ thông và hộ trì Trai đường các khóa tu.',
        target_amount: 150000000,
        current_amount: 118000000,
        donors_count: 175,
        is_active: true,
    },
];

export const MOCK_CHARITY_ACTIVITIES: ClientCharityActivityItem[] = [
    {
        id: 1,
        title: 'Xây dựng Cầu Dân sinh & Tặng quà Vùng cao A Lưới',
        location: 'Huyện A Lưới, Thừa Thiên Huế',
        event_date: '02/02/2026',
        beneficiaries: '400 hộ gia đình & 120 học sinh',
        budget_amount: 180000000,
        raised_amount: 180000000,
        status: 'completed',
        status_label: 'Đã hoàn thành',
        summary: 'Hoàn tất bàn giao 400 phần quà nhu yếu phẩm và 120 suất học bổng.',
        thumbnail:
            'https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?auto=format&fit=crop&w=900&q=80',
    },
    {
        id: 2,
        title: 'Bếp Cháo Từ Bi Bệnh viện Trung ương Huế (Quý I/2026)',
        location: 'TP. Huế',
        event_date: 'Hằng tuần · Thứ Tư & Chủ Nhật',
        beneficiaries: '500 bệnh nhân khó khăn/tuần',
        budget_amount: 120000000,
        raised_amount: 84000000,
        status: 'ongoing',
        status_label: 'Đang thực hiện',
        summary: 'Nấu và phát miễn phí 500 suất cháo dinh dưỡng mỗi sáng Thứ Tư và Chủ Nhật.',
        thumbnail:
            'https://images.unsplash.com/photo-1593113598332-cd288d649433?auto=format&fit=crop&w=900&q=80',
    },
];

export const MOCK_DONATIONS: ClientDonationRecord[] = [
    {
        id: 101,
        receipt_code: 'CD-2026-0891',
        donor_name: 'Gia đình Phật tử Diệu Tâm',
        dharma_name: 'Diệu Tâm',
        fund_name: 'Quỹ Từ thiện & Học bổng Ươm Mầm',
        amount: 2000000,
        payment_method: 'bank_transfer',
        payment_method_label: 'Chuyển khoản ngân hàng',
        status: 'confirmed',
        status_label: 'Đã xác nhận',
        confirmed_at: '20/02/2026 09:15',
        note: 'Cúng dường Bếp Cháo Từ Bi',
    },
    {
        id: 102,
        receipt_code: 'CD-2026-0890',
        donor_name: 'Trần Văn Minh (Thiện Đức)',
        dharma_name: 'Thiện Đức',
        fund_name: 'Quỹ Trùng tu Chánh điện & Cảnh quan',
        amount: 5000000,
        payment_method: 'vnpay',
        payment_method_label: 'VNPay QR',
        status: 'confirmed',
        status_label: 'Đã xác nhận',
        confirmed_at: '19/02/2026 16:40',
        note: 'Hồi hướng cầu an gia đạo',
    },
    {
        id: 103,
        receipt_code: 'CD-2026-0889',
        donor_name: 'Phật tử ẩn danh',
        fund_name: 'Quỹ Ấn tống Kinh sách & Trai tăng',
        amount: 1000000,
        payment_method: 'momo',
        payment_method_label: 'Ví MoMo',
        status: 'confirmed',
        status_label: 'Đã xác nhận',
        confirmed_at: '18/02/2026 11:05',
        note: 'Ấn tống Kinh Phổ Môn',
    },
    {
        id: 104,
        receipt_code: 'CD-2026-0888',
        donor_name: 'Nguyễn Hoàng Yến',
        dharma_name: 'Liên Hoa',
        fund_name: 'Quỹ Từ thiện & Học bổng Ươm Mầm',
        amount: 500000,
        payment_method: 'zalopay',
        payment_method_label: 'ZaloPay',
        status: 'pending',
        status_label: 'Chờ đối soát',
        confirmed_at: '18/02/2026 08:22',
    },
];

export const MOCK_FAQS: ClientFaqItem[] = [
    {
        id: 1,
        category: 'Quy y Tam Bảo',
        question: 'Người mới phát tâm muốn Quy y Tam Bảo cần chuẩn bị những gì?',
        answer:
            'Quý thiện nam tín nữ chỉ cần đăng ký thông tin trực tuyến tại mục "Đăng ký Quy y Tam Bảo", chuẩn bị tâm thành kính và mặc trang phục trang nhã (hoặc áo tràng lam) vào ngày làm lễ. Tự viện sẽ cấp Thẻ Chứng nhận Quy y và tài liệu hướng dẫn Ngũ giới.',
        is_featured: true,
    },
    {
        id: 2,
        category: 'Khóa tu & Nghi lễ',
        question: 'Tham dự Khóa tu Một Ngày An Lạc có mất phí không?',
        answer:
            'Các khóa tu Một Ngày An Lạc hoàn toàn miễn phí. Quý Phật tử có thể tùy tâm công đức hộ trì trai đường hoặc không cần đóng góp bất kỳ chi phí nào.',
        is_featured: true,
    },
    {
        id: 3,
        category: 'Phụng sự & Tình nguyện',
        question: 'Tôi không rành nghi lễ nhưng muốn phát tâm làm Tình nguyện viên có được không?',
        answer:
            'Hoan hỷ chào đón quý đạo hữu! Tự viện có nhiều ban phụng sự như Ban Trai soạn, Ban Hậu cần, Ban Truyền thông, Ban Tiếp đón. Ban Quản trị sẽ hướng dẫn cụ thể theo năng lực và thời gian của bạn.',
        is_featured: false,
    },
    {
        id: 4,
        category: 'Cúng dường & Công đức',
        question: 'Làm sao để kiểm tra khoản cúng dường chuyển khoản đã được ghi nhận?',
        answer:
            'Mọi khoản cúng dường sau khi đối soát đều được cập nhật mã biên nhận điện tử trong mục "Cúng dường & Từ thiện" và trong "Lịch sử cúng dường" tại Tài khoản Phật tử của quý vị.',
        is_featured: true,
    },
];

export const MOCK_OPEN_REFUGE_PERIOD: ClientRefugePeriodItem = {
    id: 1,
    title: 'Lễ Quy y Tam Bảo Khóa Mùa Xuân 2026',
    slug: 'le-quy-y-tam-bao-khoa-mua-xuan-2026',
    description:
        'Đợt truyền Tam Quy Ngũ Giới đầu năm dành cho quý thiện nam tín nữ phát tâm nương tựa Tam Bảo.',
    ceremony_date: '2026-03-03',
    ceremony_date_formatted: '03/03/2026 (Rằm tháng Giêng)',
    registration_start_at: '2026-02-01',
    registration_end_at: '2026-03-01',
    location: 'Chánh điện Thiền Viện Trúc Lâm An Lạc',
    refuge_master: 'TT. Thích Minh Tuệ',
    max_participants: 150,
    registered_count: 98,
    remaining_slots: 52,
    is_open: true,
    is_active: true,
};

export const MOCK_OPEN_VOLUNTEER_TEAMS: ClientVolunteerTeamItem[] = [
    {
        id: 1,
        team_name: 'Ban Hộ tự & Tiếp đón Đạo tràng',
        slug: 'ban-ho-tu-tiep-don',
        description:
            'Hướng dẫn Phật tử lễ Phật, sắp xếp chỗ ngồi tại Chánh điện và hỗ trợ người cao tuổi.',
        leader_id: '1',
        leader_name: 'Phật tử Thiện Đức',
        members_count: 32,
        is_active: true,
        is_registration_open: true,
        is_currently_open: true,
        max_members: 50,
        remaining_slots: 18,
        created_by: null,
        updated_by: null,
        created_at: null,
        updated_at: null,
        urls: { show: '#', delete: '#' },
    },
    {
        id: 2,
        team_name: 'Ban Trai soạn & Hành đường',
        slug: 'ban-trai-soan-hanh-duong',
        description:
            'Chuẩn bị ẩm thực chay thanh tịnh và phục vụ cơm chánh niệm cho chư Tăng và thiền sinh.',
        leader_id: '2',
        leader_name: 'Phật tử Diệu Hoa',
        members_count: 24,
        is_active: true,
        is_registration_open: true,
        is_currently_open: true,
        max_members: 35,
        remaining_slots: 11,
        created_by: null,
        updated_by: null,
        created_at: null,
        updated_at: null,
        urls: { show: '#', delete: '#' },
    },
    {
        id: 3,
        team_name: 'Ban Truyền thông & Ghi hình Pháp thoại',
        slug: 'ban-truyen-thong',
        description:
            'Chụp ảnh, quay dựng video pháp thoại, biên tập tin bài Phật sự đăng tải lên Cổng thông tin.',
        leader_id: '3',
        leader_name: 'Phật tử Minh Nhật',
        members_count: 14,
        is_active: true,
        is_registration_open: true,
        is_currently_open: true,
        max_members: 20,
        remaining_slots: 6,
        created_by: null,
        updated_by: null,
        created_at: null,
        updated_at: null,
        urls: { show: '#', delete: '#' },
    },
];

export const MOCK_BUDDHIST_PROFILE: ClientBuddhistProfile = {
    id: 108,
    full_name: 'Nguyễn Thị Thanh Hương',
    dharma_name: 'Diệu Tâm',
    email: 'dieutam.phattu@example.vn',
    phone: '0905 123 456',
    date_of_birth: '1992-05-18',
    gender: 'female',
    address: '24 Lê Lợi, Phường Vĩnh Ninh',
    city: 'Thành phố Huế',
    ward: 'Phường Vĩnh Ninh',
    has_taken_refuge: true,
    refuge_date: '15/08/2023',
    refuge_master: 'TT. Thích Minh Tuệ',
    refuge_certificate_number: 'QY-TLAL-2023-0412',
    occupation: 'Giáo viên',
    education_level: 'Đại học',
    volunteer_skills: ['Tiếp đón Phật tử', 'Biên tập nội dung', 'Trai soạn'],
    member_status: true,
};

export const MOCK_MY_RETREATS: ClientMyRetreatRecord[] = [
    {
        id: 1,
        code: 'KT-2026-031',
        retreat_name: 'Khóa tu Một Ngày An Lạc — Kỳ Tháng 3/2026',
        date: '15/03/2026 · 06:30',
        location: 'Thiền đường Bát Nhã',
        fee_label: 'Miễn phí',
        status: 'confirmed',
        status_label: 'Đã duyệt tham dự',
    },
    {
        id: 2,
        code: 'KT-2026-014',
        retreat_name: 'Khóa tu Tĩnh Tâm Đầu Xuân',
        date: '18/02/2026 · 07:00',
        location: 'Chánh điện',
        fee_label: 'Miễn phí',
        status: 'completed',
        status_label: 'Đã hoàn thành',
    },
];

export const MOCK_VOLUNTEER_ASSIGNMENTS: ClientVolunteerAssignmentRecord[] = [
    {
        id: 1,
        team_name: 'Ban Hộ tự & Tiếp đón Đạo tràng',
        role_title: 'Hướng dẫn check-in Thiền sinh',
        event_name: 'Khóa tu Một Ngày An Lạc — Kỳ Tháng 3/2026',
        shift_time: '15/03/2026 · 05:45 – 08:00',
        location: 'Cổng Tam Quan',
        status: 'assigned',
        status_label: 'Đã phân công',
    },
    {
        id: 2,
        team_name: 'Ban Trai soạn & Hành đường',
        role_title: 'Phục vụ Trai đường',
        event_name: 'Đại lễ Cầu an Đầu Xuân',
        shift_time: '15/02/2026 · 10:00 – 12:30',
        location: 'Trai đường Thanh Tịnh',
        status: 'completed',
        status_label: 'Đã hoàn thành',
    },
];

export const MOCK_USER_SESSIONS: ClientUserSessionRecord[] = [
    {
        id: 1,
        device: 'MacBook Pro · macOS',
        browser: 'Chrome 134',
        ip_address: '113.161.84.22',
        last_active: 'Đang hoạt động',
        is_current: true,
    },
    {
        id: 2,
        device: 'iPhone 15 · iOS 19',
        browser: 'Safari Mobile',
        ip_address: '113.161.84.22',
        last_active: '2 giờ trước',
        is_current: false,
    },
];

export const MOCK_GENDER_OPTIONS: ClientSelectOption[] = [
    { value: 'male', label: 'Nam' },
    { value: 'female', label: 'Nữ' },
];

export const MOCK_BUDDHISM_POSTS: ClientBuddhismPostItem[] = [
    {
        id: 1,
        category_name: 'Giáo lý Căn bản',
        title: 'Hiểu Đúng Về Tam Quy & Ngũ Giới Trong Đời Sống Hiện Đại',
        slug: 'hieu-dung-ve-tam-quy-ngu-gioi',
        excerpt:
            'Quy y Tam Bảo là quay về nương tựa ba ngôi báu Phật – Pháp – Tăng để thắp sáng tuệ giác tự thân.',
        reading_time: '6 phút đọc',
        author_name: 'TT. Thích Minh Tuệ',
    },
    {
        id: 2,
        category_name: 'Đạo Hiếu & Nhân Quả',
        title: 'Chữ Hiếu Trong Tinh Thần Kinh Vu Lan Bồn',
        slug: 'chu-hieu-trong-kinh-vu-lan',
        excerpt:
            'Báo hiếu cha mẹ không chỉ bằng vật chất mà còn bằng sự lắng nghe, cảm thông và hướng thiện.',
        reading_time: '5 phút đọc',
        author_name: 'ĐĐ. Thích Chánh Niệm',
    },
    {
        id: 3,
        category_name: 'Thiền Tập Hằng Ngày',
        title: 'Bốn Bước Thực Tập Chánh Niệm Khi Làm Việc & Giao Tiếp',
        slug: 'bon-buoc-thuc-tap-chanh-niem',
        excerpt:
            'Dừng lại, hít thở sâu, nhận diện cảm xúc và mỉm cười an trú ngay giữa bộn bề công việc.',
        reading_time: '4 phút đọc',
        author_name: 'SC. Thích Nữ Tuệ An',
    },
];

export const MOCK_BUDDHIST_GROUPS: ClientBuddhistGroupItem[] = [
    {
        id: 1,
        name: 'Đạo tràng Pháp Hoa Thanh Tịnh',
        schedule: '19:00 Thứ Ba & Thứ Sáu hằng tuần',
        location: 'Chánh điện',
        leader_name: 'Phật tử Diệu Hoa',
        members_count: 85,
    },
    {
        id: 2,
        name: 'Gia đình Phật tử Sen Hồng (Thanh thiếu niên)',
        schedule: '08:00 Chủ Nhật hằng tuần',
        location: 'Vườn Thiền Trúc Lâm',
        leader_name: 'Huynh trưởng Thiện Đức',
        members_count: 64,
    },
];

export const MOCK_DAILY_SCHEDULE = [
    { time: '04:30 – 05:45', activity: 'Công phu Khuya & Tọa thiền' },
    { time: '07:30 – 11:00', activity: 'Tiếp đón Phật tử lễ Phật & Tư vấn Quy y' },
    { time: '14:00 – 16:30', activity: 'Sinh hoạt Đạo tràng & Đọc kinh tại Thư viện' },
    { time: '18:30 – 20:00', activity: 'Công phu Tối & Thiền hành' },
];

