<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Home Page
    |--------------------------------------------------------------------------
    |
    | resources/views/home.blade.php
    |
    */


    'Dashboard' => 'Dashboard',


    /*
    |--------------------------------------------------------------------------
    | Authentication Pages
    |--------------------------------------------------------------------------
    |
    | Login, Register, Forgot Password, Reset Password etc.
    | This includes authentication emails like password reset and email verification.
    | resources/views/auth
    |
    */

    # Login Page
    'Sign In' => 'Sign In',
    'Login to stay connected' => 'Sign in to edit your page',
    'Email' => 'Email',
    'Password' => 'Password',
    'Remember Me' => 'Remember Me',
    'Forgot Password?' => 'Forgot Password?',
    'Don’t have an account?' => 'Don’t have an account?',
    'Click here to sign up' => 'Click here to register',


    # Reset password
    'Forgot your password?' => 'Forgot your password?',
    'No problem' => 'No problem. Enter your email address and we will send you a link to choose a new password.',
    'Email Password Reset Link' => 'Email Password Reset Link',


    # Register Page
    'Sign Up' => 'Sign Up',
    'Display Name' => 'Display Name',
    'Confirm Password' => 'Confirm password',
    'Already have an account?' => 'Already have an account?',
    'Click here to sign in' => 'Click here to sign in',


    # Pending verification by admin
    'Verification Status' => 'Verification Status',
    'account_blocked' => 'Account blocked',
    'account_blocked_text' => 'Your account is blocked. You cannot sign in, and your page is offline. If you have questions, write to :email. You can also cancel or withdraw from a contract there. You can also do it without signing in, with “Cancel contracts here” and “Withdraw from contract here” at the bottom of the start page.',
    'Log out' => 'Log out',


    # Password confirmation
    'auth_password' => 'This is a secure area of the application. Please confirm your password before continuing.',
    'Confirm' => 'Confirm',


    # Password Reset
    'Reset Password' => 'Reset Password',
    'Enter a new password' => 'Enter a new password',


    # Test email
    'Test E-Mail' => 'Test E-Mail',


    # Email verification email
    'auth_thanks' => 'Thanks for signing up! Please confirm your email address with the link we just sent you. No email? Check your spam folder or request a new one.',
    'auth_verification' => 'A new verification link has been sent to the email address you provided during registration.',
    'Resend Verification Email' => 'Resend Verification Email',
    'Two-factor authentication' => 'Two-factor authentication',
    'Two-factor setup created' => 'Two-factor authentication is prepared. Scan the QR code now.',
    'Two-factor setup not initialized' => 'Two-factor authentication setup is not initialized.',
    'Invalid two-factor code' => 'The provided two-factor code is invalid.',
    'Two-factor authentication enabled' => 'Two-factor authentication is now enabled.',
    'Two-factor authentication disabled' => 'Two-factor authentication has been disabled.',
    'New recovery codes generated' => 'New recovery codes generated.',
    'Recovery code used. Consider generating new codes' => 'Recovery code used. Consider generating new codes.',
    'Enable two-factor authentication' => 'Enable two-factor authentication',
    'Disable two-factor authentication' => 'Disable two-factor authentication',
    'Scan this QR code or use the setup key below' => 'Scan this QR code or use the setup key:',
    'Setup Key' => 'Setup Key',
    'Recovery Codes' => 'Recovery Codes',
    'Store these codes somewhere safe. Each code can be used once.' => 'Store these codes somewhere safe. Each code can be used once.',
    'Confirm and enable' => 'Confirm and enable',
    'Generate new recovery codes' => 'Generate new recovery codes',
    'Authentication code' => 'Authentication code',
    'Enter the code from your authenticator app or a recovery code' => 'Enter the code from your authenticator app or a recovery code.',
    'Verify' => 'Verify',
    'Pending email change to' => 'Pending email change to',
    'Check your inbox to confirm the change' => 'Check your inbox to confirm the change.',
    'Password must be at least 10 characters with uppercase and a number' => 'Password must be at least 10 characters and include at least one uppercase letter and one number.',
    'Password updated successfully' => 'Password updated successfully.',
    'Your email has been verified. Please log in to continue.' => 'Your email has been verified. Please log in to continue.',
    'Link expired, please log in to get a new link.' => 'This verification link has expired. Please log in to get a new one.',
    'We sent a verification link to your new email address' => 'We sent a verification link to your new email address.',
    'We could not send a verification link to the new email address' => 'We could not send a verification link to the new email address.',
    'The new email must be different' => 'The new email must be different from your current email.',
    'Invalid or expired email change link' => 'This email change link is invalid or has expired.',
    'Email already in use' => 'That email address is already in use.',
    'Email updated successfully' => 'Email updated successfully.',
    'Current email address' => 'Current email address',
    'New email address' => 'New email address',
    'Email change description' => 'Your current email address stays active until you confirm the verification link sent to the new address.',
    'Email pending description' => 'Your existing email address remains active until the new address is confirmed.',
    'Send verification link' => 'Send verification link',
    'Profile email change daily limit exceeded' => 'You can change your email address at most 4 times within 24 hours. Please try again later.',
    'Profile password change daily limit exceeded' => 'You can change your password at most 4 times within 24 hours. Please try again later.',
    'Two-factor daily limit exceeded' => 'Too many wrong codes within 24 hours. Please try again later.',
    'Captcha validation failed' => 'Captcha validation failed. Please try again.',
    'Enabled' => 'Enabled',
    'Disabled' => 'Disabled',
    'Profile updated' => 'Profile updated.',
    'Current Password' => 'Current Password',
    'New Password' => 'New Password',


    /*
    |--------------------------------------------------------------------------
    | Styling Slide In
    |--------------------------------------------------------------------------
    |
    | resources/views/layouts/sidebar.blade.php
    |
    */

    'Settings' => 'Settings',
    'Scheme' => 'Scheme',
    'Auto' => 'Auto',
    'Dark' => 'Dark',
    'Light' => 'Light',
    'Transparent' => 'Transparent',


    /*
    |--------------------------------------------------------------------------
    | Site customization
    |--------------------------------------------------------------------------
    |
    | resources/views/panel/site.blade.php
    |
    */

    'Home' => 'Home',
    'Add Link' => 'Add Block',
    'Personalization' => 'Personalization',
    'Links' => 'Blocks',
    'Header helper' => 'Header: covers the top of your page and the upper half of your profile picture.',
    'Hero helper' => 'Hero: appears at the top of your page on top of your profile picture, description, and icons.',
    'Upload image' => 'Upload image',
    'Remove header image' => 'Remove',


    /*
    |--------------------------------------------------------------------------
    | Navbar
    |--------------------------------------------------------------------------
    |
    | resources/views/layouts/sidebar.blade.php
    |
    */
    
    'View Page' => 'View Page',
    'shell.skip_to_content' => 'Skip to content',
    'shell.menu' => 'Menu',
    'shell.menu_close' => 'Close menu',
    'shell.rail_collapse' => 'Collapse sidebar',
    'shell.rail_expand' => 'Expand sidebar',
    'home.share' => 'Share',
    'home.edit_blocks' => 'Edit blocks',
    'home.manage_hubs' => 'Manage hubs',
    'home.your_page' => 'Your page',
    'home.overview' => 'Overview',
    'home.open' => ':count open',
    'home.nothing_open' => 'Nothing open',
    'home.row_publish' => 'Published',
    'home.row_legal' => 'Legal texts',
    'home.row_domain' => 'Custom domain',
    'home.row_domains' => 'Custom domains',
    'home.row_messages' => 'New messages',
    'home.row_plan' => 'Plan',
    'home.yes' => 'Yes',
    'home.no' => 'No',
    'home.none' => 'None',
    'home.not_available' => 'Not available',
    'home.all_hubs' => 'All hubs',
    'home.some_of' => ':some of :all',
    'home.ready_to_publish' => 'Ready to publish',
    'home.no_blocks' => 'No blocks yet',
    'home.legal_complete' => 'Complete',
    'home.legal_both' => 'Imprint and privacy policy missing',
    'home.legal_imprint' => 'Imprint missing',
    'home.legal_privacy' => 'Privacy policy missing',
    'home.legal_hubs' => '{1} 1 hub incomplete|[2,*] :count hubs incomplete',
    'home.legal_drafts' => 'Missing in drafts only',
    'home.domain_none' => 'Not set up',
    'home.domain_active' => 'Active',
    'home.domain_waiting' => 'Not active yet',
    'home.domains_active' => ':count active',
    'home.domains_waiting' => ':count not active',
    'home.new_count' => '{1} 1 new|[2,*] :count new',
    'home.payment_open' => 'Payment open',
    'home.hubs_too_many' => '{1} 1 hub too many|[2,*] :count hubs too many',
    'home.plan_renews' => ':plan, renews on :date',
    'home.plan_ends' => ':plan, ends on :date',
    'home.plan_changes' => ':plan, changes to :next on :date',
    'home.show_more' => 'Show more',
    'home.show_less' => 'Show less',
    'home.all_hubs_link' => 'All hubs',
    'home.shown' => ':shown of :total',
    'home.week' => 'Last 7 days',
    'home.week_all_hubs' => 'Last 7 days, all hubs',
    'home.views' => 'Views',
    'home.clicks' => 'Clicks',
    'home.click_rate' => 'Click rate',
    'home.clicks_per_view' => 'Clicks per view',
    'home.last_week' => 'Week before',
    'home.today' => 'today',
    'home.so_far' => 'so far',
    'home.day' => 'Day',
    'home.views_word' => '{1} view|[0,*] views',
    'home.clicks_count' => '{1} 1 click|[0,*] :count clicks',
    'home.views_per_day' => 'Views per day',
    'home.chart_label' => 'Views per day, use the arrow keys to move from day to day',
    'home.more' => ':percent more',
    'home.less' => ':percent fewer',
    'home.same' => 'no change',
    'home.more_since_last_week' => ':percent more than the week before',
    'home.less_since_last_week' => ':percent fewer than the week before',
    'home.same_since_last_week' => 'same as the week before',
    'home.before' => ':count before',
    'home.no_numbers' => 'No numbers yet',
    'home.no_numbers_text' => 'Once your page is published, you will see views and clicks here.',
    'home.no_numbers_agency' => 'Once a hub is published, you will see views and clicks here.',
    'home.no_views' => 'No views yet',
    'home.no_views_text' => 'Share your link, for example in your Instagram profile or as a QR code on the counter.',
    'home.no_views_agency' => 'Share the links of your hubs, for example in an Instagram profile or as a QR code on the counter.',
    'home.unavailable' => 'The numbers are not available right now.',
    'home.unavailable_with_messages' => 'Numbers and new messages are not available right now.',
    'home.unavailable_text' => 'Your page is not affected.',
    'home.unavailable_agency' => 'Your hubs are not affected.',
    'home.retry' => 'Try again',
    'home.top_links' => 'Most clicked links',
    'home.link' => 'Link',
    'home.no_clicks' => 'No clicks yet.',
    'home.deleted_block' => 'Deleted block',
    'home.sources' => 'Where visits come from',
    'home.source' => 'Site',
    'home.no_sources' => 'Nobody has come from another site yet.',
    'home.sources_from_basic' => 'From Basic on, you also see where visits come from.',
    'home.see_plans' => 'See plans',
    'home.compare' => 'Hubs compared',
    'home.hub' => 'Hub',
    'home.to_last_week' => 'vs. week before',
    'blocks.edit' => 'Edit block',
    'blocks.move_up' => 'Move up',
    'blocks.move_down' => 'Move down',
    'blocks.reload_icon' => 'Reload website icon',
    'blocks.drag' => 'Drag to sort',
    'blocks.actions' => 'Actions',
    'blocks.position' => 'Position :position of :total',
    'blocks.sort_failed' => 'The order could not be saved. Please try again.',
    'blocks.auto_title' => 'Automatic title',
    'blocks.load_failed' => 'The block could not be loaded',
    'hub.publish.panel_title' => 'Page visibility',
    'hub.publish.panel_description' => 'Control whether visitors can access this page.',
    'hub.publish.status_unpublished' => 'Unpublished',
    'hub.publish.status_published' => 'Published',
    'hub.publish.confirm_publish_title' => 'Publish page?',
    'hub.publish.confirm_publish_body' => 'Your page will be publicly visible.',
    'hub.publish.confirm_unpublish_title' => 'Hide page?',
    'hub.publish.confirm_unpublish_body' => 'Your page will no longer be reachable for visitors.',
    'hub.publish.action_publish' => 'Publish',
    'hub.publish.action_unpublish' => 'Hide',
    'hub.publish.only_visible_to_you' => 'Only visible to you',
    'hub.publish.publish_here_hint' => 'Publish your page :link.',
    'hub.publish.here_link_label' => 'here',
    'hub.publish.not_available' => 'This page is not available',
    'not_found.title' => 'This page does not exist.',
    'not_found.text' => 'The address is misspelled or the page has been removed.',
    'not_found.home' => 'Go to the start page',
    'unknown_domain.title' => 'There is no page at this address.',
    'unknown_domain.text' => 'The domain is misspelled or not active yet.',
    'hub.publish.success_published' => 'Page published.',
    'hub.publish.success_unpublished' => 'Page hidden.',
    'hub.publish.suspended' => 'Hub is suspended',
    'hub.publish.error_unavailable' => 'Publication settings are not available yet. Please run migrations.',
    'onboarding.title' => 'First steps',
    'onboarding.progress' => ':done of :total done',
    'onboarding.done' => 'done',
    'onboarding.step.avatar' => 'Add a profile picture',
    'onboarding.step.block' => 'Add your first block',
    'onboarding.step.legal' => 'Fill in imprint & privacy policy',
    'onboarding.step.publish' => 'Publish your page',
    'onboarding.completed_title' => 'Done! Your page is live.',
    'onboarding.share_link' => 'Share link',
    'onboarding.close' => 'Close',
    'Share your profile' => 'Share your profile',
    'Share your profile:' => 'Share your profile:',
    'Text copied to clipboard!' => 'Text copied to clipboard!',
    'Error copying text:' => 'Error copying text:',
    'QR Code' => 'QR Code',
    'Scan QR Code' => 'Scan QR Code',

    # QR Code dropdown
    'Close' => 'Close',


    # User section in navbar
    'Verified user' => 'Verified user',
    'Logout' => 'Logout',


    /*
    |--------------------------------------------------------------------------
    | Button Editor
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/button-editor.blade.php
    |
    */

    'Button Editor' => 'Button Editor',
    'Custom Button' => 'Custom Button',
    'background' => 'background',
    'Save' => 'Save',
    'Reset to default' => 'Reset to default',
    'Prefix' => 'Prefix',
    'be.preview_title' => 'Example',
    'be.text_color_hint' => 'Note: This color also applies to icon and border.',
    'be.text_color_override' => 'Custom color',
    'be.background_color' => 'Background color',
    'be.text_color_follows_accent' => 'Buttons currently use the text & accent color',
    'be.text_color_follows_accent_link' => 'Change in Design',
    'be.global_style_note' => 'this style is applied globally to custom links and embed fallback links.',
    'be.template_button_defaults_hint' => 'Active template: :template. If you reset the button and save, the preset button from this template is used.',
    'be.template_button_locked_hint' => 'The template “:template” brings its own buttons, shown in the preview. Your own button style stays saved and applies again with a template that has adjustable colors.',
    'be.template_change_link' => 'Choose another template',
    'be.text_color' => 'Text color',
    'be.button_text_color_mode' => 'Button text color mode',
    'be.white' => 'White',
    'be.black' => 'Black',
    'be.custom' => 'Custom',
    'be.gradient' => 'Gradient',
    'be.color_1' => 'Color 1',
    'be.color_2' => 'Color 2',
    'be.color_3' => 'Color 3',
    'be.add_color_3' => 'Add color 3',
    'be.position' => 'Position',
    'be.direction.to_right' => 'To the right',
    'be.direction.to_left' => 'To the left',
    'be.direction.to_bottom' => 'Down',
    'be.direction.to_top' => 'Up',
    'be.direction.to_bottom_right' => 'Down to the right',
    'be.direction.to_bottom_left' => 'Down to the left',
    'be.direction.to_top_right' => 'Up to the right',
    'be.direction.to_top_left' => 'Up to the left',
    'Direction' => 'Direction',
    'be.border' => 'Border',
    'be.enable_border' => 'Enable border',
    'be.thickness' => 'Thickness',
    'be.radius' => 'Radius',


    /*
    |--------------------------------------------------------------------------
    | Edit Link Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/edit-link.blade.php
    |
    */

    'Edit' => 'Edit',
    'Select Block' => 'Select Block',
    'Please complete all required fields before saving.' => 'Please complete all required fields before saving.',
    'Cancel' => 'Cancel',
    'Save and Add More' => 'Save and Add More',


    /*
    |--------------------------------------------------------------------------
    | Links Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/links.blade.php
    |
    */

    'My Links' => 'My Blocks',
    'Add new Link' => 'Add new Block',
    'No Link Added' => 'You haven’t added any blocks yet.',
    'Download' => 'Download',
    'Preview' => ' Preview:',
    'No compatible browser' => 'Your browser isn’t compatible',
    'Page Icons' => 'Page Icons',
    'More platforms' => 'More platforms',

    # Tooltips
    'Delete' => 'Delete',
    
    'confirm_delete' => 'Are you sure you want to delete :title?',


    /*
    |--------------------------------------------------------------------------
    | "My Profile"/Appearance Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/page.blade.php
    |
    */

    'Profile Picture' => 'Logo/ Profile Picture',
    'Page URL' => 'Page URL',
    'No page url notice' => 'You do not have a Page URL',
    'Display name' => 'Name',
    'Name:' => 'Name:',
    'Page Description' => 'Short description',
    'Show checkmark' => 'Show checkmark',
    'disableverified' => 'You are a verified user. Show or hide the checkmark on your page here.',
    'Show share button' => 'Show share button',
    'disablesharebutton' => 'Show or hide the share button on your page here.',
    'Open links in new tab' => 'Open links in new tab',
    'openlinksnewtab' => 'Links on your page open in a new tab instead of the same one.',
    'page.show_profile_picture_title' => 'Show logo on business card',
    'page.show_profile_picture_description' => 'Disable this if you want to hide the logo on your business card while keeping the uploaded image.',
    'page.profile_layout_title' => 'Logo/title/description layout',
    'page.profile_layout_description' => 'Choose between Link in Bio with a focus on the logo, Business with a focus on the title, and a Business Header focused on the description.',
    'page.profile_layout_standard' => 'Link in Bio (Focus logo)',
    'page.profile_layout_business' => 'Business (Focus title)',
    'page.profile_layout_business_header_focus_description' => 'Business Header (Focus description)',
    'page.profile_layout_locked' => 'This template uses a fixed header/profile layout.',
    'page.business_hero_only_notice' => 'In business layouts, only hero mode is available. Header mode is disabled.',
    'page.text_accent_color_title' => 'Text & accent color',
    'page.text_accent_color_description' => 'Sets the color for your name, description, footer links, share button, page icons, and button text and borders.',
    'page.text_accent_color_mode_aria' => 'Text and accent color mode',
    'page.text_accent_color_template' => 'Template color',
    'page.text_accent_color_template_note' => 'Color of this template:',
    'page.text_accent_color_needs_darker' => 'This color is hard to read on the background. A darker color works better.',
    'page.text_accent_color_needs_lighter' => 'This color is hard to read on the background. A lighter color works better.',
    'page.text_accent_color_needs_calmer_gradient' => 'Hardly any color is easy to read everywhere on this gradient. Two more similar gradient colors help.',
    'page.template_header_image' => 'Header image',
    'page.template_colors' => 'Colors and buttons',
    'page.template_unsaved' => 'Not saved yet',
    'saved.header' => 'Header saved.',
    'saved.page' => 'Page settings saved.',
    'saved.design' => 'Design saved.',
    'saved.buttons' => 'Button style saved.',
    'page.template_dialog_hint' => 'After choosing, check the page and save.',
    'page.fixed_colors' => 'Fixed colors',
    'page.fixed_colors_hint' => 'This template brings its own colors for text and buttons. Your own color stays saved, you can choose it again with a template that has adjustable colors.',
    'page.fixed_colors_text' => 'Text',
    'page.fixed_colors_buttons' => 'Buttons',
    'page.text_accent_color_scope_hint' => 'Applies to text, icons, UI elements, and buttons - you can choose a different button color in the Button Editor.',
    'page.custom_color' => 'Custom color',
    'page.hide_branding_title' => 'Hide branding',
    'page.hide_branding_description' => 'Turn off the footer branding credit for this public page. If your agency has no custom logo configured, the default Wayvio branding is used as the fallback.',
    'forms.tier_locked.basic' => 'Hidden on the page. The contact form is available from Basic.',
    'Cookie settings' => 'Cookie settings',
    'imprint.default_title' => 'Imprint',
    'imprint.country_germany' => 'Germany',
    'imprint.intro' => 'Information according to Section 5 DDG',
    'imprint.group.provider' => 'Provider',
    'imprint.group.contact' => 'Contact',
    'imprint.group.legal' => 'VAT ID & additional legal information',
    'imprint.represented_by' => 'Represented by',
    'imprint.vat_id' => 'VAT identification number',
    'imprint.business_id' => 'Business identification number',
    'imprint.register' => 'Register',
    'imprint.register_court' => 'Register court',
    'imprint.register_number' => 'Register number',
    'imprint.supervisory_authority' => 'Supervisory authority',
    'imprint.chamber' => 'Chamber',
    'imprint.professional_title' => 'Professional title',
    'imprint.professional_state' => 'Awarded in',
    'imprint.professional_rules' => 'Professional regulations',
    'imprint.liquidation' => 'Liquidation / winding-up',
    'imprint.back_to_page' => '← Back to page',
    'imprint.editor.notice_title' => 'Important notice:',
    'imprint.editor.notice_intro' => 'The prefilled imprint fields are based on',
    'imprint.editor.notice_link_text' => 'IHK Leipzig: Mandatory information online - legal notice requirements',
    'imprint.editor.notice_line1' => 'No liability or guarantee is assumed for completeness or legal accuracy.',
    'imprint.editor.notice_line2' => 'You create and maintain this legal notice under your own responsibility.',
    'imprint.editor.toggle.label' => 'Show imprint on my page',
    'imprint.editor.toggle.warning' => 'Disabling this is only permitted if you run this site purely privately, with no business purpose. Once your website is operated regularly and in a business-like manner — even without profit intent — the legal notice ("Impressum") requirement under German law (§ 5 DDG) applies.',
    'imprint.editor.section.advanced' => 'Advanced details',
    'imprint.editor.card.name' => 'Name',
    'imprint.editor.card.address' => 'Address',
    'imprint.editor.card.contact' => 'Contact',
    'imprint.editor.card.contact_form' => 'Contact form',
    'imprint.editor.card.vat' => 'VAT ID',
    'imprint.editor.card.name_extended' => 'Name (advanced)',
    'imprint.editor.card.register' => 'Register entry (optional)',
    'imprint.editor.card.supervisory' => 'Supervision & regulated professions (optional)',
    'imprint.editor.card.tax_company' => 'Tax and company details (optional)',
    'imprint.editor.card.dispute_av' => 'Dispute resolution & audiovisual services (optional)',
    'imprint.editor.card.additional' => 'Flexible additional field (optional)',
    'imprint.editor.label.company_name' => 'Company name / Name',
    'imprint.editor.label.phone_optional' => 'Phone',
    'imprint.editor.label.enable_imprint_contact_form' => 'Enable imprint contact form',
    'imprint.editor.label.vat_optional' => 'VAT identification number',
    'imprint.editor.label.legal_form_optional' => 'Legal form (optional)',
    'imprint.editor.label.represented_by_optional' => 'Authorized representative(s) (optional)',
    'imprint.editor.label.register_type' => 'Register type / Register entry',
    'imprint.editor.label.register_court' => 'Register court',
    'imprint.editor.label.register_number' => 'Register number',
    'imprint.editor.label.supervisory_authority' => 'Responsible supervisory authority',
    'imprint.editor.label.chamber' => 'Responsible chamber',
    'imprint.editor.label.professional_title' => 'Professional title',
    'imprint.editor.label.professional_state' => 'State where the professional title was awarded',
    'imprint.editor.label.professional_rules' => 'Professional regulations / Link',
    'imprint.editor.label.business_id' => 'Business identification number',
    'imprint.editor.label.liquidation' => 'Winding-up / liquidation (for AG, KGaA, GmbH)',
    'imprint.editor.label.adr_notice' => 'Alternative dispute resolution notice',
    'imprint.editor.label.odr_url' => 'EU online dispute resolution (ODR) link',
    'imprint.editor.label.av_member_state' => 'Audiovisual media services: country of establishment / member state',
    'imprint.editor.label.av_authority' => 'Audiovisual media services: responsible regulatory and supervisory authority',
    'imprint.editor.label.additional_text' => 'Additional legal information (free text)',
    'imprint.editor.hint.company_name_required' => 'Required field for provider identification.',
    'imprint.editor.hint.contact_minimum_two' => 'Use at least 2 contact channels (e.g. email, phone, or contact form).',
    'imprint.editor.hint.contact_form_note' => 'Shows a secure Wayvio form on the public imprint page. Messages appear under Forms. Available from Basic; on the Free tier, the form is hidden.',
    'imprint.editor.placeholder.register_type' => 'e.g. commercial register, association register',
    'legal.banner.title' => 'Legal',
    'legal.banner.subtitle' => 'Manage your imprint and privacy policy separately.',
    'legal.banner.missing_data_notice' => 'As long as required information is missing, the imprint or privacy policy will not be shown on your page.',
    'legal.banner.privacy_mandatory_notice' => 'For legal certainty, the privacy policy must always be fully filled in.',
    'legal.status.live' => 'Live – shown on your page',
    'legal.status.not_shown' => 'Not shown',
    'legal.hub_context_changed' => 'Hub context changed. Re-open Legal for the active hub before saving.',
    'hub_unavailable' => 'This hub can no longer be edited, so nothing was saved. Open it again under “Hubs”.',
    'legal.editor_unavailable' => 'The legal editor is not available.',
    'legal.editor_logic_missing' => 'The legal editor logic was not found.',
    'legal.imprint.saved' => 'Imprint updated.',
    'legal.privacy.section_title' => 'Privacy Policy',
    'legal.privacy.always_required_notice' => 'The privacy policy cannot be turned off and must always be filled in.',
    'legal.privacy.disclaimer_title' => 'Notice:',
    'legal.privacy.disclaimer_text' => 'Wayvio provides templates and technical tools only. You remain solely responsible for legal completeness, accuracy, and current validity of your privacy policy. Wayvio does not provide legal advice and assumes no liability.',
    'legal.privacy.live_output' => 'Live output',
    'legal.privacy.layer1.title' => 'Controller and contact details',
    'legal.privacy.layer1.description' => 'Enter the required controller details here. These values are inserted automatically into your privacy policy.',
    'legal.privacy.layer1.sync_description' => 'With this switch enabled, the value is synced automatically from your imprint. Disable it if this field must differ.',
    'legal.privacy.layer1.sync_from_imprint' => 'Sync from imprint',
    'legal.privacy.layer1.source.imprint' => 'Source: Imprint',
    'legal.privacy.layer1.source.custom' => 'Source: Custom value',
    'legal.privacy.layer1.label.controller_name' => 'Name / company *',
    'legal.privacy.layer1.label.street' => 'Street and house number',
    'legal.privacy.layer1.label.postal_code' => 'Postal code',
    'legal.privacy.layer1.label.city' => 'City',
    'legal.privacy.layer1.label.country' => 'Country',
    'legal.privacy.layer1.label.email' => 'Email *',
    'legal.privacy.layer1.label.phone_optional' => 'Phone (optional)',
    'legal.privacy.layer1.label.dpo_name_optional' => 'Data protection officer name (optional)',
    'legal.privacy.layer1.label.dpo_contact_optional' => 'Data protection officer contact (optional)',
    'legal.privacy.layer1.action.save' => 'Save details',
    'legal.privacy.layer1.saved' => 'Privacy details saved.',
    'legal.privacy.layer2.title' => 'Edit privacy policy',
    'legal.privacy.layer2.description' => 'Adjust the text to your offering and review the preview. Use "Regenerate template" to reset to the latest standard version.',
    'legal.privacy.layer2.notice_title' => 'Section 1 is generated automatically.',
    'legal.privacy.layer2.notice_text' => 'Name, address, email, and optional phone are taken from "Controller and contact details". If sync is enabled, the imprint value is used; otherwise the custom value saved there is used.',
    'legal.privacy.layer2.notice_cta' => 'Edit section 1 now',
    'legal.privacy.layer2.label.privacy_text' => 'Privacy policy',
    'legal.privacy.layer2.label.privacy_text_section2' => 'Privacy policy from section 2 onward',
    'legal.privacy.layer2.action.save' => 'Save text',
    'legal.privacy.layer2.action.regenerate' => 'Regenerate template',
    'legal.privacy.layer2.saved' => 'Privacy policy saved.',
    'legal.privacy.layer2.regenerated' => 'Privacy template regenerated.',
    'legal.privacy.layer3.title' => 'Set embedded services',
    'legal.privacy.layer3.description' => 'Choose whether the embed section is maintained automatically by Wayvio or handled by yourself. With option A, the embed section is inserted automatically and can be reviewed in the live output. This is the final step before publishing.',
    'legal.privacy.layer3.option.auto' => 'Option A - Automatic (centrally maintained embed section)',
    'legal.privacy.layer3.option.self' => 'Option B - Self-managed (including changes to embed services, technical behavior, and legal requirements)',
    'legal.privacy.layer3.self_ack' => 'I confirm that for option B I ensure completeness myself.',
    'legal.privacy.layer3.self_ack_required' => 'Please confirm the notice for "Self-managed".',
    'legal.privacy.layer3.action.save' => 'Save settings',
    'legal.privacy.layer3.saved' => 'Embed settings saved.',
    'legal.privacy.action.save_all' => 'Save privacy policy',
    'legal.privacy.saved_all' => 'Privacy policy saved.',
    'legal.privacy.layer2.locale_hint' => 'The text is saved in your current account language. After switching your language, use \'Regenerate template\'.',
    'legal.privacy.preview_rule' => 'Preview rule: Section 1 is always generated automatically from the contact details.',


    /*
    |--------------------------------------------------------------------------
    | Personal Settings Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/profile.blade.php
    |
    */

    'Account Settings' => 'Account Settings',
    'Language preference' => 'Language preference',
    'Language preference description' => 'Choose the language for your account. If set to automatic, your browser language will be used.',
    'Automatic (browser)' => 'Automatic (browser)',
    'English' => 'English',
    'German' => 'German',
    'Language updated successfully' => 'Language updated successfully.',
    'Current Plan' => 'Current Plan',
    'Expires' => 'Expires',
    'Active' => 'Active',
    'In grace period' => 'In grace period',
    'Expired' => 'Expired',
    'Free' => 'Free',
    'No expiry (free or lifetime)' => 'No expiry (free or lifetime)',
    'Change password' => 'Change password',
    'Export all data' => 'Export all data',
    'Delete your account' => 'Delete your account',
    'Delete account' => 'Delete account',
    'Delete account description' => 'This permanently deletes your account and associated data. Your current password and an explicit confirmation are required before deletion.',
    'Delete account export note' => 'if you want to download a backup before deleting your account.',
    'Delete account popup title' => 'Confirm permanent account deletion.',
    'Delete account popup subscription warning' => 'All existing subscriptions will be canceled immediately.',
    'Delete account popup refund warning' => 'No refunds will be issued for payments already made. A withdrawal in time still counts.',
    'Delete account popup access warning' => 'After deletion, no further access to this account is possible.',
    'Delete account popup data warning' => 'All associated account data will be permanently deleted.',
    'Type DELETE to confirm' => 'Type DELETE to confirm',
    'Delete account two-factor description' => 'If two-factor authentication is enabled, you must also enter a current authenticator code or recovery code.',
    'You may only delete your own account' => 'You may only delete your own account.',
    'This account cannot be deleted' => 'This account cannot be deleted.',
    'We could not delete your account right now' => 'We could not delete your account right now. Please try again.',

    # Alerts

    'page_name.required' => 'Enter a name for your page.',
    'page_name.taken' => 'This name is already taken.',
    'page_name.reserved' => 'This name is reserved. Please choose another one.',
    'page_name.characters' => 'Use letters, numbers, hyphens and underscores, no spaces.',
    'page_name.characters_with_dot' => 'Use letters, numbers, dots, hyphens and underscores, no spaces.',
    'page_name.too_long' => 'The name can have up to :max characters.',
    'page_name.unchecked' => 'The name cannot be checked right now. It is checked when you submit.',
    'The selected file must be an image' => 'The selected file must be an image.',
    'The image must be' => 'The image must be:',
    'Agency logo' => 'Agency logo',
    'Hero/header image' => 'Hero/header image',
    'upload.limit.notice' => 'Limit: max :size MB, max :width x :height px.',
    'upload.validation.max' => ':label must not exceed :size MB.',
    'upload.validation.dimensions' => ':label must not exceed :width x :height px.',
    'upload.request.too_large' => 'Upload request is too large. Keep files within the documented limits (up to :size MB, depending on image type).',
    

    /*
    |--------------------------------------------------------------------------
    | Themes Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/theme.blade.php
    |
    */

    'Select a theme' => 'Design',
    'Select theme' => 'Choose template',
    'Template' => 'Template',
    'Background image' => 'Background image',
    'No image selected' => 'No image selected',
    'Remove background' => 'Remove background',
    'Solid color' => 'Solid color',
    'Solid background color' => 'Solid background color',
    'iPhone edge color' => 'iPhone edge color',
    'iPhone edge color helper' => 'Visible at the top and bottom in iPhone browsers, hidden on desktop.',
    'Image helper text' => 'Uploads stay private and appear on your page background.',
    'Enable gradient' => 'Enable gradient',
    'Transparent overlay' => 'Transparent overlay',
    'Overlay color' => 'Overlay color',
    'Overlay opacity' => 'Overlay opacity',
    'Overlay helper text' => 'Places a translucent color over the background image, e.g. for better readability.',
    'Loading...' => 'Loading...',


    /*
    |--------------------------------------------------------------------------
    | Edit User Page
    |--------------------------------------------------------------------------
    |
    | resources/views/panel/edit-user.blade.php
    |
    */
    
    'Role' => 'Role',


    /*
    |--------------------------------------------------------------------------
    | Links Page
    |--------------------------------------------------------------------------
    |
    | resources/views/panel/links.blade.php
    |
    */

    'Title' => 'Title',


    /*
    |--------------------------------------------------------------------------
    | Manage Users Page
    |--------------------------------------------------------------------------
    |
    | resources/views/panel/users.blade.php
    |
    */

    'Name' => 'Name',


    /*
    |--------------------------------------------------------------------------
    | Config Page
    |--------------------------------------------------------------------------
    |
    | resources/views/components/config/
    | resources/views/panel/config-editor.blade.php
    |
    */


    'Language' => 'Language',


    /*
    |--------------------------------------------------------------------------
    | Installer
    |--------------------------------------------------------------------------
    |
    | resources/views/installer/installer.blade.php
    |
    */

    # Title Tag
    'Wayvio setup' => 'Wayvio setup',

    'Setup Wayvio' => 'Setup Wayvio',
    'Welcome to the setup for Wayvio!' => 'Welcome to the setup for Wayvio!',
    'This setup will:' => 'This setup will:',
    'Check the server dependencies' => '1. Check the server dependencies',
    'Setup the database' => '2. Setup the database',
    'Create the admin user' => '3. Create the admin user',
    'Configure the app' => '4. Configure the app',
    'Choose a language' => 'Choose a language',
    'setup.disclaimer' => 'By continuing, you agree to abide by our',
    'Terms and Conditions' => 'Terms and Conditions',

    'Next' => 'Next',
    'Yes' => 'Yes',
    'No' => 'No',
    'Finish setup' => 'Finish setup',

    'Setup failed' => 'Setup failed',
    'An error has occured. Please try again' => 'An error has occured. Please try again.',
    'Depending on your database type:' => 'Depending on your database type:',
    'Try again' => 'Try again',

    'Dependency check' => 'Dependency check',
    'Required PHP modules:' => 'Required PHP modules:',

    'Select a database type' => 'Select a database type',
    'Under most circumstances, we recommend using SQLite' => 'Under most circumstances, we recommend using SQLite.',
    'MySQL requires a separate, empty MySQL database' => 'MySQL requires a separate, empty MySQL database.',

    'Database type:' => 'Database type:',
    'Database host:' => 'Database host:',
    'Database port:' => 'Database port:',
    'Database name:' => 'Database name:',
    'Database username:' => 'Database username:',
    'Database password:' => 'Database password:',

    'Create an admin account' => 'Create an admin account.',
    'Admin email:' => 'Admin email:',
    'Admin password:' => 'Admin password:',
    'Handle:' => 'Handle:',
    'Name:' => 'Name:',

    'Configure your page' => 'Configure your page',
    'Enable registration:' => 'Enable registration:',
    'Enable email verification:' => 'Enable email verification:',
    'Set your page as Home Page' => 'Set your page as Home Page',
    'This will move the Home Page to /home' => 'This will move the Home Page to /home',
    'App Name:' => 'App Name:',


    /*
    |--------------------------------------------------------------------------
    | Updater/Update-Backup
    |--------------------------------------------------------------------------
    |
    | resources/views/update.blade.php
    |
    */

    # Title Tag
    'Update Wayvio' => 'Update Wayvio',


    /*
    |--------------------------------------------------------------------------
    | Page Blocks
    |--------------------------------------------------------------------------
    |
    | Parts are stored in the database.
    | resources/views/studio/edit-link.blade.php
    |
    */

    # predefined
    'block.title.predefined' => 'Link in brand style',
    'block.description.predefined' => 'Pick a website from the list. The button automatically gets its logo and colors, e.g. Instagram.',

    # link
    'block.title.link' => 'Link in your style',
    'block.description.link' => 'Any link. The button uses your button style from your template or button editor.',

    # vcard
    'block.title.vcard' => 'vCard',
    'block.description.vcard' => 'A digital business card visitors save to their contacts with one tap.',

    # email
    'block.title.email' => 'Email address',
    'block.description.email' => 'Add an email that opens a system dialog to compose a new email.',

    # telephone
    'block.title.telephone' => 'Telephone number',
    'block.description.telephone' => 'Add a telephone number that opens a system dialog to initiate a phone call.',

    # heading
    'block.title.heading' => 'Heading',
    'block.description.heading' => 'Use headings to organize your links and separate them into groups.',

    # spacer
    'block.title.spacer' => 'Spacer',
    'block.description.spacer' => 'Add blank space to your list of links. You can choose how tall.',

    # text
    'block.title.text' => 'Text',
    'block.description.text' => 'Add static text to your page that is not clickable.',

    # opening_hours
    'block.title.opening_hours' => 'Opening Hours',
    'block.description.opening_hours' => 'Display your weekly hours, neatly grouped.',

    'opening_hours.aria_label' => 'Opening hours',
    'opening_hours.closed' => 'Closed',

    'opening_hours.day.monday' => 'Monday',
    'opening_hours.day.tuesday' => 'Tuesday',
    'opening_hours.day.wednesday' => 'Wednesday',
    'opening_hours.day.thursday' => 'Thursday',
    'opening_hours.day.friday' => 'Friday',
    'opening_hours.day.saturday' => 'Saturday',
    'opening_hours.day.sunday' => 'Sunday',

    'opening_hours.day_short.monday' => 'Mon',
    'opening_hours.day_short.tuesday' => 'Tue',
    'opening_hours.day_short.wednesday' => 'Wed',
    'opening_hours.day_short.thursday' => 'Thu',
    'opening_hours.day_short.friday' => 'Fri',
    'opening_hours.day_short.saturday' => 'Sat',
    'opening_hours.day_short.sunday' => 'Sun',

    'opening_hours.editor.internal_title' => 'Internal title (for your overview only)',
    'opening_hours.editor.internal_title_placeholder' => 'e.g. Opening hours',
    'opening_hours.editor.internal_title_hint' => 'Visible only in Studio.',
    'opening_hours.editor.group_days' => 'Group identical days',
    'opening_hours.editor.days_heading' => 'Weekdays',
    'opening_hours.editor.open_toggle' => 'Open / Closed',
    'opening_hours.editor.open' => 'Open',
    'opening_hours.editor.closed' => 'Closed',
    'opening_hours.editor.from' => 'From',
    'opening_hours.editor.to' => 'To',
    'opening_hours.editor.add_break' => 'Add break',
    'opening_hours.editor.remove_break' => 'Remove break',
    'opening_hours.editor.time_validation' => 'Missing or invalid time.',
    'opening_hours.editor.range_validation' => 'Closing time must be later than opening time.',
    'opening_hours.editor.open_day_requires_slot' => 'Open days require at least one valid time slot.',

    # hub_contact_form
    'hub_contact_form.editor.internal_title' => 'Internal title (for your overview only)',
    'hub_contact_form.editor.internal_title_placeholder' => 'e.g. Homepage contact form',
    'hub_contact_form.editor.internal_title_hint' => 'For your overview only.',
    'hub_contact_form.editor.public_title' => 'Form title',
    'hub_contact_form.editor.public_title_hint' => 'Shown in the form.',
    'hub_contact_form.editor.description_hint' => 'Short description.',
    'hub_contact_form.editor.clean_border' => 'Border thickness',
    'hub_contact_form.editor.clean_border_hint' => 'Only for the “Clean” style. 0px = no border.',

    # custom blocks
    'block.title.gastro_service' => 'Services',
    'block.description.gastro_service' => 'Mobile-first list for menus, products, or services with prices.',
    'block.title.hub_contact_form' => 'Contact Form',
    'block.description.hub_contact_form' => 'Visitors write to you right on your page. You find the messages in the dashboard under “Forms”.',
    'block.title.separator' => 'Separator',
    'block.description.separator' => 'Visual divider to organize your sections.',
    'block.title.smart_embed' => 'Smart Embed',
    'block.description.smart_embed' => '2-click embed for YouTube, Spotify, Maps & more with a consent layer.',
    'block.title.social_proof' => 'Social Proof',
    'block.description.social_proof' => 'Native testimonials - build trust without external scripts.',
    'block.title.usp_cards' => 'USP Cards',
    'block.description.usp_cards' => 'Up to three reasons to choose you, each with an icon.',

    'common.internal_title' => 'Internal title (for your overview only)',
    'common.internal_title_hint' => 'For your overview only.',
    'common.visual_style' => 'Style',
    'common.visual_style_hint' => 'Clean: no card, straight on the background. Soft: a lightly tinted card. Bold: a solid card with a border.',
    'common.style.clean' => 'Clean',
    'common.style.glass' => 'Soft',
    'common.style.bold' => 'Bold',
    'common.no_settings' => 'This block has no settings. Just save it.',
    'common.use_button_style' => 'Use my button style',
    'common.use_button_style_hint' => 'Applies your global button style to this block. Ignored if the active template overrides button styling.',
    'common.remove' => 'Remove',
    'common.title' => 'Title',
    'common.name' => 'Name',
    'common.description_optional' => 'Description (optional)',
    'common.icon' => 'Icon',
    'common.example' => 'Example',
    'common.example_cappuccino' => 'e.g. Cappuccino',
    'common.example_why_choose_us' => 'e.g. Why choose us',
    'common.example_fast_launch' => 'e.g. Fast launch',

    'gastro_service.editor.internal_title_placeholder' => 'e.g. Menu',
    'gastro_service.editor.items' => 'Items',
    'gastro_service.editor.item' => 'Item',
    'gastro_service.editor.add_item' => 'Add item',
    'gastro_service.editor.description_placeholder' => 'e.g. available with oat milk',
    'gastro_service.editor.price_optional' => 'Price (optional)',
    'gastro_service.editor.price_hint' => 'Allowed: 4.90, 12.50 or "from $9"',
    'gastro_service.editor.price_placeholder' => 'e.g. 4.90 or from $9',
    'gastro_service.editor.badges' => 'Badges',
    'gastro_service.badge.vegan' => 'Vegan',
    'gastro_service.badge.organic' => 'Organic',
    'gastro_service.badge.spicy' => 'Spicy',
    'gastro_service.badge.new' => 'New',

    'social_proof.editor.notice' => 'Make sure you have consent to publish names. Use initials if unsure.',
    'social_proof.editor.internal_title_placeholder' => 'e.g. Testimonials',
    'social_proof.editor.testimonials' => 'Testimonials',
    'social_proof.editor.testimonial' => 'Testimonial',
    'social_proof.editor.add_testimonial' => 'Add testimonial',
    'social_proof.editor.name_placeholder' => 'e.g. M. K.',
    'social_proof.editor.rating' => 'Rating (1-5 stars)',
    'social_proof.editor.review_text' => 'Review text',
    'social_proof.editor.review_placeholder' => 'e.g. Great service and fast communication.',
    'social_proof.aria_label' => 'Customer reviews',
    'social_proof.stars' => ':rating out of 5 stars',
    'social_proof.swipe' => 'Swipe for more reviews.',

    'usp_cards.editor.cards_max_3' => 'USP cards (max 3)',
    'usp_cards.editor.add_card' => 'Add card',
    'usp_cards.editor.card' => 'Card',
    'usp_cards.editor.benefit_hint' => 'One short sentence about the benefit',
    'usp_cards.aria_label' => 'Unique selling points',
    'usp_cards.icon.bolt' => 'Bolt',
    'usp_cards.icon.shield' => 'Shield',
    'usp_cards.icon.check' => 'Check',
    'usp_cards.icon.star' => 'Star',
    'usp_cards.icon.heart' => 'Heart',
    'usp_cards.icon.rocket' => 'Rocket',
    'usp_cards.icon.lightning' => 'Lightning',
    'usp_cards.icon.shield_check' => 'Shield Check',
    'usp_cards.icon.growth' => 'Growth',
    'usp_cards.icon.award' => 'Award',
    'usp_cards.example.title_1' => 'Fast Setup',
    'usp_cards.example.description_1' => 'Start in minutes with a clean onboarding flow.',
    'usp_cards.example.title_2' => 'Trusted Security',
    'usp_cards.example.description_2' => 'Secure defaults and stable production behavior.',
    'usp_cards.example.title_3' => 'Always Available',
    'usp_cards.example.description_3' => 'Reliable performance for your visitors.',

    'hub_contact_form.editor.default_title' => 'Contact',
    'hub_contact_form.editor.description' => 'Short description',

    'smart_embed.editor.external_url' => 'External URL',
    'smart_embed.editor.service' => 'Service',
    'smart_embed.editor.internal_title_placeholder' => 'e.g. Product video',
    'smart_embed.service.youtube' => 'YouTube',
    'smart_embed.service.instagram' => 'Instagram',
    'smart_embed.service.google_maps' => 'Google Maps',
    'smart_embed.service.spotify' => 'Spotify',
    'smart_embed.service.calendly' => 'Calendly',
    'smart_embed.service.tally' => 'Tally',
    'smart_embed.service.gumroad' => 'Gumroad',
    'smart_embed.service.kit' => 'Kit',
    'smart_embed.service.resmio_booking' => 'Resmio - Booking',
    'smart_embed.service.resmio_menu' => 'Resmio - Menu',
    'smart_embed.title' => ':service content',
    'smart_embed.name.resmio_booking' => 'Resmio booking',
    'smart_embed.name.resmio_menu' => 'Resmio menu',
    'smart_embed.placeholder_consent' => 'External content from :service. It needs your consent before it loads.',
    'smart_embed.placeholder_auto' => 'External content from :service. It loads as soon as the block is visible.',
    'smart_embed.open_external' => 'Open :title on its own website',
    'smart_embed.load' => 'Load content',
    'smart_embed.original' => 'Go to the original',
    'smart_embed.no_script' => 'JavaScript is disabled. Please open the content in a new tab.',
    'smart_embed.no_script_link' => 'Open the content on its own website',
    'smart_embed.unavailable' => 'This embedded content is currently not available.',
    'smart_embed.loading' => 'Loading …',
    'consent.title' => 'External media only with your consent',
    'consent.description' => 'Without your consent, external content stays visible as regular links.',
    'consent.reject_all' => 'Reject all',
    'consent.accept_all' => 'Accept all',
    'consent.adjust' => 'Adjust selection',
    'consent.confirm' => 'Confirm selection',
    'consent.privacy_details' => 'Privacy details',
    'consent.used' => 'Used on this page: :providers',
    'consent.saved_at' => 'Saved on :time. Version: :version.',
    'consent.unknown_time' => 'unknown',
    'consent.all_enabled' => 'All external media enabled.',
    'consent.all_disabled' => 'All external media disabled.',
    'consent.saved' => 'Selection saved.',
    'consent.withdrawn' => 'Consent withdrawn. Please choose again.',

    'link.editor.use_custom_icon' => 'Use custom icon',
    'link.editor.mark_18' => 'Mark 18+',
    'footer.adult_note' => 'The website is not affiliated with any linked content or external sites. Links marked with the 18+ badge may include material that is not suitable for persons under 18.',
    'link.adults_only' => 'Adults only',
    'link.editor.choose_icon' => 'Choose icon',

    // Icon picker: category headings, search and empty state
    'link.icon.group.basics' => 'Basics',
    'link.icon.group.contact' => 'Contact & communication',
    'link.icon.group.appointments' => 'Appointments & hours',
    'link.icon.group.shop' => 'Shop & business',
    'link.icon.group.media' => 'Media & creative',
    'link.icon.group.food' => 'Food & drink',
    'link.icon.group.health' => 'Health & sport',
    'link.icon.group.nature' => 'Nature & animals',
    'link.icon.group.travel' => 'Travel & location',
    'link.icon.group.documents' => 'Documents & files',
    'link.icon.group.knowledge' => 'Knowledge & awards',
    'link.icon.group.tech' => 'Tech & security',
    'link.icon.search_placeholder' => 'Search icons …',
    'link.icon.no_results' => 'No icons found. Try a different search term.',

    'link.icon.auto' => 'Auto (Default/Favicon)',
    'link.icon.external_link' => 'External link',
    'link.icon.link' => 'Link',
    'link.icon.website' => 'Website',
    'link.icon.profile' => 'Profile',
    'link.icon.email' => 'Email',
    'link.icon.phone' => 'Phone',
    'link.icon.chat' => 'Chat',
    'link.icon.play' => 'Play',
    'link.icon.music' => 'Music',
    'link.icon.photo' => 'Photo',
    'link.icon.video' => 'Video',
    'link.icon.shop' => 'Shop',
    'link.icon.payment' => 'Payment',
    'link.icon.support' => 'Support',
    'link.icon.featured' => 'Featured',
    'link.icon.book' => 'Book',
    'link.icon.news' => 'News',
    'link.icon.event' => 'Event',
    'link.icon.location' => 'Location',
    'link.icon.download' => 'Download',
    'link.icon.document' => 'Document',
    'link.icon.launch' => 'Launch',
    'link.icon.ideas' => 'Ideas',
    'link.icon.business' => 'Business',
    'link.icon.education' => 'Education',
    'link.icon.gaming' => 'Gaming',
    'link.icon.audio' => 'Audio',
    'link.icon.code' => 'Code',
    'link.icon.share' => 'Share',
    'link.icon.info' => 'Info',
    'link.icon.help' => 'Help',
    'link.icon.secure' => 'Secure',

    // Social & community
    'link.icon.community' => 'Community',
    'link.icon.comments' => 'Comments',
    'link.icon.messenger' => 'Messenger',
    'link.icon.like' => 'Like',
    'link.icon.hashtag' => 'Hashtag',
    'link.icon.mention' => 'Mention',
    'link.icon.send' => 'Send',
    'link.icon.notification' => 'Notification',
    'link.icon.partner' => 'Partner',

    // Shop & business
    'link.icon.shopping_bag' => 'Shopping bag',
    'link.icon.offer' => 'Offer',
    'link.icon.prices' => 'Prices',
    'link.icon.gift' => 'Gift',
    'link.icon.shipping' => 'Shipping',
    'link.icon.package' => 'Package',
    'link.icon.invoice' => 'Invoice',
    'link.icon.statistics' => 'Statistics',
    'link.icon.company' => 'Company',
    'link.icon.catalog' => 'Catalogue',
    'link.icon.tickets' => 'Tickets',

    // Food & gastro
    'link.icon.restaurant' => 'Restaurant',
    'link.icon.cafe' => 'Café',
    'link.icon.pizza' => 'Pizza',
    'link.icon.burger' => 'Burger',
    'link.icon.food' => 'Food',
    'link.icon.celebration' => 'Celebration',
    'link.icon.drinks' => 'Drinks',

    // Health, sport & nature
    'link.icon.fitness' => 'Fitness',
    'link.icon.health' => 'Health',
    'link.icon.running' => 'Running',
    'link.icon.wellness' => 'Wellness',
    'link.icon.medical' => 'Medical',
    'link.icon.nature' => 'Nature',
    'link.icon.sustainability' => 'Sustainability',
    'link.icon.animals' => 'Animals',

    // Creative & media
    'link.icon.art' => 'Art',
    'link.icon.design' => 'Design',
    'link.icon.microphone' => 'Microphone',
    'link.icon.podcast' => 'Podcast',
    'link.icon.film' => 'Film',
    'link.icon.image' => 'Image',
    'link.icon.band' => 'Band',
    'link.icon.writing' => 'Writing',
    'link.icon.hairdresser' => 'Hair & beauty',

    // Travel & location
    'link.icon.travel' => 'Travel',
    'link.icon.map' => 'Map',
    'link.icon.discover' => 'Discover',
    'link.icon.directions' => 'Directions',
    'link.icon.car' => 'Car',
    'link.icon.bike' => 'Bike',
    'link.icon.accommodation' => 'Accommodation',
    'link.icon.trip' => 'Trip',
    'link.icon.home' => 'Home',

    // Documents & knowledge
    'link.icon.list' => 'List',
    'link.icon.pdf' => 'PDF',
    'link.icon.folder' => 'Folder',
    'link.icon.bookmark' => 'Bookmark',
    'link.icon.success' => 'Success',
    'link.icon.award' => 'Award',
    'link.icon.certificate' => 'Certificate',
    'link.icon.research' => 'Research',

    // Appointments & contact
    'link.icon.hours' => 'Opening hours',
    'link.icon.booking' => 'Book appointment',
    'link.icon.contact_card' => 'Contact card',
    'link.icon.mobile' => 'Mobile',

    // Tech & misc
    'link.icon.wifi' => 'Wi-Fi',
    'link.icon.cloud' => 'Cloud',
    'link.icon.settings' => 'Settings',
    'link.icon.protection' => 'Protection',
    'link.icon.access' => 'Access',
    'link.icon.trending' => 'Trending',
    'link.icon.fast' => 'Fast',
    'link.icon.donation' => 'Donate',
    'link.icon.services' => 'Services',


    /*
    |--------------------------------------------------------------------------
    | Page Items
    |--------------------------------------------------------------------------
    |
    | resources/views/components/pageitems/
    |
    */

    'Custom Title' => 'Custom Title',
    'Leave blank for default title' => 'Leave blank for default title',
    'E-Mail address' => 'Email address',
    'Enter your E-Mail' => 'Enter your email address',

    'Heading Text:' => 'Heading Text:',

    'URL' => 'URL',
    'Show website icon on button' => 'Show website icon on button',

    'Select a predefined site' => 'Select a predefined site',
    'Enter the link URL' => 'Enter the link URL',

    'Spacing height' => 'Spacing height',

    'Telephone number' => 'Telephone number',
    'Enter your telephone number' => 'Enter your telephone number',

    'Text to display' => 'Text to display',

    'First Name' => 'First Name',
    'Middle Name' => 'Middle Name',
    'Last Name' => 'Last Name',
    'Suffix' => 'Suffix',
    'Work' => 'Work',
    'Organization' => 'Organization',
    'Work URL' => 'Work URL',
    'Emails' => 'Emails',
    'Enter your personal email' => 'Enter your personal email',
    'Work Email' => 'Work Email',
    'Enter your work email' => 'Enter your work email',
    'Phones' => 'Phones',
    'Home Phone' => 'Home Phone',
    'Work Phone' => 'Work Phone',
    'Cell Phone' => 'Cell Phone',
    'Home Address' => 'Home Address',
    'Label' => 'Label',
    'Street' => 'Street',
    'City' => 'City',
    'State/Province' => 'State/Province',
    'Zip/Postal Code' => 'Zip/Postal Code',
    'Country' => 'Country',
    'Work Address' => 'Work Address',


    /*
    |--------------------------------------------------------------------------
    | Maintenance Page
    |--------------------------------------------------------------------------
    |
    | resources/views/mainenance.blade.php
    |
    */

    'Maintenance Mode' => 'Maintenance Mode',
    'We are performing scheduled site maintenance at this time' => 'We are performing scheduled site maintenance at this time.',
    'Please check back with us later' => 'Please check back with us later.',


    /*
    |--------------------------------------------------------------------------
    | Wayvio (Links) Page
    |--------------------------------------------------------------------------
    |
    | resources/views/wayvio/wayvio.blade.php
    |
    */

    'Share this page' => 'Share this page',
    'Share' => 'Share',
    'URL has been copied to your clipboard!' => 'URL has been copied to your clipboard!',


    /*
    |--------------------------------------------------------------------------
    | Footer
    |--------------------------------------------------------------------------
    |
    | Added to the bottom of certain pages.
    | resources/views/layouts/footer.blade.php
    |
    */

    'Learn more about Wayvio' => 'Learn more about Wayvio',


    /*
    |--------------------------------------------------------------------------
    | Footer Links
    |--------------------------------------------------------------------------
    |
    */

    'footer.Home' => 'Home',
    'footer.Terms' => 'Terms',
    'footer.Privacy' => 'Privacy',
    'footer.Contact' => 'Contact',
    'footer.License' => 'Source code & license',


    /*
    |--------------------------------------------------------------------------
    | Report Page
    |--------------------------------------------------------------------------
    |
    */

    'report_violation' => 'Report a Violation',
    'report_short' => 'Report',
    'url_label' => 'URL of the site you are reporting',
    'report_type_label' => 'Type of report',
    'hate_speech' => 'Hate Speech or Harassment',
    'violence_threats' => 'Violence or Threats',
    'illegal_activities' => 'Illegal Activities',
    'copyright_infringement' => 'Copyright Infringement',
    'misinformation_fake_news' => 'Misinformation or Fake News',
    'identity_theft' => 'Identity Theft',
    'drug_related_content' => 'Drug-related Content',
    'weapons_harmful_objects' => 'Weapons or Harmful Objects',
    'child_exploitation' => 'Child Exploitation',
    'fraud_scams' => 'Fraud or Scams',
    'privacy_violation' => 'Privacy Violation',
    'impersonation' => 'Impersonation',
    'other_specify' => 'Other (Specify)',
    'additional_comments_label' => 'Additional comments',
    'submit_button' => 'Submit',

    'report_error' => 'Profile could not be reported',
    'report_self_error' => 'You cannot report your own profile',
    'report_rate_limit_error' => 'This profile has been reported too often from your connection. Please try again later',
    'report_success' => 'Profile has been reported successfully',


    /*
    |--------------------------------------------------------------------------
    | Authentication Language Lines
    |--------------------------------------------------------------------------
    |
    | The following language lines are used during authentication for various
    | messages that we need to display to the user. You are free to modify
    | these language lines according to your application's requirements.
    |
    */

    'failed' => 'These credentials do not match our records.',
    'password' => 'The provided password is incorrect.',
    'auth.form_errors' => 'Please check your entries.',
    'auth.code_placeholder' => '123456 or recovery code',
    'auth.partner_code' => 'Partner code (optional)',
    'auth.partner_code_hint' => 'Use a partner code if you received one directly.',
    'auth.sign_up_title' => 'Sign up',
    'auth.agreements_title' => 'Confirm agreements',
    'auth.agreements_accepted' => 'Thank you, your consent is saved.',
];
