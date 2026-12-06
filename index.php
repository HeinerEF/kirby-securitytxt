<?php
      // \site\plugins\heineref_securitytxt\index.php
/**
 * security.txt
 *
 * shows 'security.txt' at your 'https://example.com/.well-known/security.txt'
 *
 * like     https://www.rfc-editor.org/info/rfc9116/ - published: April 2022
 * see also https://heise.de/-11402351 Missing contact option: Germany is sleeping on security via security.txt
 *
 * it does not implements a "PGP Signature" yet. The German BSI does not signs it "security.txt" yet (as of 2026-09-04).
 *
 * @author        HeinerEF
 * @last update   2026-12-06 by HeinerEF (add translation files for the blueprint file)
 * @updated       2026-12-05 by HeinerEF (some more changes to the text formatting to meet the @Kirby Team's requirements)
 * @updated       2026-12-01 by HeinerEF (first changes to the text formatting to meet the @Kirby Team's requirements)
 * @updated       2026-10-03 by HeinerEF (new plugin structure by Nico)
 * @updated       2026-09-25 by HeinerEF
 * @updated       2026-09-19 by HeinerEF
 * @updated       2026-09-11 by HeinerEF
 * @updated       2026-09-06 by HeinerEF
 * @updated       2026-08-30 by HeinerEF
 * @updated       2026-08-22 by HeinerEF
 * @created       2026-08-08 by HeinerEF
 */

use Kirby\Toolkit\Date;

Kirby::plugin(
  name: 'heineref/securitytxt',
  extends: [

    'translations' => A::keyBy(A::map(
      Dir::read(__DIR__ . '/translations'),
      fn($file) => A::merge(['lang' => F::name($file),], Yaml::decode(Data::read(__DIR__ . '/translations/' . $file)))
    ), 'lang'),

    'blueprints' => [ // look also at: "/site/blueprints/tabs", which overwrite the following file(s)
      'tabs/securitytxt' => __DIR__ . '/blueprints/tabs/securitytxt.yml',
    ],

    'routes' => [
      [
        'pattern' => [
          'security.txt',
          '.well-known/security.txt'
        ],
        'action'  => function() {

          if (site()->securityshowsecuritytxt()->isFalse()) {

            return false; // => '"security.txt" not found'

          };


          if (site()->securityoptions() == 'date') {

            $expiresDate = site()->securityexpires()->toDate('Y-m-d\TH:i:s\Z');

          } else {

            $expiresDate = new Date('last day of last month 12:00'); // this base date for the expiration date changes only once a month
            $interval = DateInterval::createFromDateString(site()->securityvalidity());
            $expiresDate->add($interval);
            $expiresDate = str_replace(' ', 'T', substr($expiresDate->toString('datetime'), 0, 19)) . 'Z'; // 'Z' (= 'UTC' = 'GMT'), not 'z' according to the RFC errata dated 2022-12-10 to Section 2.5.5 !

          };

          $canonicalUrl = kirby()->url() . '/.well-known/security.txt'; // this URL does NOT include the language code (such as "/en/")!

          $securitytxt = Str::ascii( str_replace('%url%', kirby()->url(), site()->securitytext()) );

          $securitytxt = $securitytxt
          ."\n\n".'# Canonical link'."\n".
          'Canonical: ' . $canonicalUrl
          ."\n\n".'# Expires'."\n".
          'Expires: ' . $expiresDate."\n";

          /**
           * @Todo: add code for the "PGP Signature" of $securitytxt here, if you need this option
           */

          return new Response($securitytxt, 'text/plain');

        }
      ],

    ],

  ]
);
