<?php

namespace App\Admin\Providers;

use App\Admin\Providers\ActivityLog\ActivityLogServiceProvider;
use App\Admin\Providers\Bookmark\BookmarkServiceProvider;
use App\Admin\Providers\Buddhist\BuddhistServiceProvider;
use App\Admin\Providers\CharityActivity\CharityActivityServiceProvider;
use App\Admin\Providers\Comment\CommentServiceProvider;
use App\Admin\Providers\ContentRevision\ContentRevisionServiceProvider;
use App\Admin\Providers\ContentSetting\ContentSettingServiceProvider;
use App\Admin\Providers\DharmaVoice\DharmaVoiceServiceProvider;
use App\Admin\Providers\Donation\DonationServiceProvider;
use App\Admin\Providers\DonationFund\DonationFundServiceProvider;
use App\Admin\Providers\EmailSubscriber\EmailSubscriberServiceProvider;
use App\Admin\Providers\EventRegistration\EventRegistrationServiceProvider;
use App\Admin\Providers\ExportTemplate\ExportTemplateServiceProvider;
use App\Admin\Providers\Faq\FaqServiceProvider;
use App\Admin\Providers\Like\LikeServiceProvider;
use App\Admin\Providers\MediaFolder\MediaFolderServiceProvider;
use App\Admin\Providers\MemorialTablet\MemorialTabletServiceProvider;
use App\Admin\Providers\Model\ModelServiceProvider;
use App\Admin\Providers\ModelHasMedia\ModelHasMediaServiceProvider;
use App\Admin\Providers\Monastic\MonasticServiceProvider;
use App\Admin\Providers\Page\PageServiceProvider;
use App\Admin\Providers\PasswordResetToken\PasswordResetTokenServiceProvider;
use App\Admin\Providers\Permission\PermissionServiceProvider;
use App\Admin\Providers\PermissionModel\PermissionModelServiceProvider;
use App\Admin\Providers\PermissionRole\PermissionRoleServiceProvider;
use App\Admin\Providers\PersonalAccessToken\PersonalAccessTokenServiceProvider;
use App\Admin\Providers\PrayerRequest\PrayerRequestServiceProvider;
use App\Admin\Providers\Retreat\RetreatServiceProvider;
use App\Admin\Providers\RetreatCategory\RetreatCategoryServiceProvider;
use App\Admin\Providers\Role\RoleServiceProvider;
use App\Admin\Providers\SecurityLog\SecurityLogServiceProvider;
use App\Admin\Providers\Setting\SettingServiceProvider;
use App\Admin\Providers\Taggable\TaggableServiceProvider;
use App\Admin\Providers\TempleAbbot\TempleAbbotServiceProvider;
use App\Admin\Providers\TempleAchievement\TempleAchievementServiceProvider;
use App\Admin\Providers\TempleEvent\TempleEventServiceProvider;
use App\Admin\Providers\TempleEventCategory\TempleEventCategoryServiceProvider;
use App\Admin\Providers\TempleGallery\TempleGalleryServiceProvider;
use App\Admin\Providers\TempleGalleryCategory\TempleGalleryCategoryServiceProvider;
use App\Admin\Providers\TempleHero\TempleHeroServiceProvider;
use App\Admin\Providers\TempleHistoryTimeline\TempleHistoryTimelineServiceProvider;
use App\Admin\Providers\TempleInfo\TempleInfoServiceProvider;
use App\Admin\Providers\TempleMedia\TempleMediaServiceProvider;
use App\Admin\Providers\TempleMenu\TempleMenuServiceProvider;
use App\Admin\Providers\TempleNews\TempleNewsServiceProvider;
use App\Admin\Providers\TempleNewsCategory\TempleNewsCategoryServiceProvider;
use App\Admin\Providers\TempleNotificationCampaign\TempleNotificationCampaignServiceProvider;
use App\Admin\Providers\TempleNotificationCategory\TempleNotificationCategoryServiceProvider;
use App\Admin\Providers\TempleNotificationLog\TempleNotificationLogServiceProvider;
use App\Admin\Providers\TempleNotificationTemplate\TempleNotificationTemplateServiceProvider;
use App\Admin\Providers\TempleRule\TempleRuleServiceProvider;
use App\Admin\Providers\TempleScripture\TempleScriptureServiceProvider;
use App\Admin\Providers\TempleScriptureCategory\TempleScriptureCategoryServiceProvider;
use App\Admin\Providers\TempleTag\TempleTagServiceProvider;
use App\Admin\Providers\User\UserServiceProvider;
use App\Admin\Providers\UserRole\UserRoleServiceProvider;
use App\Admin\Providers\UserSession\UserSessionServiceProvider;
use App\Admin\Providers\VolunteerAssignment\VolunteerAssignmentServiceProvider;
use App\Admin\Providers\VolunteerTeam\VolunteerTeamServiceProvider;
use App\Admin\Providers\VolunteerTeamMember\VolunteerTeamMemberServiceProvider;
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
