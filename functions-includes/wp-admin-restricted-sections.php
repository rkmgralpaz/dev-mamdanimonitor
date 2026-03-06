<?php

/**
 * Expert Mode Toggle - Oculta secciones restringidas del menú admin
 */

// 1. Agrega la clase al body según user_meta
add_filter('admin_body_class', 'expert_mode_body_class');
function expert_mode_body_class($classes) {
    $user_id = get_current_user_id();
    $expert_visible = get_user_meta($user_id, 'expert_status', true);
    
    // Por defecto oculto
    if ($expert_visible === '') {
        $expert_visible = '0';
        update_user_meta($user_id, 'expert_status', '0');
    }
    
    if ($expert_visible == '0') {
        $classes .= ' expert-mode-hidden';
    }
    
    return $classes;
}

// 2. Agrega endpoint AJAX para guardar el estado
add_action('wp_ajax_toggle_expert_mode', 'ajax_toggle_expert_mode');
function ajax_toggle_expert_mode() {
    check_ajax_referer('expert_mode_nonce', 'nonce');
    
    $user_id = get_current_user_id();
    $new_state = $_POST['state'];
    
    update_user_meta($user_id, 'expert_status', $new_state);
    
    wp_send_json_success(['state' => $new_state]);
}

// 3. Agrega el CSS y JavaScript
add_action('admin_footer', 'expert_mode_script');
function expert_mode_script() {
    $user_id = get_current_user_id();
    $expert_visible = get_user_meta($user_id, 'expert_status', true);
    
    if ($expert_visible === '') {
        $expert_visible = '0';
    }
    
    $is_expanded = ($expert_visible == '1') ? 'true' : 'false';
    $arrow = ($expert_visible == '1') ? '↑' : '↓';
    $ajax_url = admin_url('admin-ajax.php');
    $nonce = wp_create_nonce('expert_mode_nonce');
    ?>
    <style>
        body.expert-mode-hidden #menu-users ~ li:not(#collapse-menu) {
            display: none !important;
        }
        
        #expert-mode-wrapper {
            list-style: none;
            margin: 0;
            padding: 0;
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            transform: translateY(calc(-100% + 15px));
        }
        
        #expert-mode-button {
            display: block;
            width: 100%;
            height: 34px;
            margin: 0;
            border: none;
            padding: 0;
            position: relative;
            overflow: visible;
            background: #1d2327;
            border-top: solid 1px #a7aaad;
            color: #a7aaad;
            cursor: pointer;
        }
        
        #expert-mode-button:hover {
            color: #a7aaad;
        }
        
        #expert-mode-button:after {
            content: 'Restricted Sections';
            display: block;
            visibility: hidden;
            opacity: 0;
            background: #1d2327;
            width: fit-content;
            height: fit-content;
            margin: 0 auto;
            padding: 7px 10px;
            border-radius: 20px;
            font-size: 12px;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
            bottom: 100%;
            margin-bottom: 5px;
            white-space: nowrap;
            pointer-events: none;
            z-index: 10000;
            filter: invert(0);
            border: solid 1px #ccc;
        }

        body.expert-mode-hidden #expert-mode-button:after {
            bottom: auto;
            margin-bottom: auto;
            margin-top: 10px;
        }
        
        #expert-mode-button.hover:after {
            transition: opacity 0.25s 0s;
            visibility: visible;
            opacity: 1;
        }
        
        #adminmenu {
            padding-bottom: 50px;
        }
    </style>
    
    <script>
    (function() {
        const menuUsers = document.querySelector('#menu-users');
        if (!menuUsers) return;
        
        const buttonHTML = `
            <li id="expert-mode-wrapper">
                <button 
                    id="expert-mode-button" 
                    aria-label="Show/Hide Restricted Sections" 
                    aria-expanded="<?php echo $is_expanded; ?>"
                    type="button"
                ><?php echo $arrow; ?></button>
            </li>
        `;
        
        menuUsers.insertAdjacentHTML('beforebegin', buttonHTML);
        
        const expertBtn = document.querySelector('#expert-mode-button');
        if (!expertBtn) return;
        
        function toggleExpertMode() {
            const body = document.body;
            const isHidden = body.classList.contains('expert-mode-hidden');
            const newState = isHidden ? '1' : '0';
            
            body.classList.toggle('expert-mode-hidden');
            expertBtn.textContent = isHidden ? '↑' : '↓';
            expertBtn.setAttribute('aria-expanded', isHidden ? 'true' : 'false');
            
            // Guarda vía AJAX
            fetch('<?php echo $ajax_url; ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: new URLSearchParams({
                    action: 'toggle_expert_mode',
                    nonce: '<?php echo $nonce; ?>',
                    state: newState
                })
            });
            
            window.dispatchEvent(new Event('resize'));
            expertBtn.classList.remove('hover');
        }
        
        expertBtn.addEventListener('click', toggleExpertMode);
        expertBtn.addEventListener('mouseover', () => expertBtn.classList.add('hover'));
        expertBtn.addEventListener('mouseleave', () => expertBtn.classList.remove('hover'));
        
        expertBtn.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                e.preventDefault();
                toggleExpertMode();
            }
        });
    })();
    </script>
    <?php
}

?>