<?php
      // site\plugins\heineref_securitytxt\translations\en.php
return [
  'HeinerEF.securitytxt.securityinfo.label'  => 'General information',
  'HeinerEF.securitytxt.securityinfo.text'   => 'On August 6, 2026, *heise.de* published an article (link: https://heise.de/-11402351 text: Missing contact option: Germany is sleeping on security via security.txt target: heisede class: externerlink), drew attention to a report from the German **Federal Office for Information Security** (**BSI**) stating that too many websites are failing to use the established contact method for cybersecurity incidents as specified in (link: https://www.rfc-editor.org/info/rfc9116/ text: **RFC 9116** target: rfceditor9116 class: externerlink).
  This Panel page makes it possible to implement the requirements of **RFC 9116** in the “*Kirby style*”.',

  'HeinerEF.securitytxt.securityinfo2securityresearchers.label'  => 'Please note',
  'HeinerEF.securitytxt.securityinfo2securityresearchers.text'   => 'The content of these fields is NOT visible to website visitors and is intended solely for analysis by security researchers.',

  'HeinerEF.securitytxt.securitytranslationinfo.label'  => 'Translation Information',
  'HeinerEF.securitytxt.securitytranslationinfo.text'   => 'For multilingual websites, the following fields can only be filled in using their default language.',

  'HeinerEF.securitytxt.securityrfc9116info.label'  => 'Information from RFC 9116',
  'HeinerEF.securitytxt.securityrfc9116info.text'   => '**5.3. Incorrect or Stale Information**
  If information and resources referenced in a "security.txt" file are incorrect or not kept up to date, this can result in security reports not being received by the organization or sent to incorrect contacts, thus exposing possible security issues to third parties. Not having a "security.txt" ﬁle may be preferable to having stale information in this ﬁle. Organizations must use the "Expires" ﬁeld (see Section 2.5.5) to indicate to researchers when the data in the file is no longer valid.
  Organizations should ensure that information in this file and any referenced resources such as web pages, email addresses, and telephone numbers are kept current, are accessible, are controlled by the organization, and are kept secure.',

  'HeinerEF.securitytxt.securityshowsecuritytxt.label'       => 'Should the "security.txt" file be available, for example, for security researchers?',
  'HeinerEF.securitytxt.securityshowsecuritytxt.options.Yes' => 'Yes',
  'HeinerEF.securitytxt.securityshowsecuritytxt.options.No'  => 'No',
  'HeinerEF.securitytxt.securityshowsecuritytxt.help'        => 'If you select "Yes", the "security.txt" file can be viewed—for example, by security researchers—with the content entered below.
  If you select "No", there is no "security.txt" file available.',

  'HeinerEF.securitytxt.securityheadline1.label'  => 'The file "security.txt"',
  'HeinerEF.securitytxt.securityheadline1.help'   => 'The contents of the "security.txt" file are defined below.',

  'HeinerEF.securitytxt.securitytext.label'  => 'Security Basics Text',
  'HeinerEF.securitytxt.securitytext.help'   => 'The text above is automatically supplemented with the "`Expires: `" date based on the fields below and the "`Canonical: `" link to the "`security.txt`" file.
  In addition, all instances of "`%url%`" in the text above are replaced with the website\'s URL. For multilingual websites, the replacement URL does NOT include the language code (such as "`/en`")!

  Using "`Contact: `" (repeat as needed), specify in order of preference the methods researchers should use to report security vulnerabilities, e.g., via an email address (beginning with "`mailto:`"), a phone number (beginning with "`tel:`"), and/or **preferably, to reduce the potential for abuse**, a website (URL must begin with "`https://`") containing the contact information for the "security contact address," such as "`bugs@example.com`".
  This field **must appear at least once**.

  The optional "`Preferred-Languages: `" field can be used to specify a list of natural languages preferred for submitting security reports. This list may contain multiple values (e.g., "`de, en`") separated by commas.
  If this field is missing, security researchers can assume that English is the language to be used. The order in which they are listed does not indicate priority; the listed languages are intended to have equal priority. If this field is included, at least one language must be specified. This field **must not appear more than once** in a "`security.txt`" file.

  The optional "`Policy: `" field contains a link (the URL must begin with "`https://`") to the page where the vulnerability disclosure policy can be found. This can help security researchers better understand the organization\'s process for reporting vulnerabilities.

  The optional "`Acknowledgments: `" field contains a link (the URL must begin with "`https://`") to a page where security researchers are acknowledged for their reports. The page linked to should include a list of security researchers who have reported vulnerabilities and contributed to their resolution. You should take care to limit the publication of detailed information about vulnerabilities to prevent future attacks.',

  'HeinerEF.securitytxt.securityoptions.label'            => 'Input Options',
  'HeinerEF.securitytxt.securityoptions.options.date'     => 'Expiration Date',
  'HeinerEF.securitytxt.securityoptions.options.duration' => 'Validity Period',
  'HeinerEF.securitytxt.securityoptions.help'             => 'You have two options for specifying the expiration date:
  - **Expiration Date**:
    If you select this option, you can enter the expiration date down to the second. RFC 9116 **recommends** setting the expiration date to a date that is **less than one year in the future** to prevent the data from becoming outdated.
    The entered expiration date is permanently saved unchanged in the “security.txt” file and, like the content of the “Security-Text” field, must be updated by editors and admins as needed.
  - **Validity Period**:
    If you select this option, you can enter a period (to comply with RFC 9116: **max. 1 year**) that is automatically added to the base date (the last day of the previous month at 12:00 p.m. UTC) for the expiration date saved to the “security.txt” file. The base date for the expiration date and the expiration date itself thus change only once a month.
    When using this option, it is recommended that you format the text in the “Security-Text” field and its links so that no links are included that will need to be updated in the future. For example, in accordance with RFC 9116, the contents of the “Contact:” field can also link to an “https:” website managed by Kirby!',

  'HeinerEF.securitytxt.securityvalidity.label'  => 'Validity period',
  'HeinerEF.securitytxt.securityvalidity.help'   => 'RFC 9116 **recommends** that the value of this field be **not more than one year** to avoid staleness (so security researchers should then not trust the file "security.txt").
  Contents e.g.: "8 months 12 days',

  'HeinerEF.securitytxt.securityexpires.label'  => 'Expires at',
  'HeinerEF.securitytxt.securityexpires.help'   => 'The date and time when the content of the "security.txt" file should be considered stale (so security researchers should then not trust it).
  *Make sure you update this value periodically and keep your file under review.*
  RFC 9116 **recommends** setting the value of this field to a date that is **less than one year in the future** to prevent the data from becoming outdated.',

  'HeinerEF.securitytxt.securityresult.label'  => 'Result',
  'HeinerEF.securitytxt.securityresult.text'   => 'Once all changes and entries on this panel page have been saved, you can access the current file "(link: .well-known/security.txt text: **security.txt** target: securitytxt)" to review or verify it.',

];
