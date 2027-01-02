import {
    CommentContentSection,
    CommentModerationSection,
} from '@/features/admin/comments/components/CommentForm/components';
import { useCommentForm } from '@/features/admin/comments/components/CommentForm/hooks';
import type { CommentFormProps } from '@/features/admin/comments/components/CommentForm/types';
import { useTranslation } from '@/shared/i18n';
import { AppStack } from '@/shared/ui';
import AppActions from '@/shared/ui/actions/AppActions';

export default function CommentForm({
    item,
    userOptions,
    targetTypeOptions,
    actionUrl,
    cancelUrl,
    deleteConfirmationUrl,
    method = 'post',
}: CommentFormProps) {
    const { t } = useTranslation();
    const { data, setField, processing, errors, handleSubmit } = useCommentForm({
        item,
        actionUrl,
        method,
    });

    return (
        <form onSubmit={handleSubmit}>
            <AppStack>
                <CommentContentSection
                    data={data}
                    errors={errors}
                    userOptions={userOptions}
                    targetTypeOptions={targetTypeOptions}
                    onChange={setField}
                />

                <CommentModerationSection
                    item={item}
                    data={data}
                    errors={errors}
                    onChange={setField}
                />

                <AppActions
                    back={{ href: cancelUrl, label: t('actions.backToList') }}
                    save={{ loading: processing, label: t('actions.save') }}
                    delete={
                        item && deleteConfirmationUrl
                            ? {
                                  show: true,
                                  href: deleteConfirmationUrl,
                                  label: t('actions.delete'),
                              }
                            : false
                    }
                    scrollTopLabel={t('actions.scrollToTop')}
                />
            </AppStack>
        </form>
    );
}
