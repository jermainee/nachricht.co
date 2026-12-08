<p>
    In deze privacyverklaring informeren wij u overeenkomstig art. 13 van de Algemene Verordening Gegevensbescherming
    (AVG) over de persoonsgegevens die wij verwerken wanneer u Nachricht.co gebruikt, voor welke doeleinden en op welke
    rechtsgrond wij dat doen en welke rechten u heeft.
</p>

<h2>1. Verwerkingsverantwoordelijke</h2>
@include('legalPages.partials.operator')
<p>
    Wij hebben geen functionaris voor gegevensbescherming aangesteld, omdat wij daartoe wettelijk niet verplicht zijn.
</p>

<h2>2. Samenvatting</h2>
<ul>
    <li>U kunt Nachricht.co zonder registratie gebruiken. Wij vragen niet naar uw naam of e-mailadres.</li>
    <li>
        Berichten worden versleuteld opgeslagen. De sleutel staat alleen in de link naar het bericht en wordt niet in
        onze database opgeslagen.
    </li>
    <li>Berichten worden verwijderd nadat ze zijn gelezen of uiterlijk wanneer de door u gekozen termijn verloopt.</li>
    <li>Wij gebruiken geen diensten voor webanalyse.</li>
    <li>
        Om de dienst te financieren, tonen wij advertenties van Google. Cookies en vergelijkbare technieken die daarvoor
        niet strikt noodzakelijk zijn, gebruiken wij alleen met uw toestemming.
    </li>
</ul>

<h2>3. Bezoek aan de website en serverlogbestanden</h2>
<p>
    Wanneer u Nachricht.co bezoekt, stuurt uw browser automatisch gegevens naar onze server. Daarbij verwerken wij uw
    IP-adres, de datum en het tijdstip van het bezoek, het opgevraagde adres (URL), de eerder bezochte pagina
    (referrer), de hoeveelheid overgedragen gegevens, de HTTP-statuscode en het type en de versie van uw browser en uw
    besturingssysteem.
</p>
<p>
    Wij hebben deze gegevens nodig om de website te leveren en de stabiliteit en veiligheid ervan te waarborgen, in het
    bijzonder om aanvallen en misbruik te herkennen en af te weren. De rechtsgrond is art. 6 lid 1 onder f AVG; ons
    gerechtvaardigd belang is een veilige en storingsvrije werking. De logbestanden worden uiterlijk na 14 dagen
    verwijderd, tenzij een concreet beveiligingsincident vereist dat ze als bewijs langer worden bewaard. Deze gegevens
    worden niet samengevoegd met andere gegevensbronnen.
</p>
<p>
    De website wordt gehost door een hostingprovider die de gegevens uitsluitend namens ons en volgens onze instructies
    verwerkt (verwerking in opdracht overeenkomstig art. 28 AVG).
</p>
<p>
    De verbinding met Nachricht.co is versleuteld met TLS. U herkent dit aan „https://” in de adresbalk en aan het
    slotje in uw browser.
</p>

<h2>4. Berichten maken en lezen</h2>
<p>
    Wanneer u een bericht maakt, verwerken wij de tekst van het bericht, een optioneel wachtwoord, de gekozen levensduur
    en de instelling „Verwijderen na het lezen”. De tekst wordt op onze server versleuteld met AES-256 en een willekeurig
    gegenereerde sleutel. Wij slaan alleen de versleutelde tekst op, de voor de versleuteling benodigde
    initialisatievector, een willekeurige identificatiecode, uw instellingen, het tijdstip van aanmaken en – als u er
    een instelt – een hashwaarde van het wachtwoord, nooit het wachtwoord zelf. De sleutel maakt deel uit van de link
    die u ontvangt en wordt niet in onze database opgeslagen.
</p>
<p>
    Wanneer de link wordt geopend, slaan wij de identificatiecode en de sleutel tijdens het ophalen op in de sessie van
    de ontvanger, zodat het bericht kan worden ontsleuteld en weergegeven. Het bericht moet binnen vijf minuten worden
    opgehaald; daarna worden deze gegevens uit de sessie verwijderd.
</p>
<p>
    Als „Verwijderen na het lezen” is ingeschakeld, verwijderen wij de versleutelde tekst, de initialisatievector, de
    identificatiecode en de wachtwoordhash direct nadat het bericht voor het eerst is gelezen. Anders, en bij ongelezen
    berichten, gebeurt dit automatisch zodra de gekozen levensduur (twee uur tot 14 dagen) is verstreken. Daarna blijft
    alleen een record zonder inhoud met het tijdstip van aanmaken en de instellingen over, dat niet aan een persoon kan
    worden gekoppeld. Daarnaast tellen wij hoeveel berichten er in totaal zijn gemaakt.
</p>
<p>
    De rechtsgrond is art. 6 lid 1 onder b AVG, omdat de verwerking noodzakelijk is om de door u gebruikte dienst te
    leveren. Bevat een bericht persoonsgegevens van derden, dan baseren wij de verwerking op art. 6 lid 1 onder f AVG;
    ons gerechtvaardigd belang is de vertrouwelijke overdracht van het bericht.
</p>
<p>
    Om misbruik te voorkomen, beperken wij het aantal berichten dat vanaf één IP-adres kan worden gemaakt. Daartoe wordt
    een hashwaarde van uw IP-adres gedurende één minuut in de cache van onze server bewaard (art. 6 lid 1 onder f AVG,
    gerechtvaardigd belang bij het voorkomen van misbruik).
</p>
<p>
    Iedereen die de link kent, kan het bericht lezen. Als u de link deelt met de knoppen voor WhatsApp of Telegram,
    wordt de betreffende dienst met de link geopend. Vanaf dat moment verwerkt de aanbieder van die dienst de link,
    inclusief de sleutel, onder eigen verantwoordelijkheid.
</p>

<h2>5. Cookies en opslag op uw apparaat</h2>
<p>
    Zonder uw toestemming slaan wij alleen informatie op uw apparaat op of lezen wij die uit als dat strikt noodzakelijk
    is om de door u gevraagde dienst te leveren (§ 25 lid 2 nr. 2 van de Duitse Telecommunicatie- en
    digitale-dienstengegevensbeschermingswet, TDDDG). Het gaat om:
</p>
<ul>
    <li>
        een sessiecookie die uw taalkeuze opslaat en het ophalen van een bericht mogelijk maakt, en een cookie ter
        bescherming tegen vervalste verzoeken (CSRF). Beide verlopen twee uur na uw laatste paginabezoek;
    </li>
    <li>een service worker waarmee u Nachricht.co als app kunt installeren. Deze slaat geen persoonsgegevens op.</li>
</ul>
<p>
    De verdere verwerking van de daarbij verkregen gegevens is gebaseerd op art. 6 lid 1 onder b en f AVG. Alle andere
    cookies en vergelijkbare technieken gebruiken wij alleen met uw toestemming (§ 25 lid 1 TDDDG, art. 6 lid 1 onder a
    AVG), zoals beschreven in de volgende paragrafen. U kunt cookies op elk moment verwijderen in de instellingen van uw
    browser.
</p>

<h2 id="consent">6. Toestemmingsbeheer</h2>
<p>
    Om uw toestemming te verkrijgen en vast te leggen, gebruiken wij het platform „Privacy en berichten” (een
    toestemmingsbeheerplatform volgens het IAB Transparency &amp; Consent Framework) van Google Ireland Limited, Gordon
    House, Barrow Street, Dublin 4, Ierland („Google”). Daarbij worden uw IP-adres, informatie over uw browser en
    apparaat en uw keuzes en het tijdstip daarvan verwerkt. Uw keuzes worden tot 13 maanden opgeslagen in cookies of in
    de lokale opslag van uw browser (bijv. „FCCDCF”, „FCNEC”), zodat wij u niet bij elk bezoek opnieuw hoeven te vragen.
</p>
<p>
    De rechtsgrond is art. 6 lid 1 onder c AVG in samenhang met art. 7 lid 1 AVG, omdat wij moeten kunnen aantonen dat
    toestemming is gegeven; het opslaan van uw keuze op uw apparaat is toegestaan op grond van § 25 lid 2 nr. 2 TDDDG.
    Via hetzelfde platform detecteert Google of een adblocker actief is en kan het in dat geval een melding tonen. De
    rechtsgrond daarvoor is art. 6 lid 1 onder f AVG; ons gerechtvaardigd belang is de financiering van de gratis
    dienst.
</p>
<p>
    <strong>
        U kunt uw toestemming op elk moment met ingang van de toekomst intrekken of wijzigen door onderaan de pagina op
        „Privacy-instellingen” te klikken.
    </strong>
    Dit doet geen afbreuk aan de rechtmatigheid van de verwerking vóór de intrekking.
</p>

<h2>7. Advertenties met Google AdSense</h2>
<p>
    Om Nachricht.co gratis te kunnen aanbieden, tonen wij advertenties via Google AdSense, een dienst van Google Ireland
    Limited. Met uw toestemming gebruiken Google en zijn partners cookies en vergelijkbare technieken om advertenties te
    leveren, te personaliseren en te meten en om fraude te voorkomen. Daarbij worden met name uw IP-adres, informatie over
    uw browser en apparaat, de bezochte pagina, uw interacties met advertenties en cookie-ID's verwerkt. De betrokken
    partners en hun doeleinden ziet u in het toestemmingsvenster.
</p>
<p>
    De rechtsgrond is uw toestemming op grond van art. 6 lid 1 onder a AVG en § 25 lid 1 TDDDG. Zonder uw toestemming
    kan Google niet-gepersonaliseerde of beperkte advertenties tonen die geen cookies voor advertentiedoeleinden
    gebruiken; uw IP-adres wordt dan alleen verwerkt om de advertenties te leveren en fraude te voorkomen (art. 6 lid 1
    onder f AVG, gerechtvaardigd belang bij de financiering van de dienst). Advertentiecookies van Google worden tot
    13 maanden opgeslagen.
</p>
<p>
    Meer informatie vindt u in het
    <a href="https://policies.google.com/privacy?hl=nl" target="_blank" rel="noopener nofollow">privacybeleid van Google</a>
    en onder <a href="https://policies.google.com/technologies/partner-sites?hl=nl" target="_blank" rel="noopener nofollow">„Hoe Google gegevens gebruikt van sites of apps die onze services gebruiken”</a>.
    Gepersonaliseerde advertenties kunt u daarnaast beheren in
    <a href="https://myadcenter.google.com/" target="_blank" rel="noopener nofollow">Mijn advertentiecentrum</a> van
    Google.
</p>

<h2>8. Doorgifte naar derde landen</h2>
<p>
    Google verwerkt gegevens ook in de VS. Google LLC is gecertificeerd onder het EU-U.S. Data Privacy Framework,
    waarvoor de Europese Commissie een adequaatheidsbesluit heeft vastgesteld (art. 45 AVG). U kunt de certificering
    controleren op de <a href="https://www.dataprivacyframework.gov/list" target="_blank" rel="noopener nofollow">website van het Data Privacy Framework</a>.
    Daarnaast gebruikt Google de standaardcontractbepalingen van de Europese Commissie (art. 46 lid 2 onder c AVG).
</p>

<h2>9. Contact per e-mail</h2>
<p>
    Als u per e-mail contact met ons opneemt, verwerken wij uw e-mailadres, eventueel uw naam en de inhoud van uw
    bericht om uw verzoek af te handelen. De rechtsgrond is art. 6 lid 1 onder f AVG; ons gerechtvaardigd belang is het
    beantwoorden van uw verzoek. Voor meldingen op grond van de Digital Services Act geldt daarnaast art. 6 lid 1 onder c
    AVG. Wij verwijderen de gegevens zodra uw verzoek is afgehandeld, tenzij wettelijke bewaarplichten van toepassing
    zijn.
</p>

<h2>10. Links naar andere websites</h2>
<p>
    Links naar andere websites, zoals GitHub, WhatsApp of Telegram, zijn gewone links. Gegevens worden pas aan de
    betreffende aanbieder doorgegeven wanneer u op zo'n link klikt. Voor de verwerking op die websites is de betreffende
    aanbieder verantwoordelijk.
</p>

<h2>11. Uw rechten</h2>
<p>U heeft het recht op</p>
<ul>
    <li>inzage in de gegevens die wij over u verwerken (art. 15 AVG),</li>
    <li>rectificatie van onjuiste gegevens (art. 16 AVG),</li>
    <li>wissing van uw gegevens (art. 17 AVG),</li>
    <li>beperking van de verwerking (art. 18 AVG),</li>
    <li>overdraagbaarheid van gegevens (art. 20 AVG) en</li>
    <li>intrekking van gegeven toestemming met ingang van de toekomst (art. 7 lid 3 AVG).</li>
</ul>
<p>
    <strong>
        Recht van bezwaar: als wij uw gegevens verwerken op grond van art. 6 lid 1 onder f AVG, kunt u daartegen op elk
        moment bezwaar maken om redenen die verband houden met uw specifieke situatie (art. 21 AVG).
    </strong>
</p>
<p>
    Neem hiervoor contact op via <a href="mailto:info@nachricht.co">info@nachricht.co</a>. Omdat wij berichten
    opslaan zonder verband met uw persoon, kunnen wij ze in de regel alleen aan u koppelen als u ons de link naar het
    bericht geeft (art. 11 AVG).
</p>
<p>
    Daarnaast kunt u een klacht indienen bij een toezichthoudende autoriteit voor gegevensbescherming (art. 77 AVG).
    Voor ons is bevoegd: de Landesbeauftragter für den Datenschutz und die Informationsfreiheit Baden-Württemberg,
    Lautenschlagerstraße 20, 70173 Stuttgart, Duitsland,
    <a href="https://www.baden-wuerttemberg.datenschutz.de" target="_blank" rel="noopener nofollow">www.baden-wuerttemberg.datenschutz.de</a>.
</p>

<h2>12. Verplichting tot verstrekking en geautomatiseerde besluitvorming</h2>
<p>
    U bent wettelijk noch contractueel verplicht ons gegevens te verstrekken. Zonder de overdracht van uw IP-adres
    kunnen wij de website echter niet leveren, en zonder de tekst van een bericht kunnen wij het niet aanmaken. Wij maken
    geen gebruik van geautomatiseerde besluitvorming, met inbegrip van profilering, in de zin van art. 22 AVG.
</p>

<h2>13. Wijzigingen van deze privacyverklaring</h2>
<p>
    Wij passen deze privacyverklaring aan wanneer onze dienst of de wetgeving verandert. De hier gepubliceerde versie is
    van toepassing.
</p>

<p class="legalPage__updated">{{ __('legal.lastUpdated') }}</p>
