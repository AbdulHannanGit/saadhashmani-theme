<?php
/** One press / community card, styled like a testimonial card. $args = a card from sh_proof_cards(). */
defined('ABSPATH') || exit;
$c = $args;
$u = $c['url'] !== '' ? esc_url($c['url']) : '';
$tag = $u !== '' ? 'a' : 'div';
$attrs = $u !== '' ? ' href="' . $u . '" target="_blank" rel="noopener noreferrer"' : '';
?>
<<?php echo $tag . $attrs; ?> data-testi-card="true"<?php echo !empty($c['dup']) ? ' data-dup="true"' : ''; ?> data-plat="<?php echo esc_attr($c['plat']); ?>" style="display: block; text-decoration: none; border: 1px solid rgba(255,255,255,.1); border-radius: 18px; background: linear-gradient(155deg,rgba(255,255,255,.05),rgba(255,255,255,.02)); backdrop-filter: blur(18px) saturate(140%); -webkit-backdrop-filter: blur(18px) saturate(140%); box-shadow: inset 0 1px 0 rgba(255,255,255,.16),0 24px 50px rgba(0,0,0,.42); padding: 14px; margin-bottom: 14px; transform-style: preserve-3d; transition: transform .3s var(--ease-brand,cubic-bezier(.22,.61,.36,1)),box-shadow .3s,opacity .3s; will-change: transform;">
<?php if ($c['kind'] !== '') : ?><div style="margin-bottom: 8px; font-family: var(--font-mono,monospace); font-weight: 400; font-size: 11px; letter-spacing: .14em; text-transform: uppercase; color: var(--tx-faint,#6b6b73);"><?php echo esc_html($c['kind']); ?></div><?php endif; ?>
<?php if ($c['big'] !== '') : ?><div style="margin-bottom: 6px; font-family: var(--font-body,sans-serif); font-weight: 400; font-size: 30px; line-height: 1; color: var(--glow,#f6f5f2); font-variant-numeric: tabular-nums;"><?php echo esc_html($c['big']); ?></div><?php endif; ?>
<?php if ($c['text'] !== '') : ?><p style="margin: 0 0 11px; font-family: var(--font-body,sans-serif); font-weight: 400; font-size: 13px; line-height: 1.5; color: var(--tx,#f4f4f5);"><?php echo esc_html($c['text']); ?></p><?php endif; ?>
<div style="display: flex; align-items: center; gap: 12px;">
<div style="flex: 1; min-width: 0;"><div style="font-family: var(--font-body,sans-serif); font-weight: 500; font-size: 14px; color: var(--tx,#f4f4f5);"><?php echo esc_html($c['name']); ?></div><?php if ($c['sub'] !== '') : ?><div style="font-family: var(--font-body,sans-serif); font-weight: 400; font-size: 12px; letter-spacing: .02em; color: var(--tx-faint,#6b6b73);"><?php echo esc_html($c['sub']); ?></div><?php endif; ?></div>
<div style="display: flex; align-items: center; justify-content: center; width: 26px; height: 26px; border-radius: 999px; border: 1px solid rgba(255,255,255,.12); font-family: var(--font-mono,monospace); font-weight: 500; font-size: 11px; letter-spacing: .08em; text-transform: uppercase; color: var(--tx-muted,#a1a1aa); flex: none;"><?php echo esc_html($c['badge']); ?></div>
</div>
</<?php echo $tag; ?>>
