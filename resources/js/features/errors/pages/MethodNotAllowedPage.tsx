import { Code, Group, Text } from '@mantine/core';
import { IconBan } from '@tabler/icons-react';

import ErrorPageLayout, {
    type BaseErrorPageProps,
} from '@/features/errors/components/ErrorPageLayout';
import { useTranslation } from '@/shared/i18n';

export interface MethodNotAllowedPageProps extends BaseErrorPageProps {
    allowedMethods?: string[];
}

export default function MethodNotAllowedPage({
    allowedMethods = [],
    ...props
}: MethodNotAllowedPageProps) {
    const { t } = useTranslation();

    return (
        <ErrorPageLayout
            {...props}
            status={405}
            color="grape"
            icon={<IconBan size={32} />}
            headTitle={t('errors.405.headTitle')}
            title={t('errors.405.title')}
            description={t('errors.405.description')}
            meta={
                allowedMethods.length > 0 ? (
                    <Group gap="xs" justify="center">
                        <Text size="xs" c="dimmed">
                            {t('errors.labels.allowedMethods')}:
                        </Text>
                        <Code>{allowedMethods.join(', ')}</Code>
                    </Group>
                ) : undefined
            }
        />
    );
}
