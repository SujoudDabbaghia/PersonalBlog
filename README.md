# Personal Blog API

مشروع **مدونة شخصية** باستخدام Laravel، يحتوي على إدارة المقالات، التعليقات، المستخدمين، والفئات مع واجهة API كاملة مدعومة بـ **Token-based Authentication** عبر Laravel Sanctum.

---

## التقنيات المستخدمة

- Laravel 10
- MySQL
- Laravel Sanctum (API Token Authentication)
- Observer (لمراقبة تحديث وإنشاء المقالات)
- Job Queues (لإرسال إشعارات البريد الإلكتروني في الخلفية)
- Laravel Resource (لتنسيق البيانات في JSON)
- Storage (لتخزين الصور المرفقة)

---

## هيكل المشروع

### 1. Controllers

| controller | الوظيفة |
|-----------|---------|
| `AuthApiController` | تسجيل الدخول، تسجيل الخروج، تسجيل الخروج من جميع الأجهزة |
| `PostApiController` | CRUD للمقالات، إدارة الصور المرفقة |
| `CommentApiController` | CRUD للتعليقات، عرض التعليقات المعلقة، الموافقة على التعليقات |
| `CategoryApiController` | CRUD للفئات |
| `UserApiController` | عرض المستخدمين، حذف المستخدمين (مع منع حذف Admin) |

### 2. Observer

- `PostObserver`:
  - `creating`: يسجل `published_at` عند إنشاء المقال.
  - `updating`: يسجل `updated_at` عند تعديل المقال.
  - `created`: يرسل Job لإشعار المستخدمين عند نشر مقال جديد.

### 3. Job Queues

- `SendNewPostNotification`:
  - تُرسل إشعار بالبريد الإلكتروني لجميع المستخدمين عند نشر مقال جديد.
  - تعمل في الخلفية لضمان استجابة سريعة للـ API.
  - قائمة الانتظار (Queue) محددة في `.env`:
    ```env
    QUEUE_CONNECTION=database
    ```

---

##  Authentication

- **Login**: `POST /api/login`  
  Request:
  ```json
  {
    "email": "user@example.com",
    "password": "password"
  }
