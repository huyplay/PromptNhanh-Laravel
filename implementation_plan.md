# 🚀 PromptNhanh — Kế Hoạch Dự Án Chi Tiết

> **Slogan gợi ý:** *"Prompt xịn — AI chiến — Làm việc thông minh hơn"*  
> **Domain:** `promptnhanh.com`  
> **Stack:** Laravel 11 · Tailwind CSS v3 · Alpine.js · Livewire · MySQL · Redis · Browser Extension (Manifest V3 - Chrome only)

### ✅ Các Quyết Định Đã Xác Nhận
| # | Hạng mục | Quyết định |
|---|---|---|
| 1 | Creator doanh thu | Được % nếu prompt gắn tag **pro** |
| 2 | Extension | Chrome only (Manifest V3) |
| 3 | Thanh toán | Chuyển khoản ngân hàng + API bank kiểm tra giao dịch tự động |
| 4 | Xem prompt | Xem & copy trực tiếp trên web, không cần tải file |
| 5 | Ngôn ngữ | Tiếng Việt (mặc định) + Tiếng Anh |
| 6 | AI Integration | Gemini API — gợi ý prompt, auto-tag, tìm kiếm ngữ nghĩa |

---

## 📌 Tổng Quan Dự Án

**PromptNhanh** là nền tảng thư viện prompt AI dành riêng cho người dùng Việt Nam, nhắm đến thế hệ trẻ (Gen Z & Millennials) đang làm việc, học tập và sáng tạo cùng AI. Dự án gồm 3 sản phẩm chính:

| Sản phẩm | Mô tả |
|---|---|
| 🌐 **Web App** | Thư viện prompt theo ngành nghề, combo tình huống, hệ thống bán gói subscription |
| 🧩 **Browser Extension** | Sidebar/popup hỗ trợ viết prompt ngay trong ChatGPT, Claude, Gemini,... |
| 🔧 **Admin Panel** | Quản lý prompt, người dùng, gói, doanh thu, duyệt prompt cộng đồng |

---

## 🎨 Design System & Phong Cách

### Visual Identity
- **Mood:** Dark mode là chính, có toggle light. Cảm giác **tech-savvy, sleek, Gen-Z friendly**
- **Color Palette:**
  - `Primary:` Gradient tím-xanh (`#7C3AED → #2563EB`)
  - `Accent:` Neon cyan (`#06B6D4`) cho highlight
  - `Background Dark:` `#0A0A0F` (gần đen, có depth)
  - `Surface:` `#111827` cards với glassmorphism
  - `Text:` `#F9FAFB` chính, `#9CA3AF` phụ
- **Typography:** `Inter` hoặc `Plus Jakarta Sans` từ Google Fonts
- **Icons:** Heroicons + Lucide
- **Animations:** Framer Motion patterns bằng Alpine.js + CSS transitions

### UI Patterns
- Glassmorphism cards với `backdrop-blur`
- Gradient borders trên premium cards
- Skeleton loaders thay spinner
- Toast notifications góc dưới phải
- Infinite scroll cho danh sách prompt
- Spotlight search (Cmd+K)
- Confetti khi mua gói thành công 🎊

---

## 🏗️ Kiến Trúc Hệ Thống

```mermaid
graph TB
    subgraph "Client Layer"
        WEB[Web Browser]
        EXT[Browser Extension]
    end

    subgraph "Laravel Backend"
        API[REST API / Breeze Auth]
        LW[Livewire Components]
        QUEUE[Queue Workers]
    end

    subgraph "Data Layer"
        MYSQL[(MySQL 8)]
        REDIS[(Redis Cache)]
        S3[File Storage / Local]
    end

    subgraph "External Services"
        PAY[VNPay / MoMo / ZaloPay]
        MAIL[Mail SMTP]
        AI[AI APIs - Optional]
    end

    WEB --> API
    WEB --> LW
    EXT --> API
    API --> MYSQL
    API --> REDIS
    API --> QUEUE
    QUEUE --> PAY
    QUEUE --> MAIL
```

---

## 📂 Cấu Trúc Database

### Bảng Chính

```sql
-- Người dùng
users: id, name, username, email, avatar, bio, role[user/creator/admin], points, created_at

-- Gói subscription
plans: id, name, slug, price, duration_days, daily_download_limit, features(json), is_popular, is_active

-- Đơn hàng / subscription của user
subscriptions: id, user_id, plan_id, starts_at, ends_at, status[active/expired/cancelled], payment_method, transaction_id

-- Danh mục ngành nghề
categories: id, name, slug, icon, description, sort_order, is_active

-- Combo tình huống (ví dụ: "Marketing cho TikTok Shop", "Code Review workflow")
combos: id, category_id, title, slug, description, thumbnail, difficulty[beginner/mid/pro], tags(json), view_count, download_count, rating_avg, status[draft/pending/approved/rejected], user_id, is_featured, price_type[free/premium]

-- Prompt đơn lẻ trong combo
prompts: id, combo_id, title, content, order_index, ai_target[all/chatgpt/claude/gemini/copilot], variables(json), notes, token_estimate

-- Biến trong prompt (để user điền vào)
prompt_variables: id, prompt_id, key, label, placeholder, type[text/select/textarea], options(json)

-- Lịch sử tải của user
download_logs: id, user_id, combo_id, downloaded_at

-- Rating & Review
reviews: id, user_id, combo_id, rating, comment, is_verified_purchase, created_at

-- Bộ sưu tập của user
collections: id, user_id, name, is_public
collection_combos: id, collection_id, combo_id

-- Tags
tags: id, name, slug, color
combo_tags: combo_id, tag_id

-- Notification
notifications: id, user_id, type, data(json), read_at, created_at
```

---

## 🗺️ Sitemap & Routing

### Public Routes
```
/                          → Landing page
/explore                   → Khám phá tất cả combo
/category/{slug}           → Combo theo ngành
/combo/{slug}              → Chi tiết combo + preview
/creator/{username}        → Trang profile creator
/pricing                   → Bảng giá các gói
/blog                      → Blog tips AI (SEO)
/extension                 → Trang giới thiệu extension
```

### Auth Routes
```
/register                  → Đăng ký
/login                     → Đăng nhập
/oauth/google              → Google OAuth
/oauth/facebook            → Facebook OAuth
```

### Dashboard (user đăng nhập)
```
/dashboard                 → Tổng quan
/dashboard/library         → Thư viện đã tải / lưu
/dashboard/collections     → Bộ sưu tập của tôi
/dashboard/subscription    → Gói hiện tại + lịch sử
/dashboard/submit          → Đăng combo prompt lên
/dashboard/my-prompts      → Các combo tôi đã đăng
/dashboard/settings        → Cài đặt tài khoản
```

### Admin Routes
```
/admin                     → Dashboard admin
/admin/combos              → Duyệt combo (pending)
/admin/users               → Quản lý user
/admin/plans               → Quản lý gói
/admin/orders              → Đơn hàng
/admin/analytics           → Phân tích doanh thu
```

---

## 💰 Hệ Thống Gói & Thanh Toán

### Gói Đề Xuất

| Gói | Giá | Limit tải/ngày | Thời hạn | Đặc quyền |
|---|---|---|---|---|
| 🆓 **Free** | 0đ | 3 combo | Mãi mãi | Xem preview, tải free combo |
| ⚡ **Starter** | 49k/tháng | 15 combo | 30 ngày | Tất cả combo, không quảng cáo |
| 🔥 **Pro** | 99k/tháng | 50 combo | 30 ngày | + Ưu tiên combo mới, badge Creator |
| 👑 **Unlimited** | 199k/tháng | Không giới hạn | 30 ngày | + Early access, API key, priority support |

### Thanh Toán — Chuyển Khoản Ngân Hàng
- User chọn gói → hiển thị STK + nội dung CK có mã đơn hàng unique
- **Cron Job / Queue** gọi API bank (SePay / Casso / MB OpenAPI) mỗi 30s check lịch sử giao dịch
- Match nội dung CK với mã đơn → tự động kích hoạt gói
- Gửi email xác nhận đơn hàng
- **Fallback:** Admin có thể manually approve đơn

---

## 🧩 Browser Extension

### Tính Năng
- **Sidebar Panel** hiện ra khi hover vào cạnh phải màn hình khi đang dùng ChatGPT/Claude/Gemini
- **Quick Search:** Tìm kiếm prompt nhanh theo từ khóa
- **Prompt Builder:** Điền biến vào template, copy vào chat
- **History:** 10 prompt gần nhất đã dùng
- **Snippet Library:** Lưu đoạn text hay dùng offline
- **Tone Adjuster:** Điều chỉnh tone của prompt (formal/casual/creative)

### Tech Stack Extension
- Manifest V3 (Chrome + Edge + Brave)
- Vanilla JS + Vite build
- Content Script inject sidebar
- Background Service Worker cho auth token
- Sync với tài khoản web qua REST API

### Platforms Hỗ Trợ
- `chat.openai.com` (ChatGPT)
- `claude.ai`
- `gemini.google.com`
- `copilot.microsoft.com`
- `poe.com`
- `chat.mistral.ai`

---

## 📦 Laravel Module Breakdown

### Phase 1 — Core MVP (4-6 tuần)

**Module 1: Auth & User**
- [ ] Laravel Breeze + Socialite (Google, Facebook)
- [ ] Email verification
- [ ] Profile page với avatar upload
- [ ] Badge system (Free/Starter/Pro/Unlimited/Creator/Admin)

**Module 2: Prompt Library**
- [ ] CRUD Combo + Prompt (Admin)
- [ ] Category & Tag management
- [ ] Search với Laravel Scout + MeiliSearch (hoặc LIKE query đơn giản MVP)
- [ ] Filter: Ngành, độ khó, AI target, miễn phí/premium
- [ ] Trang chi tiết combo: preview 1-2 prompt đầu, lock phần còn lại
- [ ] Copy to clipboard với animation

**Module 3: Download & Access Control**
- [ ] Middleware kiểm tra subscription còn hạn
- [ ] Logic đếm lượt tải trong ngày (Redis counter)
- [ ] Download log
- [ ] Rate limiting

**Module 4: Subscription & Payment**
- [ ] Trang Pricing
- [ ] Tích hợp VNPay / MoMo
- [ ] Webhook xử lý thanh toán thành công
- [ ] Email confirmation đơn hàng
- [ ] Subscription management (xem gói, hủy auto-renew)

### Phase 2 — Community & Growth (3-4 tuần)

**Module 5: Creator Platform**
- [ ] Form submit combo (multi-step wizard)
- [ ] Preview trước khi submit
- [ ] Admin duyệt combo (queue)
- [ ] Thống kê cho creator: views, downloads, rating

**Module 6: Social Features**
- [ ] Rating & Review hệ thống
- [ ] Collections (bookmark)
- [ ] Share combo với OG image tự generate
- [ ] Follow creator
- [ ] Notification bell

**Module 7: Gamification**
- [ ] Points khi tải/review/đăng combo
- [ ] Leaderboard creators tuần này
- [ ] Badge đặc biệt

### Phase 3 — Extension & Advanced (4-6 tuần)

**Module 8: Browser Extension**
- [ ] Chrome Extension MVP
- [ ] API endpoints cho extension
- [ ] Sync session extension ↔ web
- [ ] Prompt Builder với variable filling

**Module 9: AI Features — Gemini API**
- [ ] Gợi ý prompt tương tự khi xem chi tiết combo
- [ ] Auto-tag & auto-categorize khi creator submit combo
- [ ] Prompt quality score (Gemini đánh giá độ rõ ràng, hiệu quả)
- [ ] "Hỏi AI" sidebar — user mô tả nhu cầu, Gemini gợi ý combo phù hợp
- [ ] Gemini fill-variable thông minh: điền biến vào prompt dựa trên context user cho

---

## 🗂️ Cấu Trúc File Laravel

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   ├── ComboController.php
│   │   ├── CategoryController.php
│   │   ├── SubscriptionController.php
│   │   ├── PaymentController.php
│   │   ├── CreatorController.php
│   │   ├── CollectionController.php
│   │   └── Admin/
│   ├── Middleware/
│   │   ├── CheckSubscription.php
│   │   └── CheckDailyDownloadLimit.php
│   └── Requests/
├── Models/
│   ├── User.php
│   ├── Combo.php
│   ├── Prompt.php
│   ├── Plan.php
│   ├── Subscription.php
│   └── ...
├── Services/
│   ├── PaymentService.php      ← VNPay/MoMo logic
│   ├── SubscriptionService.php
│   ├── DownloadService.php     ← Redis counter logic
│   └── NotificationService.php
├── Jobs/
│   ├── SendOrderConfirmationEmail.php
│   └── ProcessPaymentWebhook.php
resources/
├── views/
│   ├── layouts/
│   │   ├── app.blade.php      ← Main layout
│   │   └── admin.blade.php
│   ├── components/
│   │   ├── combo-card.blade.php
│   │   ├── prompt-preview.blade.php
│   │   ├── plan-card.blade.php
│   │   └── ...
│   └── pages/
│       ├── home.blade.php
│       ├── explore.blade.php
│       ├── combo-detail.blade.php
│       └── ...
├── css/app.css                ← Tailwind entry
└── js/app.js                  ← Alpine.js + custom JS
```

---

## 🔐 Security Checklist

- [ ] CSRF protection (Laravel default)
- [ ] SQL Injection: Eloquent ORM
- [ ] XSS: Blade escaping
- [ ] Rate limiting trên API và download endpoint
- [ ] Validate webhook signature từ payment gateway
- [ ] Signed URLs cho nội dung prompt (không cache được)
- [ ] Content-Security-Policy headers

---

## 📈 SEO & Marketing

- SSR với Blade (tốt cho SEO)
- OG Image tự động cho mỗi combo
- Sitemap tự động (`spatie/laravel-sitemap`)
- Structured data (JSON-LD) cho combo
- Blog nội dung về tips prompt AI (thu hút organic traffic)
- Schema: `HowTo`, `Article`, `Product`

---

## 🛠️ Tech Stack Chi Tiết

| Layer | Technology |
|---|---|
| **Backend** | Laravel 11, PHP 8.3 |
| **Frontend** | Blade, Tailwind CSS v3, Alpine.js |
| **Realtime** | Livewire 3 (cho search, filter live) |
| **Database** | MySQL 8.0 |
| **Cache/Session** | Redis |
| **Queue** | Laravel Queue (Redis driver) |
| **Search** | Laravel Scout + MeiliSearch (hoặc TNTSearch) |
| **Auth** | Laravel Breeze + Socialite |
| **Payment** | VNPay SDK, MoMo API |
| **Mail** | SMTP / Mailgun |
| **File Storage** | Local disk / AWS S3 compatible |
| **Extension** | Vanilla JS + Vite, Manifest V3 |
| **Dev Tools** | Laravel Telescope, Debugbar |
| **Deployment** | Laravel Forge / Shared Hosting / VPS |

---

## 📅 Lộ Trình Thực Hiện

```
Tháng 1 - MVP Core:
  ├── Tuần 1-2: Setup project, DB migration, Auth, UI System
  ├── Tuần 3-4: Prompt Library, Category, Search, Detail page
  └── Tuần 5-6: Subscription, Payment (VNPay/MoMo), Download logic

Tháng 2 - Community:
  ├── Tuần 1-2: Creator submit form, Admin review panel
  ├── Tuần 3: Rating, Review, Collections, Notifications
  └── Tuần 4: Gamification, Leaderboard, Social sharing

Tháng 3 - Extension & Polish:
  ├── Tuần 1-2: Browser Extension (Chrome MVP)
  ├── Tuần 3: Extension sync, Prompt Builder
  └── Tuần 4: Performance optimization, SEO, Beta launch
```

---

## 🚀 Thứ Tự Build (Đã Được Xác Nhận)

> [!IMPORTANT]
> **Bắt đầu build ngay tại `c:\laragon\www\promptnhanh`**

### Bước 1 — Setup Project
```bash
cd c:\laragon\www
composer create-project laravel/laravel promptnhanh
cd promptnhanh
composer require laravel/breeze laravel/socialite spatie/laravel-permission spatie/laravel-sitemap mcamara/laravel-localization
npm install -D tailwindcss postcss autoprefixer @tailwindcss/forms @tailwindcss/typography
npm install alpinejs
```

### Bước 2 — Database & Migration
```bash
php artisan migrate
```

### Bước 3 — Build theo Phase
1. UI System (layout, design tokens, components)
2. Auth + Profile
3. Prompt Library (view, copy, filter)
4. Subscription + Bank Payment
5. Creator dashboard + % revenue
6. Admin panel
7. Gemini AI integration
8. i18n (vi/en)
9. Chrome Extension

