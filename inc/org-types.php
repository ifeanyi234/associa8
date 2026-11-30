<?php
/**
 * Organisation types offered at signup and on the contact form.
 * Keys are stored in `org-info`.`type` (varchar). The legacy keys association,
 * church, ngo, club and corporate are kept so existing records still match.
 * value: [label, iconify icon]
 */
return [
    'fraternity' => ['Fraternity', 'ph:shield-chevron-duotone'],
    'sorority' => ['Sorority', 'ph:flower-lotus-duotone'],
    'society' => ['Learned / secret society', 'ph:scroll-duotone'],
    'professional' => ['Professional body', 'ph:briefcase-duotone'],
    'alumni' => ['Alumni association', 'ph:graduation-cap-duotone'],
    'church' => ['Church / religious group', 'ph:church-duotone'],
    'association' => ['Association', 'ph:users-three-duotone'],
    'club' => ['Club / community group', 'ph:users-four-duotone'],
    'cooperative' => ['Cooperative', 'ph:handshake-duotone'],
    'ngo' => ['NGO / non-profit', 'ph:hand-heart-duotone'],
    'corporate' => ['Corporate / business', 'ph:buildings-duotone'],
];
