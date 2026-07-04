<?php

return [
    'roles' => ['super_admin', 'admin', 'student', 'provider_admin', 'university_coordinator', 'partner', 'support'],
    'application_statuses' => [
        'submitted' => 'تم التقديم',
        'under_review' => 'تحت المراجعة',
        'eligible' => 'مؤهل',
        'shortlisted' => 'مرشح',
        'interview' => 'مقابلة',
        'accepted' => 'مقبول',
        'rejected' => 'مرفوض',
        'withdrawn' => 'منسحب',
        'training_started' => 'بدأ التدريب',
        'completed' => 'مكتمل',
        'evaluated' => 'تم التقييم',
    ],
    'opportunity_statuses' => ['draft', 'pending_review', 'published', 'paused', 'closed', 'archived'],
    'internship_statuses' => ['not_started', 'in_progress', 'at_risk', 'completed', 'incomplete'],
    'user_statuses' => ['active', 'inactive', 'pending', 'blocked'],
];
