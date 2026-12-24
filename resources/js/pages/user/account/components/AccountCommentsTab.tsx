import { useClientNavigation } from '@/features/user/context/ClientNavigationContext';
import { MOCK_COMMENTS, MOCK_NEWS } from '@/features/user/data/mockPortalData';
import { DataTable, SectionCard, StatusBadge } from '@/shared/ui';
import type { DataTableColumn } from '@/shared/ui/data-display/DataTable';

interface MyCommentRow {
    id: number;
    article_title: string;
    article_slug: string;
    content: string;
    created_at: string;
    status: 'approved' | 'pending';
    status_label: string;
}

const MY_COMMENTS: MyCommentRow[] = [
    {
        id: 1,
        article_title: MOCK_NEWS[0]?.title ?? 'Đại lễ Cầu an Đầu Xuân',
        article_slug: MOCK_NEWS[0]?.slug ?? '',
        content: MOCK_COMMENTS[0]?.content ?? '',
        created_at: '15/02/2026 · 14:20',
        status: 'approved',
        status_label: 'Đã duyệt hiển thị',
    },
    {
        id: 2,
        article_title: MOCK_NEWS[1]?.title ?? 'Khóa tu Mùa Hè',
        article_slug: MOCK_NEWS[1]?.slug ?? '',
        content: MOCK_COMMENTS[1]?.content ?? '',
        created_at: '10/02/2026 · 09:15',
        status: 'approved',
        status_label: 'Đã duyệt hiển thị',
    },
];

export default function AccountCommentsTab() {
    const { navigate } = useClientNavigation();

    const columns: DataTableColumn<MyCommentRow>[] = [
        {
            accessor: 'article_title',
            title: 'Bài viết / Phật sự',
            render: (row) => (
                <button
                    type="button"
                    onClick={() =>
                        navigate('news-detail', { slug: row.article_slug })
                    }
                    className="text-left text-sm font-semibold text-amber-900 hover:underline"
                >
                    {row.article_title}
                </button>
            ),
        },
        { accessor: 'content', title: 'Nội dung ý kiến' },
        { accessor: 'created_at', title: 'Thời gian' },
        {
            accessor: 'status',
            title: 'Trạng thái',
            render: (row) => (
                <StatusBadge
                    status={row.status}
                    labels={{ [row.status]: row.status_label }}
                />
            ),
        },
    ];

    return (
        <SectionCard
            title="Các ý kiến & Cảm niệm của tôi"
            description="Theo dõi các bình luận, câu hỏi quý vị đã gửi trên cổng thông tin."
        >
            <DataTable
                columns={columns}
                records={MY_COMMENTS}
                idAccessor="id"
                emptyTitle="Quý Phật tử chưa gửi ý kiến nào"
            />
        </SectionCard>
    );
}
