<?php
/**
 * One-time upgrade of saved settings from the 2.x build to the 3.x (new UI) schema.
 * Values the site owner changed are kept; values still equal to the old defaults are
 * dropped so the new defaults apply.
 */
defined('ABSPATH') || exit;

function sh_migrate_to_3(array $s) {
    $unset_if = function (&$arr, $key, $old) {
        if (isset($arr[$key]) && $arr[$key] === $old) unset($arr[$key]);
    };

    // Typography and palette moved to Zodiak + warm text tones.
    if (isset($s['options']['fonts'])) {
        $unset_if($s['options']['fonts'], 'grotesk_url', 'https://api.fontshare.com/v2/css?f[]=cabinet-grotesk@400,500,700,800&f[]=general-sans@400,500,600&display=swap');
        $unset_if($s['options']['fonts'], 'google_url', 'https://fonts.googleapis.com/css2?family=Anton&family=Space+Grotesk:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap');
    }
    if (isset($s['options']['colors'])) {
        foreach (['tx' => '#f4f4f5', 'tx_muted' => '#a1a1aa', 'tx_faint' => '#6b6b73'] as $k => $old) $unset_if($s['options']['colors'], $k, $old);
    }

    // The new background video has a different clip layout; the old files cannot be time-sliced with it.
    foreach (['video_480', 'video_720', 'video_1080', 'poster', 'gate_message'] as $k) unset($s['hero'][$k]);

    // Playbook: reels (video topics) and text principles are now separate lists.
    if (isset($s['playbook']['principles']) && is_array($s['playbook']['principles'])) {
        $reels = [];
        foreach ($s['playbook']['principles'] as $p) {
            if (is_array($p) && !empty($p['embed'])) $reels[] = ['t' => $p['t'] ?? '', 'img' => (int) ($p['img'] ?? 0), 'embed' => $p['embed']];
        }
        if ($reels) $s['playbook']['reels'] = $reels;
        unset($s['playbook']['principles']);
    }

    // Partners are shared by every venture slide in the new UI.
    if (!isset($s['partners']) && !empty($s['ventures'][0]['partners'])) {
        $heights = wp_list_pluck(sh_defaults()['partners'], 'h');
        $ids = array_values(array_filter(array_map('intval', (array) $s['ventures'][0]['partners'])));
        $s['partners'] = [];
        foreach ($ids as $i => $id) $s['partners'][] = ['img' => $id, 'h' => count($ids) === count($heights) ? $heights[$i] : 24, 'name' => ''];
    }
    if (isset($s['ventures']) && is_array($s['ventures'])) {
        foreach ($s['ventures'] as &$v) {
            if (is_array($v)) unset($v['partners']);
        }
        unset($v);
    }

    // Video testimonials now have their own cover image.
    foreach (['testimonials_left', 'testimonials_right'] as $side) {
        if (empty($s['receipts'][$side]) || !is_array($s['receipts'][$side])) continue;
        foreach ($s['receipts'][$side] as &$c) {
            if (is_array($c) && !empty($c['yt']) && empty($c['media'])) $c['media'] = (int) ($c['avatar'] ?? 0);
        }
        unset($c);
    }
    if (isset($s['receipts'])) {
        $unset_if($s['receipts'], 'heading', 'Word Of Mouth');
    }
    if (isset($s['contact'])) {
        $unset_if($s['contact'], 'heading', 'Build Something Meaningful.');
    }

    unset($s['collage']);
    return $s;
}

/**
 * 4: content refresh (audience figures from the TradingPapa ecosystem kit). A saved value is replaced
 * only while it still equals the previous default, so anything the owner edited is kept.
 */
function sh_migrate_to_4(array $s) {
    $set = function ($path, $old, $new) use (&$s) {
        $ref = &$s;
        foreach ($path as $k) {
            if (!is_array($ref) || !array_key_exists($k, $ref)) return;
            $ref = &$ref[$k];
        }
        if ($ref == $old) $ref = $new;
    };
    $set(['record', 'timeline', 6, 'd'], 'Launched Trading Papa, a crypto and forex education platform built on a $300,000 investment, extending the mission from business skills to financial markets with free signals and live coaching.', 'Launched Trading Papa, a crypto and forex education platform built on a $300,000 investment, extending the mission from business skills to financial markets with free signals and live coaching. Its community now spans 220,000+ members across WhatsApp, Telegram and Facebook.');
    $set(['record', 'timeline', 7, 'd'], 'The H University surpassed 400,000 students. Now putting his own capital, banking relationships, and audience behind an SME investment collaboration to help fund and build the next wave of entrepreneurs.', 'The H University surpassed 500,000 students. Now putting his own capital, banking relationships, and audience behind an SME investment collaboration to help fund and build the next wave of entrepreneurs.');
    $set(['ventures', 0, 'description'], 'A financial education platform focused on helping people understand trading concepts, market psychology, and disciplined decision-making.', 'A trader education and signal ecosystem: free forex, gold, silver and crypto signals, live coaching and disciplined, risk-first education, delivered daily to 220,000+ community members.');
    $set(['ventures', 0, 'stats'], [['value' => '400k', 'label' => 'Students community'], ['value' => '50k+', 'label' => 'Monthly traffic'], ['value' => '24/7', 'label' => 'AI desk'], ['value' => 'Daily', 'label' => 'Live calls']], [['value' => '500K+', 'label' => 'Students community'], ['value' => '220K+', 'label' => 'Group members'], ['value' => '24/7', 'label' => 'AI desk'], ['value' => 'Daily', 'label' => 'Live signals']]);
    $set(['ventures', 1, 'stats'], [['value' => 'Global', 'label' => 'Learning community'], ['value' => 'Multiple', 'label' => 'Skill categories'], ['value' => 'Founder-led', 'label' => 'Practical education'], ['value' => '1:1', 'label' => 'Founder-led']], [['value' => '500K+', 'label' => 'Verified students'], ['value' => 'Free', 'label' => 'Courses'], ['value' => 'Daily', 'label' => 'Engaged reach'], ['value' => 'Founder-led', 'label' => 'Practical education']]);
    $set(['receipts', 'stats', 'all', 2], ['176K+', 'Facebook community'], ['540K+', 'Facebook community']);
    $set(['receipts', 'stats', 'instagram'], [['Active', 'Community'], ['High', 'Engagement'], ['Daily', 'Stories']], [['892K+', 'Followers'], ['69.8K+', 'Second account'], ['Daily', 'Stories']]);
    $set(['receipts', 'stats', 'facebook', 0], ['176K', 'Followers'], ['540K', 'Followers']);
    $set(['receipts', 'stats', 'tiktok', 1], ['40.4M', 'Likes'], ['40.2M', 'Likes']);
    $set(['seo', 'description'], 'Saad Hashmani: trader, entrepreneur and financial educator. From Karachi to Houston, built through execution, not theory.', 'Saad Hashmani: founder of TradingPapa.com and The H University, trader and financial educator with a 5M+ audience. From Karachi to Houston, built through execution, not theory.');
    return $s;
}

function sh_migrate_to_5(array $s) {
    $set = function ($path, $old, $new) use (&$s) {
        $ref = &$s;
        foreach ($path as $k) {
            if (!is_array($ref) || !array_key_exists($k, $ref)) return;
            $ref = &$ref[$k];
        }
        if ($ref == $old) $ref = $new;
    };
    $set(['receipts', 'stats', 'facebook', 1], ['4.8', 'Page rating'], ['422K', 'Page likes']);
    $set(['receipts', 'stats', 'facebook', 2], ['2.1K', 'Shares'], ['68.9K', 'Group members']);
    return $s;
}

function sh_migrate_to_6(array $s) {
    if (isset($s['receipts']['stats']['google'])) unset($s['receipts']['stats']['google']);
    if (isset($s['receipts']['filter_labels']['google'])) unset($s['receipts']['filter_labels']['google']);
    return $s;
}

function sh_migrate_to_7(array $s) {
    $set = function ($path, $old, $new) use (&$s) {
        $ref = &$s;
        foreach ($path as $k) {
            if (!is_array($ref) || !array_key_exists($k, $ref)) return;
            $ref = &$ref[$k];
        }
        if ($ref == $old) $ref = $new;
    };
    $set(['receipts', 'stats', 'instagram', 2], ['Daily', 'Stories'], ['2', 'Broadcast channels']);
    $set(['receipts', 'stats', 'tiktok', 2], ['Daily', 'Posts'], ['8', 'Network accounts']);
    return $s;
}

function sh_migrate_to_8(array $s) {
    // The separate press/community feature is gone: drop its settings and add its content as testimonial cards.
    unset($s['receipts']['show_proof'], $s['receipts']['press'], $s['receipts']['channels']);
    $extra = sh_wom_extra_cards();
    foreach (['left' => 'testimonials_left', 'right' => 'testimonials_right'] as $side => $key) {
        $have = [];
        foreach ((array) ($s['receipts'][$key] ?? []) as $c) $have[] = (string) ($c['name'] ?? '');
        foreach ($extra[$side] as $c) {
            if (!in_array($c['name'], $have, true)) $s['receipts'][$key][] = $c;
        }
    }
    return $s;
}

function sh_migrate_to_9(array $s) {
    // The placeholder testimonials that shipped with the theme are removed; real cards and anything the owner wrote stay.
    $demo = ['Bilal Ahmed', 'Usman Tariq', 'Daniyal Sheikh', 'Hamza Ali', 'Omar Raza', 'Faizan Yusuf', 'Sara Khan', 'Ayesha Malik', 'Zara Iqbal', 'Mariam Farooq', 'Nida Aslam', 'Hina Shah'];
    foreach (['testimonials_left', 'testimonials_right'] as $key) {
        if (!isset($s['receipts'][$key]) || !is_array($s['receipts'][$key])) continue;
        $s['receipts'][$key] = array_values(array_filter($s['receipts'][$key], function ($c) use ($demo) {
            return !in_array((string) ($c['name'] ?? ''), $demo, true);
        }));
    }
    return $s;
}

function sh_migrate_to_10(array $s) {
    // The X tab becomes a WhatsApp tab.
    unset($s['receipts']['stats']['twitter'], $s['receipts']['filter_labels']['twitter']);
    if (!isset($s['receipts']['stats']['whatsapp'])) $s['receipts']['stats']['whatsapp'] = [['144K+', 'Channel followers'], ['85K+', 'Crypto channel'], ['50K+', 'Forex channel']];
    if (!isset($s['receipts']['filter_labels']['whatsapp'])) $s['receipts']['filter_labels']['whatsapp'] = 'WA';
    return $s;
}

function sh_migrate_to_11(array $s) {
    // Default view: combined headline figures instead of the TikTok / Facebook trio (only if still unchanged).
    if (isset($s['receipts']['stats']['all']) && $s['receipts']['stats']['all'] == [['1.1M+', 'TikTok followers'], ['40M+', 'TikTok likes'], ['540K+', 'Facebook community']]) {
        $s['receipts']['stats']['all'] = [['5M+', 'Combined reach'], ['400M+', 'Monthly impressions'], ['500K+', 'Student database']];
    }
    return $s;
}

function sh_migrate_to_12(array $s) {
    // Default view: avoid repeating the reach and impressions already shown in the Record section (only if unchanged).
    if (isset($s['receipts']['stats']['all']) && $s['receipts']['stats']['all'] == [['5M+', 'Combined reach'], ['400M+', 'Monthly impressions'], ['500K+', 'Student database']]) {
        $s['receipts']['stats']['all'] = [['2.5M+', 'Social followers'], ['40M+', 'TikTok likes'], ['144K+', 'WhatsApp followers']];
    }
    return $s;
}

function sh_maybe_migrate() {
    $version = (int) get_option('sh_schema_version', 0);
    if ($version >= SH_SCHEMA) return;
    $saved = get_option('sh_settings', null);
    if (is_array($saved) && $saved && $version < 3) {
        update_option('sh_settings_backup_v2', $saved, false);
        update_option('sh_settings', sh_migrate_to_3($saved));
        sh_settings(true);
    }
    if (is_array($saved) && $saved && $version >= 3 && $version < 4) {
        update_option('sh_settings_backup_v3', $saved, false);
        update_option('sh_settings', sh_migrate_to_4($saved));
        sh_settings(true);
    }
    if ($version < 5) {
        $cur = get_option('sh_settings', null);
        if (is_array($cur) && $cur) {
            update_option('sh_settings_backup_v4', $cur, false);
            update_option('sh_settings', sh_migrate_to_5($cur));
            sh_settings(true);
        }
    }
    if ($version < 6) {
        $cur = get_option('sh_settings', null);
        if (is_array($cur) && $cur) {
            update_option('sh_settings_backup_v5', $cur, false);
            update_option('sh_settings', sh_migrate_to_6($cur));
            sh_settings(true);
        }
    }
    if ($version < 7) {
        $cur = get_option('sh_settings', null);
        if (is_array($cur) && $cur) {
            update_option('sh_settings_backup_v6', $cur, false);
            update_option('sh_settings', sh_migrate_to_7($cur));
            sh_settings(true);
        }
    }
    if ($version < 8) {
        $cur = get_option('sh_settings', null);
        if (is_array($cur) && $cur) {
            update_option('sh_settings_backup_v7', $cur, false);
            update_option('sh_settings', sh_migrate_to_8($cur));
            sh_settings(true);
        }
    }
    if ($version < 9) {
        $cur = get_option('sh_settings', null);
        if (is_array($cur) && $cur) {
            update_option('sh_settings_backup_v8', $cur, false);
            update_option('sh_settings', sh_migrate_to_9($cur));
            sh_settings(true);
        }
    }
    if ($version < 10) {
        $cur = get_option('sh_settings', null);
        if (is_array($cur) && $cur) {
            update_option('sh_settings_backup_v9', $cur, false);
            update_option('sh_settings', sh_migrate_to_10($cur));
            sh_settings(true);
        }
    }
    if ($version < 11) {
        $cur = get_option('sh_settings', null);
        if (is_array($cur) && $cur) {
            update_option('sh_settings_backup_v10', $cur, false);
            update_option('sh_settings', sh_migrate_to_11($cur));
            sh_settings(true);
        }
    }
    if ($version < 12) {
        $cur = get_option('sh_settings', null);
        if (is_array($cur) && $cur) {
            update_option('sh_settings_backup_v11', $cur, false);
            update_option('sh_settings', sh_migrate_to_12($cur));
            sh_settings(true);
        }
    }
    if (function_exists('sh_install_submissions_table')) sh_install_submissions_table();
    update_option('sh_schema_version', SH_SCHEMA);
}
add_action('init', 'sh_maybe_migrate', 1);
add_action('after_switch_theme', 'sh_maybe_migrate');
