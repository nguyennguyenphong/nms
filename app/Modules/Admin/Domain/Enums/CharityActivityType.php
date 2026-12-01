<?php

namespace App\Modules\Admin\Domain\Enums;

enum CharityActivityType: string
{
    case DIFFICULT_CIRCUMSTANCES = 'difficult_circumstances';
    case DISASTER_RELIEF = 'disaster_relief';
    case SOCIAL_WELFARE = 'social_welfare';
    case EDUCATION = 'education';
    case HEALTHCARE = 'healthcare';
    case ELDERLY_SUPPORT = 'elderly_support';
    case CHILDREN_SUPPORT = 'children_support';
    case DISABILITY_SUPPORT = 'disability_support';
    case HOMELESS_SUPPORT = 'homeless_support';
    case SPECIAL_CIRCUMSTANCES = 'special_circumstances';
    case CHARITY_GIFTS = 'charity_gifts';
    case SCHOLARSHIPS = 'scholarships';
    case CHARITY_MEALS = 'charity_meals';
    case BLOOD_DONATION = 'blood_donation';
    case HOUSING_SUPPORT = 'housing_support';
    case COMMUNITY_CONSTRUCTION = 'community_construction';
    case ENVIRONMENT = 'environment';
    case TREE_PLANTING = 'tree_planting';
    case REMOTE_AREA_SUPPORT = 'remote_area_support';
    case ETHNIC_COMMUNITY_SUPPORT = 'ethnic_community_support';
    case EMERGENCY_RELIEF = 'emergency_relief';
    case COMMUNITY_SERVICE = 'community_service';
    case VOLUNTEER = 'volunteer';
    case HUMANITARIAN = 'humanitarian';
    case OTHER = 'other';
}
