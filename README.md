# جسور للتدريب التعاوني

منصة عربية RTL لإدارة رحلة التدريب التعاوني بين الطلاب، جهات التدريب، الجامعات، الإدارة، الشركاء، وفريق الدعم.

## التشغيل المحلي

1. انسخ ملفات البيئة:
   - `backend/.env.example` إلى `backend/.env`
   - `frontend/.env.example` إلى `frontend/.env.local`
2. شغل الخدمات:

```bash
docker compose up --build
```

3. افتح الواجهة: http://localhost:3000  
4. افتح API: http://localhost:8000/api

## بيانات الدخول التجريبية

كل الحسابات تستخدم كلمة المرور: `password`

| الدور | البريد |
|---|---|
| مشرف أعلى | super@joussor.test |
| مدير منصة | admin@joussor.test |
| طالب | student1@joussor.test |
| جهة تدريب | provider@joussor.test |
| منسق جامعة | university@joussor.test |
| شريك | partner@joussor.test |
| دعم | support@joussor.test |

## الصفحات

- `/login`
- `/student/dashboard`, `/student/profile`, `/student/opportunities`, `/student/opportunities/[id]`, `/student/opportunities/[id]/apply`, `/student/applications`, `/student/applications/[id]`, `/student/readiness`, `/student/certificates`, `/student/certificates/[id]`
- `/provider/dashboard`, `/provider/opportunities`, `/provider/opportunities/create`
- `/university/dashboard`, `/university/reports`
- `/partner/impact`
- `/admin/dashboard`, `/admin/students`, `/admin/providers`, `/admin/universities`, `/admin/opportunities`, `/admin/applications`, `/admin/applications/[id]`, `/admin/settings`, `/admin/audit-logs`
- `/messages`
- `/certificates/verify/[code]`

## ملاحظات هندسية

- الخلفية Laravel + Sanctum + PostgreSQL.
- الواجهة Next.js + TypeScript + Tailwind + TanStack Query.
- كل القوائم الرئيسية تقرأ من API.
- تم استخدام ألوان وتخطيط STITCH: شريط جانبي يمين، بطاقات بيضاء، خلفية فاتحة، أزرق أساسي، أخضر للنمو، وحالات واضحة.
