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
    'Sign In' => 'Anmelden',
    'Login to stay connected' => 'Melde dich an, um deine Seite zu bearbeiten',
    'Email' => 'E-Mail-Adresse',
    'Password' => 'Passwort',
    'Remember Me' => 'Angemeldet bleiben',
    'Forgot Password?' => 'Passwort vergessen?',
    'Don’t have an account?' => 'Du hast noch kein Konto?',
    'Click here to sign up' => 'Jetzt registrieren',


    # Reset password
    'Forgot your password?' => 'Passwort vergessen?',
    'No problem' => 'Kein Problem. Gib deine E-Mail-Adresse ein, dann schicken wir dir einen Link, mit dem du ein neues Passwort festlegst.',
    'Email Password Reset Link' => 'Link zum Zurücksetzen des Passworts per E-Mail senden',


    # Register Page
    'Sign Up' => 'Registrieren',
    'Display Name' => 'Anzeigename',
    'Confirm Password' => 'Passwort bestätigen',
    'Already have an account?' => 'Du hast bereits ein Konto?',
    'Click here to sign in' => 'Jetzt anmelden',


    # Pending verification by admin
    'Verification Status' => 'Verifizierungsstatus',
    'account_blocked' => 'Konto gesperrt',
    'account_blocked_text' => 'Dein Konto ist gesperrt. Du kannst dich nicht anmelden, und deine Seite ist nicht erreichbar. Fragen dazu beantworten wir unter :email. Dort kannst du auch einen Vertrag kündigen oder widerrufen. Das geht auch ohne Anmeldung, über „Verträge hier kündigen“ und „Vertrag widerrufen“ unten auf der Startseite.',
    'Log out' => 'Ausloggen',


    # Password confirmation
    'auth_password' => 'Dieser Bereich ist geschützt. Bitte bestätige dein Passwort, bevor du fortfährst.',
    'Confirm' => 'Bestätigen',


    # Password Reset
    'Reset Password' => 'Passwort zurücksetzen',
    'Enter a new password' => 'Gib ein neues Passwort ein',


    # Test email
    'Test E-Mail' => 'Test-Email',


    # Email verification email
    'auth_thanks' => 'Danke für deine Registrierung! Bitte bestätige deine E-Mail-Adresse über den Link, den wir dir gerade geschickt haben. Du hast keine E-Mail bekommen? Sieh im Spam-Ordner nach oder fordere eine neue an.',
    'auth_verification' => 'Wir haben einen neuen Bestätigungslink an die E-Mail-Adresse geschickt, die du bei der Registrierung angegeben hast.',
    'Resend Verification Email' => 'Bestätigungsmail erneut senden',
    'Two-factor authentication' => 'Zwei-Faktor-Authentifizierung',
    'Two-factor setup created' => 'Die Zwei-Faktor-Authentifizierung ist vorbereitet. Scanne jetzt den QR-Code.',
    'Two-factor setup not initialized' => 'Die Zwei-Faktor-Authentifizierung ist nicht initialisiert.',
    'Invalid two-factor code' => 'Der eingegebene Zwei-Faktor-Code ist ungültig.',
    'Two-factor authentication enabled' => 'Zwei-Faktor-Authentifizierung wurde aktiviert.',
    'Two-factor authentication disabled' => 'Zwei-Faktor-Authentifizierung wurde deaktiviert.',
    'New recovery codes generated' => 'Neue Wiederherstellungscodes wurden erstellt.',
    'Recovery code used. Consider generating new codes' => 'Wiederherstellungscode verwendet. Erstelle am besten neue Codes.',
    'Enable two-factor authentication' => 'Zwei-Faktor-Authentifizierung aktivieren',
    'Disable two-factor authentication' => 'Zwei-Faktor-Authentifizierung deaktivieren',
    'Scan this QR code or use the setup key below' => 'Scanne diesen QR-Code oder verwende den Setup-Schlüssel:',
    'Setup Key' => 'Setup-Schlüssel',
    'Recovery Codes' => 'Wiederherstellungscodes',
    'Store these codes somewhere safe. Each code can be used once.' => 'Bewahre diese Codes an einem sicheren Ort auf. Jeder Code kann einmal verwendet werden.',
    'Confirm and enable' => 'Bestätigen und aktivieren',
    'Generate new recovery codes' => 'Neue Wiederherstellungscodes erzeugen',
    'Authentication code' => 'Authentifizierungscode',
    'Enter the code from your authenticator app or a recovery code' => 'Gib den Code aus deiner Authenticator-App oder einen Wiederherstellungscode ein.',
    'Verify' => 'Bestätigen',
    'Pending email change to' => 'Ausstehende E-Mail-Änderung zu',
    'Check your inbox to confirm the change' => 'Prüfe deinen Posteingang, um die Änderung zu bestätigen.',
    'Password must be at least 10 characters with uppercase and a number' => 'Mindestens 10 Zeichen, darunter ein Großbuchstabe und eine Zahl.',
    'Password updated successfully' => 'Passwort erfolgreich aktualisiert.',
    'Your email has been verified. Please log in to continue.' => 'Deine E-Mail-Adresse wurde bestätigt. Bitte logg dich ein, um fortzufahren.',
    'Link expired, please log in to get a new link.' => 'Link abgelaufen, bitte logg dich ein, um einen neuen Link zu erhalten.',
    'We sent a verification link to your new email address' => 'Wir haben einen Bestätigungslink an deine neue E-Mail-Adresse geschickt.',
    'We could not send a verification link to the new email address' => 'Der Bestätigungslink konnte nicht an die neue E-Mail-Adresse gesendet werden.',
    'The new email must be different' => 'Die neue E-Mail-Adresse muss sich von der aktuellen unterscheiden.',
    'Invalid or expired email change link' => 'Der Link zur E-Mail-Änderung ist ungültig oder abgelaufen.',
    'Email already in use' => 'Diese E-Mail-Adresse wird bereits verwendet.',
    'Email updated successfully' => 'E-Mail-Adresse erfolgreich aktualisiert.',
    'Current email address' => 'Aktuelle E-Mail-Adresse',
    'New email address' => 'Neue E-Mail-Adresse',
    'Email change description' => 'Deine aktuelle E-Mail-Adresse bleibt aktiv, bis du den Bestätigungslink in der neuen E-Mail anklickst.',
    'Email pending description' => 'Bis zur Bestätigung bleibt deine bisherige E-Mail-Adresse aktiv.',
    'Send verification link' => 'Bestätigungslink senden',
    'Profile email change daily limit exceeded' => 'Du kannst deine E-Mail-Adresse höchstens 4 Mal innerhalb von 24 Stunden ändern. Bitte versuche es später erneut.',
    'Profile password change daily limit exceeded' => 'Du kannst dein Passwort höchstens 4 Mal innerhalb von 24 Stunden ändern. Bitte versuche es später erneut.',
    'Two-factor daily limit exceeded' => 'Zu viele falsche Codes innerhalb von 24 Stunden. Bitte versuche es später erneut.',
    'Captcha validation failed' => 'Captcha-Überprüfung fehlgeschlagen. Bitte versuche es erneut.',
    'Enabled' => 'Aktiviert',
    'Disabled' => 'Deaktiviert',
    'Profile updated' => 'Profil aktualisiert.',
    'Current Password' => 'Aktuelles Passwort',
    'New Password' => 'Neues Passwort',


    /*
    |--------------------------------------------------------------------------
    | Styling Slide In
    |--------------------------------------------------------------------------
    |
    | resources/views/layouts/sidebar.blade.php
    |
    */

    'Settings' => 'Einstellungen',
    'Scheme' => 'Farbschema',
    'Auto' => 'Auto',
    'Dark' => 'Dunkel',
    'Light' => 'Hell',
    'Transparent' => 'Transparent',


    /*
    |--------------------------------------------------------------------------
    | Site customization
    |--------------------------------------------------------------------------
    |
    | resources/views/panel/site.blade.php
    |
    */

    'Home' => 'Startseite',
    'Add Link' => 'Block hinzufügen',
    'Personalization' => 'Personalisierung',
    'Links' => 'Blöcke',
    'Header helper' => 'Header: bedeckt den oberen Bereich deiner Seite und die obere Hälfte deines Profilbildes.',
    'Hero helper' => 'Hero: erscheint oben auf deiner Seite über Profilbild, Beschreibung und Icons.',
    'Upload image' => 'Bild hochladen',
    'Remove header image' => 'Entfernen',


    /*
    |--------------------------------------------------------------------------
    | Navbar
    |--------------------------------------------------------------------------
    |
    | resources/views/layouts/sidebar.blade.php
    |
    */
    
    'View Page' => 'Seite anzeigen',
    'shell.skip_to_content' => 'Zum Inhalt springen',
    'shell.menu' => 'Menü',
    'shell.menu_close' => 'Menü schließen',
    'shell.rail_collapse' => 'Leiste einklappen',
    'shell.rail_expand' => 'Leiste ausklappen',
    'home.share' => 'Teilen',
    'home.edit_blocks' => 'Blöcke bearbeiten',
    'home.manage_hubs' => 'Hubs verwalten',
    'home.your_page' => 'Deine Seite',
    'home.overview' => 'Überblick',
    'home.open' => ':count offen',
    'home.nothing_open' => 'Nichts offen',
    'home.row_publish' => 'Veröffentlicht',
    'home.row_legal' => 'Rechtstexte',
    'home.row_domain' => 'Eigene Domain',
    'home.row_domains' => 'Eigene Domains',
    'home.row_messages' => 'Neue Nachrichten',
    'home.row_plan' => 'Tarif',
    'home.yes' => 'Ja',
    'home.no' => 'Nein',
    'home.none' => 'Keine',
    'home.not_available' => 'Nicht abrufbar',
    'home.all_hubs' => 'Alle Hubs',
    'home.some_of' => ':some von :all',
    'home.ready_to_publish' => 'Bereit zum Veröffentlichen',
    'home.no_blocks' => 'Noch keine Blöcke',
    'home.legal_complete' => 'Vollständig',
    'home.legal_both' => 'Impressum und Datenschutz fehlen',
    'home.legal_imprint' => 'Impressum fehlt',
    'home.legal_privacy' => 'Datenschutz fehlt',
    'home.legal_hubs' => '{1} 1 Hub unvollständig|[2,*] :count Hubs unvollständig',
    'home.legal_drafts' => 'Fehlen nur bei Entwürfen',
    'home.domain_none' => 'Nicht eingerichtet',
    'home.domain_active' => 'Aktiv',
    'home.domain_waiting' => 'Noch nicht aktiv',
    'home.domains_active' => ':count aktiv',
    'home.domains_waiting' => ':count nicht aktiv',
    'home.new_count' => '{1} 1 neue|[2,*] :count neue',
    'home.payment_open' => 'Zahlung offen',
    'home.hubs_too_many' => '{1} 1 Hub zu viel|[2,*] :count Hubs zu viel',
    'home.plan_renews' => ':plan, verlängert sich am :date',
    'home.plan_ends' => ':plan, endet am :date',
    'home.plan_changes' => ':plan, wechselt am :date zu :next',
    'home.show_more' => 'Weitere anzeigen',
    'home.show_less' => 'Weniger',
    'home.all_hubs_link' => 'Alle Hubs',
    'home.shown' => ':shown von :total',
    'home.week' => 'Letzte 7 Tage',
    'home.week_all_hubs' => 'Letzte 7 Tage, alle Hubs',
    'home.views' => 'Aufrufe',
    'home.clicks' => 'Klicks',
    'home.click_rate' => 'Klickrate',
    'home.clicks_per_view' => 'Klicks je Aufruf',
    'home.last_week' => 'Vorwoche',
    'home.today' => 'heute',
    'home.so_far' => 'bis jetzt',
    'home.day' => 'Tag',
    'home.views_word' => '{1} Aufruf|[0,*] Aufrufe',
    'home.clicks_count' => '{1} 1 Klick|[0,*] :count Klicks',
    'home.views_per_day' => 'Aufrufe je Tag',
    'home.chart_label' => 'Aufrufe je Tag, mit den Pfeiltasten von Tag zu Tag',
    'home.more' => ':percent mehr',
    'home.less' => ':percent weniger',
    'home.same' => 'gleich viel',
    'home.more_since_last_week' => ':percent mehr als in der Vorwoche',
    'home.less_since_last_week' => ':percent weniger als in der Vorwoche',
    'home.same_since_last_week' => 'wie in der Vorwoche',
    'home.before' => 'davor :count',
    'home.no_numbers' => 'Noch keine Zahlen',
    'home.no_numbers_text' => 'Sobald deine Seite veröffentlicht ist, siehst du hier Aufrufe und Klicks.',
    'home.no_numbers_agency' => 'Sobald ein Hub veröffentlicht ist, siehst du hier Aufrufe und Klicks.',
    'home.no_views' => 'Noch keine Aufrufe',
    'home.no_views_text' => 'Teile deinen Link, zum Beispiel im Instagram-Profil oder als QR-Code auf der Theke.',
    'home.no_views_agency' => 'Teile die Links deiner Hubs, zum Beispiel im Instagram-Profil oder als QR-Code auf der Theke.',
    'home.unavailable' => 'Die Zahlen sind gerade nicht abrufbar.',
    'home.unavailable_with_messages' => 'Zahlen und neue Nachrichten sind gerade nicht abrufbar.',
    'home.unavailable_text' => 'Deine Seite ist davon nicht betroffen.',
    'home.unavailable_agency' => 'Deine Hubs sind davon nicht betroffen.',
    'home.retry' => 'Erneut versuchen',
    'home.top_links' => 'Meistgeklickte Links',
    'home.link' => 'Link',
    'home.no_clicks' => 'Noch keine Klicks.',
    'home.deleted_block' => 'Gelöschter Block',
    'home.sources' => 'Woher die Besuche kommen',
    'home.source' => 'Seite',
    'home.no_sources' => 'Bisher kam niemand über eine andere Seite.',
    'home.sources_from_basic' => 'Ab Basic siehst du auch, woher die Besuche kommen.',
    'home.see_plans' => 'Tarife ansehen',
    'home.compare' => 'Hubs im Vergleich',
    'home.hub' => 'Hub',
    'home.to_last_week' => 'Zur Vorwoche',
    'blocks.edit' => 'Block bearbeiten',
    'blocks.move_up' => 'Nach oben',
    'blocks.move_down' => 'Nach unten',
    'blocks.reload_icon' => 'Website-Symbol neu laden',
    'blocks.drag' => 'Zum Sortieren ziehen',
    'blocks.actions' => 'Aktionen',
    'blocks.position' => 'Position :position von :total',
    'blocks.sort_failed' => 'Die Reihenfolge konnte nicht gespeichert werden. Bitte versuche es erneut.',
    'blocks.auto_title' => 'Titel automatisch',
    'blocks.load_failed' => 'Der Block konnte nicht geladen werden',
    'hub.publish.panel_title' => 'Seitensichtbarkeit',
    'hub.publish.panel_description' => 'Steuere, ob Besucher diese Seite aufrufen können.',
    'hub.publish.status_unpublished' => 'Nicht veröffentlicht',
    'hub.publish.status_published' => 'Veröffentlicht',
    'hub.publish.confirm_publish_title' => 'Seite veröffentlichen?',
    'hub.publish.confirm_publish_body' => 'Deine Seite wird öffentlich sichtbar.',
    'hub.publish.confirm_unpublish_title' => 'Seite verstecken?',
    'hub.publish.confirm_unpublish_body' => 'Deine Seite wird für Besucher nicht mehr erreichbar.',
    'hub.publish.action_publish' => 'Veröffentlichen',
    'hub.publish.action_unpublish' => 'Verstecken',
    'hub.publish.only_visible_to_you' => 'Nur für dich sichtbar',
    'hub.publish.publish_here_hint' => 'Veröffentliche deine Seite :link.',
    'hub.publish.here_link_label' => 'hier',
    'hub.publish.not_available' => 'Diese Seite ist nicht verfügbar',
    'not_found.title' => 'Diese Seite gibt es nicht.',
    'not_found.text' => 'Die Adresse ist falsch geschrieben oder die Seite wurde entfernt.',
    'not_found.home' => 'Zur Startseite',
    'unknown_domain.title' => 'Unter dieser Adresse ist keine Seite erreichbar.',
    'unknown_domain.text' => 'Die Domain ist falsch geschrieben oder noch nicht aktiv.',
    'hub.publish.success_published' => 'Seite veröffentlicht.',
    'hub.publish.success_unpublished' => 'Seite versteckt.',
    'hub.publish.suspended' => 'Hub ist gesperrt',
    'hub.publish.error_unavailable' => 'Veröffentlichungs-Einstellungen sind noch nicht verfügbar. Bitte Migrationen ausführen.',
    'onboarding.title' => 'Erste Schritte',
    'onboarding.progress' => ':done von :total erledigt',
    'onboarding.done' => 'erledigt',
    'onboarding.step.avatar' => 'Profilbild hinzufügen',
    'onboarding.step.block' => 'Ersten Block hinzufügen',
    'onboarding.step.legal' => 'Impressum & Datenschutz ausfüllen',
    'onboarding.step.publish' => 'Seite veröffentlichen',
    'onboarding.completed_title' => 'Geschafft! Deine Seite ist online.',
    'onboarding.share_link' => 'Link teilen',
    'onboarding.close' => 'Schließen',
    'Share your profile' => 'Teile dein Profil',
    'Share your profile:' => 'Teile dein Profil:',
    'Text copied to clipboard!' => 'Text in die Zwischenablage kopiert!',
    'Error copying text:' => 'Fehler beim Kopieren des Textes:',
    'QR Code' => 'QR-Code',
    'Scan QR Code' => 'QR-Code scannen',

    # QR Code dropdown
    'Close' => 'Schließen',


    # User section in navbar
    'Verified user' => 'Verifizierter Benutzer',
    'Logout' => 'Ausloggen',


    /*
    |--------------------------------------------------------------------------
    | Button Editor
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/button-editor.blade.php
    |
    */

    'Button Editor' => 'Button-Editor',
    'Custom Button' => 'Benutzerdefinierter Button',
    'background' => 'Hintergrund',
    'Save' => 'Speichern',
    'Reset to default' => 'Zurücksetzen',
    'Prefix' => 'Präfix',
    'be.preview_title' => 'Beispiel',
    'be.text_color_hint' => 'Hinweis: Diese Farbe gilt auch für Icon und Rahmen.',
    'be.text_color_override' => 'Eigene Farbe',
    'be.background_color' => 'Hintergrundfarbe',
    'be.text_color_follows_accent' => 'Buttons übernehmen aktuell die Text- & Akzentfarbe',
    'be.text_color_follows_accent_link' => 'Im Design ändern',
    'be.global_style_note' => 'dieser Stil wird global auf benutzerdefinierte Links und Embed-Fallback-Links angewendet.',
    'be.template_button_defaults_hint' => 'Aktive Vorlage: :template. Wenn du den Button zurücksetzt und speicherst, wird der voreingestellte Button dieser Vorlage verwendet.',
    'be.template_button_locked_hint' => 'Die Vorlage „:template“ bringt ihre eigenen Buttons mit, die Vorschau zeigt sie. Dein eigener Button-Stil bleibt gespeichert und gilt wieder bei einer Vorlage mit anpassbaren Farben.',
    'be.template_change_link' => 'Andere Vorlage wählen',
    'be.text_color' => 'Textfarbe',
    'be.button_text_color_mode' => 'Button-Textfarbenmodus',
    'be.white' => 'Weiß',
    'be.black' => 'Schwarz',
    'be.custom' => 'Individuell',
    'be.gradient' => 'Verlauf',
    'be.color_1' => 'Farbe 1',
    'be.color_2' => 'Farbe 2',
    'be.color_3' => 'Farbe 3',
    'be.add_color_3' => 'Farbe 3 hinzufügen',
    'be.position' => 'Position',
    'be.direction.to_right' => 'Nach rechts',
    'be.direction.to_left' => 'Nach links',
    'be.direction.to_bottom' => 'Nach unten',
    'be.direction.to_top' => 'Nach oben',
    'be.direction.to_bottom_right' => 'Nach unten rechts',
    'be.direction.to_bottom_left' => 'Nach unten links',
    'be.direction.to_top_right' => 'Nach oben rechts',
    'be.direction.to_top_left' => 'Nach oben links',
    'Direction' => 'Richtung',
    'be.border' => 'Rahmen',
    'be.enable_border' => 'Rahmen aktivieren',
    'be.thickness' => 'Stärke',
    'be.radius' => 'Radius',


    /*
    |--------------------------------------------------------------------------
    | Edit Link Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/edit-link.blade.php
    |
    */

    'Edit' => 'Bearbeiten',
    'Select Block' => 'Block wählen',
    'Please complete all required fields before saving.' => 'Bitte fülle alle erforderlichen Felder aus, bevor du speicherst.',
    'Cancel' => 'Abbrechen',
    'Save and Add More' => 'Speichern & weiter',


    /*
    |--------------------------------------------------------------------------
    | Links Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/links.blade.php
    |
    */

    'My Links' => 'Meine Blöcke',
    'Add new Link' => 'Neuen Block hinzufügen',
    'No Link Added' => 'Du hast noch keine Blöcke hinzugefügt.',
    'Download' => 'Herunterladen',
    'Preview' => 'Vorschau:',
    'No compatible browser' => 'Dein Browser ist nicht kompatibel',
    'Page Icons' => 'Seitensymbole',
    'More platforms' => 'Weitere Plattformen',

    # Tooltips
    'Delete' => 'Löschen',
    
    'confirm_delete' => 'Möchtest du „:title“ wirklich löschen?',


    /*
    |--------------------------------------------------------------------------
    | "My Profile"/Appearance Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/page.blade.php
    |
    */

    'Profile Picture' => 'Logo/Profilbild',
    'Page URL' => 'Seiten-URL',
    'No page url notice' => 'Du hast noch keine Seiten-URL',
    'Display name' => 'Name',
    'Name' => 'Name',
    'Page Description' => 'Kurzbeschreibung',
    'Show checkmark' => 'Häkchen anzeigen',
    'disableverified' => 'Du bist ein verifizierter Benutzer. Hier kannst du das Häkchen auf deiner Seite ein- oder ausblenden.',
    'Show share button' => 'Teilen-Button anzeigen',
    'disablesharebutton' => 'Hier kannst du die Schaltfläche „Teilen“ auf deiner Seite ein- oder ausblenden.',
    'Open links in new tab' => 'Links in neuem Tab öffnen',
    'openlinksnewtab' => 'Links auf deiner Seite öffnen sich in einem neuen Tab statt im selben.',
    'page.show_profile_picture_title' => 'Logo auf Website anzeigen',
    'page.show_profile_picture_description' => 'Schalte das aus, wenn du das Logo auf deiner Seite ausblenden möchtest, ohne das hochgeladene Bild zu entfernen.',
    'page.profile_layout_title' => 'Anordnung von Logo, Titel & Beschreibung',
    'page.profile_layout_description' => 'Wähle zwischen Link in Bio mit Fokus auf das Logo, Business mit Fokus auf den Titel und Business Header mit Fokus auf die Beschreibung.',
    'page.profile_layout_standard' => 'Link in Bio (Fokus Logo)',
    'page.profile_layout_business' => 'Business (Fokus Titel)',
    'page.profile_layout_business_header_focus_description' => 'Business Header (Fokus Beschreibung)',
    'page.profile_layout_locked' => 'Diese Vorlage verwendet eine feste Kopfbereichs-Anordnung.',
    'page.business_hero_only_notice' => 'In Business-Layouts ist nur Hero verfügbar. Der Header-Modus ist deaktiviert.',
    'page.text_accent_color_title' => 'Text- & Akzentfarbe',
    'page.text_accent_color_description' => 'Legt die Farbe für Namen, Beschreibung, Footer-Links, Teilen-Button, Seiten-Icons sowie Text und Rahmen der Buttons fest.',
    'page.text_accent_color_mode_aria' => 'Text- und Akzentfarbenmodus',
    'page.text_accent_color_template' => 'Vorlagenfarbe',
    'page.text_accent_color_template_note' => 'Farbe dieser Vorlage:',
    'page.text_accent_color_needs_darker' => 'Diese Farbe ist auf dem Hintergrund schwer lesbar. Eine dunklere Farbe passt besser.',
    'page.text_accent_color_needs_lighter' => 'Diese Farbe ist auf dem Hintergrund schwer lesbar. Eine hellere Farbe passt besser.',
    'page.text_accent_color_needs_calmer_gradient' => 'Auf diesem Verlauf ist kaum eine Farbe überall gut lesbar. Zwei ähnlichere Verlaufsfarben helfen.',
    'page.template_header_image' => 'Kopfbild',
    'page.template_colors' => 'Farben und Buttons',
    'page.template_unsaved' => 'Noch nicht gespeichert',
    'saved.header' => 'Kopfbereich gespeichert.',
    'saved.page' => 'Seiteneinstellungen gespeichert.',
    'saved.design' => 'Design gespeichert.',
    'saved.buttons' => 'Button-Stil gespeichert.',
    'page.template_dialog_hint' => 'Nach der Auswahl auf der Seite prüfen und speichern.',
    'page.fixed_colors' => 'Feste Farben',
    'page.fixed_colors_hint' => 'Diese Vorlage bringt ihre eigenen Farben für Text und Buttons mit. Deine eigene Farbe bleibt gespeichert, du kannst sie bei einer Vorlage mit anpassbaren Farben wieder wählen.',
    'page.fixed_colors_text' => 'Text',
    'page.fixed_colors_buttons' => 'Buttons',
    'page.text_accent_color_scope_hint' => 'Gilt für Text, Icons, UI-Elemente und Buttons - eine abweichende Button-Farbe kannst du im Button-Editor wählen.',
    'page.custom_color' => 'Individuelle Farbe',
    'page.hide_branding_title' => 'Branding ausblenden',
    'page.hide_branding_description' => 'Blendet den Hinweis auf Wayvio in der Fußzeile dieser Seite aus. Agenturen zeigen dort sonst ihr eigenes Logo, falls eins hinterlegt ist.',
    'forms.tier_locked.basic' => 'Auf der Seite ausgeblendet. Das Kontaktformular gibt es ab Basic.',
    'Cookie settings' => 'Cookie-Einstellungen',
    'imprint.default_title' => 'Impressum',
    'imprint.country_germany' => 'Deutschland',
    'imprint.intro' => 'Angaben gemäß § 5 DDG',
    'imprint.group.provider' => 'Anbieter',
    'imprint.group.contact' => 'Kontakt',
    'imprint.group.legal' => 'USt-ID & weitere rechtliche Angaben',
    'imprint.represented_by' => 'Vertreten durch',
    'imprint.vat_id' => 'Umsatzsteuer-Identifikationsnummer',
    'imprint.business_id' => 'Wirtschafts-Identifikationsnummer',
    'imprint.register' => 'Register',
    'imprint.register_court' => 'Registergericht',
    'imprint.register_number' => 'Registernummer',
    'imprint.supervisory_authority' => 'Aufsichtsbehörde',
    'imprint.chamber' => 'Kammer',
    'imprint.professional_title' => 'Berufsbezeichnung',
    'imprint.professional_state' => 'Verliehen in',
    'imprint.professional_rules' => 'Berufsrechtliche Regelungen',
    'imprint.liquidation' => 'Abwicklung / Liquidation',
    'imprint.back_to_page' => '← Zurück zur Seite',
    'imprint.editor.notice_title' => 'Wichtiger Hinweis:',
    'imprint.editor.notice_intro' => 'Die vorgefertigten Impressum-Felder orientieren sich an',
    'imprint.editor.notice_link_text' => 'IHK Leipzig: Pflichtangaben im Internet - Die Impressumspflicht',
    'imprint.editor.notice_line1' => 'Es wird keine Haftung oder Garantie für Vollständigkeit und rechtliche Richtigkeit übernommen.',
    'imprint.editor.notice_line2' => 'Das Impressum wird von dir in eigener Verantwortung angelegt und gepflegt.',
    'imprint.editor.toggle.label' => 'Impressum auf meiner Seite anzeigen',
    'imprint.editor.toggle.warning' => 'Das Ausschalten ist nur zulässig, wenn du diese Seite rein privat betreibst, ohne geschäftsmäßigen Zweck. Sobald deine Website regelmäßig und geschäftsähnlich betrieben wird — auch ohne Gewinnabsicht — greift die Impressumspflicht (§ 5 DDG).',
    'imprint.editor.section.advanced' => 'Erweiterte Angaben',
    'imprint.editor.card.name' => 'Name',
    'imprint.editor.card.address' => 'Anschrift',
    'imprint.editor.card.contact' => 'Kontakt',
    'imprint.editor.card.contact_form' => 'Kontaktformular',
    'imprint.editor.card.vat' => 'Umsatzsteuer-ID',
    'imprint.editor.card.name_extended' => 'Name (erweitert)',
    'imprint.editor.card.register' => 'Registereintrag (optional)',
    'imprint.editor.card.supervisory' => 'Aufsicht & reglementierte Berufe (optional)',
    'imprint.editor.card.tax_company' => 'Steuer- und Unternehmensangaben (optional)',
    'imprint.editor.card.dispute_av' => 'Streitbeilegung & audiovisuelle Dienste (optional)',
    'imprint.editor.card.additional' => 'Flexibles Zusatzfeld (optional)',
    'imprint.editor.label.company_name' => 'Name des Unternehmens / Name',
    'imprint.editor.label.phone_optional' => 'Telefon',
    'imprint.editor.label.enable_imprint_contact_form' => 'Impressum-Kontaktformular aktivieren',
    'imprint.editor.label.vat_optional' => 'Umsatzsteuer-Identifikationsnummer (USt-IdNr.)',
    'imprint.editor.label.legal_form_optional' => 'Rechtsform (optional)',
    'imprint.editor.label.represented_by_optional' => 'Vertretungsberechtigte Person(en) (optional)',
    'imprint.editor.label.register_type' => 'Registerart / Registereintrag',
    'imprint.editor.label.register_court' => 'Registergericht',
    'imprint.editor.label.register_number' => 'Registernummer',
    'imprint.editor.label.supervisory_authority' => 'Zuständige Aufsichtsbehörde',
    'imprint.editor.label.chamber' => 'Zuständige Kammer',
    'imprint.editor.label.professional_title' => 'Berufsbezeichnung',
    'imprint.editor.label.professional_state' => 'Staat der Verleihung der Berufsbezeichnung',
    'imprint.editor.label.professional_rules' => 'Berufsrechtliche Regelungen / Verlinkung',
    'imprint.editor.label.business_id' => 'Wirtschafts-Identifikationsnummer',
    'imprint.editor.label.liquidation' => 'Abwicklung / Liquidation (bei AG, KGaA, GmbH)',
    'imprint.editor.label.adr_notice' => 'Hinweis zur alternativen Streitbeilegung',
    'imprint.editor.label.odr_url' => 'Link zur EU-Online-Streitbeilegung (ODR)',
    'imprint.editor.label.av_member_state' => 'Audiovisuelle Mediendienste: Sitzland / Mitgliedstaat',
    'imprint.editor.label.av_authority' => 'Audiovisuelle Mediendienste: zuständige Regulierungs- und Aufsichtsbehörde',
    'imprint.editor.label.additional_text' => 'Weitere rechtliche Angaben (Freitext)',
    'imprint.editor.hint.company_name_required' => 'Pflichtfeld für die Anbieterkennzeichnung.',
    'imprint.editor.hint.contact_minimum_two' => 'Nutze mindestens 2 Kontaktwege (z. B. E-Mail, Telefon oder Kontaktformular).',
    'imprint.editor.hint.contact_form_note' => 'Zeigt ein gesichertes Wayvio-Formular auf der öffentlichen Impressumsseite. Nachrichten erscheinen unter Forms. Verfügbar ab Basic; im Free-Tier ist das Formular nicht sichtbar.',
    'imprint.editor.placeholder.register_type' => 'z. B. Handelsregister, Vereinsregister',
    'legal.banner.title' => 'Rechtliches',
    'legal.banner.subtitle' => 'Impressum und Datenschutzerklärung getrennt verwalten.',
    'legal.banner.missing_data_notice' => 'Solange Pflichtangaben fehlen, werden Impressum bzw. Datenschutzerklärung nicht auf deiner Seite angezeigt.',
    'legal.banner.privacy_mandatory_notice' => 'Die Datenschutzerklärung muss aus Gründen der Rechtssicherheit in jedem Fall vollständig ausgefüllt sein.',
    'legal.status.live' => 'Live – wird angezeigt',
    'legal.status.not_shown' => 'Wird nicht angezeigt',
    'legal.hub_context_changed' => 'Du hast inzwischen den Hub gewechselt. Öffne Rechtliches für den aktiven Hub neu, bevor du speicherst.',
    'hub_unavailable' => 'Dieser Hub lässt sich nicht mehr bearbeiten, deshalb wurde nichts gespeichert. Öffne ihn unter „Hubs“ neu.',
    'legal.editor_unavailable' => 'Der Legal-Editor ist nicht verfügbar.',
    'legal.editor_logic_missing' => 'Die Legal-Editor-Logik wurde nicht gefunden.',
    'legal.imprint.saved' => 'Impressum wurde aktualisiert.',
    'legal.privacy.section_title' => 'Datenschutzerklärung',
    'legal.privacy.always_required_notice' => 'Die Datenschutzerklärung kann nicht ausgeschaltet werden und muss immer ausgefüllt sein.',
    'legal.privacy.disclaimer_title' => 'Hinweis:',
    'legal.privacy.disclaimer_text' => 'Wayvio stellt nur Vorlagen und technische Werkzeuge bereit. Für Vollständigkeit, Richtigkeit und Aktualität deiner Datenschutzerklärung bist du selbst verantwortlich. Wayvio leistet keine Rechtsberatung und übernimmt keine Haftung.',
    'legal.privacy.live_output' => 'Live-Ausgabe',
    'legal.privacy.layer1.title' => 'Verantwortliche Stelle und Kontaktdaten',
    'legal.privacy.layer1.description' => 'Trage hier die Pflichtangaben für den Verantwortlichen ein. Diese Daten werden automatisch in die Datenschutzerklärung übernommen.',
    'legal.privacy.layer1.sync_description' => 'Bei aktivem Schalter wird der Wert automatisch aus dem Impressum übernommen. Für abweichende Angaben den Schalter deaktivieren.',
    'legal.privacy.layer1.sync_from_imprint' => 'Aus dem Impressum übernehmen',
    'legal.privacy.layer1.source.imprint' => 'Quelle: Impressum',
    'legal.privacy.layer1.source.custom' => 'Quelle: Eigener Wert',
    'legal.privacy.layer1.label.controller_name' => 'Name / Firma *',
    'legal.privacy.layer1.label.street' => 'Straße und Hausnummer',
    'legal.privacy.layer1.label.postal_code' => 'PLZ',
    'legal.privacy.layer1.label.city' => 'Ort',
    'legal.privacy.layer1.label.country' => 'Land',
    'legal.privacy.layer1.label.email' => 'E-Mail *',
    'legal.privacy.layer1.label.phone_optional' => 'Telefon (optional)',
    'legal.privacy.layer1.label.dpo_name_optional' => 'Datenschutzbeauftragter Name (optional)',
    'legal.privacy.layer1.label.dpo_contact_optional' => 'Datenschutzbeauftragter Kontakt (optional)',
    'legal.privacy.layer1.action.save' => 'Angaben speichern',
    'legal.privacy.layer1.saved' => 'Datenschutz-Angaben gespeichert.',
    'legal.privacy.layer2.title' => 'Datenschutzerklärung bearbeiten',
    'legal.privacy.layer2.description' => 'Passe den Text an dein Angebot an und prüfe die Vorschau. Mit „Vorlage neu erzeugen“ setzt du auf den aktuellen Standard zurück.',
    'legal.privacy.layer2.notice_title' => 'Abschnitt 1 wird automatisch erzeugt.',
    'legal.privacy.layer2.notice_text' => 'Name, Adresse, E-Mail und optional Telefon kommen aus „Verantwortliche Stelle und Kontaktdaten“. Bei aktivem Schalter gilt der Impressumswert, sonst der dort gespeicherte eigene Wert.',
    'legal.privacy.layer2.notice_cta' => 'Abschnitt 1 jetzt bearbeiten',
    'legal.privacy.layer2.label.privacy_text' => 'Datenschutzerklärung',
    'legal.privacy.layer2.label.privacy_text_section2' => 'Datenschutzerklärung ab Abschnitt 2',
    'legal.privacy.layer2.action.save' => 'Text speichern',
    'legal.privacy.layer2.action.regenerate' => 'Vorlage neu erzeugen',
    'legal.privacy.layer2.saved' => 'Datenschutzerklärung gespeichert.',
    'legal.privacy.layer2.regenerated' => 'Datenschutz-Vorlage neu erzeugt.',
    'legal.privacy.layer3.title' => 'Embed-Dienste festlegen',
    'legal.privacy.layer3.description' => 'Lege fest, ob der Embed-Abschnitt automatisch von Wayvio gepflegt wird oder ob du ihn selbst übernimmst. Bei Option A wird der Embed-Abschnitt automatisch eingefügt und kann in der Live-Ausgabe eingesehen werden. Das ist der letzte Schritt vor der Veröffentlichung.',
    'legal.privacy.layer3.option.auto' => 'Option A - Automatisch (zentral gepflegter Embed-Abschnitt)',
    'legal.privacy.layer3.option.self' => 'Option B - Selbst verantwortlich (inkl. Änderungen bei Embed-Diensten, Technik und Rechtslage)',
    'legal.privacy.layer3.self_ack' => 'Ich bestätige, dass ich bei Option B die Vollständigkeit selbst sicherstelle.',
    'legal.privacy.layer3.self_ack_required' => 'Bitte bestätige den Hinweis bei „Selbst verantwortlich“.',
    'legal.privacy.layer3.action.save' => 'Einstellungen speichern',
    'legal.privacy.layer3.saved' => 'Embed-Einstellungen gespeichert.',
    'legal.privacy.action.save_all' => 'Datenschutzerklärung speichern',
    'legal.privacy.saved_all' => 'Datenschutzerklärung gespeichert.',
    'legal.privacy.layer2.locale_hint' => 'Der Text wird in deiner aktuellen Kontosprache gespeichert. Nach einem Sprachwechsel „Vorlage neu erzeugen" klicken.',
    'legal.privacy.preview_rule' => 'Vorschau-Regel: Abschnitt 1 wird immer automatisch aus den Kontaktdaten erzeugt.',


    /*
    |--------------------------------------------------------------------------
    | Personal Settings Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/profile.blade.php
    |
    */

    'Account Settings' => 'Kontoeinstellungen',
    'Language preference' => 'Spracheinstellungen',
    'Language preference description' => 'Wähle die Sprache für dein Konto. Bei „Automatisch“ wird die Browsersprache verwendet.',
    'Automatic (browser)' => 'Automatisch (Browser)',
    'English' => 'Englisch',
    'German' => 'Deutsch',
    'Language updated successfully' => 'Sprache erfolgreich aktualisiert.',
    'Current Plan' => 'Aktueller Plan',
    'Expires' => 'Läuft ab',
    'Active' => 'Aktiv',
    'In grace period' => 'In der Schonfrist',
    'Expired' => 'Abgelaufen',
    'Free' => 'Kostenlos',
    'No expiry (free or lifetime)' => 'Kein Ablaufdatum (kostenlos oder lebenslang)',
    'Change password' => 'Passwort ändern',
    'Export all data' => 'Alle Daten exportieren',
    'Delete your account' => 'Konto löschen',
    'Delete account' => 'Konto löschen',
    'Delete account description' => 'Das löscht dein Konto und alle zugehörigen Daten dauerhaft. Zur Bestätigung brauchst du dein aktuelles Passwort.',
    'Delete account export note' => 'wenn du vor dem Löschen noch eine Sicherung herunterladen möchtest.',
    'Delete account popup title' => 'Konto endgültig löschen?',
    'Delete account popup subscription warning' => 'Alle bestehenden Abos werden sofort gekündigt.',
    'Delete account popup refund warning' => 'Bereits gezahlte Beträge werden nicht erstattet. Ein rechtzeitiger Widerruf gilt trotzdem.',
    'Delete account popup access warning' => 'Nach dem Löschen ist kein weiterer Zugriff auf das Konto möglich.',
    'Delete account popup data warning' => 'Alle zugehörigen Kontodaten werden dauerhaft gelöscht.',
    'Type DELETE to confirm' => 'Gib DELETE zur Bestätigung ein',
    'Delete account two-factor description' => 'Bei aktivierter Zwei-Faktor-Authentifizierung ist zusätzlich ein aktueller Code oder ein Wiederherstellungscode erforderlich.',
    'You may only delete your own account' => 'Du kannst nur dein eigenes Konto löschen.',
    'This account cannot be deleted' => 'Dieses Konto kann nicht gelöscht werden.',
    'We could not delete your account right now' => 'Dein Konto konnte gerade nicht gelöscht werden. Bitte versuche es erneut.',
    
    # Alerts
    
    'page_name.required' => 'Gib einen Namen für deine Seite ein.',
    'page_name.taken' => 'Dieser Name ist bereits vergeben.',
    'page_name.reserved' => 'Dieser Name ist reserviert. Bitte wähle einen anderen.',
    'page_name.characters' => 'Erlaubt sind Buchstaben, Zahlen, Bindestrich und Unterstrich, keine Leerzeichen.',
    'page_name.characters_with_dot' => 'Erlaubt sind Buchstaben, Zahlen, Punkt, Bindestrich und Unterstrich, keine Leerzeichen.',
    'page_name.too_long' => 'Der Name darf höchstens :max Zeichen lang sein.',
    'page_name.unchecked' => 'Der Name lässt sich gerade nicht prüfen. Er wird beim Absenden geprüft.',
    'The selected file must be an image' => 'Die ausgewählte Datei muss ein Bild sein.',
    'The image must be' => 'Unterstützte Formate:',
    'Agency logo' => 'Agentur-Logo',
    'Hero/header image' => 'Hero/Header-Bild',
    'upload.limit.notice' => 'Limit: max. :size MB, max. :width x :height px.',
    'upload.validation.max' => ':label darf :size MB nicht überschreiten.',
    'upload.validation.dimensions' => ':label darf maximal :width x :height px haben.',
    'upload.request.too_large' => 'Der Upload ist zu groß. Bitte halte die angegebenen Grenzen ein (je nach Bildtyp bis :size MB).',


    /*
    |--------------------------------------------------------------------------
    | Themes Page
    |--------------------------------------------------------------------------
    |
    | resources/views/studio/theme.blade.php
    |
    */

    'Select a theme' => 'Design',
    'Select theme' => 'Vorlage wählen',
    'Template' => 'Vorlage',
    'Background image' => 'Hintergrundbild',
    'No image selected' => 'Kein Bild ausgewählt',
    'Remove background' => 'Hintergrund entfernen',
    'Solid color' => 'Einfarbig',
    'Solid background color' => 'Einfarbige Hintergrundfarbe',
    'iPhone edge color' => 'iPhone Randfarbe',
    'iPhone edge color helper' => 'Auf iPhones oben und unten im Browser sichtbar, auf Desktops unsichtbar.',
    'Image helper text' => 'Uploads bleiben privat und erscheinen im Seitenhintergrund.',
    'Enable gradient' => 'Verlauf aktivieren',
    'Transparent overlay' => 'Transparente Überlagerung',
    'Overlay color' => 'Überlagerungsfarbe',
    'Overlay opacity' => 'Deckkraft der Überlagerung',
    'Overlay helper text' => 'Legt eine halbtransparente Farbe über das Hintergrundbild, z. B. für bessere Lesbarkeit.',
    'Loading...' => 'Wird geladen...',


    /*
    |--------------------------------------------------------------------------
    | Edit User Page
    |--------------------------------------------------------------------------
    |
    | resources/views/panel/edit-user.blade.php
    |
    */
    
    'Role' => 'Rolle',


    /*
    |--------------------------------------------------------------------------
    | Links Page
    |--------------------------------------------------------------------------
    |
    | resources/views/panel/links.blade.php
    |
    */

    'Title' => 'Titel',


    /*
    |--------------------------------------------------------------------------
    | Config Page
    |--------------------------------------------------------------------------
    |
    | resources/views/components/config/
    | resources/views/panel/config-editor.blade.php
    |
    */


    'Language' => 'Sprache',


    /*
    |--------------------------------------------------------------------------
    | Installer
    |--------------------------------------------------------------------------
    |
    | resources/views/installer/installer.blade.php
    |
    */

    # Title Tag
    'Wayvio setup' => 'Wayvio-Setup',

    'Setup Wayvio' => 'Wayvio einrichten',
    'Welcome to the setup for Wayvio!' => 'Willkommen beim Setup für Wayvio!',
    'This setup will:' => 'Dieses Setup wird:',
    'Check the server dependencies' => '1. Serverabhängigkeiten prüfen',
    'Setup the database' => '2. Datenbank einrichten',
    'Create the admin user' => '3. Admin-Konto erstellen',
    'Configure the app' => '4. App konfigurieren',
    'Choose a language' => 'Wähle eine Sprache',
    'setup.disclaimer' => 'Es gelten unsere',
    'Terms and Conditions' => 'Allgemeinen Geschäftsbedingungen',

    'Next' => 'Weiter',
    'Yes' => 'Ja',
    'No' => 'NEIN',
    'Finish setup' => 'Einrichtung abschließen',

    'Setup failed' => 'Die Einrichtung ist fehlgeschlagen',
    'An error has occured. Please try again' => 'Ein Fehler ist aufgetreten. Bitte versuche es erneut.',
    'Depending on your database type:' => 'Je nach Datenbanktyp:',
    'Try again' => 'Erneut versuchen',

    'Dependency check' => 'Abhängigkeitsprüfung',
    'Required PHP modules:' => 'Erforderliche PHP-Module:',

    'Select a database type' => 'Wähle einen Datenbanktyp',
    'Under most circumstances, we recommend using SQLite' => 'In den meisten Fällen empfehlen wir die Verwendung von SQLite.',
    'MySQL requires a separate, empty MySQL database' => 'MySQL erfordert eine separate, leere MySQL-Datenbank.',

    'Database type:' => 'Datenbanktyp:',
    'Database host:' => 'Datenbankhost:',
    'Database port:' => 'Datenbankport:',
    'Database name:' => 'Name der Datenbank:',
    'Database username:' => 'Datenbankbenutzername:',
    'Database password:' => 'Datenbankpasswort:',

    'Create an admin account' => 'Erstelle ein Administratorkonto.',
    'Admin email:' => 'Admin-E-Mail:',
    'Admin password:' => 'Administrator-Passwort:',
    'Handle:' => 'Handle:',
    'Name:' => 'Name:',

    'Configure your page' => 'Konfiguriere deine Seite',
    'Enable registration:' => 'Registrierung aktivieren:',
    'Enable email verification:' => 'E-Mail-Bestätigung aktivieren:',
    'Set your page as Home Page' => 'Deine Seite als Startseite festlegen',
    'This will move the Home Page to /home' => 'Dadurch wird die Startseite nach /home verschoben',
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
    'Update Wayvio' => 'Wayvio aktualisieren',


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
    'block.title.predefined' => 'Link im Marken-Design',
    'block.description.predefined' => 'Website aus der Liste wählen. Der Button übernimmt automatisch Logo und Farben, z. B. von Instagram.',

    # link
    'block.title.link' => 'Link im eigenen Design',
    'block.description.link' => 'Beliebiger Link. Der Button nutzt deinen Button-Stil aus Vorlage oder Button-Editor.',

    # vcard
    'block.title.vcard' => 'vCard',
    'block.description.vcard' => 'Eine digitale Visitenkarte, die Besucher mit einem Tippen in ihren Kontakten speichern.',

    # email
    'block.title.email' => 'E-Mail-Adresse',
    'block.description.email' => 'Füge eine E-Mail-Adresse hinzu. Ein Klick öffnet eine neue Nachricht im E-Mail-Programm.',

    # telephone
    'block.title.telephone' => 'Telefonnummer',
    'block.description.telephone' => 'Füge eine Telefonnummer hinzu. Ein Klick startet einen Anruf.',

    # heading
    'block.title.heading' => 'Überschrift',
    'block.description.heading' => 'Gliedere deine Blöcke mit Überschriften in Gruppen.',

    # spacer
    'block.title.spacer' => 'Abstandshalter',
    'block.description.spacer' => 'Füge Abstand zwischen zwei Blöcken ein. Du bestimmst, wie viel.',

    # text
    'block.title.text' => 'Text',
    'block.description.text' => 'Füge deiner Seite Text hinzu, der nicht anklickbar ist.',

    # opening_hours
    'block.title.opening_hours' => 'Öffnungszeiten',
    'block.description.opening_hours' => 'Deine Öffnungszeiten, übersichtlich gruppiert.',

    'opening_hours.aria_label' => 'Öffnungszeiten',
    'opening_hours.closed' => 'Geschlossen',

    'opening_hours.day.monday' => 'Montag',
    'opening_hours.day.tuesday' => 'Dienstag',
    'opening_hours.day.wednesday' => 'Mittwoch',
    'opening_hours.day.thursday' => 'Donnerstag',
    'opening_hours.day.friday' => 'Freitag',
    'opening_hours.day.saturday' => 'Samstag',
    'opening_hours.day.sunday' => 'Sonntag',

    'opening_hours.day_short.monday' => 'Mo',
    'opening_hours.day_short.tuesday' => 'Di',
    'opening_hours.day_short.wednesday' => 'Mi',
    'opening_hours.day_short.thursday' => 'Do',
    'opening_hours.day_short.friday' => 'Fr',
    'opening_hours.day_short.saturday' => 'Sa',
    'opening_hours.day_short.sunday' => 'So',

    'opening_hours.editor.internal_title' => 'Interner Name (nur für die Übersicht)',
    'opening_hours.editor.internal_title_placeholder' => 'z. B. Öffnungszeiten',
    'opening_hours.editor.internal_title_hint' => 'Nur für die Übersicht.',
    'opening_hours.editor.group_days' => 'Gleiche Tage zusammenfassen',
    'opening_hours.editor.days_heading' => 'Wochentage',
    'opening_hours.editor.open_toggle' => 'Geöffnet / Geschlossen',
    'opening_hours.editor.open' => 'Geöffnet',
    'opening_hours.editor.closed' => 'Geschlossen',
    'opening_hours.editor.from' => 'Von',
    'opening_hours.editor.to' => 'Bis',
    'opening_hours.editor.add_break' => 'Pause hinzufügen',
    'opening_hours.editor.remove_break' => 'Pause entfernen',
    'opening_hours.editor.time_validation' => 'Zeit fehlt oder ungültig.',
    'opening_hours.editor.range_validation' => 'Die Schließzeit muss nach der Öffnungszeit liegen.',
    'opening_hours.editor.open_day_requires_slot' => 'Für geöffnete Tage ist mindestens ein gültiger Zeitslot erforderlich.',

    # hub_contact_form
    'hub_contact_form.editor.internal_title' => 'Interner Name (nur für die Übersicht)',
    'hub_contact_form.editor.internal_title_placeholder' => 'z. B. Kontaktformular Startseite',
    'hub_contact_form.editor.internal_title_hint' => 'Nur für die Übersicht.',
    'hub_contact_form.editor.public_title' => 'Titel im Formular',
    'hub_contact_form.editor.public_title_hint' => 'Wird im Formular angezeigt.',
    'hub_contact_form.editor.description_hint' => 'Kurze Beschreibung.',
    'hub_contact_form.editor.clean_border' => 'Rahmenstärke',
    'hub_contact_form.editor.clean_border_hint' => 'Nur beim Stil „Schlicht“. 0 px = kein Rahmen.',

    # custom blocks
    'block.title.gastro_service' => 'Leistungen',
    'block.description.gastro_service' => 'Eine Liste für Speisen, Produkte oder Leistungen, auf Wunsch mit Preisen.',
    'block.title.hub_contact_form' => 'Kontaktformular',
    'block.description.hub_contact_form' => 'Besucher schreiben dir direkt auf deiner Seite. Die Nachrichten findest du im Dashboard unter „Formulare“.',
    'block.title.separator' => 'Trennlinie',
    'block.description.separator' => 'Eine Linie zwischen zwei Blöcken.',
    'block.title.smart_embed' => 'Externe Inhalte',
    'block.description.smart_embed' => 'Inhalte von YouTube, Spotify, Google Maps und anderen. Sie laden erst, wenn Besucher zustimmen.',
    'block.title.social_proof' => 'Kundenbewertungen',
    'block.description.social_proof' => 'Bewertungen deiner Kunden, ohne Skripte von anderen Anbietern.',
    'block.title.usp_cards' => 'Vorteile',
    'block.description.usp_cards' => 'Bis zu drei Gründe, die für dich sprechen, jeder mit Symbol.',

    'common.internal_title' => 'Interner Name (nur für die Übersicht)',
    'common.internal_title_hint' => 'Nur für die Übersicht.',
    'common.visual_style' => 'Stil',
    'common.visual_style_hint' => 'Schlicht: ohne Karte, direkt auf dem Hintergrund. Getönt: leicht durchscheinende Karte. Kräftig: feste Karte mit Rahmen.',
    'common.style.clean' => 'Schlicht',
    'common.style.glass' => 'Getönt',
    'common.style.bold' => 'Kräftig',
    'common.no_settings' => 'Dieser Block hat keine Einstellungen. Du musst ihn nur speichern.',
    'common.use_button_style' => 'Meinen Button-Stil übernehmen',
    'common.use_button_style_hint' => 'Übernimmt deinen Button-Stil für diesen Block. Hat die aktive Vorlage feste Farben, gilt deren Button.',
    'common.remove' => 'Entfernen',
    'common.title' => 'Titel',
    'common.name' => 'Name',
    'common.description_optional' => 'Beschreibung (optional)',
    'common.icon' => 'Icon',
    'common.example' => 'Beispiel',
    'common.example_cappuccino' => 'z. B. Cappuccino',
    'common.example_why_choose_us' => 'z. B. Warum wir?',
    'common.example_fast_launch' => 'z. B. Schneller Start',

    'gastro_service.editor.internal_title_placeholder' => 'z. B. Speisekarte',
    'gastro_service.editor.items' => 'Einträge',
    'gastro_service.editor.item' => 'Eintrag',
    'gastro_service.editor.add_item' => 'Eintrag hinzufügen',
    'gastro_service.editor.description_placeholder' => 'z. B. mit Hafermilch erhältlich',
    'gastro_service.editor.price_optional' => 'Preis (optional)',
    'gastro_service.editor.price_hint' => 'Erlaubt: 4,90, 12.50 oder "ab 9 €"',
    'gastro_service.editor.price_placeholder' => 'z. B. 4,90 oder ab 9 €',
    'gastro_service.editor.badges' => 'Kennzeichnungen',
    'gastro_service.badge.vegan' => 'Vegan',
    'gastro_service.badge.organic' => 'Bio',
    'gastro_service.badge.spicy' => 'Scharf',
    'gastro_service.badge.new' => 'Neu',

    'social_proof.editor.notice' => 'Achte darauf, dass du die Einwilligung zur Namensnennung hast. Im Zweifel nur Initialen nutzen.',
    'social_proof.editor.internal_title_placeholder' => 'z. B. Kundenstimmen',
    'social_proof.editor.testimonials' => 'Bewertungen',
    'social_proof.editor.testimonial' => 'Bewertung',
    'social_proof.editor.add_testimonial' => 'Bewertung hinzufügen',
    'social_proof.editor.name_placeholder' => 'z. B. M. K.',
    'social_proof.editor.rating' => 'Sterne (1 bis 5)',
    'social_proof.editor.review_text' => 'Bewertungstext',
    'social_proof.editor.review_placeholder' => 'z. B. Sehr professioneller Service und schnelle Kommunikation.',
    'social_proof.aria_label' => 'Kundenbewertungen',
    'social_proof.stars' => ':rating von 5 Sternen',
    'social_proof.swipe' => 'Wischen für weitere Bewertungen.',

    'usp_cards.editor.cards_max_3' => 'Vorteile (höchstens 3)',
    'usp_cards.editor.add_card' => 'Vorteil hinzufügen',
    'usp_cards.editor.card' => 'Vorteil',
    'usp_cards.editor.benefit_hint' => 'Ein kurzer Satz zum Vorteil',
    'usp_cards.aria_label' => 'Vorteile',
    'usp_cards.icon.bolt' => 'Blitz',
    'usp_cards.icon.shield' => 'Schild',
    'usp_cards.icon.check' => 'Häkchen',
    'usp_cards.icon.star' => 'Stern',
    'usp_cards.icon.heart' => 'Herz',
    'usp_cards.icon.rocket' => 'Rakete',
    'usp_cards.icon.lightning' => 'Blitz, kräftig',
    'usp_cards.icon.shield_check' => 'Schild mit Häkchen',
    'usp_cards.icon.growth' => 'Wachstum',
    'usp_cards.icon.award' => 'Auszeichnung',
    'usp_cards.example.title_1' => 'Schnell startklar',
    'usp_cards.example.description_1' => 'In wenigen Minuten eingerichtet, Schritt für Schritt.',
    'usp_cards.example.title_2' => 'Sicher und geschützt',
    'usp_cards.example.description_2' => 'Sichere Voreinstellungen und ein stabiler Betrieb.',
    'usp_cards.example.title_3' => 'Immer erreichbar',
    'usp_cards.example.description_3' => 'Zuverlässig für alle, die vorbeischauen.',

    'hub_contact_form.editor.default_title' => 'Kontakt',
    'hub_contact_form.editor.description' => 'Kurze Beschreibung',

    'smart_embed.editor.external_url' => 'Externe URL',
    'smart_embed.editor.service' => 'Dienst',
    'smart_embed.editor.internal_title_placeholder' => 'z. B. Produktvideo',
    'smart_embed.service.youtube' => 'YouTube',
    'smart_embed.service.instagram' => 'Instagram',
    'smart_embed.service.google_maps' => 'Google Maps',
    'smart_embed.service.spotify' => 'Spotify',
    'smart_embed.service.calendly' => 'Calendly',
    'smart_embed.service.tally' => 'Tally',
    'smart_embed.service.gumroad' => 'Gumroad',
    'smart_embed.service.kit' => 'Kit',
    'smart_embed.service.resmio_booking' => 'Resmio - Buchung',
    'smart_embed.service.resmio_menu' => 'Resmio - Speisekarte',
    'smart_embed.title' => ':service-Inhalt',
    'smart_embed.name.resmio_booking' => 'Resmio Buchung',
    'smart_embed.name.resmio_menu' => 'Resmio Speisekarte',
    'smart_embed.placeholder_consent' => 'Externer Inhalt von :service. Zur Aktivierung ist Ihre Zustimmung erforderlich.',
    'smart_embed.placeholder_auto' => 'Externer Inhalt von :service. Wird automatisch geladen, sobald der Block sichtbar ist.',
    'smart_embed.open_external' => ':title extern öffnen',
    'smart_embed.load' => 'Inhalt laden',
    'smart_embed.original' => 'Zum Original',
    'smart_embed.no_script' => 'JavaScript ist deaktiviert. Bitte öffnen Sie den Inhalt im neuen Tab.',
    'smart_embed.no_script_link' => 'Inhalt extern öffnen',
    'smart_embed.unavailable' => 'Dieser Embed-Inhalt ist aktuell nicht verfügbar.',
    'smart_embed.loading' => 'Wird geladen …',
    'consent.title' => 'Externe Medien nur nach Zustimmung',
    'consent.description' => 'Ohne Einwilligung bleiben externe Inhalte als normale Links sichtbar.',
    'consent.reject_all' => 'Alle ablehnen',
    'consent.accept_all' => 'Alle akzeptieren',
    'consent.adjust' => 'Auswahl anpassen',
    'consent.confirm' => 'Auswahl bestätigen',
    'consent.privacy_details' => 'Datenschutzdetails',
    'consent.used' => 'Auf dieser Seite genutzt: :providers',
    'consent.saved_at' => 'Gespeichert am :time. Version: :version.',
    'consent.unknown_time' => 'unbekannt',
    'consent.all_enabled' => 'Alle externen Medien aktiviert.',
    'consent.all_disabled' => 'Alle externen Medien deaktiviert.',
    'consent.saved' => 'Auswahl gespeichert.',
    'consent.withdrawn' => 'Einwilligung widerrufen. Bitte neue Auswahl treffen.',

    'link.editor.use_custom_icon' => 'Eigenes Icon verwenden',
    'link.editor.mark_18' => 'Als 18+ markieren',
    'footer.adult_note' => 'Diese Seite gehört nicht zu den verlinkten Inhalten und externen Seiten. Links mit dem Zeichen 18+ können Inhalte enthalten, die für Personen unter 18 Jahren nicht geeignet sind.',
    'link.adults_only' => 'Nur für Erwachsene',
    'link.editor.choose_icon' => 'Icon wählen',

    // Icon picker: category headings, search and empty state
    'link.icon.group.basics' => 'Standard',
    'link.icon.group.contact' => 'Kontakt & Kommunikation',
    'link.icon.group.appointments' => 'Termine & Öffnungszeiten',
    'link.icon.group.shop' => 'Shop & Business',
    'link.icon.group.media' => 'Medien & Kreativ',
    'link.icon.group.food' => 'Essen & Trinken',
    'link.icon.group.health' => 'Gesundheit & Sport',
    'link.icon.group.nature' => 'Natur & Tiere',
    'link.icon.group.travel' => 'Reise & Ort',
    'link.icon.group.documents' => 'Dokumente & Dateien',
    'link.icon.group.knowledge' => 'Wissen & Auszeichnungen',
    'link.icon.group.tech' => 'Technik & Sicherheit',
    'link.icon.search_placeholder' => 'Icon suchen …',
    'link.icon.no_results' => 'Keine Icons gefunden. Versuche einen anderen Suchbegriff.',

    'link.icon.auto' => 'Automatisch (Standard/Favicon)',
    'link.icon.external_link' => 'Externer Link',
    'link.icon.link' => 'Link',
    'link.icon.website' => 'Website',
    'link.icon.profile' => 'Profil',
    'link.icon.email' => 'E-Mail',
    'link.icon.phone' => 'Telefon',
    'link.icon.chat' => 'Chat',
    'link.icon.play' => 'Abspielen',
    'link.icon.music' => 'Musik',
    'link.icon.photo' => 'Foto',
    'link.icon.video' => 'Video',
    'link.icon.shop' => 'Shop',
    'link.icon.payment' => 'Zahlung',
    'link.icon.support' => 'Support',
    'link.icon.featured' => 'Empfohlen',
    'link.icon.book' => 'Buch',
    'link.icon.news' => 'News',
    'link.icon.event' => 'Termin',
    'link.icon.location' => 'Ort',
    'link.icon.download' => 'Download',
    'link.icon.document' => 'Dokument',
    'link.icon.launch' => 'Rakete',
    'link.icon.ideas' => 'Ideen',
    'link.icon.business' => 'Business',
    'link.icon.education' => 'Bildung',
    'link.icon.gaming' => 'Gaming',
    'link.icon.audio' => 'Audio',
    'link.icon.code' => 'Code',
    'link.icon.share' => 'Teilen',
    'link.icon.info' => 'Info',
    'link.icon.help' => 'Hilfe',
    'link.icon.secure' => 'Sicher',

    // Social & community
    'link.icon.community' => 'Community',
    'link.icon.comments' => 'Kommentare',
    'link.icon.messenger' => 'Messenger',
    'link.icon.like' => 'Gefällt mir',
    'link.icon.hashtag' => 'Hashtag',
    'link.icon.mention' => 'Erwähnung',
    'link.icon.send' => 'Senden',
    'link.icon.notification' => 'Benachrichtigung',
    'link.icon.partner' => 'Partner',

    // Shop & business
    'link.icon.shopping_bag' => 'Einkaufstasche',
    'link.icon.offer' => 'Angebot',
    'link.icon.prices' => 'Preise',
    'link.icon.gift' => 'Geschenk',
    'link.icon.shipping' => 'Versand',
    'link.icon.package' => 'Paket',
    'link.icon.invoice' => 'Rechnung',
    'link.icon.statistics' => 'Statistik',
    'link.icon.company' => 'Unternehmen',
    'link.icon.catalog' => 'Katalog',
    'link.icon.tickets' => 'Tickets',

    // Food & gastro
    'link.icon.restaurant' => 'Restaurant',
    'link.icon.cafe' => 'Café',
    'link.icon.pizza' => 'Pizza',
    'link.icon.burger' => 'Burger',
    'link.icon.food' => 'Essen',
    'link.icon.celebration' => 'Feier',
    'link.icon.drinks' => 'Getränke',

    // Health, sport & nature
    'link.icon.fitness' => 'Fitness',
    'link.icon.health' => 'Gesundheit',
    'link.icon.running' => 'Laufen',
    'link.icon.wellness' => 'Wellness',
    'link.icon.medical' => 'Medizin',
    'link.icon.nature' => 'Natur',
    'link.icon.sustainability' => 'Nachhaltigkeit',
    'link.icon.animals' => 'Tiere',

    // Creative & media
    'link.icon.art' => 'Kunst',
    'link.icon.design' => 'Design',
    'link.icon.microphone' => 'Mikrofon',
    'link.icon.podcast' => 'Podcast',
    'link.icon.film' => 'Film',
    'link.icon.image' => 'Bild',
    'link.icon.band' => 'Band',
    'link.icon.writing' => 'Schreiben',
    'link.icon.hairdresser' => 'Friseur',

    // Travel & location
    'link.icon.travel' => 'Reisen',
    'link.icon.map' => 'Karte',
    'link.icon.discover' => 'Entdecken',
    'link.icon.directions' => 'Route',
    'link.icon.car' => 'Auto',
    'link.icon.bike' => 'Fahrrad',
    'link.icon.accommodation' => 'Unterkunft',
    'link.icon.trip' => 'Ausflug',
    'link.icon.home' => 'Startseite',

    // Documents & knowledge
    'link.icon.list' => 'Liste',
    'link.icon.pdf' => 'PDF',
    'link.icon.folder' => 'Ordner',
    'link.icon.bookmark' => 'Lesezeichen',
    'link.icon.success' => 'Erfolg',
    'link.icon.award' => 'Auszeichnung',
    'link.icon.certificate' => 'Zertifikat',
    'link.icon.research' => 'Forschung',

    // Appointments & contact
    'link.icon.hours' => 'Öffnungszeiten',
    'link.icon.booking' => 'Termin buchen',
    'link.icon.contact_card' => 'Visitenkarte',
    'link.icon.mobile' => 'Mobil',

    // Tech & misc
    'link.icon.wifi' => 'WLAN',
    'link.icon.cloud' => 'Cloud',
    'link.icon.settings' => 'Einstellungen',
    'link.icon.protection' => 'Schutz',
    'link.icon.access' => 'Zugang',
    'link.icon.trending' => 'Beliebt',
    'link.icon.fast' => 'Schnell',
    'link.icon.donation' => 'Spenden',
    'link.icon.services' => 'Dienstleistung',


    /*
    |--------------------------------------------------------------------------
    | Page Items
    |--------------------------------------------------------------------------
    |
    | resources/views/components/pageitems/
    |
    */

    'Custom Title' => 'Benutzerdefinierter Titel',
    'Leave blank for default title' => 'Für den Standardtitel leer lassen',
    'E-Mail address' => 'E-Mail-Adresse',
    'Enter your E-Mail' => 'Gib deine E-Mail-Adresse ein',

    'Heading Text:' => 'Überschriftentext:',

    'URL' => 'URL',
    'Show website icon on button' => 'Website-Symbol anzeigen',

    'Select a predefined site' => 'Wähle eine Seite aus',
    'Enter the link URL' => 'Gib die Adresse des Links ein',

    'Spacing height' => 'Abstandshöhe',

    'Telephone number' => 'Telefonnummer',
    'Enter your telephone number' => 'Gib deine Telefonnummer ein',

    'Text to display' => 'Text, der angezeigt werden soll',

    'First Name' => 'Vorname',
    'Middle Name' => 'Zweiter Vorname',
    'Last Name' => 'Nachname',
    'Suffix' => 'Suffix',
    'Work' => 'Beruflich',
    'Organization' => 'Organisation',
    'Work URL' => 'Geschäftliche Website',
    'Emails' => 'E-Mails',
    'Enter your personal email' => 'Gib deine private E-Mail-Adresse ein',
    'Work Email' => 'Geschäftliche E-Mail',
    'Enter your work email' => 'Gib deine geschäftliche E-Mail-Adresse ein',
    'Phones' => 'Telefonnummern',
    'Home Phone' => 'Privates Telefon',
    'Work Phone' => 'Geschäftliches Telefon',
    'Cell Phone' => 'Handy',
    'Home Address' => 'Privatadresse',
    'Label' => 'Bezeichnung',
    'Street' => 'Straße',
    'City' => 'Stadt',
    'State/Province' => 'Bundesland/Region',
    'Zip/Postal Code' => 'Postleitzahl',
    'Country' => 'Land',
    'Work Address' => 'Geschäftsadresse',


    /*
    |--------------------------------------------------------------------------
    | Maintenance Page
    |--------------------------------------------------------------------------
    |
    | resources/views/mainenance.blade.php
    |
    */

    'Maintenance Mode' => 'Wartungsmodus',
    'We are performing scheduled site maintenance at this time' => 'Wir führen derzeit planmäßige Wartungsarbeiten an der Website durch.',
    'Please check back with us later' => 'Bitte schau später noch einmal vorbei.',


    /*
    |--------------------------------------------------------------------------
    | Wayvio (Links) Page
    |--------------------------------------------------------------------------
    |
    | resources/views/littlelink.blade.php
    |
    */

    'Share this page' => 'Teile diese Seite',
    'Share' => 'Teilen',
    'URL has been copied to your clipboard!' => 'Die URL wurde in Ihre Zwischenablage kopiert!',


    /*
    |--------------------------------------------------------------------------
    | Footer
    |--------------------------------------------------------------------------
    |
    | Added to the bottom of certain pages.
    | resources/views/layouts/footer.blade.php
    |
    */

    'Learn more about Wayvio' => 'Erfahren Sie mehr über Wayvio',


    /*
    |--------------------------------------------------------------------------
    | Footer Links
    |--------------------------------------------------------------------------
    |
    */

    'footer.Home' => 'Startseite',
    'footer.Terms' => 'AGB',
    'footer.Privacy' => 'Datenschutz',
    'footer.Contact' => 'Kontakt',
    'footer.License' => 'Quellcode & Lizenz',


    /*
    |--------------------------------------------------------------------------
    | Report Page
    |--------------------------------------------------------------------------
    |
    */

    'report_violation' => 'Verstoß melden',
    'report_short' => 'Melden',
    'url_label' => 'URL der gemeldeten Website',
    'report_type_label' => 'Art der Meldung',
    'hate_speech' => 'Hassrede oder Belästigung',
    'violence_threats' => 'Gewalt oder Drohungen',
    'illegal_activities' => 'Illegale Aktivitäten',
    'copyright_infringement' => 'Verletzung von Urheberrechten',
    'misinformation_fake_news' => 'Fehlinformationen oder Fake News',
    'identity_theft' => 'Identitätsdiebstahl',
    'drug_related_content' => 'Inhalte im Zusammenhang mit Drogen',
    'weapons_harmful_objects' => 'Waffen oder schädliche Objekte',
    'child_exploitation' => 'Kindesausbeutung',
    'fraud_scams' => 'Betrug oder Betrugsversuche',
    'privacy_violation' => 'Verletzung der Privatsphäre',
    'impersonation' => 'Identitätswechsel',
    'other_specify' => 'Sonstiges (bitte angeben)',
    'additional_comments_label' => 'Zusätzliche Kommentare',
    'submit_button' => 'Absenden',

    'report_error' => 'Profil konnte nicht gemeldet werden',
    'report_self_error' => 'Du kannst dein eigenes Profil nicht melden',
    'report_rate_limit_error' => 'Dieses Profil wurde von deiner Verbindung zu oft gemeldet. Bitte versuche es später erneut',
    'report_success' => 'Profil wurde erfolgreich gemeldet',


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

    'failed' => 'Diese Anmeldeinformationen stimmen nicht mit unseren Unterlagen überein.',
    'password' => 'Das angegebene Passwort ist falsch.',
    'auth.form_errors' => 'Bitte prüfe deine Eingaben.',
    'auth.code_placeholder' => '123456 oder Wiederherstellungscode',
    'auth.partner_code' => 'Partnercode (optional)',
    'auth.partner_code_hint' => 'Falls du von einem Partner einen Code bekommen hast.',
    'auth.sign_up_title' => 'Registrierung',
    'auth.agreements_title' => 'Vereinbarungen bestätigen',
    'auth.agreements_accepted' => 'Danke, deine Zustimmung ist gespeichert.',
];
