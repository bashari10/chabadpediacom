# Elastic Email – חיבור דומיינים (DNS ב-Cloudflare)

נוצר: 2026-11-26 · חשבון Elastic Email: admin (התחברות ב-Chrome)

## chabadpedia.com — חסום
בניסיון להוסיף: "This domain is associated with another account and can't be added to this account."
הדומיין כבר משויך לחשבון Elastic Email אחר ש-Elastic לא נקב בשמו (לא ידוע של מי).
→ דורש החלטה: לשחרר מהחשבון האחר, או להשתמש בחשבון שבו הוא כבר נמצא.

## chabadpedia.co.il — מוכן להוספה
DNS מתארח ב-Cloudflare (gabe/ruth.ns.cloudflare.com). MX = Google Workspace.

### 1. SPF  (עריכת רשומת TXT קיימת על @)
קיים:  v=spf1 mx a include:sv51.byethost51.org a:sv51.byethost51.org ip4:64.227.46.250 include:_spf.google.com ~all
צריך להוסיף:  include:_spf.elasticemail.com
חדש:   v=spf1 mx a include:sv51.byethost51.org a:sv51.byethost51.org ip4:64.227.46.250 include:_spf.elasticemail.com include:_spf.google.com ~all

### 2. DKIM  (TXT חדש)
Name:  api._domainkey
Value: v=DKIM1; k=rsa; p=<מפתח ציבורי ארוך — יועתק ישירות מ-Elastic בכפתור Copy>

### 3. CNAME  (חדש)
Name:  tracking
Value: api.elasticemail.com

### 4. DMARC  (TXT חדש — רק אחרי אימות SPF+DKIM)
Name:  _dmarc
Value: v=DMARC1;p=none;

## הערות
- שינוי ה-SPF נוגע ברשומה חיה של דואר Google Workspace — להוסיף include בלבד, לא להחליף.
- byethost51 נראה שריד ישן; לא להסיר בלי אישור.
- אין רשומת DMARC כרגע.

---
## עדכון 2026-11-26 — chabadpedia.co.il הושלם ✅
כל 4 הרשומות נוספו ב-Cloudflare (חשבון Bashari10@gmail.com / "Default account" 0a9402) ואומתו ב-Elastic:
- SPF ✓  (עודכן: נוסף include:_spf.elasticemail.com)
- DKIM ✓  (TXT api._domainkey, הודבק ישירות מ-Elastic)
- CNAME tracking → api.elasticemail.com ✓  (DNS only, לא proxied)
- DMARC ✓  (_dmarc = v=DMARC1; p=none;)
כל הרשומות אומתו גם ב-dig מול 1.1.1.1. Elastic הציג "Your domain is verified!".
נותר באשף: שלב "Set default sender" — החלטת המשתמש (איזו כתובת From).

## chabadpedia.com — עדיין חסום
רשום בחשבון Elastic אחר ש-Elastic לא נקב בשמו. ממתין להחלטת המשתמש.

---
## עדכון 2026-11-26 (2) — chabadpedia.com הושלם ✅
הדומיין כבר לא היה חסום. נוספו ואומתו ב-Cloudflare (חשבון Shragac@gmail.com) 4 רשומות:
- SPF ✓  (v=spf1 include:_spf.elasticemail.com include:_spf.google.com ~all)
- DKIM ✓  (api._domainkey — ערך ייחודי ל-.com, הודבק מ-Elastic)
- CNAME tracking → api.elasticemail.com ✓  (DNS only)
- DMARC ✓  (_dmarc = v=DMARC1; p=none;)
אומת ב-dig וב-Elastic ("verified").

## סטטוס כולל
- שני הדומיינים (.co.il ו-.com) מאומתים ב-Elastic Email.
- ✋ חשבון Elastic עדיין לא מאומת (דורש כרטיס אשראי ב-Stripe — אישור זמני, ללא חיוב). עד שהחשבון יאומת, Elastic לא שולח מיילים כלל.
- ⚠️ chabadpedia.co.il כבר הועבר לשלוח דרך Elastic SMTP, ולכן כרגע לא שולח מיילים עד אימות החשבון. חלופה זמנית: להחזיר ל-Gmail.

---
## עדכון 2026-11-26 (3) — אימות חשבון נכשל, חזרה ל-Gmail
- אימות חשבון Elastic נכשל: "This card has already been used for verification" — הכרטיס כבר שימש לחשבון Elastic אחר. דרוש כרטיס אחר, או פנייה לתמיכת Elastic.
- המשתמש ביקש להחזיר את מייל chabadpedia.co.il ל-Gmail עד שיסדר את החשבון. נשלחה לסשן coil-analytics הנחיה לבטל את מעבר ה-Elastic SMTP ולשחזר את הגדרת ה-Gmail (עם גיבוי).
- כל הגדרות Elastic נשמרו (שני הדומיינים מאומתים, רשומות DNS ב-Cloudflare, אישור SMTP ב-~/backups/secrets/) — להחזרה כשהחשבון יאומת.
- נשקל: מחיקת החשבון (Profile → Delete account) — לא בוצעה.

---
## עדכון 2026-12-01 — חשבון חדש, המייל עובד מקצה לקצה ✅✅
- נפתח/אומת חשבון Elastic חדש (admin@chabadpedia.com, מסלול חינם 100/יום). **שני הדומיינים (.co.il ו-.com) מאומתים בו** (Verified, Tracking: Secured).
- נוצר אישור SMTP חדש (שם משתמש גלובלי-ייחודי): **mw-coil@chabadpedia.co.il**, שרת smtp.elasticemail.com פורט 2525. הסיסמה נשמרה ב-`~/backups/secrets/elastic-smtp-coil.txt` (chmod 600) + בלוק הגדרה ב-`~/backups/secrets/coil-localsettings-smtp.php`.
- **אין יותר חסימת אימות כרטיס** — החשבון שולח. 3 מיילי בדיקה נשלחו ב-2026-12-01, Elastic Activity: **Submitted 3 / Delivered 3 (100%)**, 0 bounce:
  1. בדיקת שרת #1 (python smtplib) → Delivered.
  2. בדיקת שרת #2 (ווידוא כפול) → Delivered.
  3. בדיקה מתוך MediaWiki של chabadpedia.co.il (אחרי החלת ההגדרה) → Delivered.
- **LocalSettings.php של chabadpedia.co.il עודכן** (ע"י סשן coil-analytics, עם גיבוי `LocalSettings.php.bak_2026-12-01`): `$wgSMTP` → Elastic, `$wgPasswordSender`=noreply@chabadpedia.co.il (From), `$wgEmergencyContact`=admin@chabadpedia.co.il, הוק `UserMailerTransformMessage` שמכריח Reply-To=admin@chabadpedia.co.il. האתר מחזיר 200.
- נותר לוודא (אופציונלי): שהמיילים מגיעים לתיבת admin@chabadpedia.com ולא ל-Spam (שליחה ראשונה מהדומיין).

---
## עדכון 2026-12-01 (2) — תיקון ספאם ל-chabadpedia.com (bounce domain)
- הבעיה: מיילים מ-chabadpedia.com נפלו ל-Spam ב-Gmail. Gmail עצמו ציין: "marked as spam because previous messages from elasticemail.com were marked as spam". כלומר Return-Path היה על elasticemail.com (מוניטין משותף גרוע ב-IP החינמי). chabadpedia.co.il עבר כי הוא דומיין ותיק עם מוניטין חזק.
- אבחון: ה-DNS של שני הדומיינים תקין וזהה (SPF/DKIM/DMARC/MX) — לא תקלת הגדרה אלא מוניטין/alignment.
- תיקון: הופעל **Custom Bounce domain** ל-chabadpedia.com ב-Elastic. נוספה ב-Cloudflare (Shragac) רשומת CNAME: `bounces.chabadpedia.com → bounces.elasticemail.net` (DNS only). אומת ב-Elastic ("custom bounce domain is now verified"). מעכשיו Return-Path מיושר ל-chabadpedia.com, לא ל-elasticemail.com.
- tracking on/off: אין מתג חשוף בתוכנית החינם (עמוד Tracking and pruning מציג רק Return bounces). לא הגורם שגוגל ציין.
- נותר: חימום מוניטין (המשתמש ילחץ "Report not spam" + עוד שליחות לגיטימיות). מומלץ בעתיד להוסיף bounce domain גם ל-chabadpedia.co.il (חשבון Bashari10) לעקביות — לא דחוף, הוא כבר נוחת בתיבה.

---
## עדכון 2026-12-22 — חשבון Elastic שלישי (הוחלף שוב)
- המשתמש החליף חשבון Elastic Email מחדש. בחשבון החדש **שני הדומיינים כבר Verified + Tracking Secured**; ה-DNS ב-Cloudflare לא נגעתי (עדיין תקף מהחשבונות הקודמים — DKIM של Elastic משותף).
- SMTP credential ישן (mw-coil@chabadpedia.co.il) מת. נוצר חדש: **mw-coil-2026@chabadpedia.co.il** (השם הישן "already taken" ב-namespace גלובלי). נשמר ב-`~/backups/secrets/elastic-smtp-coil.txt` ו-`coil-localsettings-smtp.php` (chmod 600). נבדק מהשרת → Sent/Delivered.
- **From לכל אתר (בקשת המשתמש):** אנגלי=admin@chabadpedia.com, עברי=admin@chabadpedia.co.il.
- **אתר אנגלי (chabadpedia.com):** הועבר מ-Gmail ל-Elastic (בלוק Gmail הושאר כהערה/fallback). `$wgPasswordSender=admin@chabadpedia.com`. גיבוי `~/backups/LocalSettings.php.bak_2026-12-22_024848`. נבדק: Sent מ-admin@chabadpedia.com.
- **אתר עברי (chabadpedia.co.il):** נשלחה בקשת עדכון לסשן "Remove old Google Analytics on chabadpedia.co.il" [f7e826] — $wgSMTP ל-creds החדשים + From=admin@chabadpedia.co.il. ממתין לאישור המשתמש בסשן ההוא (אין לי גישה ישירה לקבצי /home/chabadpedia).
- **קישור unsubscribe/tracking מכוער:** במסלול החינם של Elastic **אי אפשר להסיר** — נבדק בממשק (רק Return bounces) וגם header `IsTransactional:true` (עם/בלי Custom headers) → עדיין מוזרק. המשתמש אישר להמשיך ככה. להסרה אמיתית: מסלול בתשלום, או SMTP לא-Elastic (Gmail/Workspace).

### השלמה 2026-12-22 (2) — שני האתרים פעילים ✅
- **עברי:** סשן [f7e826] החיל את העדכון — `$wgSMTP` ל-mw-coil-2026, `$wgPasswordSender=admin@chabadpedia.co.il`, Reply-To hook נשמר. php -l עבר, אתר 200, מייל בדיקה SENT OK. גיבוי `~/backups/LocalSettings.php.bak_2026-12-22`.
- **אנגלי:** בדיקה ברמת MediaWiki (getEmailer()->send) → isOK=YES, נשלח. מאשר שהנתיב האמיתי (PEAR Mail + Elastic) עובד מ-admin@chabadpedia.com.
- שני האתרים נבדקו לרמת "Elastic קיבל/Sent"; מסירה לתיבה לא אומתה ידנית (המשתמש יכול לראות בתיבת bashari10@gmail.com).
