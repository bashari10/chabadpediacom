# סטטוס – chabadpedia.com

עודכן: 2026-12-27 · בדיקות: אין חבילת בדיקות (בדיקות ידניות מול השרת) · main=@7dc8d1b3 (לפני הקומיט של ה־handoff) · כל 12 סעיפי מסמך "משימות שרת" הושלמו

> **31.12.2026, 11:34 UTC: robots.txt, נפתח לגוגל גם `redlink=1` (שלב 2)** ✅ 13 בדיקות כללים עברו
> לפני כן נבדק: Googlebot ביום: 28.12: ‏2,704, ‏29.12: ‏3,109, ‏30.12: ‏2,001; מהן `mobileaction`: ‏538, ‏1,145, ‏798. הסך לא עלה. עומס ממוצע (sar): ‏4.7, ‏6.1, ‏2.7. הסורק מ־AS54801: ‏0 בקשות מאז 29.12. הבא בתור, באישור: `redirect=no`.
> **השבתה קצרה 29.12, סביב 13:40 UTC:** כ־1,270 שגיאות, עומס 212, זיכרון פנוי 483MB. ככל הנראה סורק מ־`66.166`, ‏`66.167`, ‏`67.102` (רשום על Cox, ‏AS22773): כ־222 אלף בקשות באותו יום, רובן `Special:RecentChangesLinked`. ירד מאז לאלפים ביום. לא לחסום את ה־AS, זו ספקית ביתית; אם יחזור, אימות Cloudflare לדפים המיוחדים הכבדים.

> **28.12.2026, 01:08 UTC: robots.txt, קבוצה נפרדת ל־Googlebot (בקשת לקוח, שלב 1)** ✅ הכללים נבדקו
> לגוגל בלבד נפתח `/index.php?*mobileaction=`, כדי שיראה את ה־`noindex` ויסיר כתובות כפולות. דפי `Special:` דרך index.php נשארו חסומים, ושאר הסורקים לא הושפעו. כשמשנים את קבוצת `*`, לעדכן גם את קבוצת Googlebot, כי גוגל קורא רק אותה.
> נבדק: `oldid`, ‏`action=edit`, ‏`redirect=no` ו־`mobileaction` כבר מחזירים `noindex` ו־canonical נכון. **השלבים הבאים, רק אם העומס תקין ובאישור:** קודם `redlink=1` (כ־15 אלף דפים חסרים), אחר כך `redirect=no`. ‏`oldid=`, ‏`action=edit`, היסטוריה ו־`Special:` נשארים חסומים: לפי מדגם של הלקוח מ־Search Console כמעט אין מהם כניסות.
> מטמון Cloudflare של robots.txt נוקה ב־28.12 (רק הכתובת הזו), והקובץ החדש מוגש.
> `text.chabadpedia.com` ו־`zitut.chabadpedia.com` (‏MediaWiki 1.40.3, משתמשים אחרים בשרת): בדפי `mobileaction` אין `noindex` ואין canonical, ולכן לא לפתוח אותם לפני שזה מתוקן.
> בסיס להשוואה, בקשות Googlebot ביום: 24.12: ‏2,066, ‏25.12: ‏1,748, ‏26.12: ‏3,042, ‏27.12: ‏3,103 (מהן ל־`mobileaction` עד 20 ביום).

> **28.12.2026: גם chabadpedia.co.il שודרג ל־1.43.15** (בסשן שלו) ✅ התמונות באתר באנגלית נבדקו
> בזמן המעבר שם (00:18–00:24 UTC) ה־API החזיר שגיאות תמונה, והאתר באנגלית שמר 294 תשובות כאלה במטמון. הן נמחקו, ו־46 דפים עם "Error creating thumbnail" רועננו; 45 תוקנו. לזכור בתחזוקה הבאה של האתר בעברית: אחריה לבדוק את האתר באנגלית.
> `ForeignThumbCompat` הוסר ב־28.12, 00:36 UTC (עותק: `~/backups/ForeignThumbCompat-removed-2026-12-28`). ההסרה הייתה מוקדמת מדי: פרטי התמונות נשמרים במטמון עד 4 שעות, והישנים היו בלי `thumburls`. נוקו 71,064 רשומות מטמון ורועננו 36 דפים; 35 תוקנו. נשאר רק `The Rebbe Accepting The Nesius` (התמונה `כתר ע''ה שנה.png`, ‏17.3 מגה־פיקסל, מעל מגבלת 12.5 באתר בעברית).
> **עומס והשבתה, 28.12:** שגיאות ב־00:33–00:35 (הסיבה לא ידועה), ו־00:39–00:44 שני האתרים כמעט לא הגיבו. לפי הסשן של האתר בעברית, לולאה שהוא הריץ תפסה מעל 6 מתוך 8 ליבות. ב־00:35 הופעלו מחדש MariaDB וכל שירותי PHP, כנראה על ידי `/root/scripts/check-ram.sh` (cron של root כל 5 דקות; לא ניתן לקריאה מכאן).
> **Cloudflare:** ‏AS54801 ‏(Zillion Network; ‏`189.13.192.0/20`, ‏`45.207.232.0/21`) נוסף לכלל הקיים "Block bad Sources" בשני האתרים. סורק משם שלח את רוב הבקשות, כמעט כולן לגרסאות ישנות ולהשוואות. בשני האתרים 5 מתוך 5 הכללים תפוסים, ולכן חסימות חדשות מוסיפים לכלל הזה.

> **27.12.2026, 22:54 UTC: הליבה שודרגה מ־1.43.1 ל־1.43.15** ✅ נבדק באתר החי
> קריאה בלבד בערך 3 דקות (22:53:54 עד 22:56:46). `update.php` לקח 15 שניות, לוג: `~/logs/update-1.43.15-2026-12-27.log`. מספר הגרסאות, המשתמשים, הדפים והיומנים זהה לפני ואחרי; 2,717 שורות ב־cu_changes עברו לטבלאות החדשות של CheckUser. 74 דפים בלי שגיאות, 60 תמונות נטענו, SMTP קיבל מייל בדיקה.
> ⚠️ **תוסף מקומי חדש: `extensions/ForeignThumbCompat`** (וקטע בסוף LocalSettings.php). בלעדיו כל התמונות מ־chabadpedia.co.il נשברות, כי 1.43.15 דורשת `iiprop=thumburls` והאתר בעברית עדיין על 1.43.1. (הוסר ב־28.12, ראו למעלה.)
> TemplateStylesExtender עלה מ־1.2.2 ל־3.1.0 (הישן מפיל דפים בגרסה החדשה). התוספים שהותקנו בנפרד עודכנו ל־REL1_43. בלי תיקיות `.git` (נשמרו ב־`~/upgrade-1.43.15/gits`).
> **חזרה לאחור:** הקוד הישן ב־`~/backups/old-site-1.43.1-2026-12-27` (בלי `images/` ו־`sitemap/`, שהועברו לאתר החדש); מסד הנתונים ב־`~/backups/pre-upgrade-2026-12-27/db-final.sql.gz`. שחזור המסד ימחק עריכות שנעשו אחרי השדרוג.
> לא הועתקו: `xmlrpc.php`, `readme.html`, `license.txt` (WordPress), `AdminControlFlags`, `MinervaNeue1`, ותיקיית ה־CTRL-X. לא נבדק: מראה בדפדפן, והעלאת קובץ דרך הממשק (האחסון עצמו נבדק). העותק `site/` במאגר הזה עודכן ל־1.43.15, עם סיסמאות ומפתחות ממוסכים.

> **סשן 27.12.2026: התקנת WikiSEO (בקשת שרגא), בדיקת Maps** ✅ WikiSEO נבדק מול האתר החי
> `extensions/WikiSEO` מ־REL1_43, קומיט `88e45b6` (Gerrit של ויקימדיה), הועתק בלי `.git`. בסוף LocalSettings.php: ‏OpenGraph, ‏Twitter, ‏SchemaOrg ותיאור אוטומטי. `WikiSeoOverwritePageImage` נשאר כבוי. גיבוי: `~/backups/LocalSettings.php.bak_2026-12-27_203856`. ביטול: להסיר את הבלוק מסוף הקובץ.
> תיאור נוצר רק בשמירת דף. לדפים קיימים: מילוי חד־פעמי של כל הערכים (namespace 0) הסתיים ב־27.12 בשעה 21:32 UTC; 78 תיאורים שהיו רק "." נמחקו (רשימה: `~/logs/wikiseo-no-description-2026-12-27.tsv`); לוג: `~/logs/wikiseo-descriptions-2026-12-27.log`. ל־`GenerateDescription.php` יש באג עם `--cleanSentence` (TypeError), ולכן הורץ עותק מתוקן עם המרה ל־`(bool)`. גיבוי הטבלה לפני ההרצה: `~/backups/page_props_2026-12-27_204410.sql.gz`. בדף הראשי התיאור האוטומטי יוצא ".", וצריך תיאור ידני.
> ⚠️ **תיקון מקומי ב־WikiSEO, יידרס בעדכון התוסף:** `includes/DeferredDescriptionUpdate.php`. הבאג (קיים גם ב־master): ‏`doUpdate` קרא מ־PageProps (מטמון של 10 שניות), ולכן אחרי צפייה בדף לא כתב מחדש את התיאור ש־LinksUpdate מחק. התיקון קורא ישירות מה־primary. לפני: כ־2/3 מהערכים שהתרעננו איבדו תיאור; אחרי: 19 מתוך 19 נשמרו. גיבוי המקור: `~/backups/WikiSEO-DeferredDescriptionUpdate.php.bak_2026-12-27_213518`, הקובץ המתוקן: `~/backups/DDU_patched.php`. הושלמו 437 ערכים; סה"כ 12,250 מתוך 12,328 עם תיאור, ול־78 אין טקסט מתאים (`~/logs/wikiseo-no-text-2026-12-27.tsv`), כולל הדף הראשי ודפי Portal.
> **Maps 15.1 לא הותקן.** הפקודה שבבקשה נכשלת בלי `composer.lock`, ו־`composer update` מלא משדרג 6 ספריות ליבה ומסיר 6. אם יוחלט להתקין: ספריות נפרדות, קודם על עותק.
> הליבה שודרגה ל־1.43.15 באותו יום (ראו למעלה).

> **סשן 23.12.2026: החרגת מנהלים מחסימת יצירת חשבונות + יצירת Sholem Lougov** ⚠️ נבדק ברינדור בשרת; אישור מלא בדפדפן כמנהל טרם נבדק
> מקור החסימה ("registrations by email only"): `extensions/JPCustom/src/Hooks.php`. כש־`MediaWiki:DisableRegistration` הוא true, ה־hook ‏`BeforePageDisplay` מחק את תוכן `Special:CreateAccount` לכולם, והציג את `MediaWiki:DisableAccountMessage`. אישור בקשה ב־ConfirmAccounts עובר דרך הדף הזה, ולכן נחסמו גם ביורוקרטים. (גרסה קודמת של הרשומה ייחסה זאת בטעות רק להרשאות.)
> התיקון בשני חלקים: (1) ב־Hooks.php נוסף התנאי `!$user->isAllowed( 'createaccount' )`; גיבוי `~/backups/JPCustom-Hooks.php.bak_2026-12-23_201642`. (2) ב־LocalSettings.php נוסף `$wgGroupPermissions['sysop']['createaccount'] = true`, כי ConfirmAccount מפנה מי שאין לו ההרשאה ל־RequestAccount; גיבוי `~/backups/LocalSettings.php.bak_2026-12-23_201004`. `*` ו־`user` נשארו בלי ההרשאה.
> Sholem Lougov: נוצר חשבון (user id 2674) מהשרת עם createAndPromote, האימייל הוגדר ומאומת, והבקשה 11355 נמחקה מ־`account_requests` (בלי רשומה ב־`account_credentials`). לא נשלח לו מייל; הכניסה דרך איפוס סיסמה.

> **סשן 24.11.2026: הקמה, אבטחה, וכל משימות השרת** ✅ נבדק מול השרת (curl מקומי, API, ובחלק מהמקרים גם בדפדפן)
> SSH עם מפתח. גיבוי מלא ל־GitHub (קוד ובסיס נתונים) ותמונות ל־tar. אבטחה: הוצאו מהאתר `dump.sql`, ‏`LocalSettings.php.bak_*` ו־`adminer.php`, והוחלפו המפתחות הסודיים וסיסמת בסיס הנתונים. סעיפים 1–11 בוצעו (פירוט בטבלה): אינדקס חיפוש, rest.php (בלוק fastcgi ב־Vhost), sitemap ו־robots בשני האתרים עם cron, canonical, alias `קובץ:` לקבצים מהאתר העברי, Phonos עם eSpeak וסקריפט `~/bin/phonos-espeak`, ffmpeg, רישיון קנייני בשני האתרים, והסרת GA מהאתר העברי. ‏`objectcache` עבר OPTIMIZE.
> ⚠️ שינויים באתר העברי נעשים מסשן נפרד בחיבור ChabadPediaCoIl (משתמש `chabadpedia`). ‏Cloudflare לא נוקה, כי אין גישה.

## סביבה
- MediaWiki 1.43.15, עיצוב Vector 2022, ‏PHP 8.3 בשורת הפקודה ו־PHP-FPM 8.1 בשרת, ‏MariaDB 11.4, שפת האתר: `en`
- שרת: 8 ליבות, ‏15GB RAM (כ־3.4GB זמינים), דיסק 154GB (39GB פנויים)
- משתמש `chabadpediacom` **בלי sudo/root**. אין גישה לקונפיגורציית nginx (‏CloudPanel). ‏PHP-FPM 8.1, פורט 16002
- Cloudflare לפני האתר: בקשות אוטומטיות מקבלות 403 (challenge). בדיקות נעשו מול השרת ישירות (`--resolve ...:127.0.0.1`)
- crontab: יצירת sitemap כל לילה ב־03:30. Docker לא מותקן. ffmpeg 6.1 מותקן (24.11). espeak-ng ו־lame מותקנים (24.11). גישת root קיימת דרך SSH עם מפתח
- **מסד קבוע לשדרוגים ולבדיקות: `chabadpedia_staging`.** להשאיר אותו קיים, ובין בדיקות ריק (רוקן ב־27.12.2026). אין צורך ב־root: למשתמש מסד הנתונים של האתר (`chabadpedia`) יש בו הרשאות מלאות. ההרשאה היא לאתר באנגלית בלבד.
  - שימוש: לשחזר אליו גיבוי, ולהריץ עותק של הקוד **מחוץ לתיקיית האתר**, על 127.0.0.1 בלבד. דוגמה להגדרות שמנתקות דואר ומשימות רקע: `~/upgrade-1.43.15/staging-conf/LocalSettings.php` (מכילה הגנה לפי נתיב, לעדכן אותו בכל שימוש).
  - ⚠️ אותו משתמש ניגש גם למסד החי `chabadpedia`. לפני שחזור, `update.php` או מחיקה לוודא ששם המסד הוא `chabadpedia_staging`.
  - בסיום: למחוק את הטבלאות, לא את המסד. עותק מלא תופס כ־2.5GB.

## מה בוצע
- ✅ התחברות SSH עם מפתח (מפתח `id_rsa` מהמחשב שלך). תוקנו הרשאות תיקיית הבית ל־750
- ✅ גיבוי למאגר פרטי `bashari10/chabadpediacom` ב־GitHub: קוד האתר ובסיס הנתונים דחוס ומפוצל (`db/`)
- ✅ גיבוי תמונות בשרת: `~/backups/chabadpedia-images-2026-11-24.tar` (‏4.6GB)
- ✅ מפתח Deploy בשרת (`~/.ssh/github_backup_deploy`, כינוי `github-backup`)

## מצב המשימות (מסמך "משימות שרת")
| # | משימה | מצב בפועל |
|---|---|---|
| 1 | חיפוש | ✅ האינדקס נבנה מחדש (24.11): ‏25,052 שורות, אחת לכל דף. Rebbe → ‏11,042, ‏Lubavitch → ‏3,360, ‏Tanya → ‏1,676. החיפוש המלא עובד. ההשלמה האוטומטית תלויה ב־rest.php (סעיף 2) |
| 2 | `rest.php` (השלמה אוטומטית) | ✅ תוקן (24.11): בלוק `location ^~ /rest.php/` עם fastcgi ישיר ל־`127.0.0.1:16002` ו־`REQUEST_URI $request_uri`. ‏`/rest.php/v1/search/title?q=Rebbe` מחזיר JSON |
| 3 | Sitemap | ✅ נוצר ב־`sitemap/` (24.11): ‏16 קבצים, ‏11,945 ערכים בלי הפניות. מוגש כ־`text/xml`. ‏cron כל לילה ב־03:30, לוג ב־`~/logs/sitemap.log` |
| 4 | robots.txt | ✅ הוחלף לפי המסמך (24.11). הגרסה הישנה, כולל Crawl-delay ל־Bing ו־Google, שמורה ב־`~/backups/removed-from-webroot/` |
| 5 | canonical | ✅ הוגדר `$wgEnableCanonicalServerLink = true` (24.11). נבדק ב־Main_Page ובדף הפניה |
| 6 | נגן אודיו (TimedMediaHandler) | ✅ בצד השרת: `[[File:x.mp3]]` מ־cphe מוצג כ־`<audio>` עם מקור תקין (200 audio/mpeg). טבלת `transcode` קיימת, ולכן update.php לא נדרש. הקישורים בדפים הם בעיקר `[[Media:...]]`, כלומר קישור ישיר ולא נגן. לא נבדק בדפדפן. ffmpeg הותקן (24.11): תמונה ממוזערת לסרטון `ניגון_לשבת_ויום_טוב.mp4` נוצרה מחדש. המרות VP9 ישנות נכשלו (timeout), אבל הקובץ הוא h264/aac ומתנגן ישירות בכל דפדפן |
| 7 | שלושה קבצים פגומים | ✅ הסיבה: אלה דפי הפניה באתר העברי, וה־API שלו מחזיר את היעד עם התחילית `קובץ:`, שהאתר האנגלי לא הכיר. נוסף `$wgNamespaceAliases['קובץ'/'תמונה'] = NS_FILE`. שלושת הקבצים נטענים, וה־API מחזיר 200. לא נמחק כלום |
| 8 | Google Analytics באתר העברי | ✅ הושבת (24.11) דרך חיבור ChabadPediaCoIl: השורות של ההרחבה ושל `$wgGoogleAnalyticsAccount` הפכו להערות. אין קוד GA בדף הבית וב־Common.js |
| 9 | Shraga לקבוצת bot | ✅ כבר חבר ב־bot (וגם ב־sysop, bureaucrat ו־interface-admin) |
| 10 | רישיון | ✅ אנגלית (24.11): קנייני, `All rights to the text are reserved to Nostalgius Inc.`, ‏`Project:Terms of Use`, בלי url ובלי אייקון. נבדק ב־siteinfo ובתחתית הדף. הוסר `<img>` ריק של סמל הרישיון (`unset($wgFooterIcons['copyright'])`). ✅ עברית (24.11): `כל הזכויות על הטקסט שמורות ל-Nostalgius Inc.`, ‏`Project:תנאי שימוש`. נבדק ב־siteinfo |
| 11 | Phonos | ✅ eSpeak ו־lame הותקנו (24.11). `$wgPhonosEspeak` מצביע על `~/bin/phonos-espeak`, סקריפט שמוסיף את `en` לרשימת הקולות. נבדק עם `lang="en"`, בלי lang, עם `en-us` ועם `he`: כולם מייצרים mp3 תקין שמוגש כ־200. ‏`{{Audio|file.mp3}}` מנגן בלי שגיאה. לא נבדק בדפדפן |
| 12 | שאלות לבירור | ✅ נענו (ראה למטה) |

## האתר העברי (chabadpedia.co.il)
- ✅ robots.txt ו־sitemap (24.11): ‏`/sitemap/sitemap-index-chabadpediacoil.xml`, ‏23 קבצים, ‏12,773 ערכים במרחב הראשי. שניהם מוגשים כקבצים (200)
- ✅ cron לילי ב־04:00 (24.11), לוג ב־`~/logs/sitemap.log` של המשתמש chabadpedia

## ממצאים נוספים
- PHP opcache: שינוי ב־`LocalSettings.php` נקלט רק אחרי כמה שניות
- `/README.md` ושאר קבצי הטקסט בתיקיית האתר **נגישים לציבור**. לכן הקבצים האלה נשמרים במאגר הגיבוי ולא בתיקיית האתר
- ✅ `$wgDebugLogFile` (נתיב שלא קיים) הושבת. לדיבאג זמני: `~/logs/mediawiki-debug.log`
- ✅ **תוקן ב־24.11.2026:** שלושת הקבצים הבאים הועברו אל `~/backups/removed-from-webroot/` (הרשאות 700). עכשיו הם מחזירים 404, או מפנים לדף ויקי ריק. לא נמצאו קבצים רגישים נוספים. קודם לכן הם היו נגישים לציבור (HTTP 200):
  - `dump.sql`: דאמפ מלא של בסיס הנתונים (משתמשים, האשים של סיסמאות, אימיילים)
  - `LocalSettings.php.bak_20260222_040418`: סיסמת בסיס הנתונים ו־`$wgSecretKey`, מוגש כטקסט גולמי
  - `adminer.php`: ממשק כניסה לבסיס הנתונים
  - Cloudflare challenge מקשה על בוטים, אבל לא חוסם גולש אנושי
- ✅ הוחלפו `$wgSecretKey`, ‏`$wgUpgradeKey` ו־`$wgAuthenticationTokenVersion` (‏1→2). עותק קודם: `~/backups/removed-from-webroot/LocalSettings.php.before-key-rotation-2026-11-24`
- ✅ סיסמת בסיס הנתונים הוחלפה (24.11) ב־CloudPanel, ו־`$wgDBpassword` עודכן. הסיסמה הישנה כבר לא עובדת
- `$wgMainCacheType = CACHE_DB`: טבלת `objectcache` ירדה מ־1,716MB ל־1,380MB אחרי OPTIMIZE (24.11, ‏11 שניות). רק 13 רשומות מתוך 733 אלף פגו, ולכן אין מה למחוק. ‏486MB מהנפח הם מטמון `diff` (‏166 אלף השוואות גרסאות, כנראה מבוטים). ה־robots.txt החדש חוסם אותם, והנפח אמור לרדת תוך כשבוע
- דיסק: 33GB פנויים (הגיבויים ב־`~/backups` תופסים כ־5.6GB)

## זיכרון בשרת (נבדק 24.11)
- 12GB בשימוש מתוך 15GB, ו־1.3GB ב־swap. ‏**MariaDB תופס 9GB**: `innodb_buffer_pool_size` של 8GB, מלא
- `max_connections=512`, השיא היה **385** חיבורים במקביל (כנראה בוטים), ו־`sort_buffer_size` של 8MB → קפיצות זיכרון ו־swap
- PHP-FPM: האתר העברי 1.2GB, האתר האנגלי 0.85GB. ‏nginx: ‏0.7GB
- מהמשתמש `chabadpedia` אפשר לראות רק את בסיס הנתונים האנגלי (2.9GB). הגודל של שאר בסיסי הנתונים לא ידוע (צריך root)

## איפה עצרנו / הצעד הבא
כל סעיפי המסמך סגורים. הצעד הבא הוא **סעיף 12 (לעתיד), שלב 1: פינוי זיכרון**. צריך root, והמשתמש עוד לא אישר להתחיל:
1. לבדוק את הגודל של כל בסיסי הנתונים (`information_schema` כ־root)
2. להקטין את `innodb_buffer_pool_size` ל־5 או 6GB, את `max_connections` ל־150 בערך ואת `sort_buffer_size` ל־2MB (בהגדרות MariaDB), ואז restart (ניתוק של כמה שניות)
3. רק אחר כך: Docker ו־Elasticsearch עם הגבלה של 2GB, ואז CirrusSearch ו־Wanda
- דרך מוצעת לגישת root: חיבור SSH חדש באפליקציה בשם `ChabadPediaRoot` (`root@83.136.237.116`), או פקודות שהמשתמש מריץ בעצמו
- מעקב: לבדוק ש־`~/logs/sitemap.log` התעדכן אחרי 03:30, ושה־sitemap העברי התעדכן אחרי 04:00. להגיש את שני ה־sitemaps ב־Google Search Console (המשתמש)

## תשובות לסעיף 12
- **סוג שרת:** VPS, אבל למשתמש הזה אין root/sudo. כדי להתקין שירותים צריך גישת root או את ממשק CloudPanel
- **RAM:** ‏15GB סך הכול, כ־3.4GB זמינים. Elasticsearch עם 2GB אפשרי, אבל צפוף
- **Docker:** לא מותקן. צריך root
- **הרשאות:** יש כתיבה ל־`extensions/` ול־`LocalSettings.php`. אפשר להגדיר cron למשתמש (`crontab -e`)
