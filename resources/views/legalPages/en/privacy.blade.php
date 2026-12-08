<p>
    In this privacy policy we inform you, in accordance with Art. 13 of the General Data Protection Regulation (GDPR),
    which personal data we process when you use Nachricht.co, for which purposes and on which legal basis we do so,
    and which rights you have.
</p>

<h2>1. Controller</h2>
@include('legalPages.partials.operator')
<p>
    We have not appointed a data protection officer, as we are not legally required to do so.
</p>

<h2>2. Summary</h2>
<ul>
    <li>You can use Nachricht.co without registering. We do not ask for your name or email address.</li>
    <li>
        Messages are stored encrypted. The key is only contained in the link to the message and is not stored in our
        database.
    </li>
    <li>Messages are deleted after they have been read or, at the latest, when the period you selected expires.</li>
    <li>We do not use any web analytics services.</li>
    <li>
        To finance the service, we display advertising from Google. We only use cookies and similar technologies that
        are not strictly necessary with your consent.
    </li>
</ul>

<h2>3. Visiting the website and server log files</h2>
<p>
    When you visit Nachricht.co, your browser automatically sends data to our server. We process your IP address, the
    date and time of the request, the requested address (URL), the previously visited page (referrer), the amount of
    data transferred, the HTTP status code as well as your browser type, browser version and operating system.
</p>
<p>
    We need this data to deliver the website and to ensure its stability and security, in particular to detect and
    prevent attacks and abuse. The legal basis is Art. 6 (1) (f) GDPR; our legitimate interest lies in secure and
    trouble-free operation. The log files are deleted after 14 days at the latest, unless a specific security incident
    requires them to be kept longer as evidence. This data is not combined with other data sources.
</p>
<p>
    The website is operated by a hosting provider that processes the data exclusively on our behalf and according to
    our instructions (data processing on behalf of the controller pursuant to Art. 28 GDPR).
</p>
<p>
    The connection to Nachricht.co is encrypted with TLS. You can recognise this by “https://” in the address bar and
    the padlock symbol in your browser.
</p>

<h2>4. Creating and reading messages</h2>
<p>
    When you create a message, we process the text of the message, an optional password, the selected lifetime and the
    “Delete after reading” setting. The text is encrypted on our server using AES-256 and a randomly generated key. We
    only store the encrypted text, the initialisation vector required for encryption, a random identifier, your
    settings, the time of creation and, if you set one, a hash of the password, never the password itself. The key is
    part of the link you receive and is not stored in our database.
</p>
<p>
    When the link is opened, we store the identifier and the key in the recipient's session for the duration of the
    retrieval so that the message can be decrypted and displayed. The message has to be retrieved within five minutes;
    after that, this information is removed from the session.
</p>
<p>
    If “Delete after reading” is enabled, we delete the encrypted text, the initialisation vector, the identifier and
    the password hash immediately after the message has been read for the first time. Otherwise, and for unread
    messages, this happens automatically when the selected lifetime (two hours to 14 days) expires. Afterwards, only a
    record without content containing the time of creation and the settings remains, which cannot be attributed to any
    person. In addition, we count how many messages have been created in total.
</p>
<p>
    The legal basis is Art. 6 (1) (b) GDPR, as the processing is necessary to provide the service you use. If a message
    contains personal data of third parties, we base the processing on Art. 6 (1) (f) GDPR; our legitimate interest
    lies in the confidential transmission of the message.
</p>
<p>
    To prevent abuse, we limit the number of messages that can be created from one IP address. For this purpose, a hash
    of your IP address is kept in our server's cache for one minute (Art. 6 (1) (f) GDPR, legitimate interest in
    preventing abuse).
</p>
<p>
    Anyone who knows the link can read the message. If you share the link using the WhatsApp or Telegram buttons, the
    respective service opens with the link. From then on, the provider of that service processes the link, including
    the key, under its own responsibility.
</p>

<h2>5. Cookies and storage on your device</h2>
<p>
    Without your consent, we only store information on your device or access it if this is strictly necessary to
    provide the service you requested (Section 25 (2) no. 2 of the German Telecommunications Digital Services Data
    Protection Act, TDDDG). These are:
</p>
<ul>
    <li>
        a session cookie that stores your language selection and makes it possible to retrieve a message, and a cookie
        that protects against forged requests (CSRF). Both expire two hours after your last page view;
    </li>
    <li>a service worker that allows you to install Nachricht.co as an app. It does not store any personal data.</li>
</ul>
<p>
    Any further processing of the resulting data is based on Art. 6 (1) (b) and (f) GDPR. We only use all other cookies
    and similar technologies with your consent (Section 25 (1) TDDDG, Art. 6 (1) (a) GDPR), as described in the
    following sections. You can delete cookies at any time in your browser settings.
</p>

<h2 id="consent">6. Consent management</h2>
<p>
    To obtain and document your consent, we use the “Privacy &amp; messaging” platform (a consent management platform
    under the IAB Transparency &amp; Consent Framework) of Google Ireland Limited, Gordon House, Barrow Street, Dublin 4,
    Ireland (“Google”). In doing so, your IP address, information about your browser and device as well as your choices
    and the time you made them are processed. Your choices are stored in cookies or in your browser's local storage
    (e.g. “FCCDCF”, “FCNEC”) for up to 13 months so that we do not have to ask you again on every visit.
</p>
<p>
    The legal basis is Art. 6 (1) (c) GDPR in conjunction with Art. 7 (1) GDPR, as we have to be able to demonstrate
    consent; storing your choice on your device is permitted under Section 25 (2) no. 2 TDDDG. Using the same platform,
    Google detects whether an ad blocker is active and may display a notice in that case. The legal basis for this is
    Art. 6 (1) (f) GDPR; our legitimate interest lies in financing the free service.
</p>
<p>
    <strong>
        You can withdraw or change your consent at any time with effect for the future by clicking “Privacy settings”
        at the bottom of the page.
    </strong>
    This does not affect the lawfulness of processing carried out before the withdrawal.
</p>

<h2>7. Advertising with Google AdSense</h2>
<p>
    To be able to offer Nachricht.co free of charge, we display advertising via Google AdSense, a service of Google
    Ireland Limited. With your consent, Google and its partners use cookies and similar technologies to deliver,
    personalise and measure ads and to prevent fraud. In particular, your IP address, information about your browser and
    device, the page visited, your interactions with ads and cookie identifiers are processed. You can see the partners
    involved and their purposes in the consent dialogue.
</p>
<p>
    The legal basis is your consent pursuant to Art. 6 (1) (a) GDPR and Section 25 (1) TDDDG. Without your consent,
    Google may deliver non-personalised or limited ads that do not use cookies for advertising purposes; in that case
    your IP address is only processed to deliver the ads and to prevent fraud (Art. 6 (1) (f) GDPR, legitimate interest
    in financing the service). Google's advertising cookies are stored for up to 13 months.
</p>
<p>
    You can find further information in
    <a href="https://policies.google.com/privacy?hl=en" target="_blank" rel="noopener nofollow">Google's privacy policy</a>
    and under <a href="https://policies.google.com/technologies/partner-sites?hl=en" target="_blank" rel="noopener nofollow">“How Google uses information from sites or apps that use our services”</a>.
    You can also manage personalised advertising in Google's
    <a href="https://myadcenter.google.com/" target="_blank" rel="noopener nofollow">My Ad Center</a>.
</p>

<h2>8. Transfers to third countries</h2>
<p>
    Google also processes data in the USA. Google LLC is certified under the EU-U.S. Data Privacy Framework, for which
    the European Commission has adopted an adequacy decision (Art. 45 GDPR). You can check the certification on the
    <a href="https://www.dataprivacyframework.gov/list" target="_blank" rel="noopener nofollow">Data Privacy Framework website</a>.
    In addition, Google uses the European Commission's standard contractual clauses (Art. 46 (2) (c) GDPR).
</p>

<h2>9. Contact by email</h2>
<p>
    If you contact us by email, we process your email address, your name if provided and the content of your message in
    order to handle your request. The legal basis is Art. 6 (1) (f) GDPR; our legitimate interest lies in answering your
    request. For notices under the Digital Services Act, Art. 6 (1) (c) GDPR applies in addition. We delete the data as
    soon as your request has been dealt with, unless statutory retention obligations apply.
</p>

<h2>10. Links to other websites</h2>
<p>
    Links to other websites, such as GitHub, WhatsApp or Telegram, are simple links. Data is only transferred to the
    respective provider when you click such a link. The respective provider is responsible for the processing on those
    websites.
</p>

<h2>11. Your rights</h2>
<p>You have the right to</p>
<ul>
    <li>access the data we process about you (Art. 15 GDPR),</li>
    <li>rectification of inaccurate data (Art. 16 GDPR),</li>
    <li>erasure of your data (Art. 17 GDPR),</li>
    <li>restriction of processing (Art. 18 GDPR),</li>
    <li>data portability (Art. 20 GDPR) and</li>
    <li>withdraw consent you have given with effect for the future (Art. 7 (3) GDPR).</li>
</ul>
<p>
    <strong>
        Right to object: Where we process your data on the basis of Art. 6 (1) (f) GDPR, you can object at any time on
        grounds relating to your particular situation (Art. 21 GDPR).
    </strong>
</p>
<p>
    To exercise your rights, please contact <a href="mailto:info@nachricht.co">info@nachricht.co</a>. Since we store
    messages without any reference to your person, we can usually only attribute them to you if you provide us with the
    link to the message (Art. 11 GDPR).
</p>
<p>
    You also have the right to lodge a complaint with a data protection supervisory authority (Art. 77 GDPR). The
    authority responsible for us is the State Commissioner for Data Protection and Freedom of Information
    Baden-Württemberg (Landesbeauftragter für den Datenschutz und die Informationsfreiheit Baden-Württemberg),
    Lautenschlagerstraße 20, 70173 Stuttgart, Germany,
    <a href="https://www.baden-wuerttemberg.datenschutz.de" target="_blank" rel="noopener nofollow">www.baden-wuerttemberg.datenschutz.de</a>.
</p>

<h2>12. Obligation to provide data and automated decision-making</h2>
<p>
    You are not legally or contractually obliged to provide us with any data. However, we cannot deliver the website
    without your IP address being transmitted, and we cannot create a message without its text. We do not use automated
    decision-making, including profiling, within the meaning of Art. 22 GDPR.
</p>

<h2>13. Changes to this privacy policy</h2>
<p>
    We adapt this privacy policy when our service or the legal situation changes. The version published here applies.
</p>

<p class="legalPage__updated">{{ __('legal.lastUpdated') }}</p>
