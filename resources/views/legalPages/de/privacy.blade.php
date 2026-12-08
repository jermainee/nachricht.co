<p>
    Mit dieser Datenschutzerklärung informieren wir Sie nach Art. 13 der Datenschutz-Grundverordnung (DSGVO) darüber,
    welche personenbezogenen Daten wir verarbeiten, wenn Sie Nachricht.co nutzen, zu welchem Zweck und auf welcher
    Rechtsgrundlage das geschieht und welche Rechte Sie haben.
</p>

<h2>1. Verantwortlicher</h2>
@include('legalPages.partials.operator')
<p>
    Einen Datenschutzbeauftragten haben wir nicht benannt, da wir dazu gesetzlich nicht verpflichtet sind.
</p>

<h2>2. Das Wichtigste in Kürze</h2>
<ul>
    <li>Sie können Nachricht.co ohne Registrierung nutzen. Wir fragen weder Ihren Namen noch Ihre E-Mail-Adresse ab.</li>
    <li>
        Nachrichten werden verschlüsselt gespeichert. Der Schlüssel steht nur im Link der Nachricht und wird nicht in
        unserer Datenbank gespeichert.
    </li>
    <li>Nachrichten werden nach dem Lesen oder spätestens nach Ablauf der von Ihnen gewählten Frist gelöscht.</li>
    <li>Wir setzen keine Webanalyse-Dienste ein.</li>
    <li>
        Zur Finanzierung blenden wir Werbung von Google ein. Cookies und ähnliche Technologien, die dafür nicht
        unbedingt erforderlich sind, nutzen wir nur mit Ihrer Einwilligung.
    </li>
</ul>

<h2>3. Aufruf der Website und Server-Logfiles</h2>
<p>
    Wenn Sie Nachricht.co aufrufen, übermittelt Ihr Browser automatisch Daten an unseren Server. Verarbeitet werden
    dabei Ihre IP-Adresse, Datum und Uhrzeit des Aufrufs, die aufgerufene Adresse (URL), die zuvor besuchte Seite
    (Referrer), die übertragene Datenmenge, der HTTP-Statuscode sowie Browsertyp, Browserversion und Betriebssystem.
</p>
<p>
    Wir benötigen diese Daten, um die Website auszuliefern und ihre Stabilität und Sicherheit zu gewährleisten,
    insbesondere um Angriffe und Missbrauch zu erkennen und abzuwehren. Rechtsgrundlage ist Art. 6 Abs. 1 lit. f DSGVO,
    unser berechtigtes Interesse liegt in einem sicheren und störungsfreien Betrieb. Die Logfiles werden nach spätestens
    14 Tagen gelöscht, es sei denn, ein konkreter Sicherheitsvorfall erfordert eine längere Aufbewahrung zu
    Beweiszwecken. Eine Zusammenführung mit anderen Datenquellen findet nicht statt.
</p>
<p>
    Die Website wird bei einem Hosting-Dienstleister betrieben, der die Daten ausschließlich in unserem Auftrag und nach
    unseren Weisungen verarbeitet (Auftragsverarbeitung nach Art. 28 DSGVO).
</p>
<p>
    Die Verbindung zu Nachricht.co ist mit TLS verschlüsselt. Sie erkennen das an „https://“ in der Adresszeile und am
    Schloss-Symbol Ihres Browsers.
</p>

<h2>4. Erstellen und Lesen von Nachrichten</h2>
<p>
    Wenn Sie eine Nachricht erstellen, verarbeiten wir den Text der Nachricht, ein optionales Passwort, die gewählte
    Lebensdauer und die Einstellung „Nach dem Lesen löschen“. Der Text wird auf unserem Server mit AES-256 und einem
    zufällig erzeugten Schlüssel verschlüsselt. Gespeichert werden nur der verschlüsselte Text, der für die
    Verschlüsselung benötigte Initialisierungsvektor, eine zufällige Kennung, Ihre Einstellungen, der Zeitpunkt der
    Erstellung und – falls Sie eines vergeben – ein Hashwert des Passworts, nie das Passwort selbst. Der Schlüssel ist
    Bestandteil des Links, den Sie erhalten, und wird nicht in unserer Datenbank gespeichert.
</p>
<p>
    Wird der Link geöffnet, speichern wir Kennung und Schlüssel für die Dauer des Abrufs in der Sitzung des
    Empfängers, um die Nachricht entschlüsseln und anzeigen zu können. Der Abruf muss innerhalb von fünf Minuten
    erfolgen, danach werden die Angaben aus der Sitzung entfernt.
</p>
<p>
    Ist „Nach dem Lesen löschen“ aktiviert, löschen wir den verschlüsselten Text, den Initialisierungsvektor, die
    Kennung und den Passwort-Hash unmittelbar nach dem ersten Lesen. Andernfalls und bei ungelesenen Nachrichten
    geschieht das automatisch nach Ablauf der gewählten Lebensdauer (zwei Stunden bis 14 Tage). Danach bleibt lediglich
    ein Datensatz ohne Inhalt mit Erstellungszeitpunkt und Einstellungen zurück, der keiner Person zugeordnet werden
    kann. Zusätzlich zählen wir, wie viele Nachrichten insgesamt erstellt wurden.
</p>
<p>
    Rechtsgrundlage ist Art. 6 Abs. 1 lit. b DSGVO, da die Verarbeitung erforderlich ist, um den von Ihnen genutzten
    Dienst bereitzustellen. Enthält eine Nachricht personenbezogene Daten Dritter, stützen wir die Verarbeitung auf
    Art. 6 Abs. 1 lit. f DSGVO; das berechtigte Interesse liegt in der vertraulichen Übermittlung der Nachricht.
</p>
<p>
    Um Missbrauch zu verhindern, begrenzen wir die Anzahl der Nachrichten, die von einer IP-Adresse aus erstellt werden
    können. Dazu wird ein Hashwert Ihrer IP-Adresse für eine Minute im Zwischenspeicher unseres Servers abgelegt
    (Art. 6 Abs. 1 lit. f DSGVO, berechtigtes Interesse an der Abwehr von Missbrauch).
</p>
<p>
    Wer den Link kennt, kann die Nachricht lesen. Wenn Sie den Link über die Schaltflächen für WhatsApp oder Telegram
    teilen, öffnet sich der jeweilige Dienst mit dem Link. Ab dann verarbeitet der Anbieter des Dienstes den Link
    einschließlich des Schlüssels in eigener Verantwortung.
</p>

<h2>5. Cookies und Speicherung auf Ihrem Endgerät</h2>
<p>
    Ohne Ihre Einwilligung speichern wir nur Informationen auf Ihrem Endgerät oder lesen sie aus, wenn das unbedingt
    erforderlich ist, um den von Ihnen gewünschten Dienst bereitzustellen (§ 25 Abs. 2 Nr. 2 TDDDG). Das sind:
</p>
<ul>
    <li>
        ein Sitzungs-Cookie, das Ihre Sprachauswahl speichert und den Abruf einer Nachricht ermöglicht, sowie ein
        Cookie zum Schutz vor gefälschten Anfragen (CSRF). Beide werden zwei Stunden nach Ihrem letzten Seitenaufruf
        ungültig;
    </li>
    <li>ein Service Worker, mit dem sich Nachricht.co als App installieren lässt. Er speichert keine personenbezogenen Daten.</li>
</ul>
<p>
    Die weitere Verarbeitung der dabei anfallenden Daten erfolgt auf Grundlage von Art. 6 Abs. 1 lit. b und f DSGVO.
    Alle anderen Cookies und ähnlichen Technologien setzen wir nur mit Ihrer Einwilligung ein (§ 25 Abs. 1 TDDDG,
    Art. 6 Abs. 1 lit. a DSGVO), wie in den folgenden Abschnitten beschrieben. Sie können Cookies jederzeit in den
    Einstellungen Ihres Browsers löschen.
</p>

<h2 id="consent">6. Einwilligungsverwaltung</h2>
<p>
    Um Ihre Einwilligungen einzuholen und zu dokumentieren, nutzen wir die Plattform „Datenschutz &amp; Mitteilungen“
    (Consent-Management-Plattform nach dem IAB Transparency &amp; Consent Framework) der Google Ireland Limited, Gordon
    House, Barrow Street, Dublin 4, Irland („Google“). Dabei werden Ihre IP-Adresse, Angaben zu Browser und Endgerät
    sowie Ihre Entscheidungen und deren Zeitpunkt verarbeitet. Ihre Entscheidungen werden in Cookies bzw. im lokalen
    Speicher Ihres Browsers (z. B. „FCCDCF“, „FCNEC“) für bis zu 13 Monate gespeichert, damit wir Sie nicht bei jedem
    Besuch erneut fragen müssen.
</p>
<p>
    Rechtsgrundlage ist Art. 6 Abs. 1 lit. c DSGVO in Verbindung mit Art. 7 Abs. 1 DSGVO, da wir Einwilligungen
    nachweisen müssen; das Speichern der Entscheidung auf Ihrem Endgerät ist nach § 25 Abs. 2 Nr. 2 TDDDG zulässig.
    Über dieselbe Plattform erkennt Google, ob ein Werbeblocker aktiv ist, und kann in diesem Fall einen Hinweis
    anzeigen. Rechtsgrundlage dafür ist Art. 6 Abs. 1 lit. f DSGVO, unser berechtigtes Interesse liegt in der
    Finanzierung des kostenlosen Dienstes.
</p>
<p>
    <strong>
        Sie können Ihre Einwilligung jederzeit mit Wirkung für die Zukunft widerrufen oder ändern, indem Sie unten auf
        der Seite auf „Datenschutzeinstellungen“ klicken.
    </strong>
    Die Rechtmäßigkeit der bis zum Widerruf erfolgten Verarbeitung bleibt davon unberührt.
</p>

<h2>7. Werbung mit Google AdSense</h2>
<p>
    Um Nachricht.co kostenlos anbieten zu können, blenden wir Werbung über Google AdSense ein, einen Dienst der Google
    Ireland Limited. Mit Ihrer Einwilligung setzen Google und seine Partner Cookies und ähnliche Technologien ein, um
    Anzeigen auszuliefern, zu personalisieren und zu messen und um Betrug zu verhindern. Dabei werden insbesondere Ihre
    IP-Adresse, Angaben zu Browser und Endgerät, die besuchte Seite, Ihre Interaktionen mit Anzeigen und
    Cookie-Kennungen verarbeitet. Die beteiligten Partner und deren Zwecke sehen Sie im Einwilligungsdialog.
</p>
<p>
    Rechtsgrundlage ist Ihre Einwilligung nach Art. 6 Abs. 1 lit. a DSGVO und § 25 Abs. 1 TDDDG. Ohne Ihre Einwilligung
    kann Google nicht personalisierte oder eingeschränkte Anzeigen ausliefern, die keine Cookies zu Werbezwecken
    verwenden; Ihre IP-Adresse wird dabei nur zur Auslieferung und zur Betrugsabwehr verarbeitet (Art. 6 Abs. 1 lit. f
    DSGVO, berechtigtes Interesse an der Finanzierung des Dienstes). Werbe-Cookies von Google werden für bis zu
    13 Monate gespeichert.
</p>
<p>
    Weitere Informationen finden Sie in der
    <a href="https://policies.google.com/privacy?hl=de" target="_blank" rel="noopener nofollow">Datenschutzerklärung von Google</a>
    und unter <a href="https://policies.google.com/technologies/partner-sites?hl=de" target="_blank" rel="noopener nofollow">„Wie Google Daten von Websites und Apps verwendet“</a>.
    Personalisierte Werbung können Sie zusätzlich im
    <a href="https://myadcenter.google.com/" target="_blank" rel="noopener nofollow">Mein Anzeigencenter</a> von Google
    steuern.
</p>

<h2>8. Übermittlung in Drittländer</h2>
<p>
    Google verarbeitet Daten auch in den USA. Die Google LLC ist nach dem EU-U.S. Data Privacy Framework zertifiziert,
    für das ein Angemessenheitsbeschluss der Europäischen Kommission besteht (Art. 45 DSGVO). Die Zertifizierung können
    Sie auf der <a href="https://www.dataprivacyframework.gov/list" target="_blank" rel="noopener nofollow">Website des Data Privacy Framework</a>
    prüfen. Ergänzend verwendet Google die Standardvertragsklauseln der Europäischen Kommission (Art. 46 Abs. 2 lit. c
    DSGVO).
</p>

<h2>9. Kontakt per E-Mail</h2>
<p>
    Wenn Sie uns per E-Mail kontaktieren, verarbeiten wir Ihre E-Mail-Adresse, gegebenenfalls Ihren Namen und den
    Inhalt Ihrer Nachricht, um Ihr Anliegen zu bearbeiten. Rechtsgrundlage ist Art. 6 Abs. 1 lit. f DSGVO, unser
    berechtigtes Interesse liegt in der Beantwortung Ihrer Anfrage, bei Meldungen nach dem Digital Services Act
    zusätzlich Art. 6 Abs. 1 lit. c DSGVO. Wir löschen die Daten, sobald Ihr Anliegen erledigt ist und keine
    gesetzlichen Aufbewahrungspflichten entgegenstehen.
</p>

<h2>10. Links zu anderen Websites</h2>
<p>
    Links zu anderen Websites, etwa zu GitHub, WhatsApp oder Telegram, sind einfache Links. Daten werden erst an den
    jeweiligen Anbieter übertragen, wenn Sie einen solchen Link anklicken. Für die Verarbeitung auf diesen Websites ist
    der jeweilige Anbieter verantwortlich.
</p>

<h2>11. Ihre Rechte</h2>
<p>Sie haben gegenüber uns das Recht auf</p>
<ul>
    <li>Auskunft über Ihre bei uns verarbeiteten Daten (Art. 15 DSGVO),</li>
    <li>Berichtigung unrichtiger Daten (Art. 16 DSGVO),</li>
    <li>Löschung Ihrer Daten (Art. 17 DSGVO),</li>
    <li>Einschränkung der Verarbeitung (Art. 18 DSGVO),</li>
    <li>Datenübertragbarkeit (Art. 20 DSGVO) und</li>
    <li>Widerruf erteilter Einwilligungen mit Wirkung für die Zukunft (Art. 7 Abs. 3 DSGVO).</li>
</ul>
<p>
    <strong>
        Widerspruchsrecht: Verarbeiten wir Ihre Daten auf Grundlage von Art. 6 Abs. 1 lit. f DSGVO, können Sie aus
        Gründen, die sich aus Ihrer besonderen Situation ergeben, jederzeit widersprechen (Art. 21 DSGVO).
    </strong>
</p>
<p>
    Wenden Sie sich dazu an <a href="mailto:info@nachricht.co">info@nachricht.co</a>. Da wir Nachrichten ohne Bezug zu
    Ihrer Person speichern, können wir sie Ihnen in der Regel nur zuordnen, wenn Sie uns den Link der Nachricht nennen
    (Art. 11 DSGVO).
</p>
<p>
    Außerdem können Sie sich bei einer Datenschutz-Aufsichtsbehörde beschweren (Art. 77 DSGVO). Für uns zuständig ist
    der Landesbeauftragte für den Datenschutz und die Informationsfreiheit
    Baden-Württemberg, Lautenschlagerstraße 20, 70173 Stuttgart,
    <a href="https://www.baden-wuerttemberg.datenschutz.de" target="_blank" rel="noopener nofollow">www.baden-wuerttemberg.datenschutz.de</a>.
</p>

<h2>12. Pflicht zur Bereitstellung und automatisierte Entscheidungen</h2>
<p>
    Sie sind weder gesetzlich noch vertraglich verpflichtet, uns Daten bereitzustellen. Ohne die Übermittlung Ihrer
    IP-Adresse können wir die Website jedoch nicht ausliefern, und ohne den Text einer Nachricht können wir sie nicht
    erstellen. Eine automatisierte Entscheidungsfindung einschließlich Profiling nach Art. 22 DSGVO findet durch uns
    nicht statt.
</p>

<h2>13. Änderungen dieser Datenschutzerklärung</h2>
<p>
    Wir passen diese Datenschutzerklärung an, wenn sich unser Dienst oder die Rechtslage ändert. Es gilt die jeweils
    hier veröffentlichte Fassung.
</p>

<p class="legalPage__updated">{{ __('legal.lastUpdated') }}</p>
