<?php

namespace App\Modules\Admin\Infrastructure\Providers;

use App\Modules\Admin\Infrastructure\Providers\ActivityLog\ActivityLogServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Bookmark\BookmarkServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Buddhist\BuddhistServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\CharityActivity\CharityActivityServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Comment\CommentServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\ContentRevision\ContentRevisionServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\ContentSetting\ContentSettingServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\DharmaVoice\DharmaVoiceServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Donation\DonationServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\DonationFund\DonationFundServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\EmailSubscriber\EmailSubscriberServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\EventRegistration\EventRegistrationServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\ExportTemplate\ExportTemplateServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Faq\FaqServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Like\LikeServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\MediaFolder\MediaFolderServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\MemorialTablet\MemorialTabletServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Model\ModelServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\ModelHasMedia\ModelHasMediaServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Monastic\MonasticServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Pages\PageServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\PasswordResetToken\PasswordResetTokenServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Permission\PermissionServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\PermissionModel\PermissionModelServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\PermissionRole\PermissionRoleServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\PersonalAccessToken\PersonalAccessTokenServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\PrayerRequest\PrayerRequestServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Retreat\RetreatServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\RetreatCategory\RetreatCategoryServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Role\RoleServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\SecurityLog\SecurityLogServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Setting\SettingServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\Taggable\TaggableServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleAbbot\TempleAbbotServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleAchievement\TempleAchievementServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleEvent\TempleEventServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleEventCategory\TempleEventCategoryServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleGallery\TempleGalleryServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleGalleryCategory\TempleGalleryCategoryServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleHero\TempleHeroServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleHistoryTimeline\TempleHistoryTimelineServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleInfo\TempleInfoServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleMedia\TempleMediaServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleMenu\TempleMenuServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleNews\TempleNewsServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleNewsCategory\TempleNewsCategoryServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleNotificationCampaign\TempleNotificationCampaignServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleNotificationCategory\TempleNotificationCategoryServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleNotificationLog\TempleNotificationLogServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleNotificationTemplate\TempleNotificationTemplateServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleRule\TempleRuleServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleScripture\TempleScriptureServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleScriptureCategory\TempleScriptureCategoryServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\TempleTag\TempleTagServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\User\UserServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\UserRole\UserRoleServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\UserSession\UserSessionServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\VolunteerAssignment\VolunteerAssignmentServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\VolunteerTeam\VolunteerTeamServiceProvider;
use App\Modules\Admin\Infrastructure\Providers\VolunteerTeamMember\VolunteerTeamMemberServiceProvider;
use Illuminate\Support\ServiceProvider;

class AdminServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Core Services
        $this->app->register(ActivityLogServiceProvider::class);
        $this->app->register(RoleServiceProvider::class);
        $this->app->register(PermissionServiceProvider::class);
        $this->app->register(PermissionRoleServiceProvider::class);
        $this->app->register(UserServiceProvider::class);
        $this->app->register(UserRoleServiceProvider::class);
        $this->app->register(AuthServiceProvider::class);
        $this->app->register(TempleAbbotServiceProvider::class);
        $this->app->register(TempleInfoServiceProvider::class);
        $this->app->register(TempleRuleServiceProvider::class);
        $this->app->register(TempleEventCategoryServiceProvider::class);
        $this->app->register(TempleEventServiceProvider::class);
        $this->app->register(TempleGalleryCategoryServiceProvider::class);
        $this->app->register(TempleGalleryServiceProvider::class);
        $this->app->register(BuddhistServiceProvider::class);
        $this->app->register(MonasticServiceProvider::class);

        // Generated Services
        $this->app->register(BookmarkServiceProvider::class);
        $this->app->register(CommentServiceProvider::class);
        $this->app->register(ContentRevisionServiceProvider::class);
        $this->app->register(ContentSettingServiceProvider::class);
        $this->app->register(DonationServiceProvider::class);
        $this->app->register(DonationFundServiceProvider::class);
        $this->app->register(EmailSubscriberServiceProvider::class);
        $this->app->register(EventRegistrationServiceProvider::class);
        $this->app->register(FaqServiceProvider::class);
        $this->app->register(LikeServiceProvider::class);
        $this->app->register(MediaFolderServiceProvider::class);
        $this->app->register(MemorialTabletServiceProvider::class);
        $this->app->register(ModelServiceProvider::class);
        $this->app->register(ModelHasMediaServiceProvider::class);
        $this->app->register(PageServiceProvider::class);
        $this->app->register(PasswordResetTokenServiceProvider::class);
        $this->app->register(PermissionModelServiceProvider::class);
        $this->app->register(PersonalAccessTokenServiceProvider::class);
        $this->app->register(PrayerRequestServiceProvider::class);
        $this->app->register(RetreatServiceProvider::class);
        $this->app->register(RetreatCategoryServiceProvider::class);
        $this->app->register(SecurityLogServiceProvider::class);
        $this->app->register(SettingServiceProvider::class);
        $this->app->register(TaggableServiceProvider::class);
        $this->app->register(TempleAchievementServiceProvider::class);
        $this->app->register(TempleHeroServiceProvider::class);
        $this->app->register(TempleHistoryTimelineServiceProvider::class);
        $this->app->register(TempleMediaServiceProvider::class);
        $this->app->register(TempleMenuServiceProvider::class);
        $this->app->register(TempleNewsServiceProvider::class);
        $this->app->register(TempleNewsCategoryServiceProvider::class);
        $this->app->register(TempleNotificationCampaignServiceProvider::class);
        $this->app->register(TempleNotificationCategoryServiceProvider::class);
        $this->app->register(TempleNotificationLogServiceProvider::class);
        $this->app->register(TempleNotificationTemplateServiceProvider::class);
        $this->app->register(TempleScriptureServiceProvider::class);
        $this->app->register(TempleScriptureCategoryServiceProvider::class);
        $this->app->register(TempleTagServiceProvider::class);
        $this->app->register(CharityActivityServiceProvider::class);
        $this->app->register(ExportTemplateServiceProvider::class);
        $this->app->register(DharmaVoiceServiceProvider::class);
        $this->app->register(UserSessionServiceProvider::class);
        $this->app->register(VolunteerAssignmentServiceProvider::class);
        $this->app->register(VolunteerTeamServiceProvider::class);
        $this->app->register(VolunteerTeamMemberServiceProvider::class);
    }

    public function boot(): void
    {
        //
    }
}
