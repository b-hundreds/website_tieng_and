jQuery(document).ready(function($) {

    // Helper: Show alert message inside auth card
    function showAuthMessage(form, type, message) {
        // Remove existing alerts
        form.find('.auth-alert').remove();
        
        var bg = type === 'success' ? '#f0fff5' : '#fff5f5';
        var border = type === 'success' ? '#27ae60' : '#e74c3c';
        var icon = type === 'success' ? '✅' : '😿';
        
        var alertHtml = '<div class="auth-alert" style="background:' + bg + '; border:2px solid ' + border + '; border-radius:8px; padding:10px; margin-bottom:15px; text-align:center; font-family:var(--font-hand); font-size:1.1rem;">' + icon + ' ' + message + '</div>';
        
        form.prepend(alertHtml);
    }

    /* ==========================================================================
       1. REGISTRATION FORM: TIER SELECTION CARDS
       ========================================================================== */
    $('.tier-selector').on('click', '.tier-card', function() {
        var card = $(this);
        var tier = card.data('tier');
        
        // Remove selected class from sibling cards
        card.siblings().removeClass('selected');
        // Add selected class to current card
        card.addClass('selected');
        
        // Select matching radio button
        card.find('input[type="radio"]').prop('checked', true);
    });

    /* ==========================================================================
       2. AJAX LOGIN FORM SUBMISSION
       ========================================================================== */
    $('#wp-login-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        
        if (btn.hasClass('disabled')) return;
        
        btn.addClass('disabled').text('Signing In... 🐾');
        
        var email = form.find('input[name="email"]').val();
        var password = form.find('input[name="password"]').val();
        var remember = form.find('input[name="remember"]').is(':checked');

        $.ajax({
            url: pencilCatAjax.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'pencil_cat_login',
                nonce: pencilCatAjax.nonce,
                email: email,
                password: password,
                remember: remember
            },
            success: function(response) {
                if (response.success) {
                    showAuthMessage(form, 'success', response.data.message);
                    setTimeout(function() {
                        window.location.href = response.data.redirect;
                    }, 1000);
                } else {
                    btn.removeClass('disabled').text('Sign In 🐾');
                    showAuthMessage(form, 'error', response.data.message);
                }
            },
            error: function() {
                btn.removeClass('disabled').text('Sign In 🐾');
                showAuthMessage(form, 'error', 'Failed to connect to the login engine. Check your connection!');
            }
        });
    });

    /* ==========================================================================
       3. AJAX REGISTRATION FORM SUBMISSION
       ========================================================================== */
    $('#wp-register-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        
        if (btn.hasClass('disabled')) return;
        
        var password = form.find('input[name="password"]').val();
        var confirmPassword = form.find('input[name="confirm_password"]').val();
        
        if (password !== confirmPassword) {
            showAuthMessage(form, 'error', 'Passwords do not match. Check spelling!');
            return;
        }

        btn.addClass('disabled').text('Creating Account... 🐾');
        
        var name = form.find('input[name="name"]').val();
        var email = form.find('input[name="email"]').val();
        var phone = form.find('input[name="phone"]').val();
        var tier = form.find('input[name="tier"]:checked').val() || 'free';

        $.ajax({
            url: pencilCatAjax.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'pencil_cat_register',
                nonce: pencilCatAjax.nonce,
                name: name,
                email: email,
                password: password,
                phone: phone,
                tier: tier
            },
            success: function(response) {
                if (response.success) {
                    showAuthMessage(form, 'success', response.data.message);
                    setTimeout(function() {
                        window.location.href = response.data.redirect;
                    }, 1000);
                } else {
                    btn.removeClass('disabled').text('Create Account 🐾');
                    showAuthMessage(form, 'error', response.data.message);
                }
            },
            error: function() {
                btn.removeClass('disabled').text('Create Account 🐾');
                showAuthMessage(form, 'error', 'Failed to connect to registration engine.');
            }
        });
    });

    /* ==========================================================================
       4. AJAX FORGOT PASSWORD FORM SUBMISSION
       ========================================================================== */
    $('#wp-forgot-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        
        if (btn.hasClass('disabled')) return;
        
        btn.addClass('disabled').text('Sending Link... 🐾');
        var email = form.find('input[name="email"]').val();

        $.ajax({
            url: pencilCatAjax.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'pencil_cat_forgot_password',
                nonce: pencilCatAjax.nonce,
                email: email
            },
            success: function(response) {
                btn.removeClass('disabled').text('Send Reset Link 🐾');
                if (response.success) {
                    showAuthMessage(form, 'success', response.data.message);
                    form.find('input[name="email"]').val('');
                } else {
                    showAuthMessage(form, 'error', response.data.message);
                }
            },
            error: function() {
                btn.removeClass('disabled').text('Send Reset Link 🐾');
                showAuthMessage(form, 'error', 'Failed to connect to password recovery engine.');
            }
        });
    });

    /* ==========================================================================
       5. AJAX UPDATE PROFILE SUBMISSION
       ========================================================================== */
    $('#wp-profile-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        
        if (btn.hasClass('disabled')) return;
        
        btn.addClass('disabled').text('Saving Profile... 🐾');
        
        var name = form.find('input[name="name"]').val();
        var email = form.find('input[name="email"]').val();
        var phone = form.find('input[name="phone"]').val();
        var target = form.find('select[name="ielts_target"]').val();
        var bio = form.find('textarea[name="bio"]').val();

        $.ajax({
            url: pencilCatAjax.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'pencil_cat_update_profile',
                nonce: pencilCatAjax.nonce,
                name: name,
                email: email,
                phone: phone,
                ielts_target: target,
                bio: bio
            },
            success: function(response) {
                btn.removeClass('disabled').text('Save Changes 🐾');
                if (response.success) {
                    showAuthMessage(form, 'success', response.data.message);
                } else {
                    showAuthMessage(form, 'error', response.data.message);
                }
            },
            error: function() {
                btn.removeClass('disabled').text('Save Changes 🐾');
                showAuthMessage(form, 'error', 'Failed to save profile. Check network connection!');
            }
        });
    });

    /* ==========================================================================
       6. AJAX PASSWORD CHANGE SUBMISSION
       ========================================================================== */
    $('#wp-change-password-form').on('submit', function(e) {
        e.preventDefault();
        
        var form = $(this);
        var btn = form.find('button[type="submit"]');
        
        if (btn.hasClass('disabled')) return;
        
        var newPass = form.find('input[name="new_password"]').val();
        var confirmPass = form.find('input[name="confirm_password"]').val();
        
        if (newPass !== confirmPass) {
            showAuthMessage(form, 'error', 'New passwords do not match!');
            return;
        }

        btn.addClass('disabled').text('Updating Password... 🐾');
        
        var currentPass = form.find('input[name="current_password"]').val();

        $.ajax({
            url: pencilCatAjax.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'pencil_cat_change_password',
                nonce: pencilCatAjax.nonce,
                current_password: currentPass,
                new_password: newPass
            },
            success: function(response) {
                btn.removeClass('disabled').text('Change Password 🐾');
                if (response.success) {
                    showAuthMessage(form, 'success', response.data.message);
                    form.find('input[type="password"]').val('');
                } else {
                    showAuthMessage(form, 'error', response.data.message);
                }
            },
            error: function() {
                btn.removeClass('disabled').text('Change Password 🐾');
                showAuthMessage(form, 'error', 'Failed to change password. Check network connection!');
            }
        });
    });

    /* ==========================================================================
       7. AJAX MEMBERSHIP TIER UPGRADE (PROFILE PAGE)
       ========================================================================== */
    $('.upgrade-tier-btn').on('click', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        if (btn.hasClass('disabled')) return;
        
        var tier = btn.data('tier');
        
        if (confirm('🐾 Are you sure you want to change your membership to ' + tier.toUpperCase() + '?')) {
            btn.addClass('disabled').text('Processing... 🐾');
            
            $.ajax({
                url: pencilCatAjax.ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'pencil_cat_upgrade_tier',
                    nonce: pencilCatAjax.nonce,
                    tier: tier
                },
                success: function(response) {
                    if (response.success) {
                        alert('🎉 Successfully upgraded to ' + tier.toUpperCase() + '! 🐾');
                        window.location.reload();
                    } else {
                        btn.removeClass('disabled').text('Select ' + tier.toUpperCase());
                        alert('😿 Upgrade failed: ' + response.data.message);
                    }
                },
                error: function() {
                    btn.removeClass('disabled').text('Select ' + tier.toUpperCase());
                    alert('😿 Error connecting to membership engine.');
                }
            });
        }
    });

    /* ==========================================================================
       8. AJAX ACCOUNT DELETION
       ========================================================================== */
    $('#wp-delete-account-btn').on('click', function(e) {
        e.preventDefault();
        
        var btn = $(this);
        if (btn.hasClass('disabled')) return;
        
        if (confirm('⚠️ WARNING: Are you sure you want to permanently delete your IELTS account? This action CANNOT be undone, and you will lose all achievements, badges, and progress.')) {
            var input = prompt('Please type "DELETE ACCOUNT" to confirm:');
            
            if (input === 'DELETE ACCOUNT') {
                btn.addClass('disabled').text('Deleting... 🐾');
                
                $.ajax({
                    url: pencilCatAjax.ajaxurl,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'pencil_cat_delete_account',
                        nonce: pencilCatAjax.nonce
                    },
                    success: function(response) {
                        if (response.success) {
                            alert('👋 Your account has been deleted. We will miss you! 🐾');
                            window.location.href = response.data.redirect;
                        } else {
                            btn.removeClass('disabled').text('Delete Account Permanently ⚠️');
                            alert('😿 Deletion failed: ' + response.data.message);
                        }
                    },
                    error: function() {
                        btn.removeClass('disabled').text('Delete Account Permanently ⚠️');
                        alert('😿 Error connecting to deletion engine.');
                    }
                });
            } else {
                alert('🐾 Confirmation text incorrect. Deletion canceled.');
            }
        }
    });

    /* ==========================================================================
       9. AJAX DEVICE SESSIONS MANAGEMENT (PROFILE PAGE)
       ========================================================================== */
    // Revoke single session
    $('.revoke-session-btn').on('click', function(e) {
        e.preventDefault();
        var btn = $(this);
        if (btn.hasClass('disabled')) return;

        var sessionToken = btn.data('token');
        var sessionItem = btn.closest('.session-item');

        if (confirm('🐾 Are you sure you want to log out of this device?')) {
            btn.addClass('disabled').text('Revoking... 🐾');

            $.ajax({
                url: pencilCatAjax.ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'pencil_cat_revoke_session',
                    nonce: pencilCatAjax.nonce,
                    session_token: sessionToken
                },
                success: function(response) {
                    if (response.success) {
                        sessionItem.fadeOut(400, function() {
                            $(this).remove();
                            if ($('.session-item:not(.current)').length === 0) {
                                $('#wp-revoke-all-sessions-btn').fadeOut();
                            }
                        });
                    } else {
                        btn.removeClass('disabled').text('Revoke');
                        alert('😿 Revocation failed: ' + response.data.message);
                    }
                },
                error: function() {
                    btn.removeClass('disabled').text('Revoke');
                    alert('😿 Error connecting to session revocation engine.');
                }
            });
        }
    });

    // Revoke all other sessions
    $('#wp-revoke-all-sessions-btn').on('click', function(e) {
        e.preventDefault();
        var btn = $(this);
        if (btn.hasClass('disabled')) return;

        if (confirm('⚠️ Are you sure you want to log out of ALL other devices? This will terminate all active login sessions except this browser.')) {
            btn.addClass('disabled').text('Terminating Sessions... 🐾');

            $.ajax({
                url: pencilCatAjax.ajaxurl,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'pencil_cat_revoke_all_sessions',
                    nonce: pencilCatAjax.nonce
                },
                success: function(response) {
                    if (response.success) {
                        $('.session-item:not(.current)').fadeOut(400, function() {
                            $(this).remove();
                        });
                        btn.fadeOut();
                        alert('🚫 All other device sessions have been revoked successfully! 🐾');
                    } else {
                        btn.removeClass('disabled').text('Revoke All Other Sessions 🚫');
                        alert('😿 Action failed: ' + response.data.message);
                    }
                },
                error: function() {
                    btn.removeClass('disabled').text('Revoke All Other Sessions 🚫');
                    alert('😿 Error connecting to security session engine.');
                }
            });
        }
    });

    // ==========================================================================
    // 10. SOCIAL LOGIN INTEGRATION (GOOGLE & FACEBOOK)
    // ==========================================================================
    var googleTokenClient;

    // Load Google Identity Services SDK if Client ID is configured
    if (pencilCatAjax.googleClientId) {
        $.getScript('https://accounts.google.com/gsi/client', function() {
            if (typeof google !== 'undefined' && google.accounts && google.accounts.oauth2) {
                googleTokenClient = google.accounts.oauth2.initTokenClient({
                    client_id: pencilCatAjax.googleClientId,
                    scope: 'email profile openid',
                    callback: function(tokenResponse) {
                        if (tokenResponse && tokenResponse.access_token) {
                            loginSocialUser('google', tokenResponse.access_token, false);
                        }
                    }
                });
            }
        });
    }

    // Load Facebook SDK if App ID is configured
    if (pencilCatAjax.facebookAppId) {
        $('body').append('<div id="fb-root"></div>');
        $.getScript('https://connect.facebook.net/en_US/sdk.js', function() {
            window.fbAsyncInit = function() {
                FB.init({
                    appId      : pencilCatAjax.facebookAppId,
                    cookie     : true,
                    xfbml      : true,
                    version    : 'v18.0'
                });
            };
        });
    }

    // Click handlers for Google login & registration
    $(document).on('click', '#btn-google-login, #btn-google-reg', function(e) {
        e.preventDefault();
        if (pencilCatAjax.googleClientId && googleTokenClient) {
            googleTokenClient.requestAccessToken();
        } else {
            // Fallback to secure mock login on local env
            var isReg = $(this).attr('id') === 'btn-google-reg';
            var email = isReg ? "google_cat@ieltscat.com" : "google_neko@ieltscat.com";
            var name = isReg ? "Google Cat" : "Google Neko";
            loginSocialUser('google', null, true, email, name);
        }
    });

    // Click handlers for Facebook login & registration
    $(document).on('click', '#btn-facebook-login, #btn-facebook-reg', function(e) {
        e.preventDefault();
        if (pencilCatAjax.facebookAppId && typeof FB !== 'undefined') {
            FB.login(function(response) {
                if (response.authResponse) {
                    loginSocialUser('facebook', response.authResponse.accessToken, false);
                } else {
                    showToast("😿 Facebook login canceled.", "error");
                }
            }, {scope: 'email,public_profile'});
        } else {
            // Fallback to secure mock login on local env
            var isReg = $(this).attr('id') === 'btn-facebook-reg';
            var email = isReg ? "fb_tiger@ieltscat.com" : "facebook_kitty@ieltscat.com";
            var name = isReg ? "Facebook Tiger" : "Facebook Kitty";
            loginSocialUser('facebook', null, true, email, name);
        }
    });

    // Core social login AJAX execution
    function loginSocialUser(provider, token, isMock, email, name) {
        showToast("🔗 Connecting to social authentication...", "success");

        $.ajax({
            url: pencilCatAjax.ajaxurl,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'pencil_cat_social_login',
                nonce: pencilCatAjax.nonce,
                provider: provider,
                token: token,
                is_mock: isMock ? 'true' : 'false',
                email: email,
                name: name
            },
            success: function(response) {
                if (response.success) {
                    showToast("🎉 " + response.data.message, "success");
                    setTimeout(function() {
                        window.location.href = response.data.redirect;
                    }, 1000);
                } else {
                    showToast("😿 " + response.data.message, "error");
                }
            },
            error: function() {
                showToast("😿 Social login request failed.", "error");
            }
        });
    }

    // Notification helper: Toast display
    function showToast(message, type) {
        var toast = $('#auth-toast');
        if (toast.length) {
            $('#toast-icon').text(type === 'error' ? '❌' : '✅');
            $('#toast-message').text(message);
            toast.addClass('show');
            setTimeout(function() {
                toast.removeClass('show');
            }, 3500);
        } else {
            alert(message);
        }
    }

});
