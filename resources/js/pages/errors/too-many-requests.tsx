import { Head } from '@inertiajs/react';
import { Container, Paper, Stack, Text, ThemeIcon, Title } from '@mantine/core';
import { IconArrowLeft, IconClockExclamation } from '@tabler/icons-react';
import { useState } from 'react';

import AppButton from '@/shared/ui/actions/AppButton';

interface TooManyRequestsPageProps {
    retryAfter: number;
}

export default function TooManyRequestsPage({ retryAfter }: TooManyRequestsPageProps) {
    const [loading, setLoading] = useState(false);

    return (
        <>
            <Head title="Quá nhiều yêu cầu" />

            <main className="flex min-h-screen items-center justify-center bg-slate-50 px-4 py-10">
                <Container size="sm" className="w-full">
                    <Paper withBorder radius="xl" p={{ base: 'lg', sm: 'xl' }} shadow="sm">
                        <Stack align="center" gap="md" ta="center">
                            <ThemeIcon size={56} radius="xl" color="orange" variant="light">
                                <IconClockExclamation size={30} />
                            </ThemeIcon>
                            <div>
                                <Title order={1} size="h2">Vui lòng thử lại sau</Title>
                                <Text c="dimmed" mt="sm">
                                    Bạn đã gửi quá nhiều yêu cầu. Hãy đợi khoảng {retryAfter} giây rồi thử lại.
                                </Text>
                            </div>
                            <AppButton
                                leftSection={<IconArrowLeft size={17} />}
                                loading={loading}
                                onClick={() => {
                                    setLoading(true);
                                    window.history.back();
                                }}
                            >
                                Quay lại
                            </AppButton>
                        </Stack>
                    </Paper>
                </Container>
            </main>
        </>
    );
}
