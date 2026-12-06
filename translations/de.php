<?php
      // site\plugins\heineref_securitytxt\translations\de.php
return [
  'HeinerEF.securitytxt.securityinfo.label'  => 'Übergeordnete Information',
  'HeinerEF.securitytxt.securityinfo.text'   => 'Am 06.08.2026 hat *heise.de* im Artikel (link: https://heise.de/-11402270 text: Fehlende Kontaktmöglichkeit: Deutschland verschläft Sicherheit per security.txt target: heisede class: externerlink) auf eine Meldung des **Bundesamts für Sicherheit in der Informationstechnik** (**BSI**) aufmerksam gemacht, dass zu viele Webseiten auf die etablierte Kontaktmöglichkeit für Cybersicherheitsvorfälle gemäß (link: https://www.rfc-editor.org/info/rfc9116/ text: **RFC 9116** target: rfceditor9116 class: externerlink) verzichten.

  Dieses Eingabeseite ermöglicht es auf "*Kirby-Art*", die Anforderungen des **RFC 9116** umzusetzen.',

  'HeinerEF.securitytxt.securityinfo2securityresearchers.label'  => 'Anmerkung',
  'HeinerEF.securitytxt.securityinfo2securityresearchers.text'   => 'Der Inhalt dieser Felder ist für Website-Besucher NICHT sichtbar und soll ausschließlich von Sicherheitsforschern ausgewertet werden.',

  'HeinerEF.securitytxt.securitytranslationinfo.label'  => 'Übersetzungsinformation',
  'HeinerEF.securitytxt.securitytranslationinfo.text'   => 'Die nachfolgenden Felder können bei mehrsprachigen Websites nur in der jeweilgen ersten Sprache (der Standardsprache) eingegeben werden.',

  'HeinerEF.securitytxt.securityrfc9116info.label'  => 'Information gemäß RFC 9116',
  'HeinerEF.securitytxt.securityrfc9116info.text'   => '**5.3. Falsche oder veraltete Informationen**
  Wenn die in einer "security.txt"-Datei genannten Informationen und Ressourcen falsch sind oder nicht auf dem neuesten Stand gehalten werden, kann dies dazu führen, dass Sicherheitsberichte nicht bei der Organisation eingehen oder an falsche Ansprechpartner gesendet werden, wodurch mögliche Sicherheitsprobleme Dritten offengelegt werden. Es kann vorteilhafter sein, gar keine "security.txt"-Datei zu haben, als veraltete Informationen in dieser Datei zu führen. Organisationen müssen das Feld „Expires“ (siehe Abschnitt 2.5.5) verwenden, um Forschern mitzuteilen, wann die Daten in der Datei nicht mehr gültig sind.
  Organisationen sollten sicherstellen, dass die Informationen in dieser Datei sowie alle referenzierten Ressourcen wie Webseiten, E-Mail-Adressen und Telefonnummern aktuell gehalten werden, zugänglich sind, von der Organisation kontrolliert werden und sicher aufbewahrt werden.',

  'HeinerEF.securitytxt.securityshowsecuritytxt.label'       => 'Soll die Datei "security.txt" z.B. für Sicherheitsforscher vorhanden sein?',
  'HeinerEF.securitytxt.securityshowsecuritytxt.options.Yes' => 'Ja',
  'HeinerEF.securitytxt.securityshowsecuritytxt.options.No'  => 'Nein',
  'HeinerEF.securitytxt.securityshowsecuritytxt.help'        => 'Bei "Ja" kann die Datei "security.txt" mit den nachfolgend eingegebenen Inhalten z.B. von Sicherheitsforscher angezeigt werden.
  Bei "Nein" gibt es keine Datei "security.txt".',

  'HeinerEF.securitytxt.securityheadline1.label'  => 'Die Datei "security.txt"',
  'HeinerEF.securitytxt.securityheadline1.help'   => 'Nachfolgend werden die Inhalte der Datei "security.txt" festgelegt.',

  'HeinerEF.securitytxt.securitytext.label'  => 'Security-Basis-Text',
  'HeinerEF.securitytxt.securitytext.help'   => 'Der vorstehende Text wird durch das "`Expires: `" Datum gemäß der nachfolgenden Felder und den "`Canonical: `" Link zur Datei "`security.txt`" automatisch ergänzt.
  Außerdem werden im vorstehenden Text alle Vorkommmen von "`%url%`" durch die URL der Website ersetzt. Die ersetzende URL beeinhaltet bei mehrsprachigen Websites NICHT das Sprachkürzel (wie z.B. "`/de`")!

  Geben Sie mit "`Contact: `" ggf. mehrfach in der Reihenfolge ihrer Präferenz an, auf welchem Weg Forscher Sicherheitslücken melden sollen, z. B. über eine E-Mail-Adresse (beginnend mit "`mailto:`"), eine Telefonnummer (beginnend mit "`tel:`") und/oder **besser zur Reduzierung von Missbrauchsmöglichkeiten** eine Webseite (URL zwingend beginnend mit "`https://`") mit den Kontaktdaten der "security contact address" wie "`bugs@example.com`".
  Dieses Feld **muss mindestens einmal** vorhanden sein.

  Das optionale Feld "`Preferred-Languages: `" kann verwendet werden, um eine Reihe von natürlichen Sprachen anzugeben, die bei der Einreichung von Sicherheitsberichten bevorzugt werden. Diese Reihe kann mehrere Werte (z.B.: "`de, en`") enthalten, die durch Kommas getrennt sind.
  Fehlt dieses Feld, können Sicherheitsforscher davon ausgehen, dass Englisch die zu verwendende Sprache ist. Die Reihenfolge, in der sie aufgeführt sind, sagt nichts über ihre Priorität aus; die aufgeführten Sprachen sollen gleiche Priorität haben. Wenn dieses Feld enthalten ist, muss mindestens eine Sprache angegeben werden. Dieses Feld darf in einer "`security.txt`"-Datei **nicht mehr als einmal** vorkommen.

  Das optionale Feld "`Policy: `" enthält einen Link (URL zwingend beginnend mit "`https://`") zu der Seite, auf der die Richtlinie zur Offenlegung von Sicherheitslücken zu finden ist. Dies kann Sicherheitsforschern helfen, die Vorgehensweise der Organisation bei der Meldung von Sicherheitslücken besser zu verstehen.

  Das optionale Feld "`Acknowledgments: `" enthält einen Link (URL zwingend beginnend mit "`https://`") zu einer Seite, auf der Sicherheitsforscher für ihre Meldungen gewürdigt werden. Die Seite, auf die verwiesen wird, sollte eine Liste der Sicherheitsforscher enthalten, die Sicherheitslücken gemeldet und an deren Behebung mitgewirkt haben. Sie sollten darauf achten, die Veröffentlichung von Detail-Informationen zu Sicherheitslücken einzuschränken, um zukünftige Angriffe zu verhindern.',

  'HeinerEF.securitytxt.securityoptions.label'            => 'Eingabe-Optionen',
  'HeinerEF.securitytxt.securityoptions.options.date'     => 'Ablaufdatum',
  'HeinerEF.securitytxt.securityoptions.options.duration' => 'Gültigkeitszeitraum',
  'HeinerEF.securitytxt.securityoptions.help'             => 'Sie haben zwei Optionen, die Art der Festlegung des Ablaufdatums zu bestimmen:
    - **Ablaufdatum**:
      Bei Wahl dieser Option können Sie das Ablaufdatum sekundengenau eingeben. RFC 9116 **empfiehlt**, den Wert des Ablaufdatums auf ein Datum festzulegen, das **weniger als ein Jahr in der Zukunft** liegt, um zu verhindern, dass die Daten veralten.
      Das eingegebene Ablaufdatum wird dauerhaft unverändert in die Datei "security.txt" übernommen und muss, wie auch der Inhalt des Feldes "Security-Text", durch die Editoren und Admins bei Bedarf aktualisiert werden.
    - **Gültigkeitszeitraum**:
      Bei Wahl dieser Option können Sie einen Zeitraum (um RFC 9116 einzuhalten: **max. 1 Jahr**) eingeben, der für das in die Datei "security.txt" übernommen Ablaufdatum automatisch auf das aktuelle Basisdatum (letzter Tag des letzten Monats um 12:00 Uhr UTC) addiert wird. Das Basisdatum für das Ablaufdatum und das Ablaufdatum selbst ändert sich so nur einmal im Monat.
      Es empfielt sich bei dieser Option, den Text des Feldes "Security-Text" und seine Links so zu gestalten, dass dort keine Links angegeben sind, die in der Zukunft aktualiert werden müssen. So können gemäß RFC 9116 z.B. die Inhalte des Feldes "Contact:" auch auf eine von Kirby verwaltete "https:"-Webseite verweisen!',

  'HeinerEF.securitytxt.securityvalidity.label'  => 'Gültigkeitszeitraum',
  'HeinerEF.securitytxt.securityvalidity.help'   => 'RFC 9116 **empfiehlt**, den Wert dieses Feldes auf einen Zeitraum festzulegen, der **maximal ein Jahr beträgt**, um zu vermeiden, dass die Daten der Datei "security.txt" veraltet sind (so dass Sicherheitsforscher ihr dann nicht mehr vertrauen sollten).
  Wert z.B.: "8 months 12 days"',

  'HeinerEF.securitytxt.securityexpires.label'  => 'Gültig bis',
  'HeinerEF.securitytxt.securityexpires.help'   => 'Das Datum und die Uhrzeit, ab denen der Inhalt der Datei "security.txt" als veraltet gilt (so dass Sicherheitsforscher ihm dann nicht mehr vertrauen sollten).
  *Achten Sie darauf, diesen Wert regelmäßig zu aktualisieren und Ihre Datei regelmäßig zu überprüfen.*
  RFC 9116 **empfiehlt**, den Wert dieses Feldes auf ein Datum festzulegen, das **weniger als ein Jahr in der Zukunft** liegt, um zu verhindern, dass die Daten veralten.',

  'HeinerEF.securitytxt.securityresult.label'  => 'Ergebnis',
  'HeinerEF.securitytxt.securityresult.text'   => 'Wenn alle Änderungen/Eingaben auf dieser Panel-Seite gespeichert sind, kann die aktuelle Datei "(link: .well-known/security.txt text: **security.txt** target: securitytxt)" zur Kontrolle/Prüfung aufgerufen werden.',

];
