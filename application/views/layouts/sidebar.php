<?php
// Default sidebar configuration
$sidebar_config = isset($sidebar_config) ? $sidebar_config : [
    'brand' => 'SIPOS',
    'brand_small' => 'Admin Panel',
    'gradient' => '#667eea 0%, #764ba2 100%',
    'menu_items' => [],
    'user_info' => [
        'name' => 'User',
        'logout_url' => 'auth/logout'
    ]
];

// Override with passed data
if (isset($brand)) $sidebar_config['brand'] = $brand;
if (isset($brand_small)) $sidebar_config['brand_small'] = $brand_small;
if (isset($gradient)) $sidebar_config['gradient'] = $gradient;
if (isset($menu_items)) $sidebar_config['menu_items'] = $menu_items;
if (isset($user_info)) $sidebar_config['user_info'] = array_merge($sidebar_config['user_info'], $user_info);
?>

<div class="col-md-3 col-lg-2 px-0">
    <div class="sidebar p-3" style="background: linear-gradient(135deg, <?php echo $sidebar_config['gradient']; ?>);">
        <div class="text-center mb-4">
            <h4 class="text-white">
                <i class="bi bi-file-earmark-text me-2"></i>
                <?php echo $sidebar_config['brand']; ?>
            </h4>
            <small class="text-white-50"><?php echo $sidebar_config['brand_small']; ?></small>
        </div>

        <?php if (!empty($sidebar_config['menu_items'])): ?>
            <div class="mb-3">
                <small class="text-white-50 text-uppercase">Menu Utama</small>
            </div>

            <nav class="nav flex-column">
                <?php foreach ($sidebar_config['menu_items'] as $item): ?>
                    <a class="nav-link <?php echo isset($item['active']) && $item['active'] ? 'active' : ''; ?>"
                        href="<?php echo isset($item['url']) ? site_url($item['url']) : '#'; ?>">
                        <i class="bi <?php echo isset($item['icon']) ? $item['icon'] : 'bi-circle'; ?> me-2"></i>
                        <?php echo isset($item['label']) ? $item['label'] : 'Menu Item'; ?>
                    </a>
                <?php endforeach; ?>
            </nav>
        <?php endif; ?>

        <hr class="text-white-50">

        <div class="dropdown">
            <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-person-circle me-2"></i>
                <?php echo $sidebar_config['user_info']['name']; ?>
            </a>
            <ul class="dropdown-menu">
                <?php if (isset($sidebar_config['user_info']['profile_url'])): ?>
                    <li><a class="dropdown-item" href="<?php echo site_url($sidebar_config['user_info']['profile_url']); ?>">
                            <i class="bi bi-person me-2"></i>Profil
                        </a></li>
                <?php endif; ?>
                <li><a class="dropdown-item" href="<?php echo site_url($sidebar_config['user_info']['logout_url']); ?>">
                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                    </a></li>
            </ul>
        </div>
    </div>
</div>