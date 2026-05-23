/**
 * Missionary Trips Planner — Frontend JavaScript
 * Handles AJAX forms, group selection toggle, member removal.
 */
(function ($) {
    'use strict';

    /* ───────── Helpers ───────── */

    function showMsg(container, message, type) {
        var $el = $(container);
        $el.removeClass('hidden mtp-msg-success mtp-msg-error')
           .addClass(type === 'success' ? 'mtp-msg-success' : 'mtp-msg-error')
           .text(message);
    }

    function setLoading($btn, loading) {
        if (loading) {
            $btn.addClass('mtp-loading').prop('disabled', true);
        } else {
            $btn.removeClass('mtp-loading').prop('disabled', false);
        }
    }

    /* ───────── Registration Role Toggle ───────── */

    $(document).on('change', 'input[name="register_role"]', function () {
        var role = $(this).val();
        // Update visual selection
        $('.mtp-role-option').removeClass('border-primary-container').addClass('border-transparent');
        $('.mtp-role-option .mtp-role-check').addClass('hidden').removeClass('flex');
        $(this).closest('.mtp-role-option').removeClass('border-transparent').addClass('border-primary-container');
        $(this).closest('.mtp-role-option').find('.mtp-role-check').removeClass('hidden').addClass('flex');

        // Toggle group sections based on role
        var tripId = $('#mtp-trip').val();
        if (role === 'member') {
            $('#mtp-leader-group-section').addClass('hidden');
            if (tripId) {
                loadGroupsForTrip(tripId);
                $('#mtp-member-group-section').removeClass('hidden');
            }
        } else {
            $('#mtp-member-group-section').addClass('hidden');
            if (tripId) {
                $('#mtp-leader-group-section').removeClass('hidden');
            }
        }
    });

    // Load groups when a trip is selected
    $(document).on('change', '#mtp-trip', function () {
        var tripId = $(this).val();
        var role = $('input[name="register_role"]:checked').val();

        $('#mtp-member-group-section').addClass('hidden');
        $('#mtp-leader-group-section').addClass('hidden');

        if (!tripId) return;

        if (role === 'member') {
            loadGroupsForTrip(tripId);
            $('#mtp-member-group-section').removeClass('hidden');
        } else if (role === 'leader') {
            $('#mtp-leader-group-section').removeClass('hidden');
        }
    });

    function loadGroupsForTrip(tripId) {
        var $select = $('#mtp-member-group-select');
        $select.find('option:not(:first)').remove();
        if (!tripId) return;

        $.ajax({
            url: mtpAjax.ajaxurl,
            type: 'POST',
            data: { action: 'mtp_get_trip_groups', nonce: mtpAjax.nonce, trip_id: tripId },
            success: function (res) {
                if (res.success && res.data.groups && res.data.groups.length > 0) {
                    res.data.groups.forEach(function (g) {
                        $select.append('<option value="' + g.id + '">' + g.group_name + ' (' + g.member_count + ' members)</option>');
                    });
                }
            }
        });
    }

    /* ───────── Registration Form ───────── */

    $(document).on('submit', '#mtp-register-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#mtp-register-btn');
        setLoading($btn, true);

        $.ajax({
            url: mtpAjax.ajaxurl,
            type: 'POST',
            data: $form.serialize(),
            success: function (res) {
                if (res.success) {
                    showMsg('#mtp-register-messages', res.data.message, 'success');
                    if (res.data.redirect) {
                        window.location.href = res.data.redirect;
                    }
                } else {
                    showMsg('#mtp-register-messages', res.data.message, 'error');
                    setLoading($btn, false);
                }
            },
            error: function () {
                showMsg('#mtp-register-messages', 'Something went wrong. Please try again.', 'error');
                setLoading($btn, false);
            }
        });
    });

    /* ───────── Login Form ───────── */

    $(document).on('submit', '#mtp-login-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#mtp-login-btn');
        setLoading($btn, true);

        $.ajax({
            url: mtpAjax.ajaxurl,
            type: 'POST',
            data: $form.serialize(),
            success: function (res) {
                if (res.success) {
                    showMsg('#mtp-login-messages', res.data.message, 'success');
                    if (res.data.redirect) {
                        window.location.href = res.data.redirect;
                    }
                } else {
                    showMsg('#mtp-login-messages', res.data.message, 'error');
                    setLoading($btn, false);
                }
            },
            error: function () {
                showMsg('#mtp-login-messages', 'Something went wrong. Please try again.', 'error');
                setLoading($btn, false);
            }
        });
    });

    /* ───────── Modal Helpers ───────── */

    function openModal(id) {
        $(id).removeClass('hidden');
        $('body').css('overflow', 'hidden');
    }
    function closeModal(id) {
        $(id).addClass('hidden');
        $('body').css('overflow', '');
    }

    /* ───────── Logged-in Join Modal ───────── */

    $(document).on('click', '#mtp-open-join-modal', function () {
        openModal('#mtp-join-modal');
    });
    $(document).on('click', '#mtp-close-join-modal, #mtp-join-modal-overlay', function () {
        closeModal('#mtp-join-modal');
    });

    /* ───────── Guest Join Modal ───────── */

    $(document).on('click', '#mtp-open-guest-modal', function () {
        openModal('#mtp-guest-modal');
    });
    $(document).on('click', '#mtp-close-guest-modal, #mtp-guest-modal-overlay', function () {
        closeModal('#mtp-guest-modal');
    });

    // Tab switching
    $(document).on('click', '.mtp-guest-tab', function () {
        var tab = $(this).data('tab');
        $('.mtp-guest-tab').removeClass('active bg-surface-container-lowest shadow-sm text-primary');
        $(this).addClass('active bg-surface-container-lowest shadow-sm text-primary');
        $('.mtp-guest-tab-content').addClass('hidden');
        $('#mtp-guest-tab-' + tab).removeClass('hidden');
        $('#mtp-guest-messages').addClass('hidden');
    });

    // Group option toggle — works for all modals (logged-in + guest)
    // Uses .mtp-group-sub class on each sub-field and .mtp-group-option on each label
    $(document).on('change', 'input[name="group_action"]', function () {
        var $container = $(this).closest('.space-y-3, .mtp-guest-group-options, #mtp-join-group-options');
        var val = $(this).val();
        // Hide all sub-fields first
        $container.find('.mtp-group-sub').addClass('hidden');
        // Show the sub-field inside the selected option
        $(this).closest('.mtp-group-option').find('.mtp-group-sub').removeClass('hidden');
    });

    // Close any modal on Escape key
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            closeModal('#mtp-join-modal');
            closeModal('#mtp-guest-modal');
        }
    });

    /* ───────── Guest Register Form ───────── */

    $(document).on('submit', '#mtp-guest-register-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('.mtp-guest-submit-btn');
        setLoading($btn, true);

        $.ajax({
            url: mtpAjax.ajaxurl,
            type: 'POST',
            data: $form.serialize(),
            success: function (res) {
                if (res.success) {
                    showMsg('#mtp-guest-messages', res.data.message, 'success');
                    if (res.data.redirect) {
                        setTimeout(function () { window.location.href = res.data.redirect; }, 800);
                    }
                } else {
                    showMsg('#mtp-guest-messages', res.data.message, 'error');
                    setLoading($btn, false);
                }
            },
            error: function () {
                showMsg('#mtp-guest-messages', 'Something went wrong. Please try again.', 'error');
                setLoading($btn, false);
            }
        });
    });

    /* ───────── Guest Login Form ───────── */

    $(document).on('submit', '#mtp-guest-login-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('.mtp-guest-submit-btn');
        setLoading($btn, true);

        $.ajax({
            url: mtpAjax.ajaxurl,
            type: 'POST',
            data: $form.serialize(),
            success: function (res) {
                if (res.success) {
                    showMsg('#mtp-guest-messages', res.data.message, 'success');
                    if (res.data.redirect) {
                        setTimeout(function () { window.location.href = res.data.redirect; }, 800);
                    }
                } else {
                    showMsg('#mtp-guest-messages', res.data.message, 'error');
                    setLoading($btn, false);
                }
            },
            error: function () {
                showMsg('#mtp-guest-messages', 'Something went wrong. Please try again.', 'error');
                setLoading($btn, false);
            }
        });
    });

    /* ───────── Trip Join Form ───────── */

    $(document).on('submit', '#mtp-join-trip-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#mtp-join-btn');
        setLoading($btn, true);

        $.ajax({
            url: mtpAjax.ajaxurl,
            type: 'POST',
            data: $form.serialize(),
            success: function (res) {
                if (res.success) {
                    showMsg('#mtp-join-messages', res.data.message, 'success');
                    if (res.data.redirect) {
                        setTimeout(function () {
                            window.location.href = res.data.redirect;
                        }, 800);
                    }
                } else {
                    showMsg('#mtp-join-messages', res.data.message, 'error');
                    setLoading($btn, false);
                }
            },
            error: function () {
                showMsg('#mtp-join-messages', 'Something went wrong. Please try again.', 'error');
                setLoading($btn, false);
            }
        });
    });

    /* ───────── Waiver Form ───────── */

    // Enable confirm button only when checkbox is checked
    $(document).on('change', '#mtp-waiver-confirm', function () {
        $('#mtp-waiver-submit').prop('disabled', !$(this).is(':checked'));
    });

    $(document).on('submit', '#mtp-waiver-form', function (e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $('#mtp-waiver-submit');
        setLoading($btn, true);

        $.ajax({
            url: mtpAjax.ajaxurl,
            type: 'POST',
            data: $form.serialize(),
            success: function (res) {
                if (res.success) {
                    // Replace the waiver section with success state
                    var successHtml =
                        '<div class="mb-10 rounded-2xl p-5 sm:p-6 bg-green-50 border border-green-200 flex flex-col sm:flex-row items-start sm:items-center gap-4">' +
                            '<div class="w-12 h-12 rounded-2xl bg-green-100 flex items-center justify-center flex-shrink-0">' +
                                '<span class="material-symbols-outlined text-2xl text-green-600">verified</span>' +
                            '</div>' +
                            '<div class="flex-1 min-w-0">' +
                                '<h3 class="text-base font-bold font-headline text-green-800">Waiver Form Completed</h3>' +
                                '<p class="text-xs text-green-600 mt-0.5">' + res.data.message + '</p>' +
                            '</div>' +
                        '</div>';
                    $('#mtp-waiver-section').replaceWith(successHtml);
                    // Also handle the old card-style waiver if present
                    $('#mtp-waiver-card')
                        .removeClass('bg-red-50 border-red-200 bg-amber-50 border-amber-300')
                        .addClass('bg-green-50 border-green-200');
                } else {
                    alert(res.data.message || 'Something went wrong.');
                    setLoading($btn, false);
                }
            },
            error: function () {
                alert('Something went wrong. Please try again.');
                setLoading($btn, false);
            }
        });
    });

    /* ───────── Remove Member (Leader Dashboard) ───────── */

    $(document).on('click', '.mtp-remove-member', function () {
        var $btn = $(this);
        var groupId = $btn.data('group-id');
        var memberId = $btn.data('member-id');

        if (!confirm('Are you sure you want to remove this member from the group?')) {
            return;
        }

        $btn.css('opacity', '0.3').prop('disabled', true);

        $.ajax({
            url: mtpAjax.ajaxurl,
            type: 'POST',
            data: {
                action: 'mtp_remove_member',
                nonce: mtpAjax.nonce,
                group_id: groupId,
                member_id: memberId
            },
            success: function (res) {
                if (res.success) {
                    $btn.closest('tr').fadeOut(300, function () {
                        $(this).remove();
                    });
                } else {
                    alert(res.data.message || 'Failed to remove member.');
                    $btn.css('opacity', '1').prop('disabled', false);
                }
            },
            error: function () {
                alert('Something went wrong. Please try again.');
                $btn.css('opacity', '1').prop('disabled', false);
            }
        });
    });

    /* ───────── Header Profile Dropdown ───────── */

    $(document).on('click', '.mtp-header-profile-toggle', function (e) {
        e.stopPropagation();
        var $dropdown = $(this).siblings('.mtp-header-dropdown');
        var isOpen = $dropdown.is(':visible');

        // Close all other dropdowns first
        $('.mtp-header-dropdown').hide();
        $('.mtp-header-profile-toggle').attr('aria-expanded', 'false');

        if (!isOpen) {
            $dropdown.fadeIn(150);
            $(this).attr('aria-expanded', 'true');
        }
    });

    // Close dropdown when clicking outside
    $(document).on('click', function () {
        $('.mtp-header-dropdown').fadeOut(100);
        $('.mtp-header-profile-toggle').attr('aria-expanded', 'false');
    });

    // Prevent dropdown from closing when clicking inside it
    $(document).on('click', '.mtp-header-dropdown', function (e) {
        e.stopPropagation();
    });

    // Close dropdown on Escape key
    $(document).on('keydown', function (e) {
        if (e.key === 'Escape') {
            $('.mtp-header-dropdown').fadeOut(100);
            $('.mtp-header-profile-toggle').attr('aria-expanded', 'false');
        }
    });

})(jQuery);
