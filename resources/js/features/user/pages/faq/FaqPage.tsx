import { Head, usePage } from '@inertiajs/react';
import { notifications } from '@mantine/notifications';
import { useMemo, useState } from 'react';

import ClientFilterBar from '@/features/user/components/ClientFilterBar';
import ClientSectionHeader from '@/features/user/components/ClientSectionHeader';
import ClientAccordion from '@/features/user/components/ui/ClientAccordion';
import ClientContainer from '@/features/user/components/ui/ClientContainer';
import {
    ClientBadge,
    ClientButton,
} from '@/features/user/components/ui/ClientPrimitives';
import { MOCK_FAQS } from '@/features/user/data/mockPortalData';
import ClientPortalShell from '@/features/user/layouts/ClientPortalShell';
import { faqQuestionSchema } from '@/features/user/schemas/registrationSchemas';
import { useValidatedInertiaForm } from '@/shared/forms/useValidatedInertiaForm';
import {
    AppGroup,
    AppModal,
    AppStack,
    EmptyState,
    SelectField,
    TextareaField,
    TextField,
} from '@/shared/ui';

export interface PublicFaqItem {
    id: number;
    slug?: string | null;
    category_key?: string;
    category: string;
    question: string;
    answer: string;
    is_featured?: boolean;
}

export interface FaqViewProps {
    faqs?: PublicFaqItem[];
    formCategoryOptions?: Array<{ value: string; label: string }>;
    submitUrl?: string;
}

export function FaqView({
    faqs,
    formCategoryOptions = [],
    submitUrl = '/hoi-dap',
}: FaqViewProps = {}) {
    const pageProps = usePage().props as {
        auth?: { user?: { name?: string; email?: string } | null };
    };
    const [search, setSearch] = useState('');
    const [category, setCategory] = useState<string | null>(null);
    const [askOpen, setAskOpen] = useState(false);

    const askForm = useValidatedInertiaForm({
        initialValues: {
            asker_name: pageProps.auth?.user?.name ?? '',
            asker_email: pageProps.auth?.user?.email ?? '',
            category: formCategoryOptions[0]?.value ?? 'general',
            question: '',
        },
        schema: faqQuestionSchema,
    });

    const sourceFaqs = useMemo(
        () => (faqs && faqs.length > 0 ? faqs : MOCK_FAQS),
        [faqs],
    );

    const categoryOptions = useMemo(() => {
        const unique = Array.from(new Set(sourceFaqs.map((f) => f.category)));
        return unique.map((c) => ({ value: c, label: c }));
    }, [sourceFaqs]);

    const filtered = useMemo(() => {
        const q = search.trim().toLowerCase();
        return sourceFaqs.filter((item) => {
            const matchQ =
                !q ||
                item.question.toLowerCase().includes(q) ||
                item.answer.toLowerCase().includes(q);
            const matchCat = !category || item.category === category;
            return matchQ && matchCat;
        });
    }, [sourceFaqs, search, category]);

    const handleAskSubmit = askForm.submitWithValidation({
        actionUrl: submitUrl,
        visitOptions: {
            preserveScroll: true,
            onSuccess: () => {
                notifications.show({
                    title: 'Đã tiếp nhận Câu hỏi',
                    message:
                        'Quý Thầy Ban Hoằng pháp sẽ giải đáp và gửi phản hồi qua email trong thời gian sớm nhất.',
                    color: 'teal',
                });
                setAskOpen(false);
                askForm.reset('question');
                askForm.clearClientErrors();
            },
        },
    });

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
                            <ClientButton
                                variant="primary"
                                onClick={() => setAskOpen(true)}
                            >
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
                <form onSubmit={handleAskSubmit} noValidate>
                    <AppStack gap="md">
                        <TextField
                            label="Họ tên / Pháp danh"
                            placeholder="VD: Phật tử Minh Tâm"
                            required
                            value={askForm.data.asker_name}
                            error={askForm.errors.asker_name}
                            aria-invalid={Boolean(askForm.errors.asker_name)}
                            onChange={(e) =>
                                askForm.setField(
                                    'asker_name',
                                    e.currentTarget.value,
                                )
                            }
                        />
                        <TextField
                            label="Email nhận phản hồi"
                            placeholder="phattu@example.vn"
                            type="email"
                            required
                            value={askForm.data.asker_email}
                            error={askForm.errors.asker_email}
                            aria-invalid={Boolean(askForm.errors.asker_email)}
                            onChange={(e) =>
                                askForm.setField(
                                    'asker_email',
                                    e.currentTarget.value,
                                )
                            }
                        />
                        {formCategoryOptions.length > 0 && (
                            <SelectField
                                label="Chủ đề câu hỏi"
                                placeholder="Chọn chủ đề"
                                data={formCategoryOptions}
                                value={askForm.data.category}
                                error={askForm.errors.category}
                                aria-invalid={Boolean(askForm.errors.category)}
                                onChange={(val) =>
                                    askForm.setField(
                                        'category',
                                        val ?? 'general',
                                    )
                                }
                            />
                        )}
                        <TextareaField
                            label="Nội dung câu hỏi"
                            placeholder="Bạch quý Thầy, con xin hỏi về..."
                            required
                            minRows={4}
                            value={askForm.data.question}
                            error={askForm.errors.question}
                            aria-invalid={Boolean(askForm.errors.question)}
                            onChange={(e) =>
                                askForm.setField(
                                    'question',
                                    e.currentTarget.value,
                                )
                            }
                        />
                        <AppGroup justify="flex-end">
                            <ClientButton
                                variant="outline"
                                onClick={() => setAskOpen(false)}
                                disabled={askForm.processing}
                            >
                                Đóng
                            </ClientButton>
                            <ClientButton
                                type="submit"
                                variant="primary"
                                loading={askForm.processing}
                            >
                                Gửi câu hỏi
                            </ClientButton>
                        </AppGroup>
                    </AppStack>
                </form>
            </AppModal>
        </>
    );
}

export interface FaqPageProps {
    faqs?: PublicFaqItem[];
    categoryOptions?: Array<{ value: string; label: string }>;
    submitUrl?: string;
}

export default function FaqPage({
    faqs,
    categoryOptions,
    submitUrl,
}: FaqPageProps) {
    return (
        <ClientPortalShell initialRoute="faq">
            <FaqView
                faqs={faqs}
                formCategoryOptions={categoryOptions}
                submitUrl={submitUrl}
            />
        </ClientPortalShell>
    );
}
