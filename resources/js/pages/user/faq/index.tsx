import { Head } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useMemo, useState, type SyntheticEvent } from 'react';

import ClientFilterBar from '@/features/user/components/ClientFilterBar';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientAccordion from '@/features/user/components/ui/ClientAccordion';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientBadge,
    ClientButton,
} from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_FAQS } from '@/features/user/data/mockPortalData';
import {
    AppGroup,
    AppModal,
    AppStack,
    EmptyState,
    TextareaField,
    TextField,
} from '@/shared/ui';

export function FaqView() {
    const [search, setSearch] = useState('');
    const [category, setCategory] = useState<string | null>(null);
    const [askOpen, setAskOpen] = useState(false);
    const [questionTitle, setQuestionTitle] = useState('');
    const [questionEmail, setQuestionEmail] = useState('');

    const categoryOptions = useMemo(() => {
        const unique = Array.from(new Set(MOCK_FAQS.map((f) => f.category)));
        return unique.map((c) => ({ value: c, label: c }));
    }, []);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        return MOCK_FAQS.filter((item) => {
            const matchQ =
                !q ||
                item.question.toLowerCase().includes(q) ||
                item.answer.toLowerCase().includes(q);
            const matchCat = !category || item.category === category;
            return matchQ && matchCat;
        });
    }, [search, category]);

    const handleAskSubmit = (event: SyntheticEvent) => {
        event.preventDefault();
        if (!questionTitle.trim()) return;
        notifications.show({
            title: 'Đã tiếp nhận Câu hỏi',
            message: 'Quý Thầy Ban Hoằng pháp sẽ phản hồi qua email trong thời gian sớm nhất.',
            color: 'teal',
        });
        setAskOpen(false);
        setQuestionTitle('');
        setQuestionEmail('');
    };

    return (
        <>
            <Head title="Hỏi đáp Phật pháp" />

            <ClientContainer size="lg">
                <AppStack gap="lg">
                    <ClientSectionHeader
                        eyebrow="Giải đáp Nghi vấn Tu học"
                        title="Câu hỏi Thường gặp & Hỏi đáp Phật pháp"
                        description="Tổng hợp các giải đáp về Quy y Tam Bảo, khóa tu, nghi lễ và sinh hoạt tại tự viện."
                        rightSlot={
                            <ClientButton variant="primary" onClick={() => setAskOpen(true)}>
                                Gửi Câu hỏi cho Quý Thầy
                            </ClientButton>
                        }
                    />

                    <ClientFilterBar
                        search={search}
                        onSearchChange={setSearch}
                        searchPlaceholder="Tìm kiếm câu hỏi..."
                        category={category}
                        onCategoryChange={setCategory}
                        categoryOptions={categoryOptions}
                        hasActiveFilters={Boolean(search || category)}
                        onReset={() => {
                            setSearch('');
                            setCategory(null);
                        }}
                    />

                    {filtered.length === 0 ? (
                        <EmptyState
                            title="Không tìm thấy câu hỏi phù hợp"
                            description="Quý Phật tử có thể gửi câu hỏi trực tiếp để được quý Thầy giải đáp."
                        />
                    ) : (
                        <ClientAccordion
                            items={filtered.map((faq) => ({
                                value: String(faq.id),
                                title: faq.question,
                                subtitle: `Chuyên mục: ${faq.category}`,
                                badge: faq.is_featured ? (
                                    <ClientBadge tone="amber" variant="light">
                                        Phổ biến
                                    </ClientBadge>
                                ) : undefined,
                                content: faq.answer,
                            }))}
                        />
                    )}
                </AppStack>
            </ClientContainer>

            <AppModal
                opened={askOpen}
                onClose={() => setAskOpen(false)}
                title="Gửi Câu hỏi Thắc mắc Tu học"
                size="md"
            >
                <form onSubmit={handleAskSubmit}>
                    <AppStack gap="md">
                        <TextField
                            label="Email nhận phản hồi"
                            placeholder="phattu@example.vn"
                            type="email"
                            required
                            value={questionEmail}
                            onChange={(e) => setQuestionEmail(e.currentTarget.value)}
                        />
                        <TextareaField
                            label="Nội dung câu hỏi"
                            placeholder="Bạch quý Thầy, con xin hỏi về..."
                            required
                            minRows={4}
                            value={questionTitle}
                            onChange={(e) => setQuestionTitle(e.currentTarget.value)}
                        />
                        <AppGroup justify="flex-end">
                            <ClientButton variant="outline" onClick={() => setAskOpen(false)}>
                                Đóng
                            </ClientButton>
                            <ClientButton type="submit" variant="primary">
                                Gửi câu hỏi
                            </ClientButton>
                        </AppGroup>
                    </AppStack>
                </form>
            </AppModal>
        </>
    );
}

import ClientPortalShell from '@/shared/layouts/user/ClientPortalShell';

export default function FaqPage() {
    return (
        <ClientPortalShell initialRoute="faq">
            <FaqView />
        </ClientPortalShell>
    );
}
