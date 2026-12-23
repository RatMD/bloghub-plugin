<?php declare(strict_types=1);

return [
    'plugin' => [
        'name' => 'BlogHub von rat.md',
        'description' => 'Erweitert RainLab.Blog um Kommentare, Schlagwörter, eigene Felder, Archive und Statistiken.',
    ],
    

    'components' => [
        'bloghub_group' => 'BlogHub-Einstellungen',

        'base' => [
            'label' => 'Grundeinstellungen',
            'comment' => 'Füge diese Komponente einem gemeinsamen Layout hinzu, um die Archive einzurichten.',
            'archive_author' => 'Seite für das Autorenarchiv',
            'archive_author_comment' => 'Wähle die CMS-Seite für Beiträge eines Autors.',
            'archive_date' => 'Seite für das Datumsarchiv',
            'archive_date_comment' => 'Wähle die CMS-Seite für Beiträge nach Datum.',
            'archive_tag' => 'Seite für das Schlagwortarchiv',
            'archive_tag_comment' => 'Wähle die CMS-Seite für Beiträge zu einem Schlagwort.',
            'author_slug' => 'Nur Autoren-Slugs verwenden',
            'author_slug_comment' => 'Suche Autoren nur über den Slug, ohne auf den Anmeldenamen zurückzugreifen.',
            'date_invalid' => '404 bei ungültigem Datum',
            'date_invalid_comment' => 'Zeigt bei einem ungültigen Datum die 404-Seite an.',
            'date_empty' => '404 bei leerem Datumsarchiv',
            'date_empty_comment' => 'Zeigt die 404-Seite an, wenn es im gewählten Zeitraum keine Beiträge gibt.',
            'tag_multiple' => 'Mehrere Schlagwörter zulassen',
            'tag_multiple_comment' => 'Verknüpfe Schlagwörter mit + für alle oder mit einem Komma für mindestens einen Treffer.',
        ],
        'author' => [
            'label' => 'Beiträge nach Autor',
            'comment' => 'Zeigt die Beiträge eines Autors an.',
            'filter' => 'Autorenfilter',
            'filter_comment' => 'Gib einen Autoren-Slug oder einen URL-Parameter ein.',
        ],
        'comment_count' => [
            'label' => 'Beiträge nach Kommentaranzahl',
            'comment' => 'Zeigt die Beiträge mit den meisten Kommentaren zuerst an.'
        ],
        'comments_list' => [
            'label' => 'Kommentarliste',
            'comment' => 'Zeigt freigegebene Kommentare zu veröffentlichten Beiträgen an.',
            'exclude_posts' => 'Beiträge ausschließen',
            'exclude_posts_description' => 'Gib Beitrags-IDs oder Slugs durch Kommas getrennt ein.',
            'amount' => 'Anzahl der Kommentare',
            'amount_description' => 'Legt fest, wie viele Kommentare höchstens angezeigt werden.',
            'amount_validation' => 'Gib eine gültige Anzahl von Kommentaren ein.',
            'only_favorites' => 'Nur Favoriten anzeigen',
            'only_favorites_description' => 'Zeigt nur Kommentare an, die Beitragsautoren als Favoriten markiert haben.',
            'default_tab' => 'Standardregisterkarte',
            'default_tab_comment' => 'Wähle die Registerkarte, die beim Öffnen angezeigt wird.'
        ],
        'comments_section' => [
            'label' => 'Kommentarbereich',
            'comment' => 'Ergänzt die Beitragsseite um Kommentare und ein Formular.',
            'group_form' => 'Kommentarformular',
            'post_slug' => 'Beitragsfilter',
            'post_slug_comment' => 'Gib einen Beitrags-Slug oder einen URL-Parameter ein.',
            'comments_per_page' => 'Kommentare pro Seite',
            'comments_order' => 'Sortierung der Kommentare',
            'comments_order_comment' => 'Lege fest, wie die Kommentare sortiert werden.',
            'comments_hierarchy' => 'Antworten einrücken',
            'comments_hierarchy_comment' => 'Zeigt Antworten unter dem ursprünglichen Kommentar an. Deaktiviere die Option für eine flache Liste.',
            'comments_anchor' => 'Sprungmarke für Kommentare',
            'comments_anchor_comment' => 'Gib die ID ohne # ein. Beim Seitenwechsel springt die Ansicht zurück zu den Kommentaren.',
            'pin_favorites' => 'Favoriten anheften',
            'pin_favorites_comment' => 'Zeigt die Favoriten des Beitragsautors zuerst an.',
            'hide_on_dislike' => 'Kommentare nach Ablehnungen filtern',
            'hide_on_dislike_comment' => 'Gib die Anzahl negativer Stimmen ein (z. B. 5) oder ihr Verhältnis zu positiven Stimmen (z. B. :0.5). 0 deaktiviert den Filter.',
            'form_position' => 'Formularposition',
            'form_position_comment' => 'Wähle, wo das Kommentarformular erscheint.',
            'form_position_above' => 'Über den Kommentaren',
            'form_position_below' => 'Unter den Kommentaren',
            'disable_form' => 'Kommentarformular ausblenden',
            'disable_form_comment' => 'Blendet das Formular auch bei offenen Beiträgen aus. Schließe die Diskussion, um neue Kommentare zu verhindern.',
        ],
        'date' => [
            'label' => 'Beiträge nach Datum',
            'comment' => 'Zeigt Beiträge aus dem gewählten Zeitraum an.',
            'filter' => 'Datumsfilter',
            'filter_comment' => 'Gib ein Datum oder einen URL-Parameter ein.',
        ],
        'post' => [
            'date_range' => 'Standardzeitraum',
            'date_range_comment' => 'Wähle den Zeitraum, den die Diagramme beim Öffnen zeigen.',
            '7days' => 'Letzte 7 Tage',
            '14days' => 'Letzte 14 Tage',
            '31days' => 'Letzte 31 Tage',
            '3months' => 'Letzte 3 Monate',
            '6months' => 'Letzte 6 Monate',
            '12months' => 'Letzte 12 Monate',
            'views_visitors' => 'Aufrufe / Besucher',
            'views' => 'Aufrufe',
            'visitors' => 'Besucher',
            'published_posts' => 'Veröffentlichte Beiträge',
            'default_order' => 'Standardsortierung',
            'default_order_comment' => 'Wähle die Sortierung für die Beitragsliste beim Öffnen.',
            'by_published' => 'Nach Veröffentlichungsdatum',
            'by_views' => 'Nach Aufrufen',
            'by_visitors' => 'Nach Besuchern',
            'total' => 'Beiträge insgesamt',
            'published' => 'Veröffentlicht',
            'scheduled' => 'Geplant',
            'draft' => 'Entwurf',
            'posts_list' => 'Beitragsliste',
        ],
        'tag' => [
            'label' => 'Beiträge nach Schlagwort',
            'comment' => 'Zeigt Beiträge zu den gewählten Schlagwörtern an.',
            'filter' => 'Schlagwortfilter',
            'filter_comment' => 'Gib einen Schlagwort-Slug oder einen URL-Parameter ein.',
        ],
        'tags' => [
            'label' => 'Schlagwortliste',
            'comment' => 'Sortiert Schlagwörter nach der Anzahl veröffentlichter Beiträge.',
            'tags_page' => 'Seite für das Schlagwortarchiv',
            'tags_page_comment' => 'Wähle die CMS-Seite, die beim Klick auf ein Schlagwort geöffnet wird.',
            'only_promoted' => 'Nur hervorgehobene Schlagwörter',
            'only_promoted_comment' => 'Zeigt nur Schlagwörter an, die als hervorgehoben markiert sind.',
            'amount' => 'Anzahl der Schlagwörter',
            'amount_description' => 'Legt fest, wie viele Schlagwörter höchstens angezeigt werden.',
            'amount_validation' => 'Gib eine gültige Anzahl von Schlagwörtern ein.',
            'view' => 'Ansicht der Schlagwortliste',
            'view_comment' => 'Wähle, wie die Schlagwörter angezeigt werden.'
        ]
    ],

    'frontend' => [
        'comments' => [
            'username' => 'Dein Name',
            'email' => 'Deine E-Mail-Adresse',
            'title' => 'Kommentartitel',
            'comment' => 'Dein Kommentar',
            'comment_markdown_hint' => 'Du kannst deinen Kommentar mit Markdown formatieren.',
            'captcha' => 'CAPTCHA-Code',
            'captcha_reload' => 'CAPTCHA neu laden',
            'captcha_placeholder' => 'Gib den Code aus dem Bild ein',
            'submit_comment' => 'Kommentar senden',
            'cancel_reply' => 'Antwort abbrechen',
            'submit_reply' => 'Antwort senden',
            'approve' => 'Freigeben',
            'approve_title' => 'Diesen Kommentar freigeben',
            'reject' => 'Ablehnen',
            'reject_title' => 'Diesen Kommentar ablehnen',
            'spam' => 'Als Spam markieren',
            'spam_title' => 'Diesen Kommentar als Spam markieren',
            'like' => 'Gefällt mir',
            'like_title' => 'Dieser Kommentar gefällt mir',
            'dislike' => 'Gefällt nicht',
            'dislike_title' => 'Dieser Kommentar gefällt mir nicht',
            'favorite' => 'Favorit',
            'favorite_title' => 'Diesen Kommentar zu den Favoriten hinzufügen',
            'unfavorite' => 'Favorit entfernen',
            'unfavorite_title' => 'Diesen Kommentar aus den Favoriten entfernen',
            'reply' => 'Antworten',
            'reply_title' => 'Auf diesen Kommentar antworten',
            'disabled_open' => 'Du kannst diesen Beitrag nicht kommentieren.',
            'disabled_restricted' => 'Melde dich an, um diesen Beitrag zu kommentieren.',
            'disabled_private' => 'Nur im Backend angemeldete Nutzer können diesen Beitrag kommentieren.',
            'disabled_closed' => 'Die Diskussion zu diesem Beitrag ist geschlossen.',
            'awaiting_moderation' => 'Wartet auf Freigabe',
            'previous' => 'Vorherige',
            'next' => 'Nächste',
            'replyto' => 'Antwort an :name',
            'comment_by' => 'Kommentar von',
            'reply_by' => 'Antwort von',
            'by' => 'Von',
            'on' => 'am',
            'on_post' => 'zu',
        ],
        'errors' => [
            'unknown_post' => 'Wir konnten keinen Beitrag mit dieser ID oder diesem Slug finden.',
            'missing_form_id' => 'Die Komponenten-ID fehlt oder ist ungültig.',
            'form_disabled' => 'Das Kommentarformular ist für diesen Beitrag deaktiviert.',
            'not_allowed_to_comment' => 'Du kannst hier keine Kommentare oder Antworten schreiben.',
            'invalid_csrf_token' => 'Das CSRF-Token ist ungültig. Lade die Seite neu und versuche es erneut.',
            'invalid_validation_code' => 'Der Prüfcode ist ungültig. Lade die Seite neu und versuche es erneut.',
            'invalid_captcha' => 'Der CAPTCHA-Code ist falsch. Bitte versuche es erneut.',
            'honeypot_filled' => 'Dein Kommentar konnte nicht gesendet werden. Bitte versuche es später erneut.',
            'tos_not_accepted' => 'Bitte akzeptiere die Nutzungsbedingungen, bevor du kommentierst.',
            'parent_not_found' => 'Der Kommentar, auf den du antwortest, ist nicht mehr verfügbar.',
            'parent_invalid' => 'Du kannst hier nicht mehr auf diesen Kommentar antworten.',
            'not_allowed_to' => 'Du kannst diese Aktion nicht ausführen.',
            'moderate_permission' => 'Dir fehlt die Berechtigung, Kommentare zu moderieren.',
            'invalid_sttus' => 'Der Kommentarstatus ist ungültig.',
            'invalid_status' => 'Der Kommentarstatus ist ungültig.',
            'unknown_status' => 'Dieser Kommentar ist nicht mehr zur Prüfung vorgemerkt.',
            'unknown_comment' => 'Dieser Kommentar ist nicht mehr verfügbar.',
            'disabled_method' => 'Diese Funktion ist deaktiviert.',
            'no_permissions_for' => 'Dir fehlt die Berechtigung für diese Aktion.',
            'missing_comment_id' => 'Die Kommentar-ID fehlt oder ist ungültig.',
            'invalid_comment_id' => 'Zu dieser ID wurde kein Kommentar gefunden.',
            'unknown_error' => 'Etwas ist schiefgegangen. Bitte versuche es später erneut.'
        ],
        'success' => [
            'update_status' => 'Kommentarstatus aktualisiert.'
        ]
    ],

    'model' => [
        'comments' => [
            'label' => 'Kommentare',
            'manage' => 'Kommentare verwalten',
            'recordName' => 'Kommentar',
            'status' => 'Kommentarstatus',
            'statusColumn' => 'Status',
            'statusComment' => 'Wähle einen Status für diesen Kommentar.',
            'statusPending' => 'Ausstehend',
            'statusApproved' => 'Freigegeben',
            'statusRejected' => 'Abgelehnt',
            'statusSpam' => 'Spam',
            'title' => 'Kommentartitel',
            'titleComment' => 'Der optionale Titel über dem Kommentar.',
            'content' => 'Kommentartext',
            'contentComment' => 'Gib den Kommentar ohne HTML-Formatierung ein.',
            'favorite' => 'Als Favorit markieren',
            'favoriteComment' => 'Favoriten werden hervorgehoben und können oben in der Diskussion angeheftet werden.',
            'favoriteColumn' => 'Favorit',
            'likes' => 'Gefällt mir',
            'dislikes' => 'Gefällt mir nicht',
            'author' => 'Name des Gastes',
            'authorComment' => 'Der Name, den der Gast beim Kommentieren angegeben hat.',
            'authorEmail' => 'E-Mail-Adresse des Gastes',
            'authorEmailComment' => 'Die E-Mail-Adresse, die der Gast angegeben hat.',
            'post_visibility' => [
                'label' => 'Kommentare anzeigen',
                'comment' => 'Zeigt die Diskussion unter diesem Beitrag an.'
            ],
            'post_mode' => [
                'label' => 'Kommentarmodus',
                'comment' => 'Lege fest, wer diesen Beitrag kommentieren darf.',
                'open' => 'Offen (gemäß Website-Einstellungen)',
                'restricted' => 'Eingeschränkt (nur angemeldete Nutzer)',
                'private' => 'Privat (nur Backend-Nutzer)',
                'closed' => 'Geschlossen (keine neuen Kommentare)'
            ],
            'guest' => 'Gast',
            'seconds_ago' => 'Vor ein paar Sekunden',
            'x_ago' => 'Vor :amount :format',
            'no_comment' => 'Noch keine Kommentare',
            'no_further_comments' => 'Keine weiteren Kommentare',
        ],
        'post' => [
            'read_time' => 'Lesezeit: :min Min. :sec Sek.',
            'read_time_sec' => 'Lesezeit: :sec Sek.',
            'published_seconds_ago' => 'Vor ein paar Sekunden veröffentlicht.',
            'published_ago' => 'Vor :amount :format veröffentlicht.',
            'published_format_years' => 'Jahren',
            'published_format_months' => 'Monaten',
            'published_format_days' => 'Tagen',
            'published_format_hours' => 'Stunden',
            'published_format_minutes' => 'Minuten',
            'statistics' => 'Beitragsstatistiken',
        ],
        'tags' => [
            'label' => 'Schlagwörter',
            'manage' => 'Schlagwörter verwalten',
            'recordName' => 'Schlagwort',
            'slug' => 'Slug',
            'slugComment' => 'Der Slug ist Teil der URL des Schlagwortarchivs.',
            'title' => 'Titel',
            'titleComment' => 'Das Theme kann diesen Titel anstelle des Slugs anzeigen.',
            'description' => 'Beschreibung',
            'descriptionComment' => 'Das Theme kann diese Beschreibung im Schlagwortarchiv anzeigen.',
            'promote' => 'Schlagwort hervorheben',
            'promoteComment' => 'Das Theme kann hervorgehobene Schlagwörter an bevorzugter Stelle anzeigen.',
            'color' => 'Farbe',
            'colorComment' => 'Das Theme kann das Schlagwort mit dieser Farbe hervorheben.',
            'posts' => 'Zugeordnete Beiträge',
            'postsComment' => 'Beiträge mit diesem Schlagwort.',
            'postsEmpty' => 'Keine Beiträge verfügbar.',
            'postsNumber' => 'Anzahl der Beiträge'
        ],
        'users' => [
            'displayName' => 'Anzeigename',
            'displayNameComment' => 'Das Theme kann diesen Namen bei deinen Beiträgen anzeigen.',
            'authorSlug' => 'Autoren-Slug',
            'authorSlugComment' => 'Dieser Slug ersetzt deinen Anmeldenamen in der URL des Autorenarchivs.',
            'aboutMe' => 'Über mich',
            'aboutMeDescription' => 'Stelle dich für deine Beiträge und deine Autorenseite kurz vor.'
        ],
        'visitors' => [
            'views' => 'Aufrufe / Besucher'
        ]
    ],

    'permissions' => [
        'access_comments' => 'Blogkommentare verwalten',
        'access_comments_comment' => 'Erlaubt den Zugriff auf die Kommentare aller Beiträge.',
        'manage_post_settings' => 'Kommentareinstellungen einzelner Beiträge verwalten',
        'moderate_comments' => 'Blogkommentare moderieren',
        'delete_commpents' => 'Veröffentlichte Kommentare löschen',
        'access_tags' => 'Schlagwörter verwalten',
        'access_tags_comment' => 'Erlaubt den Zugriff auf das Schlagwortmenü und die Zuordnung zu Beiträgen.',
        'promote_tags' => 'Schlagwörter hervorheben',
    ],

    'sorting' => [
        'bloghub_views_asc' => 'Aufrufe (aufsteigend)',
        'bloghub_views_desc' => 'Aufrufe (absteigend)',
        'bloghub_unique_views_asc' => 'Besucher (aufsteigend)',
        'bloghub_unique_views_desc' => 'Besucher (absteigend)',
        'bloghub_comments_count_asc' => 'Kommentaranzahl (aufsteigend)',
        'bloghub_comments_count_desc' => 'Kommentaranzahl (absteigend)',
        'created_at_desc' => 'Neueste zuerst',
        'created_at_asc' => 'Älteste zuerst',
        'comments_count_desc' => 'Meiste Kommentare zuerst',
        'comments_count_asc' => 'Wenigste Kommentare zuerst',
        'likes_desc' => 'Meiste positive Stimmen zuerst',
        'likes_asc' => 'Wenigste positive Stimmen zuerst',
        'dislikes_desc' => 'Meiste negative Stimmen zuerst',
        'dislikes_asc' => 'Wenigste negative Stimmen zuerst',
    ],

    'settings' => [
        'config' => [
            'label' => 'BlogHub',
            'description' => 'Kommentare und Moderation verwalten.'
        ],

        'comments' => [
            'tab' => 'Kommentare',
            'general_section' => 'Reaktionen',
            'comment_form_section' => 'Formular',

            'author_favorites' => [
                'label' => 'Favoriten',
                'comment' => 'Autoren können Kommentare zu ihren Beiträgen als Favoriten markieren.'
            ],
            'like_comment' => [
                'label' => 'Gefällt mir',
                'comment' => 'Zeigt „Gefällt mir“ bei Kommentaren.'
            ],
            'dislike_comment' => [
                'label' => 'Gefällt mir nicht',
                'comment' => 'Zeigt „Gefällt mir nicht“ bei Kommentaren.'
            ],
            'restrict_to_users' => [
                'label' => 'Nur angemeldet abstimmen',
                'comment' => 'Zum Abstimmen ist eine Anmeldung erforderlich.'
            ],
            'guest_comments' => [
                'label' => 'Gastkommentare',
                'comment' => 'Gäste dürfen offene Beiträge kommentieren.'
            ],
            'moderate_guest_comments' => [
                'label' => 'Gastkommentare prüfen',
                'comment' => 'Gastkommentare erst nach Freigabe anzeigen.'
            ],
            'moderate_user_comments' => [
                'label' => 'Mitgliederkommentare prüfen',
                'comment' => 'Kommentare von Mitgliedern vor der Veröffentlichung prüfen. Backend-Nutzer sind ausgenommen.'
            ],
            'form_comment_title' => [
                'label' => 'Kommentartitel',
                'comment' => 'Optionales Titelfeld anzeigen.',
            ],
            'form_comment_markdown' => [
                'label' => 'Markdown',
                'comment' => 'Markdown in Kommentaren zulassen.',
            ],
            'form_comment_honeypot' => [
                'label' => 'Spamfalle',
                'comment' => 'Ein verstecktes Feld für Bots einfügen.',
            ],
            'form_comment_captcha' => [
                'label' => 'CAPTCHA',
                'comment' => 'Gäste müssen ein Bildrätsel lösen.',
            ],
            'form_tos_checkbox' => [
                'label' => 'Zustimmung einholen',
                'comment' => 'Vor dem Absenden die Zustimmung zu den Nutzungsbedingungen verlangen.',
            ],
            'form_tos_hide_on_user' => [
                'label' => 'Nur für Gäste',
                'comment' => 'Angemeldete Leser sehen kein Kontrollkästchen.',
            ],
            'form_tos_type' => [
                'label' => 'Seitentyp',
                'cms_page' => 'CMS-Seite',
                'static_page' => 'Statische Seite'
            ],
            'form_tos_label' => [
                'label' => 'Text am Kontrollkästchen',
                'default' => 'Ich habe die [Nutzungsbedingungen] gelesen und akzeptiere sie.',
                'comment' => 'Text in [Klammern] führt zur ausgewählten Seite.'
            ],
            'form_tos_page' => [
                'cmsLabel' => 'CMS-Seite',
                'staticLabel' => 'Statische Seite',
                'emptyOption' => 'Kein Link',
                'comment' => 'Leer lassen, um nur den Text anzuzeigen.'
            ]
        ],

        'meta' => [
            'defaultTab' => 'Metadaten',
            'invalid' => 'Feld :row prüfen. Name, Typ und YAML-Optionen wie „label: Titel“ sind erforderlich.',
            'label' => 'Eigene Metafelder',
            'description' => 'Verwalte eigene Felder für alle Blogbeiträge.',
            'prompt' => 'Feld hinzufügen',

            'hint' => [
                'label' => 'Verwende für jedes Feld einen eindeutigen Namen',
                'comment' => 'Bei gleichem Feldnamen gilt die Definition aus dem Theme. Felder des Child-Themes haben Vorrang.'
            ],
            'name' => [
                'label' => 'Feldname',
                'comment' => 'Mit diesem Schlüssel greifst du im Template auf das Feld zu.'
            ],
            'type' => [
                'label' => 'Feldtyp',
                'comment' => 'Lege fest, wie Redakteure den Wert eingeben.'
            ],
            'config' => [
                'label' => 'Feldkonfiguration',
                'comment' => 'Gib die Feldoptionen als YAML ein. Beispiele findest du in der <a href="https://docs.rat.md/bloghub-plugin/reference/fields.html" target="_blank" rel="noopener">Feldreferenz</a>.'
            ],
            'types' => [
                'text' => 'Textfeld',
                'number' => 'Zahlenfeld',
                'password' => 'Passwortfeld (veraltet, unverschlüsselt)',
                'email' => 'E-Mail-Feld',
                'textarea' => 'Mehrzeiliges Textfeld',
                'dropdown' => 'Auswahlliste',
                'radio' => 'Optionsfelder',
                'balloon' => 'Schaltflächenauswahl',
                'checkbox' => 'Kontrollkästchen',
                'checkboxlist' => 'Liste mit Kontrollkästchen',
                'switch' => 'Schalter',
                'codeeditor' => 'Code-Editor',
                'colorpicker' => 'Farbauswahl',
                'datepicker' => 'Datums- und Zeitauswahl',
                'fileupload' => 'Datei hochladen',
                'markdown' => 'Markdown-Editor',
                'mediafinder' => 'Medienauswahl',
                'richeditor' => 'Rich-Text-Editor',
                'nestedform' => 'Unterformular',
                'repeater' => 'Wiederholbare Felder',
                'taglist' => 'Schlagwortliste',
            ]
        ]
    ],

    'widgets' => [
        'comments_list' => [
            'label' => 'BlogHub – Kommentarliste'
        ],
        'posts_list' => [
            'label' => 'BlogHub – Beitragsliste'
        ],
        'posts_statistics' => [
            'label' => 'BlogHub – Beitragsstatistiken'
        ]
    ]
];
