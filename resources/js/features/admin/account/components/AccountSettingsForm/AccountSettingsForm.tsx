import type { SyntheticEvent } from 'react';
import { memo } from 'react';

import {
    AccountAvatarSection,
    AccountProfileSection,
} from '@/features/admin/account/components/AccountSettingsForm/components';
import type {
    AccountSettingsData,
    AccountSettingsFormData,
    AccountSettingsUrls,
} from '@/features/admin/account/types';
import type { ValidatedInertiaFormReturn } from '@/shared/forms/useValidatedInertiaForm';
import { useTranslation } from '@/shared/i18n';
import { AppGrid, AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

interface AccountSettingsFormProps {
    account: AccountSettingsData;
    urls: AccountSettingsUrls;
    form: ValidatedInertiaFormReturn<AccountSettingsFormData>;
    onSubmit: (event: SyntheticEvent) => void;
}

function AccountSettingsFormComponent({
    account,
    urls,
    form,
    onSubmit,
}: AccountSettingsFormProps) {
    const { t } = useTranslation();

    return (
        <form onSubmit={onSubmit}>
            <AppStack gap="lg">
                <AppGrid>
                    <AppGrid.Col span={{ base: 12, lg: 6 }}>
                        <AccountProfileSection account={account} form={form} />
                    </AppGrid.Col>

                    <AppGrid.Col span={{ base: 12, lg: 6 }}>
                        <AccountAvatarSection account={account} form={form} />
                    </AppGrid.Col>
                </AppGrid>

                <AppActions
                    back={{
                        href: urls.dashboard,
                        label: t('pageHeader.breadcrumbs.dashboard'),
                    }}
                    save={{
                        loading: form.processing,
                        label: t('accountSettings.saveProfile'),
                    }}
                    delete={false}
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}

const AccountSettingsForm = memo(AccountSettingsFormComponent);

export default AccountSettingsForm;
