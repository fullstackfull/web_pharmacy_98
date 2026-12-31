# SY Cosmetics: Arabic text awaiting a native reader

**Nothing here has been read by a native reader.** The outcome of a reading is recorded in [REVIEW_GATES.md](REVIEW_GATES.md), never here.

A text that SY Cosmetics showed before the platform's work was brought to it is not here: it stands on its site already. A reader begins with
[the sheet of the platform](reviews/R5-arabic-texts-of-the-platform.md), which names every text once beside its English. This file is the record of which line came with which change, and
`scripts/ci/arabic-review-guard.php` refuses a change that adds an Arabic line it does not hold.

The thirteen pull requests named first are the platform's own (`lavkoo`), kept here as they are recorded there.

1. **[What the port brought](#what-the-port-brought)**: every line with Arabic text it adds to `resources/lang`, by the commit that brought it. After a later merge the range is written anew with
   its head as a commit.
2. **[Arabic outside the translation files](#arabic-outside-the-translation-files)**, found by the guard.
3. **[Open pull requests](#open-pull-requests)**: what work that is not merged adds (`docs/gcc/tools/list_arabic_strings.py <checkout>`).
4. **[The Flutter apps](#the-flutter-apps)**, as the platform's list has them.

## Merged before a reader saw it, and frozen here

The thirteen pull requests below merged into `main` without the reading R5 asks for. A merge does not read Arabic, so these lines are still this reader's work; what the
merge changed is only that no generated list can find them any more. Nothing in this part is regenerated -- it is the tool's output of 2026-11-29, kept verbatim -- and the
`R5` row of [REVIEW_GATES.md](REVIEW_GATES.md) points at this section rather than at the pull request numbers it used to name.

247 lines in 13 pull requests.

| PR | Lines | Title |
|---|---:|---|
| 42 | 1 | feat(storefront): new-sale routes refuse a storefront that may not sell yet (GCC-11, default off) |
| 45 | 3 | fix(security): a provider address that only collates equal to a customer's is not that customer, and a second  |
| 52 | 19 | test(security): the products table of the seller API order tests has the two columns the shared product file r |
| 63 | 18 | fix(security): an archive never unpacks to more than 64 MiB, whatever its compressed padding pays for |
| 64 | 4 | merge: take the debug-proof test of the search visibility fix (#46) into gcc/p1-admin-product-country |
| 72 | 4 | chore(gcc): the SKU generator of the bulk import reads the scope from the container, so the constructor of Pro |
| 74 | 6 | test(gcc): close what the mutation pass found loose in the staff country scope tests |
| 78 | 12 | fix(security): remove the open maintenance routes and stop writing one-time codes to the log (hotfix line: sta |
| 87 | 9 | test(gcc): the three readiness tests no longer depend on a leftover shipping_types table (green on MySQL 8 and |
| 90 | 4 | feat(gcc): an invoice names the company that was frozen on the order, not the shop's settings (GCC-13 step 2,  |
| 107 | 10 | docs(gcc): F-01, one active theme per storefront (what is done, the readers and the ones that cache, what is n |
| 111 | 1 | feat(gcc): a storefront is a draft, ready, active or paused (browse only, maintenance or redirect), kept in th |
| 115 | 156 | feat(gcc): the lifecycle and the legal texts of a storefront are run from the admin panel, behind three permis |

## PR 42

| File | Key | Text |
|---|---|---|
| `resources/lang/sa/messages.php` | `storefront_not_open_for_checkout_yet` | هذا المتجر غير متاح للشراء حتى الآن. |

## PR 45

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `this_social_account_shared_no_email_please_use_another_login_method` | لم يشارك حساب التواصل الاجتماعي هذا عنوان بريد إلكتروني. يرجى استخدام طريقة تسجيل دخول أخرى. |
| `resources/lang/ks/new-messages.php` | `this_social_account_shared_no_email_please_use_another_login_method` | لم يشارك حساب التواصل الاجتماعي هذا عنوان بريد إلكتروني. يرجى استخدام طريقة تسجيل دخول أخرى. |
| `resources/lang/sa/new-messages.php` | `this_social_account_shared_no_email_please_use_another_login_method` | لم يشارك حساب التواصل الاجتماعي هذا عنوان بريد إلكتروني. يرجى استخدام طريقة تسجيل دخول أخرى. |

## PR 52

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `order_item_of_a_removed_product_cannot_be_changed` | يحتوي هذا الطلب على عنصر لم يعد منتجه موجودًا. لا يمكن تغيير هذا العنصر أو إزالته؛ اتركه كما هو. |
| `resources/lang/ae/new-messages.php` | `order_item_of_a_removed_product_carries_tax` | يحتوي هذا الطلب على عنصر خاضع للضريبة لم يعد منتجه موجودًا، لذلك لا يمكن تعديل عناصره. |
| `resources/lang/ks/messages.php` | `category_shipping_cost_not_found` | لم يتم العثور على تكلفة شحن الفئة |
| `resources/lang/ks/messages.php` | `clearance_product_not_found` | لم يتم العثور على منتج تخليص المخزون |
| `resources/lang/ks/messages.php` | `payment_method_not_found` | لم يتم العثور على طريقة الدفع |
| `resources/lang/ks/messages.php` | `data_not_found` | لم يتم العثور على البيانات |
| `resources/lang/ks/messages.php` | `delivery_man_not_found` | لم يتم العثور على مندوب التوصيل |
| `resources/lang/ks/messages.php` | `restock_request_not_found` | لم يتم العثور على طلب إعادة التخزين |
| `resources/lang/ks/new-messages.php` | `review_not_found` | لم يتم العثور على المراجعة |
| `resources/lang/sa/messages.php` | `data_not_found` | لم يتم العثور على البيانات |
| `resources/lang/sa/messages.php` | `clearance_product_not_found` | لم يتم العثور على منتج تخليص المخزون |
| `resources/lang/sa/messages.php` | `category_shipping_cost_not_found` | لم يتم العثور على تكلفة شحن الفئة |
| `resources/lang/sa/messages.php` | `restock_request_not_found` | لم يتم العثور على طلب إعادة التخزين |
| `resources/lang/sa/messages.php` | `payment_method_not_found` | لم يتم العثور على طريقة الدفع |
| `resources/lang/sa/messages.php` | `delivery_man_not_found` | لم يتم العثور على مندوب التوصيل |
| `resources/lang/sa/new-messages.php` | `order_item_of_a_removed_product_cannot_be_changed` | يحتوي هذا الطلب على عنصر لم يعد منتجه موجودًا. لا يمكن تغيير هذا العنصر أو إزالته؛ اتركه كما هو. |
| `resources/lang/sa/new-messages.php` | `order_item_of_a_removed_product_carries_tax` | يحتوي هذا الطلب على عنصر خاضع للضريبة لم يعد منتجه موجودًا، لذلك لا يمكن تعديل عناصره. |
| `resources/lang/sa/new-messages.php` | `review_not_found` | لم يتم العثور على المراجعة |
| `resources/lang/sa/new-messages.php` | `order_not_found` | لم يتم العثور على الطلب |

## PR 63

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `the_file_is_not_a_supported_image` | الملف ليس صورة مدعومة |
| `resources/lang/ae/new-messages.php` | `the_file_name_is_not_valid` | اسم الملف غير صالح |
| `resources/lang/ae/new-messages.php` | `the_path_is_not_valid` | المسار غير صالح |
| `resources/lang/ae/new-messages.php` | `the_language_code_is_not_valid` | رمز اللغة غير صالح |
| `resources/lang/ae/new-messages.php` | `the_archive_holds_no_file_that_can_be_stored` | لا يحتوي الأرشيف على ملف يمكن حفظه |
| `resources/lang/ae/new-messages.php` | `the_archive_holds_more_than_n_files` | يحتوي الأرشيف على أكثر من :limit ملف يمكن حفظه |
| `resources/lang/ae/new-messages.php` | `the_archive_unpacks_to_more_than_n_mb` | يتجاوز حجم الأرشيف بعد فك الضغط :limit ميغابايت |
| `resources/lang/ae/new-messages.php` | `one_file_of_the_archive_was_not_stored` | لم يُحفظ ملف واحد من الأرشيف (:names) |
| `resources/lang/ae/new-messages.php` | `n_files_of_the_archive_were_not_stored` | لم يُحفظ :count من ملفات الأرشيف (:names) |
| `resources/lang/sa/new-messages.php` | `the_file_is_not_a_supported_image` | الملف ليس صورة مدعومة |
| `resources/lang/sa/new-messages.php` | `the_file_name_is_not_valid` | اسم الملف غير صالح |
| `resources/lang/sa/new-messages.php` | `the_path_is_not_valid` | المسار غير صالح |
| `resources/lang/sa/new-messages.php` | `the_language_code_is_not_valid` | رمز اللغة غير صالح |
| `resources/lang/sa/new-messages.php` | `the_archive_holds_no_file_that_can_be_stored` | لا يحتوي الأرشيف على ملف يمكن حفظه |
| `resources/lang/sa/new-messages.php` | `the_archive_holds_more_than_n_files` | يحتوي الأرشيف على أكثر من :limit ملف يمكن حفظه |
| `resources/lang/sa/new-messages.php` | `the_archive_unpacks_to_more_than_n_mb` | يتجاوز حجم الأرشيف بعد فك الضغط :limit ميغابايت |
| `resources/lang/sa/new-messages.php` | `one_file_of_the_archive_was_not_stored` | لم يُحفظ ملف واحد من الأرشيف (:names) |
| `resources/lang/sa/new-messages.php` | `n_files_of_the_archive_were_not_stored` | لم يُحفظ :count من ملفات الأرشيف (:names) |

## PR 64

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `product_country` | الدولة |
| `resources/lang/ae/new-messages.php` | `the_country_this_product_is_sold_in_it_cannot_be_changed_after_the_product_is_added` | الدولة التي يُباع فيها هذا المنتج. لا يمكن تغييرها بعد إضافة المنتج: استخدم معرض المنتجات لإضافة نسخة لدولة أخرى. |
| `resources/lang/sa/new-messages.php` | `product_country` | الدولة |
| `resources/lang/sa/new-messages.php` | `the_country_this_product_is_sold_in_it_cannot_be_changed_after_the_product_is_added` | الدولة التي يُباع فيها هذا المنتج. لا يمكن تغييرها بعد إضافة المنتج: استخدم معرض المنتجات لإضافة نسخة لدولة أخرى. |

## PR 72

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `the_scanned_code_matches_more_than_one_product` | الرمز الممسوح يطابق أكثر من منتج. اختر أحد المنتجات المعروضة أو أرسل الدولة. |
| `resources/lang/ae/new-messages.php` | `the_country_must_be_one_of_the_configured_storefront_countries` | يجب أن تكون الدولة إحدى دول المتاجر المُعدّة. |
| `resources/lang/sa/new-messages.php` | `the_scanned_code_matches_more_than_one_product` | الرمز الممسوح يطابق أكثر من منتج. اختر أحد المنتجات المعروضة أو أرسل الدولة. |
| `resources/lang/sa/new-messages.php` | `the_country_must_be_one_of_the_configured_storefront_countries` | يجب أن تكون الدولة إحدى دول المتاجر المُعدّة. |

## PR 74

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `the_country_of_this_product_is_not_one_of_your_countries` | دولة هذا المنتج ليست من الدول التي يعمل بها حسابك. |
| `resources/lang/ae/new-messages.php` | `the_import_sheet_has_no_country_and_your_account_works_with_more_than_one` | لا يحتوي ملف الاستيراد على عمود للدولة، ويعمل حسابك مع أكثر من دولة. أضف المنتجات واحدًا واحدًا، أو اطلب من مسؤول غير مقيّد باستيراد الملف. |
| `resources/lang/ae/new-messages.php` | `the_products_of_this_sheet_would_be_saved_in_a_country_your_account_does_not_work_with` | ستُحفظ منتجات هذا الملف في دولة لا يعمل بها حسابك. |
| `resources/lang/sa/new-messages.php` | `the_country_of_this_product_is_not_one_of_your_countries` | دولة هذا المنتج ليست من الدول التي يعمل بها حسابك. |
| `resources/lang/sa/new-messages.php` | `the_import_sheet_has_no_country_and_your_account_works_with_more_than_one` | لا يحتوي ملف الاستيراد على عمود للدولة، ويعمل حسابك مع أكثر من دولة. أضف المنتجات واحدًا واحدًا، أو اطلب من مسؤول غير مقيّد باستيراد الملف. |
| `resources/lang/sa/new-messages.php` | `the_products_of_this_sheet_would_be_saved_in_a_country_your_account_does_not_work_with` | ستُحفظ منتجات هذا الملف في دولة لا يعمل بها حسابك. |

## PR 78

| File | Key | Text |
|---|---|---|
| `resources/lang/ks/new-messages.php` | `data_not_found` | لم يتم العثور على البيانات |
| `resources/lang/ks/new-messages.php` | `clearance_product_not_found` | لم يتم العثور على منتج تخليص المخزون |
| `resources/lang/ks/new-messages.php` | `category_shipping_cost_not_found` | لم يتم العثور على تكلفة شحن الفئة |
| `resources/lang/ks/new-messages.php` | `restock_request_not_found` | لم يتم العثور على طلب إعادة التخزين |
| `resources/lang/ks/new-messages.php` | `payment_method_not_found` | لم يتم العثور على طريقة الدفع |
| `resources/lang/ks/new-messages.php` | `delivery_man_not_found` | لم يتم العثور على مندوب التوصيل |
| `resources/lang/sa/new-messages.php` | `data_not_found` | لم يتم العثور على البيانات |
| `resources/lang/sa/new-messages.php` | `clearance_product_not_found` | لم يتم العثور على منتج تخليص المخزون |
| `resources/lang/sa/new-messages.php` | `category_shipping_cost_not_found` | لم يتم العثور على تكلفة شحن الفئة |
| `resources/lang/sa/new-messages.php` | `restock_request_not_found` | لم يتم العثور على طلب إعادة التخزين |
| `resources/lang/sa/new-messages.php` | `payment_method_not_found` | لم يتم العثور على طريقة الدفع |
| `resources/lang/sa/new-messages.php` | `delivery_man_not_found` | لم يتم العثور على مندوب التوصيل |

## PR 87

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `the_currency_of_this_storefront_is_not_active_so_a_coupon_cannot_be_typed_for_it` | عملة هذا المتجر غير مفعّلة، لذلك لا يمكن إدخال قسيمة له |
| `resources/lang/ae/new-messages.php` | `coupon_storefront` | المتجر |
| `resources/lang/ae/new-messages.php` | `the_amounts_of_a_coupon_are_in_the_currency_of_its_storefront_it_cannot_be_changed_after_the_coupon_is_added` | مبالغ الكوبون بعملة متجره، ولا يمكن تغييره بعد إضافة الكوبون. |
| `resources/lang/ae/new-messages.php` | `the_wallet_is_not_available_in_the_currency_of_this_storefront` | المحفظة غير متاحة بعملة هذا المتجر. |
| `resources/lang/sa/messages.php` | `payment_method_not_available_in_the_currency_of_this_storefront` | طريقة الدفع هذه غير متاحة بعملة هذا المتجر. |
| `resources/lang/sa/new-messages.php` | `the_currency_of_this_storefront_is_not_active_so_a_coupon_cannot_be_typed_for_it` | عملة هذا المتجر غير مفعّلة، لذلك لا يمكن إدخال قسيمة له |
| `resources/lang/sa/new-messages.php` | `coupon_storefront` | المتجر |
| `resources/lang/sa/new-messages.php` | `the_amounts_of_a_coupon_are_in_the_currency_of_its_storefront_it_cannot_be_changed_after_the_coupon_is_added` | مبالغ الكوبون بعملة متجره، ولا يمكن تغييره بعد إضافة الكوبون. |
| `resources/lang/sa/new-messages.php` | `the_wallet_is_not_available_in_the_currency_of_this_storefront` | المحفظة غير متاحة بعملة هذا المتجر. |

## PR 90

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `commercial_registration_number` | رقم السجل التجاري |
| `resources/lang/ae/new-messages.php` | `tax_registration_number` | رقم التسجيل الضريبي |
| `resources/lang/sa/new-messages.php` | `commercial_registration_number` | رقم السجل التجاري |
| `resources/lang/sa/new-messages.php` | `tax_registration_number` | رقم التسجيل الضريبي |

## PR 107

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `theme_storefront` | المتجر |
| `resources/lang/ae/new-messages.php` | `the_theme_each_storefront_serves` | القالب الذي يعرضه كل متجر |
| `resources/lang/ae/new-messages.php` | `the_default_storefronts_theme` | قالب المتجر الافتراضي |
| `resources/lang/ae/new-messages.php` | `no_theme_the_built_in_pages_are_shown` | لا يوجد قالب: تُعرض الصفحات الافتراضية |
| `resources/lang/ae/new-messages.php` | `the_storefront_a_theme_is_made_for_it_cannot_be_changed_after_the_theme_is_created` | المتجر الذي صُمّم له هذا القالب. لا يمكن تغييره بعد إنشاء القالب. |
| `resources/lang/sa/new-messages.php` | `theme_storefront` | المتجر |
| `resources/lang/sa/new-messages.php` | `the_theme_each_storefront_serves` | القالب الذي يعرضه كل متجر |
| `resources/lang/sa/new-messages.php` | `the_default_storefronts_theme` | قالب المتجر الافتراضي |
| `resources/lang/sa/new-messages.php` | `no_theme_the_built_in_pages_are_shown` | لا يوجد قالب: تُعرض الصفحات الافتراضية |
| `resources/lang/sa/new-messages.php` | `the_storefront_a_theme_is_made_for_it_cannot_be_changed_after_the_theme_is_created` | المتجر الذي صُمّم له هذا القالب. لا يمكن تغييره بعد إنشاء القالب. |

## PR 111

| File | Key | Text |
|---|---|---|
| `resources/lang/sa/messages.php` | `storefront_is_in_maintenance` | هذا المتجر تحت الصيانة حاليًا. طلباتك السابقة ومدفوعاتك لا تتأثر. |

## PR 115

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `a_storefront_can_be_marked_ready_when_everything_above_is_met` | يمكن وضع علامة «جاهز» على المتجر عند استيفاء كل ما ورد أعلاه. |
| `resources/lang/ae/new-messages.php` | `a_storefront_is_a_draft_until_a_person_says_it_is_ready_and_sells_only_while_it_is_active` | يبقى المتجر مسودة إلى أن يقرّ شخص بأنه جاهز، ولا يبيع إلا أثناء كونه مفعّلًا. |
| `resources/lang/ae/new-messages.php` | `a_text_is_written_by_one_admin_approved_by_another_and_published_from_a_day` | يكتب النصَّ مسؤول، ويعتمده مسؤول آخر، ثم يُنشر ابتداءً من يوم محدد. |
| `resources/lang/ae/new-messages.php` | `activate_storefront` | تفعيل المتجر |
| `resources/lang/ae/new-messages.php` | `approval` | الاعتماد |
| `resources/lang/ae/new-messages.php` | `approve_the_text` | اعتماد النص |
| `resources/lang/ae/new-messages.php` | `approved_by` | اعتمده |
| `resources/lang/ae/new-messages.php` | `change_how_it_is_stopped` | تغيير طريقة الإيقاف |
| `resources/lang/ae/new-messages.php` | `editing_an_approved_text_voids_its_approval_and_you_become_its_author` | تعديل نص معتمد يُبطل اعتماده، وتصبح أنت كاتبه. |
| `resources/lang/ae/new-messages.php` | `fingerprint_of_the_text` | بصمة النص |
| `resources/lang/ae/new-messages.php` | `how_it_is_stopped` | طريقة الإيقاف |
| `resources/lang/ae/new-messages.php` | `in_force_from` | ساري المفعول من |
| `resources/lang/ae/new-messages.php` | `in_force_today` | الساري اليوم |
| `resources/lang/ae/new-messages.php` | `last_change` | آخر تغيير |
| `resources/lang/ae/new-messages.php` | `leave_the_day_empty_to_publish_now` | اترك اليوم فارغًا للنشر الآن. |
| `resources/lang/ae/new-messages.php` | `legal_text_status_approved` | معتمد |
| `resources/lang/ae/new-messages.php` | `legal_text_status_archived` | مؤرشف |
| `resources/lang/ae/new-messages.php` | `legal_text_status_draft` | مسودة |
| `resources/lang/ae/new-messages.php` | `legal_text_status_published` | منشور |
| `resources/lang/ae/new-messages.php` | `legal_texts` | النصوص القانونية |
| `resources/lang/ae/new-messages.php` | `mark_ready` | وضع علامة «جاهز» |
| `resources/lang/ae/new-messages.php` | `no_text_was_written_for_this_storefront_yet` | لم يُكتب أي نص لهذا المتجر بعد. |
| `resources/lang/ae/new-messages.php` | `pause_storefront` | إيقاف المتجر مؤقتًا |
| `resources/lang/ae/new-messages.php` | `publish_the_text` | نشر النص |
| `resources/lang/ae/new-messages.php` | `put_the_text_away` | حفظ النص جانبًا |
| `resources/lang/ae/new-messages.php` | `read_the_text` | قراءة النص |
| `resources/lang/ae/new-messages.php` | `resume_selling` | استئناف البيع |
| `resources/lang/ae/new-messages.php` | `revoke_the_text` | سحب النص |
| `resources/lang/ae/new-messages.php` | `save_the_text` | حفظ النص |
| `resources/lang/ae/new-messages.php` | `someone_other_than_its_author_approves_a_text` | يعتمد النصَّ شخصٌ غير كاتبه. |
| `resources/lang/ae/new-messages.php` | `storefront_permission_legal_approve` | المتاجر: اعتماد النصوص القانونية ونشرها وسحبها |
| `resources/lang/ae/new-messages.php` | `storefront_permission_legal_write` | المتاجر: كتابة النصوص القانونية |
| `resources/lang/ae/new-messages.php` | `storefront_permission_lifecycle` | المتاجر: وضع علامة «جاهز» والتفعيل والإيقاف المؤقت والاستئناف |
| `resources/lang/ae/new-messages.php` | `storefront_state_active` | مفعّل |
| `resources/lang/ae/new-messages.php` | `storefront_state_draft` | مسودة |
| `resources/lang/ae/new-messages.php` | `storefront_state_paused` | متوقف مؤقتًا |
| `resources/lang/ae/new-messages.php` | `storefront_state_ready` | جاهز |
| `resources/lang/ae/new-messages.php` | `storefront_stop_mode_browse_only` | التصفح فقط |
| `resources/lang/ae/new-messages.php` | `storefront_stop_mode_maintenance` | صيانة |
| `resources/lang/ae/new-messages.php` | `storefront_stop_mode_redirect` | إعادة توجيه |
| `resources/lang/ae/new-messages.php` | `storefronts` | المتاجر |
| `resources/lang/ae/new-messages.php` | `storefronts_are_switched_off_so_nothing_reads_these_decisions_yet` | المتاجر متوقفة (GCC_STOREFRONTS_ENABLED)، لذلك لا يقرأ أي جزء من النظام هذه القرارات بعد. |
| `resources/lang/ae/new-messages.php` | `the_default_storefront_is_active_without_a_record_and_can_only_be_paused_browse_only` | المتجر الافتراضي مفعّل دون سجل، ولا يمكن إيقافه مؤقتًا إلا بوضع التصفح فقط. |
| `resources/lang/ae/new-messages.php` | `the_stop_is_expected_to_end` | يُتوقع أن ينتهي الإيقاف |
| `resources/lang/ae/new-messages.php` | `the_table_of_legal_texts_does_not_exist_yet_run_the_migrations` | جدول النصوص القانونية غير موجود بعد: شغّل عمليات الترحيل. |
| `resources/lang/ae/new-messages.php` | `the_template_to_start_from` | القالب الذي يُبدأ منه |
| `resources/lang/ae/new-messages.php` | `the_text` | النص |
| `resources/lang/ae/new-messages.php` | `the_text_is_html_scripts_styles_forms_and_frames_are_removed_when_it_is_saved` | النص بصيغة HTML. تُزال النصوص البرمجية والأنماط والنماذج والإطارات عند الحفظ. |
| `resources/lang/ae/new-messages.php` | `this_step_was_refused` | رُفضت هذه الخطوة |
| `resources/lang/ae/new-messages.php` | `this_storefront_keeps_the_documents_it_has_always_had_its_texts_are_not_written_here` | يحتفظ هذا المتجر بالمستندات التي كانت لديه دائمًا، ولا تُكتب نصوصه هنا. |
| `resources/lang/ae/new-messages.php` | `unmet` | غير مستوفى |
| `resources/lang/ae/new-messages.php` | `what_its_customers_are_told` | ما يُقال لعملائه |
| `resources/lang/ae/new-messages.php` | `what_this_storefront_needs` | ما يحتاجه هذا المتجر |
| `resources/lang/ae/new-messages.php` | `where_the_approval_is_written_down` | أين دُوّن الاعتماد |
| `resources/lang/ae/new-messages.php` | `why_it_is_activated` | سبب التفعيل |
| `resources/lang/ae/new-messages.php` | `why_it_is_put_away` | سبب حفظه جانبًا |
| `resources/lang/ae/new-messages.php` | `why_it_is_ready` | سبب جاهزيته |
| `resources/lang/ae/new-messages.php` | `why_it_is_revoked` | سبب سحبه |
| `resources/lang/ae/new-messages.php` | `why_it_is_stopped` | سبب الإيقاف |
| `resources/lang/ae/new-messages.php` | `why_it_sells_again` | سبب استئناف البيع |
| `resources/lang/ae/new-messages.php` | `write_a_draft_from_a_template` | كتابة مسودة من قالب |
| `resources/lang/ae/new-messages.php` | `write_the_draft` | كتابة المسودة |
| `resources/lang/ae/new-messages.php` | `the_storefront_is_marked_ready` | وُضعت على المتجر علامة «جاهز». |
| `resources/lang/ae/new-messages.php` | `the_storefront_is_active` | المتجر مفعّل. |
| `resources/lang/ae/new-messages.php` | `the_storefront_is_paused` | المتجر متوقف مؤقتًا. |
| `resources/lang/ae/new-messages.php` | `the_storefront_sells_again` | استأنف المتجر البيع. |
| `resources/lang/ae/new-messages.php` | `the_draft_is_written` | كُتبت المسودة. |
| `resources/lang/ae/new-messages.php` | `the_new_version_is_a_draft` | النسخة الجديدة مسودة. |
| `resources/lang/ae/new-messages.php` | `the_text_is_saved` | حُفظ النص. |
| `resources/lang/ae/new-messages.php` | `the_text_is_put_away` | حُفظ النص جانبًا. |
| `resources/lang/ae/new-messages.php` | `the_text_is_approved` | اعتُمد النص. |
| `resources/lang/ae/new-messages.php` | `the_text_is_published` | نُشر النص. |
| `resources/lang/ae/new-messages.php` | `the_text_is_revoked` | سُحب النص. |
| `resources/lang/ae/new-messages.php` | `its_legal_texts_are_published_and_approved` | نصوصه القانونية منشورة ومعتمدة |
| `resources/lang/ae/new-messages.php` | `the_independent_review_of_its_legal_texts_is_on_record` | المراجعة المستقلة لنصوصه القانونية مسجّلة |
| `resources/lang/ae/new-messages.php` | `the_currency_it_trades_in_is_ready` | العملة التي يتعامل بها جاهزة |
| `resources/lang/ae/new-messages.php` | `its_tax_is_approved_or_recorded_as_none` | ضريبته معتمدة أو مسجّل أنه لا ضريبة عليه |
| `resources/lang/sa/messages.php` | `a_storefront_can_be_marked_ready_when_everything_above_is_met` | يمكن وضع علامة «جاهز» على المتجر عند استيفاء كل ما ورد أعلاه. |
| `resources/lang/sa/messages.php` | `a_storefront_is_a_draft_until_a_person_says_it_is_ready_and_sells_only_while_it_is_active` | يبقى المتجر مسودة إلى أن يقرّ شخص بأنه جاهز، ولا يبيع إلا أثناء كونه مفعّلًا. |
| `resources/lang/sa/messages.php` | `a_text_is_written_by_one_admin_approved_by_another_and_published_from_a_day` | يكتب النصَّ مسؤول، ويعتمده مسؤول آخر، ثم يُنشر ابتداءً من يوم محدد. |
| `resources/lang/sa/messages.php` | `activate_storefront` | تفعيل المتجر |
| `resources/lang/sa/messages.php` | `approval` | الاعتماد |
| `resources/lang/sa/messages.php` | `approve_the_text` | اعتماد النص |
| `resources/lang/sa/messages.php` | `approved_by` | اعتمده |
| `resources/lang/sa/messages.php` | `change_how_it_is_stopped` | تغيير طريقة الإيقاف |
| `resources/lang/sa/messages.php` | `editing_an_approved_text_voids_its_approval_and_you_become_its_author` | تعديل نص معتمد يُبطل اعتماده، وتصبح أنت كاتبه. |
| `resources/lang/sa/messages.php` | `fingerprint_of_the_text` | بصمة النص |
| `resources/lang/sa/messages.php` | `how_it_is_stopped` | طريقة الإيقاف |
| `resources/lang/sa/messages.php` | `in_force_from` | ساري المفعول من |
| `resources/lang/sa/messages.php` | `in_force_today` | الساري اليوم |
| `resources/lang/sa/messages.php` | `last_change` | آخر تغيير |
| `resources/lang/sa/messages.php` | `leave_the_day_empty_to_publish_now` | اترك اليوم فارغًا للنشر الآن. |
| `resources/lang/sa/messages.php` | `legal_text_status_approved` | معتمد |
| `resources/lang/sa/messages.php` | `legal_text_status_archived` | مؤرشف |
| `resources/lang/sa/messages.php` | `legal_text_status_draft` | مسودة |
| `resources/lang/sa/messages.php` | `legal_text_status_published` | منشور |
| `resources/lang/sa/messages.php` | `legal_texts` | النصوص القانونية |
| `resources/lang/sa/messages.php` | `mark_ready` | وضع علامة «جاهز» |
| `resources/lang/sa/messages.php` | `no_text_was_written_for_this_storefront_yet` | لم يُكتب أي نص لهذا المتجر بعد. |
| `resources/lang/sa/messages.php` | `pause_storefront` | إيقاف المتجر مؤقتًا |
| `resources/lang/sa/messages.php` | `publish_the_text` | نشر النص |
| `resources/lang/sa/messages.php` | `put_the_text_away` | حفظ النص جانبًا |
| `resources/lang/sa/messages.php` | `read_the_text` | قراءة النص |
| `resources/lang/sa/messages.php` | `resume_selling` | استئناف البيع |
| `resources/lang/sa/messages.php` | `revoke_the_text` | سحب النص |
| `resources/lang/sa/messages.php` | `save_the_text` | حفظ النص |
| `resources/lang/sa/messages.php` | `someone_other_than_its_author_approves_a_text` | يعتمد النصَّ شخصٌ غير كاتبه. |
| `resources/lang/sa/messages.php` | `storefront_permission_legal_approve` | المتاجر: اعتماد النصوص القانونية ونشرها وسحبها |
| `resources/lang/sa/messages.php` | `storefront_permission_legal_write` | المتاجر: كتابة النصوص القانونية |
| `resources/lang/sa/messages.php` | `storefront_permission_lifecycle` | المتاجر: وضع علامة «جاهز» والتفعيل والإيقاف المؤقت والاستئناف |
| `resources/lang/sa/messages.php` | `storefront_state_active` | مفعّل |
| `resources/lang/sa/messages.php` | `storefront_state_draft` | مسودة |
| `resources/lang/sa/messages.php` | `storefront_state_paused` | متوقف مؤقتًا |
| `resources/lang/sa/messages.php` | `storefront_state_ready` | جاهز |
| `resources/lang/sa/messages.php` | `storefront_stop_mode_browse_only` | التصفح فقط |
| `resources/lang/sa/messages.php` | `storefront_stop_mode_maintenance` | صيانة |
| `resources/lang/sa/messages.php` | `storefront_stop_mode_redirect` | إعادة توجيه |
| `resources/lang/sa/messages.php` | `storefronts` | المتاجر |
| `resources/lang/sa/messages.php` | `storefronts_are_switched_off_so_nothing_reads_these_decisions_yet` | المتاجر متوقفة (GCC_STOREFRONTS_ENABLED)، لذلك لا يقرأ أي جزء من النظام هذه القرارات بعد. |
| `resources/lang/sa/messages.php` | `the_default_storefront_is_active_without_a_record_and_can_only_be_paused_browse_only` | المتجر الافتراضي مفعّل دون سجل، ولا يمكن إيقافه مؤقتًا إلا بوضع التصفح فقط. |
| `resources/lang/sa/messages.php` | `the_stop_is_expected_to_end` | يُتوقع أن ينتهي الإيقاف |
| `resources/lang/sa/messages.php` | `the_table_of_legal_texts_does_not_exist_yet_run_the_migrations` | جدول النصوص القانونية غير موجود بعد: شغّل عمليات الترحيل. |
| `resources/lang/sa/messages.php` | `the_template_to_start_from` | القالب الذي يُبدأ منه |
| `resources/lang/sa/messages.php` | `the_text` | النص |
| `resources/lang/sa/messages.php` | `the_text_is_html_scripts_styles_forms_and_frames_are_removed_when_it_is_saved` | النص بصيغة HTML. تُزال النصوص البرمجية والأنماط والنماذج والإطارات عند الحفظ. |
| `resources/lang/sa/messages.php` | `this_step_was_refused` | رُفضت هذه الخطوة |
| `resources/lang/sa/messages.php` | `this_storefront_keeps_the_documents_it_has_always_had_its_texts_are_not_written_here` | يحتفظ هذا المتجر بالمستندات التي كانت لديه دائمًا، ولا تُكتب نصوصه هنا. |
| `resources/lang/sa/messages.php` | `unmet` | غير مستوفى |
| `resources/lang/sa/messages.php` | `what_its_customers_are_told` | ما يُقال لعملائه |
| `resources/lang/sa/messages.php` | `what_this_storefront_needs` | ما يحتاجه هذا المتجر |
| `resources/lang/sa/messages.php` | `where_the_approval_is_written_down` | أين دُوّن الاعتماد |
| `resources/lang/sa/messages.php` | `why_it_is_activated` | سبب التفعيل |
| `resources/lang/sa/messages.php` | `why_it_is_put_away` | سبب حفظه جانبًا |
| `resources/lang/sa/messages.php` | `why_it_is_ready` | سبب جاهزيته |
| `resources/lang/sa/messages.php` | `why_it_is_revoked` | سبب سحبه |
| `resources/lang/sa/messages.php` | `why_it_is_stopped` | سبب الإيقاف |
| `resources/lang/sa/messages.php` | `why_it_sells_again` | سبب استئناف البيع |
| `resources/lang/sa/messages.php` | `write_a_draft_from_a_template` | كتابة مسودة من قالب |
| `resources/lang/sa/messages.php` | `write_the_draft` | كتابة المسودة |
| `resources/lang/sa/messages.php` | `the_storefront_is_marked_ready` | وُضعت على المتجر علامة «جاهز». |
| `resources/lang/sa/messages.php` | `the_storefront_is_active` | المتجر مفعّل. |
| `resources/lang/sa/messages.php` | `the_storefront_is_paused` | المتجر متوقف مؤقتًا. |
| `resources/lang/sa/messages.php` | `the_storefront_sells_again` | استأنف المتجر البيع. |
| `resources/lang/sa/messages.php` | `the_draft_is_written` | كُتبت المسودة. |
| `resources/lang/sa/messages.php` | `the_new_version_is_a_draft` | النسخة الجديدة مسودة. |
| `resources/lang/sa/messages.php` | `the_text_is_saved` | حُفظ النص. |
| `resources/lang/sa/messages.php` | `the_text_is_put_away` | حُفظ النص جانبًا. |
| `resources/lang/sa/messages.php` | `the_text_is_approved` | اعتُمد النص. |
| `resources/lang/sa/messages.php` | `the_text_is_published` | نُشر النص. |
| `resources/lang/sa/messages.php` | `the_text_is_revoked` | سُحب النص. |
| `resources/lang/sa/messages.php` | `its_legal_texts_are_published_and_approved` | نصوصه القانونية منشورة ومعتمدة |
| `resources/lang/sa/messages.php` | `the_independent_review_of_its_legal_texts_is_on_record` | المراجعة المستقلة لنصوصه القانونية مسجّلة |
| `resources/lang/sa/messages.php` | `the_currency_it_trades_in_is_ready` | العملة التي يتعامل بها جاهزة |
| `resources/lang/sa/messages.php` | `its_tax_is_approved_or_recorded_as_none` | ضريبته معتمدة أو مسجّل أنه لا ضريبة عليه |
| `resources/lang/sa/messages.php` | `revoked` | مسحوب |
| `resources/lang/sa/messages.php` | `written_by` | كتبه |

## What the port brought

1375 texts in 5529 places. A text that stands in several language folders is named once, at the first of them.

Generated by `docs/gcc/tools/list_arabic_strings.py --merged 193e1ecf5c..95a05107a0 <checkout>`. These lines are on `95a05107a0` NOW and no reader was given them: the
list of what unmerged work adds cannot hold them, which is the same reason the part above is frozen. Regenerate this part with the range extended to the
current head after each merge; it is reproducible, so it is not frozen.

5527 lines in 2 merges of `193e1ecf5c..95a05107a0`, every one of them attributed (5527 of 5527).

| Merge | Lines | Title |
|---|---:|---|
| `e36e927d` | 5515 | The rest of stage 2 and stages 3 to 5 of the core, carried into this shop |
| `95a05107` | 12 | The repairs of the long check of the core, carried into this shop |

### The rest of stage 2 and stages 3 to 5 of the core, carried into this shop

`e36e927d8cd6d94c1a2c88348fd4b003aed60226`, 5515 lines.

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `bulk_reason_products_unavailable` | المنتجات غير متاحة الآن |
| `resources/lang/ae/new-messages.php` | `bulk_reason_adjustment_cannot_be_zero` | لا يمكن أن يكون تغيير الكمية صفرًا |
| `resources/lang/ae/new-messages.php` | `bulk_reason_adjustment_would_make_stock_negative` | ستصبح الكمية أقل من صفر |
| `resources/lang/ae/new-messages.php` | `bulk_reason_stock_adjustment_refused` | رُفض تغيير الكمية |
| `resources/lang/ae/new-messages.php` | `bulk_job` | عملية جماعية |
| `resources/lang/ae/new-messages.php` | `from_the_theme` | من القالب |
| `resources/lang/ae/new-messages.php` | `the_file_with_the_data_of_a_new_shop_is_missing` | ملف بيانات المتجر الجديد غير موجود على الخادم، ولم يُحذف شيء من قاعدة البيانات. ضع الملف في مكانه installation/backup/database.sql ثم تابع. |
| `resources/lang/ae/new-messages.php` | `look_for_the_file_again` | ابحث عن الملف مرة أخرى |
| `resources/lang/ae/new-messages.php` | `feature_order_on_one_page` | الشراء بصفحة واحدة |
| `resources/lang/ae/new-messages.php` | `feature_what_order_on_one_page` | يكتب العميل عنوانه في التطبيق ويختار طريقة الدفع ويطلب من صفحة واحدة. |
| `resources/lang/ae/new-messages.php` | `this_shop_came_with_it_switched_on` | جاء هذا المتجر وهي مشغّلة فيه |
| `resources/lang/ae/new-messages.php` | `feature_sellers_finish_their_work` | البائعون ينهون ما بقي مفتوحًا |
| `resources/lang/ae/new-messages.php` | `feature_what_sellers_finish_their_work` | عند إيقاف البائعين الآخرين يبقى بإمكان من لديه طلبات أو مرتجعات أو أموال معلّقة أن يدخل وينهيها. |
| `resources/lang/ae/new-messages.php` | `you_can_still_finish_your_open_orders_your_refunds_and_take_out_your_money` | ما زال بإمكانك إنهاء طلباتك المفتوحة ومرتجعاتك وسحب أموالك. |
| `resources/lang/ae/new-messages.php` | `to_your_orders` | إلى طلباتك |
| `resources/lang/ae/new-messages.php` | `a_coupon_may_have_a_total_number_of_uses_and_a_budget` | يمكن أن يكون للكوبون عدد استخدامات كلي وميزانية |
| `resources/lang/ae/new-messages.php` | `uses_from_before_it_was_switched_on_count_for_one_customer_and_not_for_the_total_or_the_budget` | الاستخدامات السابقة لتشغيلها تُحسب ضمن حد العميل الواحد، ولا تُحسب ضمن العدد الكلي أو الميزانية. |
| `resources/lang/ae/new-messages.php` | `the_coupons_will_be_used_again_beyond_their_number_and_their_budget` | يمكن من جديد استخدام الكوبونات بما يتجاوز عددها وميزانيتها. |
| `resources/lang/ae/new-messages.php` | `feature_percentage_coupons_on_small_baskets` | كوبونات النسبة على السلال الصغيرة |
| `resources/lang/ae/new-messages.php` | `feature_what_percentage_coupons_on_small_baskets` | يُحكم على كوبون النسبة بقيمة الخصم الذي يعطيه، فلا تُرفض السلة الصغيرة. |
| `resources/lang/ae/new-messages.php` | `feature_sellers_have_their_own_coupons` | البائعون يرون كوبوناتهم فقط |
| `resources/lang/ae/new-messages.php` | `feature_what_sellers_have_their_own_coupons` | لا يغيّر البائع إلا الكوبونات التي أنشأها. كوبونات المتجر منفصلة وللقراءة فقط. |
| `resources/lang/ae/new-messages.php` | `before_it_is_switched_on` | قبل تشغيلها |
| `resources/lang/ae/new-messages.php` | `every_main_administrator_needs_a_code_on_the_phone_first_or_they_cannot_sign_in` | يحتاج كل مدير رئيسي إلى تطبيق الرموز على هاتفه، وإلا فلن يستطيع الدخول. |
| `resources/lang/ae/new-messages.php` | `everybody_of_the_team_should_know_their_password_and_hear_about_it_first` | أخبر الفريق وتأكد أن كل واحد يعرف كلمة مروره. |
| `resources/lang/ae/new-messages.php` | `a_backup_and_a_key_of_the_shop_that_is_its_own_come_first_and_then_the_stored_keys_are_locked` | يأخذ الفني نسخة احتياطية ويتأكد أن للمتجر مفتاحًا خاصًا به، ثم يقفل المفاتيح المحفوظة. |
| `resources/lang/ae/new-messages.php` | `the_new_release_of_the_customers_app_has_to_be_in_the_stores_first_an_older_one_cannot_register_anybody` | يجب أن يكون الإصدار الجديد من تطبيق العملاء في المتاجر. الإصدار الأقدم لا يستطيع تسجيل أحد بعدها. |
| `resources/lang/ae/new-messages.php` | `the_new_release_of_the_sellers_app_has_to_be_in_the_stores_first_an_older_one_shows_no_coupon_of_the_shop` | يجب أن يكون الإصدار الجديد من تطبيق البائعين في المتاجر. الإصدار الأقدم لا يعرض كوبونات المتجر بعدها. |
| `resources/lang/ae/new-messages.php` | `try_the_sign_in_with_google_facebook_and_apple_on_real_phones_first` | جرّب الدخول عبر جوجل وفيسبوك وآبل على هواتف حقيقية. |
| `resources/lang/ae/new-messages.php` | `reports_and_exports_that_expect_small_numbers_of_guests_should_be_looked_at_first` | راجع التقارير والملفات التي تتوقع أرقام زوار قصيرة. |
| `resources/lang/ae/new-messages.php` | `choose_how_many_minutes_a_code_lives_first_codes_already_sent_stop_working` | اختر كم دقيقة يبقى الرمز صالحًا. الرموز القديمة المرسلة تتوقف. |
| `resources/lang/ae/new-messages.php` | `a_technician_has_to_plan_when_it_runs_as_well_switching_it_on_alone_does_nothing` | على الفني أن يحدد أيضًا متى تعمل. تشغيلها وحده لا يفعل شيئًا. |
| `resources/lang/ae/new-messages.php` | `advice_from_the_figures` | نصائح من الأرقام |
| `resources/lang/ae/new-messages.php` | `the_shop_reads_the_figures_and_suggests` | المتجر يقرأ الأرقام ويقترح |
| `resources/lang/ae/new-messages.php` | `they_see_suggestions_for_their_own_page` | يرون الاقتراحات الخاصة بصفحتهم |
| `resources/lang/ae/new-messages.php` | `the_writing_assistant_may_sum_them_up_when_asked` | مساعد الكتابة يلخّصها عند الطلب |
| `resources/lang/ae/new-messages.php` | `door_what_creator_advice` | قراءة ما تقترحه الأرقام لصفحات الأشخاص |
| `resources/lang/ae/new-messages.php` | `feature_profile_advice` | نصائح لصفحات الأشخاص |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_advice` | يقرأ المتجر طلباته ويقول ما يفيد كل صفحة، والقرار لك. |
| `resources/lang/ae/new-messages.php` | `advice_for_my_page` | نصائح لصفحتي |
| `resources/lang/ae/new-messages.php` | `it_only_suggests_and_nothing_changes_before_you_save_it_yourself` | هذه اقتراحات فقط، ولا يتغير شيء قبل أن تحفظه بنفسك. |
| `resources/lang/ae/new-messages.php` | `for_the_page_of` | لصفحة |
| `resources/lang/ae/new-messages.php` | `nobody_has_a_published_page_yet` | لا توجد صفحة منشورة بعد |
| `resources/lang/ae/new-messages.php` | `advice_begins_with_the_first_page` | تبدأ النصائح مع أول صفحة منشورة. |
| `resources/lang/ae/new-messages.php` | `the_figures_suggest_nothing_now` | لا تقترح الأرقام شيئًا الآن |
| `resources/lang/ae/new-messages.php` | `small_figures_say_nothing_so_come_back_when_more_orders_are_there` | الأرقام الصغيرة لا تكفي للحكم. عُد حين تزيد الطلبات. |
| `resources/lang/ae/new-messages.php` | `written_by_the_writing_assistant_from_the_suggestions_below` | كتبه مساعد الكتابة من الاقتراحات أدناه. المرجع هو الأرقام أدناه. |
| `resources/lang/ae/new-messages.php` | `sum_it_up_in_a_few_sentences` | لخّصها في جمل قليلة |
| `resources/lang/ae/new-messages.php` | `days_of_orders_and_openings_that_were_counted` | عدد الأيام التي حُسبت طلباتها ومرات فتح الروابط فيها |
| `resources/lang/ae/new-messages.php` | `a_figure_that_is_too_small_suggests_nothing` | الرقم الصغير جدًا لا يُبنى عليه اقتراح. |
| `resources/lang/ae/new-messages.php` | `the_text_did_not_keep_to_the_figures_and_is_not_shown` | لم يلتزم النص بالأرقام فلم يُعرض. الاقتراحات أدناه كما حُسبت. |
| `resources/lang/ae/new-messages.php` | `advice_kind_unusual` | يستحق نظرة |
| `resources/lang/ae/new-messages.php` | `advice_kind_falling` | نتائج تتراجع |
| `resources/lang/ae/new-messages.php` | `advice_kind_campaign` | الروابط والكوبونات |
| `resources/lang/ae/new-messages.php` | `advice_kind_profile` | الصفحة نفسها |
| `resources/lang/ae/new-messages.php` | `advice_kind_products` | منتجات لهذه الصفحة |
| `resources/lang/ae/new-messages.php` | `advice_kind_audience` | ما يشتريه الجمهور |
| `resources/lang/ae/new-messages.php` | `advice_kind_sets` | أطقم |
| `resources/lang/ae/new-messages.php` | `advice_kind_together` | تعاون مقترح |
| `resources/lang/ae/new-messages.php` | `put_it_into_a_new_list` | ضعه في قائمة جديدة |
| `resources/lang/ae/new-messages.php` | `open_the_page_to_change_it` | افتح الصفحة لتعديلها |
| `resources/lang/ae/new-messages.php` | `open_the_links` | افتح الروابط |
| `resources/lang/ae/new-messages.php` | `open_the_coupon` | افتح الكوبون |
| `resources/lang/ae/new-messages.php` | `advice_add_what_is_bought` | هذا المنتج ينقص الصفحة |
| `resources/lang/ae/new-messages.php` | `advice_add_what_is_bought_why` | يشتريه الزبائن القادمون من هذه الصفحة، وهو ليس في أي قائمة فيها. |
| `resources/lang/ae/new-messages.php` | `advice_the_audience_buys_this` | يناسب هذا الجمهور |
| `resources/lang/ae/new-messages.php` | `advice_the_audience_buys_this_why` | يشتريه زبائن هذه الصفحة في طلباتهم الأخرى. |
| `resources/lang/ae/new-messages.php` | `advice_these_make_a_set` | هذان المنتجان يصلحان طقمًا |
| `resources/lang/ae/new-messages.php` | `advice_these_make_a_set_why` | يُشتريان معًا، ولا يجمعهما أي طقم في هذه الصفحة. |
| `resources/lang/ae/new-messages.php` | `advice_orders_with_both` | طلبات فيها الاثنان |
| `resources/lang/ae/new-messages.php` | `advice_this_link_sells` | هذا الرابط هو الأكثر بيعًا |
| `resources/lang/ae/new-messages.php` | `advice_this_link_sells_why` | ضعه حيث يراه أكبر عدد من الناس، وأعد مشاركته. |
| `resources/lang/ae/new-messages.php` | `advice_opened_and_not_bought` | يُفتح كثيرًا ويُشترى منه قليلًا |
| `resources/lang/ae/new-messages.php` | `advice_opened_and_not_bought_why` | انظر إلى الصفحة التي يفتحها كما يراها الزبون: هل المنتج متوفر؟ وهل صورته وسعره واضحان؟ |
| `resources/lang/ae/new-messages.php` | `advice_a_coupon_that_sells_ends` | كوبون ناجح انتهى أو ينتهي قريبًا |
| `resources/lang/ae/new-messages.php` | `advice_a_coupon_that_sells_ends_why` | قرّر هل تمدّد صلاحيته. |
| `resources/lang/ae/new-messages.php` | `advice_fewer_orders` | الطلبات أقل من الشهر السابق |
| `resources/lang/ae/new-messages.php` | `advice_fewer_orders_why` | أعد مشاركة الصفحة، أو انظر أي رابط هدأ. |
| `resources/lang/ae/new-messages.php` | `advice_the_30_days_before` | الطلبات في الـ30 يومًا السابقة |
| `resources/lang/ae/new-messages.php` | `advice_the_last_30_days` | الطلبات في آخر 30 يومًا |
| `resources/lang/ae/new-messages.php` | `advice_the_page_lacks_something` | الصفحة لم تكتمل بعد |
| `resources/lang/ae/new-messages.php` | `advice_the_page_lacks_something_why` | الصفحة التي فيها صورة وكلمات قليلة أقرب إلى الثقة. |
| `resources/lang/ae/new-messages.php` | `advice_still_missing` | ما زال ينقص |
| `resources/lang/ae/new-messages.php` | `the_wide_picture` | الصورة العريضة |
| `resources/lang/ae/new-messages.php` | `advice_the_other_languages` | النصوص باللغات الأخرى |
| `resources/lang/ae/new-messages.php` | `advice_few_products` | الصفحة ترشّح منتجات قليلة |
| `resources/lang/ae/new-messages.php` | `advice_few_products_why` | من يفتحها يحتاج إلى بضعة منتجات ليختار منها. |
| `resources/lang/ae/new-messages.php` | `advice_products_are_gone` | بعض المنتجات لا يمكن شراؤها الآن |
| `resources/lang/ae/new-messages.php` | `advice_products_are_gone_why` | نفدت أو لم تعد معروضة للبيع. ضع غيرها مكانها. |
| `resources/lang/ae/new-messages.php` | `advice_not_to_be_had` | غير متوفرة |
| `resources/lang/ae/new-messages.php` | `advice_products_without_a_word` | معظم المنتجات بلا كلمة |
| `resources/lang/ae/new-messages.php` | `advice_products_without_a_word_why` | اكتب في سطر واحد سبب اختيار كل منتج، فلهذا يأتي الناس إلى هذه الصفحة. |
| `resources/lang/ae/new-messages.php` | `advice_without_a_word` | بلا كلمة |
| `resources/lang/ae/new-messages.php` | `advice_these_two_fit` | يمكن لهذين الشخصين أن يتعاونا |
| `resources/lang/ae/new-messages.php` | `advice_these_two_fit_why` | لهما زبائن مشتركون أو يرشّحان المنتجات نفسها. |
| `resources/lang/ae/new-messages.php` | `advice_customers_of_both` | زبائن مشتركون |
| `resources/lang/ae/new-messages.php` | `advice_products_on_both` | منتجات في الصفحتين |
| `resources/lang/ae/new-messages.php` | `advice_many_orders_fell_through` | كثير من الطلبات لم يكتمل |
| `resources/lang/ae/new-messages.php` | `advice_many_orders_fell_through_why` | اقرأ آخر الطلبات قبل أن تقرّر شيئًا، فقد يكون السبب بسيطًا. |
| `resources/lang/ae/new-messages.php` | `advice_fell_through` | أُلغيت أو لم تُسلَّم أو أُعيدت |
| `resources/lang/ae/new-messages.php` | `advice_one_customer_placed_most` | معظم الطلبات من زبون واحد |
| `resources/lang/ae/new-messages.php` | `advice_one_customer_placed_most_why` | قد يكون زبونًا دائمًا. اقرأ الطلبات قبل اعتماد أي شيء. |
| `resources/lang/ae/new-messages.php` | `advice_placed_by_one_customer` | من زبون واحد |
| `resources/lang/ae/new-messages.php` | `advice_opened_on_one_day` | معظم مرات الفتح جاءت في يوم واحد |
| `resources/lang/ae/new-messages.php` | `advice_opened_on_one_day_why` | غالبًا يكون السبب منشورًا ناجحًا. انظر هل جاءت معه طلبات. |
| `resources/lang/ae/new-messages.php` | `advice_on_one_day` | في يوم واحد |
| `resources/lang/ae/new-messages.php` | `share_my_page` | شارك صفحتي |
| `resources/lang/ae/new-messages.php` | `choose_who_gets_it` | اختر لمن ترسله |
| `resources/lang/ae/new-messages.php` | `customers_do_not_see_this_yet` | لا يراه العملاء بعد |
| `resources/lang/ae/new-messages.php` | `key_of_the_owner_of_a_page` | مفتاح صاحب الصفحة |
| `resources/lang/ae/new-messages.php` | `the_owner_of_a_page_gets_it_when_signing_in_to_the_app_of_the_vendors_and_it_opens_the_own_page_alone` | يحصل عليه صاحب الصفحة عند تسجيل الدخول في تطبيق البائعين، ولا يفتح إلا صفحته |
| `resources/lang/ae/new-messages.php` | `what_does_it_open` | ماذا يفتح؟ |
| `resources/lang/ae/new-messages.php` | `a_tap_opens_this_page_in_the_app_and_in_a_browser` | اللمسة تفتح هذه الصفحة، في التطبيق وفي المتصفح |
| `resources/lang/ae/new-messages.php` | `the_list_of_notices` | قائمة الإشعارات |
| `resources/lang/ae/new-messages.php` | `the_words_that_are_searched_for` | الكلمات التي يُبحث عنها |
| `resources/lang/ae/new-messages.php` | `choose_the_page_the_message_opens` | اختر الصفحة التي تفتحها الرسالة |
| `resources/lang/ae/new-messages.php` | `every_page_opens_in_the_iphone_app` | كل صفحات المتجر تفتح في تطبيق الآيفون |
| `resources/lang/ae/new-messages.php` | `turn_it_on_once_customers_have_the_version_of_the_app_that_knows_these_pages` | فعّله بعد أن يصل إلى العملاء إصدار التطبيق الذي يعرف هذه الصفحات؛ الإصدار الأقدم يفتح صفحته الأولى بدلًا منها. |
| `resources/lang/ae/new-messages.php` | `the_ticket_is_deleted` | حُذفت التذكرة |
| `resources/lang/ae/new-messages.php` | `the_change_was_taken_back_the_product_stays_as_customers_see_it` | تم سحب التعديل. يبقى المنتج كما يراه العملاء. |
| `resources/lang/ae/new-messages.php` | `when_a_seller_changes_an_approved_product` | عندما يعدّل بائع منتجًا معتمدًا |
| `resources/lang/ae/new-messages.php` | `what_you_choose_here_waits_for_you_and_the_approved_product_stays_on_sale_until_then` | ما تختاره هنا ينتظر موافقتك، ويبقى المنتج المعتمد معروضًا للبيع حتى ذلك الحين. |
| `resources/lang/ae/new-messages.php` | `changes_of_approved_products` | تعديلات المنتجات المعتمدة |
| `resources/lang/ae/new-messages.php` | `the_price_and_the_stock_never_wait` | السعر والمخزون لا ينتظران أبدًا. |
| `resources/lang/ae/new-messages.php` | `these_wait_for_the_platform_when_you_change_them_customers_see_the_old_ones_until_then` | عند تعديل هذه البيانات تنتظر موافقة المنصة، ويرى العملاء القديمة حتى ذلك الحين |
| `resources/lang/ae/new-messages.php` | `your_change_waits_for_the_platform` | تعديلك بانتظار موافقة المنصة |
| `resources/lang/ae/new-messages.php` | `your_change_was_refused` | رُفض تعديلك |
| `resources/lang/ae/new-messages.php` | `the_change_is_on_sale_now` | صار التعديل ظاهرًا للعملاء الآن. |
| `resources/lang/ae/new-messages.php` | `write_why_so_that_the_seller_can_put_it_right` | اكتب السبب حتى يتمكن البائع من التصحيح. |
| `resources/lang/ae/new-messages.php` | `the_seller_was_told_why_the_product_stays_as_it_was` | أُبلغ البائع بالسبب. يبقى المنتج كما كان. |
| `resources/lang/ae/new-messages.php` | `this_change_is_not_the_one_you_were_looking_at_look_again` | تغيّر هذا التعديل أو منتجه منذ أن فتحته. راجعه من جديد قبل أن تجيب. |
| `resources/lang/ae/new-messages.php` | `your_change_waits_for_the_administration_customers_see_the_product_as_it_was_until_then` | تعديلك بانتظار موافقة المنصة، ويرى العملاء المنتج كما كان حتى ذلك الحين. |
| `resources/lang/ae/new-messages.php` | `the_approved_product_stays_on_sale_until_you_answer` | يبقى المنتج المعتمد معروضًا للبيع حتى تجيب. |
| `resources/lang/ae/new-messages.php` | `what_is_looked_at` | اختر ما تتم مراجعته |
| `resources/lang/ae/new-messages.php` | `accepted` | مقبول |
| `resources/lang/ae/new-messages.php` | `nothing_was_answered_yet` | لا يوجد شيء هنا بعد |
| `resources/lang/ae/new-messages.php` | `when_a_seller_changes_what_you_look_at_it_stands_here` | عندما يعدّل بائع شيئًا تراجعه يظهر هنا. |
| `resources/lang/ae/new-messages.php` | `on_sale_now` | المعروض الآن |
| `resources/lang/ae/new-messages.php` | `as_the_seller_wants_it` | كما يريده البائع |
| `resources/lang/ae/new-messages.php` | `as_the_seller_wanted_it` | كما أراده البائع |
| `resources/lang/ae/new-messages.php` | `open_the_product` | افتح المنتج |
| `resources/lang/ae/new-messages.php` | `this_change_was_accepted` | قُبل هذا التعديل |
| `resources/lang/ae/new-messages.php` | `this_change_was_refused` | رُفض هذا التعديل |
| `resources/lang/ae/new-messages.php` | `the_seller_took_this_change_back` | سحب البائع هذا التعديل |
| `resources/lang/ae/new-messages.php` | `this_picture_goes` | ستُزال |
| `resources/lang/ae/new-messages.php` | `what_is_said_about_it` | الاسم والوصف والمكان في المتجر |
| `resources/lang/ae/new-messages.php` | `why_not` | سبب الرفض |
| `resources/lang/ae/new-messages.php` | `only_when_you_refuse_it_the_seller_reads_it` | يُكتب عند الرفض فقط، ويقرؤه البائع. |
| `resources/lang/ae/new-messages.php` | `refuse_and_tell_why` | ارفض وأرسل السبب |
| `resources/lang/ae/new-messages.php` | `accept_and_put_it_on_sale` | اقبل التعديل |
| `resources/lang/ae/new-messages.php` | `the_form_shows_it_as_you_sent_it_customers_see_the_product_as_it_was` | يعرض النموذج التعديل كما أرسلته، وما زال العملاء يرون المنتج كما كان. |
| `resources/lang/ae/new-messages.php` | `put_it_right_and_save_it_then_it_is_looked_at_again` | صحّحه واحفظه، وستتم مراجعته من جديد. |
| `resources/lang/ae/new-messages.php` | `customers_see_the_product_as_it_was` | يرى العملاء المنتج كما كان. |
| `resources/lang/ae/new-messages.php` | `take_the_change_back` | اسحب التعديل |
| `resources/lang/ae/new-messages.php` | `which_one` | أيّها |
| `resources/lang/ae/new-messages.php` | `choose_what_the_rule_is_for_from_the_list` | اختر من القائمة ما تخصّه القاعدة |
| `resources/lang/ae/new-messages.php` | `the_same_barcode_is_on` | الباركود نفسه على |
| `resources/lang/ae/new-messages.php` | `a_product_of_this_category_must_have` | المنتج في هذا القسم يجب أن يكون له |
| `resources/lang/ae/new-messages.php` | `they_leave_the_country_only_with_a_permit` | لا تخرج من البلد إلا بتصريح |
| `resources/lang/ae/new-messages.php` | `a_new_product_without_these_is_not_saved_and_not_approved` | المنتج الجديد الذي تنقصه هذه لا يُحفظ ولا يُعتمد |
| `resources/lang/ae/new-messages.php` | `the_permit_is_written_down_with_the_countries_a_product_may_be_sent_to` | يُسجَّل التصريح مع البلدان التي يمكن إرسال المنتج إليها |
| `resources/lang/ae/new-messages.php` | `you_agreed_to_the_words_you_sell_under` | وافقتَ على الشروط التي تبيع بموجبها |
| `resources/lang/ae/new-messages.php` | `the_words_changed_again_meanwhile_read_them_once_more` | تغيّرت الشروط مرة أخرى في هذه الأثناء. اقرأها من جديد |
| `resources/lang/ae/new-messages.php` | `until_your_marks_are_better_every_new_product_is_looked_at_before_it_is_on_sale` | إلى أن تتحسّن علاماتك، يُراجَع كل منتج جديد قبل عرضه للبيع |
| `resources/lang/ae/new-messages.php` | `the_platform_takes_no_new_products_of_your_shop_until_its_marks_are_better` | لا يمكن إضافة منتجات جديدة إلى متجرك إلى أن تتحسّن علاماته |
| `resources/lang/ae/new-messages.php` | `days_an_earning_is_held_until_your_marks_are_better` | أيام حجز الأرباح إلى أن تتحسّن علاماتك |
| `resources/lang/ae/new-messages.php` | `it_is_written_down` | سُجِّل ذلك |
| `resources/lang/ae/new-messages.php` | `look_at_this_before_you_send_the_parcel` | انتبه إلى هذا قبل إرسال الطرد |
| `resources/lang/ae/new-messages.php` | `parcels_this_phone_did_not_take` | طرود لم يستلمها صاحب هذا الهاتف |
| `resources/lang/ae/new-messages.php` | `accounts_that_use_this_phone` | حسابات تستعمل رقم الهاتف هذا |
| `resources/lang/ae/new-messages.php` | `a_first_order_paid_on_delivery_of` | أول طلب، والدفع عند الاستلام، بقيمة |
| `resources/lang/ae/new-messages.php` | `the_buyer_has_the_phone_or_the_email_of_the_shop_that_sells` | للمشتري هاتف المتجر البائع أو بريده |
| `resources/lang/ae/new-messages.php` | `they_confirmed_it_by_phone` | أكّد الطلب هاتفيًا |
| `resources/lang/ae/new-messages.php` | `they_have_to_pay_first` | عليه الدفع أولًا |
| `resources/lang/ae/new-messages.php` | `the_customer_pays_before_it_is_sent` | يدفع الزبون قبل الإرسال |
| `resources/lang/ae/new-messages.php` | `the_customer_confirmed_it_by_phone` | أكّده الزبون هاتفيًا |
| `resources/lang/ae/new-messages.php` | `the_words_you_sell_under_changed_read_them_and_agree_to_go_on` | تغيّرت الشروط التي تبيع بموجبها. اقرأها ووافق عليها للمتابعة |
| `resources/lang/ae/new-messages.php` | `the_words_you_sell_under` | الشروط التي تبيع بموجبها |
| `resources/lang/ae/new-messages.php` | `i_read_them_and_i_agree` | قرأتها وأوافق عليها |
| `resources/lang/ae/new-messages.php` | `new_products_as_usual` | كالمعتاد |
| `resources/lang/ae/new-messages.php` | `every_new_product_is_looked_at_first` | يُراجَع كل منتج جديد أولًا |
| `resources/lang/ae/new-messages.php` | `no_new_products` | لا منتجات جديدة |
| `resources/lang/ae/new-messages.php` | `new_products_of_a_seller_on_watch` | المنتجات الجديدة لبائع تحت المراقبة |
| `resources/lang/ae/new-messages.php` | `new_products_of_a_seller_at_risk` | المنتجات الجديدة لبائع في خطر |
| `resources/lang/ae/new-messages.php` | `what_is_on_sale_stays_on_sale_and_no_shop_is_closed_by_this` | المعروض للبيع يبقى معروضًا، ولا يُغلق أي متجر بسبب هذا |
| `resources/lang/ae/new-messages.php` | `days_an_earning_of_a_seller_on_watch_is_held` | أيام حجز أرباح بائع تحت المراقبة |
| `resources/lang/ae/new-messages.php` | `days_an_earning_of_a_seller_at_risk_is_held` | أيام حجز أرباح بائع في خطر |
| `resources/lang/ae/new-messages.php` | `zero_holds_it_as_long_as_that_of_every_other_seller` | الصفر يحجزها المدة نفسها كباقي البائعين |
| `resources/lang/ae/new-messages.php` | `ask_sellers_to_agree_again_when_the_terms_change` | اطلب من البائعين الموافقة مجددًا عند تغيّر الشروط |
| `resources/lang/ae/new-messages.php` | `off_a_seller_agrees_once_when_they_register_on_a_seller_opens_their_panel_after_agreeing_to_the_new_words` | مطفأ: يوافق البائع مرة واحدة عند التسجيل. مفعّل: يفتح البائع لوحته بعد موافقته على الشروط الجديدة |
| `resources/lang/ae/new-messages.php` | `marks_of_an_order` | ما يُنتبه إليه قبل إرسال الطرد |
| `resources/lang/ae/new-messages.php` | `what_the_page_of_an_order_points_out_before_the_parcel_is_sent_a_person_decides_what_follows_and_no_order_is_refused` | ما تنبّه إليه صفحة الطلب قبل إرسال الطرد. القرار لشخص من فريقك، ولا يُرفض أي طلب |
| `resources/lang/ae/new-messages.php` | `parcels_a_phone_did_not_take_before_its_next_order_is_marked` | عدد الطرود غير المستلمة لرقم هاتف قبل تعليم طلبه التالي |
| `resources/lang/ae/new-messages.php` | `only_orders_paid_on_delivery_count_zero_switches_the_mark_off` | تُحسب طلبات الدفع عند الاستلام فقط. الصفر يطفئه |
| `resources/lang/ae/new-messages.php` | `accounts_on_one_phone_from_which_an_order_is_marked` | عدد الحسابات على رقم هاتف واحد الذي يُعلَّم عنده الطلب |
| `resources/lang/ae/new-messages.php` | `amount_from_which_a_first_order_paid_on_delivery_is_marked` | المبلغ الذي يُعلَّم عنده أول طلب بالدفع عند الاستلام |
| `resources/lang/ae/new-messages.php` | `zero_switches_the_mark_off` | الصفر يطفئه |
| `resources/lang/ae/new-messages.php` | `mark_an_order_whose_buyer_has_the_phone_or_the_email_of_the_shop` | علّم الطلب الذي لمشتريه هاتف المتجر أو بريده |
| `resources/lang/ae/new-messages.php` | `days_the_marks_look_back` | عدد الأيام الماضية التي يُنظر فيها |
| `resources/lang/ae/new-messages.php` | `what_is_older_is_not_counted_and_the_marks_keep_no_list_of_phones` | ما هو أقدم لا يُحسب، ولا تُحفظ أي قائمة بأرقام الهواتف |
| `resources/lang/ae/new-messages.php` | `owe_a_shop_what_its_customer_paid_from_the_wallet_at_the_till` | سجّل للمتجر ما دفعه زبونه من المحفظة عند نقطة البيع |
| `resources/lang/ae/new-messages.php` | `off_the_platform_keeps_that_money_and_records_nothing_owed_to_the_shop` | مطفأ: تبقى تلك الأموال لدى المنصة ولا يُسجَّل للمتجر شيء |
| `resources/lang/ae/new-messages.php` | `panel_commission_rate` | ما تأخذه المنصة من البيع |
| `resources/lang/ae/new-messages.php` | `what_the_marketplace_takes_of_a_sale_is_changed` | تغيير ما تأخذه المنصة من البيع |
| `resources/lang/ae/new-messages.php` | `the_commission_rules_and_the_own_rate_of_a_seller` | قواعد العمولة والنسبة الخاصة ببائع |
| `resources/lang/ae/new-messages.php` | `commission_status` | عمولة خاصة به |
| `resources/lang/ae/new-messages.php` | `scope_type` | على ماذا تنطبق |
| `resources/lang/ae/new-messages.php` | `let_a_commission_rule_of_a_category_hold_for_all_beneath_it` | اجعل قاعدة عمولة القسم تشمل كل الأقسام الفرعية تحته |
| `resources/lang/ae/new-messages.php` | `off_only_a_rule_of_a_main_category_counts_on_the_rule_of_the_nearest_category_is_taken` | عند الإيقاف: تُحتسب قاعدة القسم الرئيسي فقط، وقاعدة القسم الفرعي لا تأخذ شيئًا. عند التشغيل: تؤخذ قاعدة أقرب قسم إلى المنتج، للمبيعات الجديدة |
| `resources/lang/ae/new-messages.php` | `book_a_sale_at_the_till_of_the_seller_app_like_every_delivered_order` | سجّل البيع من كاشير تطبيق البائع في الحسابات مثل أي طلب تم توصيله |
| `resources/lang/ae/new-messages.php` | `off_its_coupon_stands_in_no_list_of_expenses_and_whoever_invited_the_customer_gets_no_reward_for_it` | عند الإيقاف: لا يظهر كوبون هذا البيع في قائمة المصروفات، ومن دعا العميل لا يحصل على مكافأة عنه |
| `resources/lang/ae/new-messages.php` | `rules_that_do_not_count_yet` | قواعد لا تُحتسب بعد |
| `resources/lang/ae/new-messages.php` | `these_rules_are_for_subcategories_and_take_nothing_until_you_let_the_rule_of_a_category_hold_for_all_beneath_it` | هذه القواعد لأقسام فرعية، ولا تأخذ شيئًا من أي بيع حتى تسمح بأن تشمل قاعدة القسم كل ما تحته. |
| `resources/lang/ae/new-messages.php` | `go_to_the_switch` | اذهب إلى مفتاح التشغيل |
| `resources/lang/ae/new-messages.php` | `a_rule_of_a_subcategory_takes_nothing_yet` | قاعدة القسم الفرعي لا تأخذ شيئًا حتى الآن. |
| `resources/lang/ae/new-messages.php` | `a_note_for_you_no_tax_is_counted_from_it` | ملاحظة لك: لا تُحسب أي ضريبة من هذه الخانة. |
| `resources/lang/ae/new-messages.php` | `write_a_name_or_a_number` | اكتب اسمًا أو رقمًا |
| `resources/lang/ae/new-messages.php` | `this_product_is_no_longer_sold` | لم نعد نبيع هذا المنتج |
| `resources/lang/ae/new-messages.php` | `look_for_another_one_or_choose_from_the_ones_like_it` | ابحث عن غيره، أو اختر مما يشبهه. |
| `resources/lang/ae/new-messages.php` | `the_product_was_deleted_and_its_page_says_so` | حُذف المنتج، وصفحته تقول ذلك |
| `resources/lang/ae/new-messages.php` | `a_title_you_could_use_for_the_home_page` | عنوان يمكنك استخدامه للصفحة الرئيسية |
| `resources/lang/ae/new-messages.php` | `drawn_here_by_hand` | رُسمت هنا يدويًا |
| `resources/lang/ae/new-messages.php` | `drawn_by_the_shop_itself` | رسمها المتجر من تلقاء نفسه |
| `resources/lang/ae/new-messages.php` | `a_map_of_your_own_which_stays_until_you_draw_one` | خريطة رفعتها أنت، وتبقى حتى ترسم خريطة من هنا |
| `resources/lang/ae/new-messages.php` | `the_map_robots_read_was_written` | كُتبت الخريطة التي تقرأها محركات البحث |
| `resources/lang/ae/new-messages.php` | `not_yet_known` | غير معروف بعد |
| `resources/lang/ae/new-messages.php` | `who_wrote_it` | من كتبها |
| `resources/lang/ae/new-messages.php` | `the_last_try` | آخر محاولة |
| `resources/lang/ae/new-messages.php` | `it_failed_and_the_map_before_stays` | فشلت، وتبقى الخريطة السابقة |
| `resources/lang/ae/new-messages.php` | `when_it_is_drawn_again` | متى تُرسم من جديد |
| `resources/lang/ae/new-messages.php` | `every_night_by_the_shop_itself` | كل ليلة، من المتجر نفسه |
| `resources/lang/ae/new-messages.php` | `the_map_was_written` | كُتبت الخريطة |
| `resources/lang/ae/new-messages.php` | `write_down_addresses_that_lead_nowhere` | تسجيل العناوين التي لا تؤدي إلى أي صفحة |
| `resources/lang/ae/new-messages.php` | `the_last_thousand_are_kept_and_what_only_scanners_ask_for_is_left_out` | يُحتفظ بآخر ألف عنوان، ويُستبعد ما تطلبه برامج الفحص الآلي وحدها |
| `resources/lang/ae/new-messages.php` | `no_address_is_written_down` | لا يُسجَّل أي عنوان |
| `resources/lang/ae/new-messages.php` | `switch_it_on_to_see_which_links_lead_nowhere` | فعّل التسجيل لترى الروابط التي لا تؤدي إلى أي صفحة |
| `resources/lang/ae/new-messages.php` | `products_found_for_your_word` | المنتجات التي وُجدت |
| `resources/lang/ae/new-messages.php` | `return_it_or_ask_the_administration_to_return_it` | أعِد الفرق إلى العميل وسجّله هنا، أو اطلب من الإدارة أن تعيده |
| `resources/lang/ae/new-messages.php` | `the_customer_pays_the_difference_in_cash_record_it_once_you_have_it` | يدفع العميل الفرق نقدًا. سجّله بعد أن تستلم المبلغ |
| `resources/lang/ae/new-messages.php` | `a_return_opens_by_itself_when_a_refund_of_goods_is_approved` | تُفتح عملية الإرجاع تلقائيًا عند الموافقة على استرداد مبلغ بضاعة |
| `resources/lang/ae/new-messages.php` | `all_the_returns` | كل المرتجعات |
| `resources/lang/ae/new-messages.php` | `goods_that_come_back_to_you_and_what_you_say_of_them_when_they_arrive` | البضاعة العائدة إليك، وما تقوله عنها عند وصولها |
| `resources/lang/ae/new-messages.php` | `no_goods_are_coming_back` | لا توجد بضاعة عائدة الآن |
| `resources/lang/ae/new-messages.php` | `no_return_is_in_this_state` | لا يوجد مرتجع في هذه الحالة |
| `resources/lang/ae/new-messages.php` | `nothing_ever_came_back` | لم يعد إليك شيء حتى الآن |
| `resources/lang/ae/new-messages.php` | `still_coming_back` | لم تصل بعد |
| `resources/lang/ae/new-messages.php` | `they_arrived` | وصلت البضاعة |
| `resources/lang/ae/new-messages.php` | `save_that_they_are_on_their_way` | سجّل أنها في الطريق |
| `resources/lang/ae/new-messages.php` | `say_why_so_that_the_customer_can_be_told` | اذكر السبب ليُبلَّغ به العميل |
| `resources/lang/ae/new-messages.php` | `they_are_on_their_way` | البضاعة في الطريق إليك |
| `resources/lang/ae/new-messages.php` | `they_arrived_on` | تاريخ الوصول |
| `resources/lang/ae/new-messages.php` | `what_the_refund_did_to_your_balance` | أثر الاسترداد على رصيدك |
| `resources/lang/ae/new-messages.php` | `when_the_goods_are_in_your_hands` | عندما تصبح البضاعة بين يديك |
| `resources/lang/ae/new-messages.php` | `why_they_come_back` | سبب العودة |
| `resources/lang/ae/new-messages.php` | `you_do_not_take_them_back` | لا تقبل استلامها |
| `resources/lang/ae/new-messages.php` | `after_the_discount` | بعد الخصم |
| `resources/lang/ae/new-messages.php` | `or_write_a_price_without_choosing_one` | أو اكتب سعرًا دون اختيار منتج |
| `resources/lang/ae/new-messages.php` | `what_remains_for_you` | ما يبقى لك |
| `resources/lang/ae/new-messages.php` | `what_remains_for_you_of_a_sale_before_you_set_its_price` | اعرف ما يبقى لك من البيع قبل أن تحدد السعر |
| `resources/lang/ae/new-messages.php` | `an_earning_was_written_but_did_not_reach_your_account` | سُجّلت أرباح ولم تصل إلى حسابك |
| `resources/lang/ae/new-messages.php` | `does_what_you_sold_add_up_to_what_you_were_given` | هل يطابق ما بعته ما وصل إليك؟ |
| `resources/lang/ae/new-messages.php` | `from_the_sale_to_your_account` | من البيع إلى حسابك |
| `resources/lang/ae/new-messages.php` | `it_adds_up` | الحساب مطابق |
| `resources/lang/ae/new-messages.php` | `sold_and_delivered_but_no_earning_was_written` | بيعت وسُلّمت ولم تُسجَّل لها أرباح |
| `resources/lang/ae/new-messages.php` | `what_reached_your_account` | ما وصل إلى حسابك |
| `resources/lang/ae/new-messages.php` | `what_was_written_as_yours` | ما سُجّل لك |
| `resources/lang/ae/new-messages.php` | `write_to_the_administration_and_name_these_orders` | راسل الإدارة واذكر هذه الطلبات |
| `resources/lang/ae/new-messages.php` | `you_delivered` | ما سلّمته |
| `resources/lang/ae/new-messages.php` | `every_line_of_your_account_and_what_it_left_in_it` | كل حركة في حسابك والرصيد بعدها |
| `resources/lang/ae/new-messages.php` | `no_line_of_your_account_is_like_this` | لا توجد حركة في حسابك بهذه المواصفات |
| `resources/lang/ae/new-messages.php` | `nothing_stands_in_your_account_yet` | لا توجد حركات في حسابك بعد |
| `resources/lang/ae/new-messages.php` | `the_first_order_that_is_delivered_writes_the_first_line` | أول طلب يُسلَّم يسجّل أول حركة |
| `resources/lang/ae/new-messages.php` | `the_file_holds_the_newest_n_lines_choose_a_shorter_time_for_the_others` | يحتوي الملف على أحدث :count حركة، فاختر مدة أقصر للحصول على البقية |
| `resources/lang/ae/new-messages.php` | `what_remains` | الباقي |
| `resources/lang/ae/new-messages.php` | `which_lines_do_you_want` | أي الحركات تريد؟ |
| `resources/lang/ae/new-messages.php` | `its_first_price` | أول سعر له |
| `resources/lang/ae/new-messages.php` | `no_price_was_changed_this_way` | لم يتغير أي سعر بهذه الطريقة |
| `resources/lang/ae/new-messages.php` | `who_changed_which_price_and_from_what_to_what` | من غيّر أي سعر، وكم كان وكم أصبح |
| `resources/lang/ae/new-messages.php` | `a_price_below_it_is_refused_to_you_your_staff_and_your_rules` | أي سعر أقل منه يُرفض منك ومن موظفيك ومن قواعدك التلقائية |
| `resources/lang/ae/new-messages.php` | `goods_with_a_cost` | منتجات سُجّلت تكلفتها |
| `resources/lang/ae/new-messages.php` | `in_percent_of_what_the_goods_cost_you` | نسبة مئوية من تكلفة البضاعة عليك |
| `resources/lang/ae/new-messages.php` | `it_holds` | ساري |
| `resources/lang/ae/new-messages.php` | `least_price_of_anything` | أقل سعر لأي منتج |
| `resources/lang/ae/new-messages.php` | `refuse_a_price_that_is_lower` | رفض أي سعر أقل |
| `resources/lang/ae/new-messages.php` | `the_least_you_sell_for` | أقل ما تبيع به |
| `resources/lang/ae/new-messages.php` | `the_margin_is_worked_out_only_for_goods_whose_cost_you_wrote_down` | يُحسب الهامش فقط للمنتجات التي سجّلت تكلفتها |
| `resources/lang/ae/new-messages.php` | `add_the_paper` | أضف المستند |
| `resources/lang/ae/new-messages.php` | `another_shop_holds_it` | مسجلة لمتجر آخر |
| `resources/lang/ae/new-messages.php` | `brands_are_only_watched_so_far_and_nothing_is_refused` | العلامات تحت المتابعة فقط حتى الآن ولا يُرفض أي منتج بسببها |
| `resources/lang/ae/new-messages.php` | `claim_a_brand` | سجّل علامة تجارية باسمك |
| `resources/lang/ae/new-messages.php` | `claim_this_brand` | سجّلها باسمك |
| `resources/lang/ae/new-messages.php` | `no_paper_yet_and_without_one_it_cannot_be_sent` | لا يوجد مستند بعد، ولا يمكن الإرسال بدونه |
| `resources/lang/ae/new-messages.php` | `taken_back_by_the_platform` | سحبته المنصة |
| `resources/lang/ae/new-messages.php` | `tell_the_platform_about_it` | أخبر المنصة عن علاقتك بها |
| `resources/lang/ae/new-messages.php` | `the_brands_you_sell` | العلامات التي تبيعها |
| `resources/lang/ae/new-messages.php` | `the_papers_behind_it` | المستندات الداعمة |
| `resources/lang/ae/new-messages.php` | `what_the_platform_answered` | رد المنصة |
| `resources/lang/ae/new-messages.php` | `what_you_are_to_it` | صفتك بالنسبة لها |
| `resources/lang/ae/new-messages.php` | `whoever_has_no_paper_for_a_claimed_brand_cannot_list_it` | لا يستطيع عرض منتجات علامة مسجلة إلا من يملك مستندًا معتمدًا لها |
| `resources/lang/ae/new-messages.php` | `you_may_list_it` | يحق لك عرضها |
| `resources/lang/ae/new-messages.php` | `claims_as_owner` | مالك العلامة |
| `resources/lang/ae/new-messages.php` | `claims_as_authorized_reseller` | موزع تجزئة معتمد |
| `resources/lang/ae/new-messages.php` | `claims_as_distributor` | موزع جملة |
| `resources/lang/ae/new-messages.php` | `trademark_certificate` | شهادة العلامة التجارية |
| `resources/lang/ae/new-messages.php` | `authorization_letter` | خطاب تفويض |
| `resources/lang/ae/new-messages.php` | `admin_ui` | لوحة الإدارة |
| `resources/lang/ae/new-messages.php` | `all_of_them_were_changed` | تغيّرت كلها |
| `resources/lang/ae/new-messages.php` | `it_is_being_done` | جارٍ التنفيذ |
| `resources/lang/ae/new-messages.php` | `it_waits_for_its_turn` | في انتظار دورها |
| `resources/lang/ae/new-messages.php` | `some_of_them_were_refused` | رُفض بعضها |
| `resources/lang/ae/new-messages.php` | `no_change_of_many_goods_was_made_yet` | لم تُجرَ أي عملية جماعية بعد |
| `resources/lang/ae/new-messages.php` | `such_a_change_is_asked_for_in_the_app_of_the_sellers` | تُطلب هذه العمليات من تطبيق البائعين |
| `resources/lang/ae/new-messages.php` | `what_was_changed_of_many_goods_at_once_and_what_became_of_it` | ما غُيّر في منتجات كثيرة دفعة واحدة ونتيجته |
| `resources/lang/ae/new-messages.php` | `goods_that_were_chosen` | المنتجات المختارة |
| `resources/lang/ae/new-messages.php` | `what_was_refused_and_why` | ما رُفض وسببه |
| `resources/lang/ae/new-messages.php` | `do_not_take_them_back` | لا أقبل الاستلام |
| `resources/lang/ae/new-messages.php` | `what_you_told_the_platform` | ما كتبته للمنصة |
| `resources/lang/ae/new-messages.php` | `no_product_is_chosen` | بدون منتج محدد |
| `resources/lang/ae/new-messages.php` | `access_can_be_given_as_soon_as_the_update_has_run` | يمكن منح الصلاحية فور تشغيل التحديث |
| `resources/lang/ae/new-messages.php` | `change_the_access` | تعديل الصلاحية |
| `resources/lang/ae/new-messages.php` | `choose_an_employee` | اختر موظفًا |
| `resources/lang/ae/new-messages.php` | `every_key_is_off_until_it_is_given_here_by_name` | كل مفتاح مغلق حتى يُمنح هنا باسمه |
| `resources/lang/ae/new-messages.php` | `give_access` | منح الصلاحية |
| `resources/lang/ae/new-messages.php` | `giving_access_on_this_page_is_switched_off_and_withdrawing_it_always_works` | منح الصلاحية من هذه الصفحة مغلق، أما سحبها فيعمل دائمًا |
| `resources/lang/ae/new-messages.php` | `it_changes_something` | يغيّر شيئًا |
| `resources/lang/ae/new-messages.php` | `it_replaces_the_access_this_person_has_now` | تحلّ محل صلاحية هذا الشخص الحالية |
| `resources/lang/ae/new-messages.php` | `leave_it_empty_for_no_end` | اتركه فارغًا إن لم تكن لها نهاية |
| `resources/lang/ae/new-messages.php` | `needed_as_soon_as_one_key_changes_something` | مطلوب متى كان بين المفاتيح ما يغيّر شيئًا |
| `resources/lang/ae/new-messages.php` | `nobody_manages_the_shop_from_a_phone` | لا أحد يدير المتجر من الهاتف |
| `resources/lang/ae/new-messages.php` | `on_the_server` | على الخادم |
| `resources/lang/ae/new-messages.php` | `the_last_changes` | آخر التغييرات |
| `resources/lang/ae/new-messages.php` | `the_management_app_is_switched_off_on_the_server_so_nobody_can_sign_in_yet` | تطبيق الإدارة مغلق على الخادم، فلا يستطيع أحد الدخول بعد |
| `resources/lang/ae/new-messages.php` | `the_server_does_not_ask_for_the_second_factor_which_is_only_for_a_test_server` | الخادم لا يطلب العامل الثاني، وهذا لخادم التجربة فقط |
| `resources/lang/ae/new-messages.php` | `the_shop_from_the_phone` | المتجر من الهاتف |
| `resources/lang/ae/new-messages.php` | `the_technician_switches_it_on_with` | يشغّله الفني بهذا السطر |
| `resources/lang/ae/new-messages.php` | `where_the_approval_of_the_owner_is_written` | أين كُتبت موافقة المالك |
| `resources/lang/ae/new-messages.php` | `which_keys` | أي المفاتيح |
| `resources/lang/ae/new-messages.php` | `who_may_manage_the_shop_in_the_management_app_and_with_which_keys` | من يدير المتجر من تطبيق الإدارة، وبأي المفاتيح |
| `resources/lang/ae/new-messages.php` | `your_own_password` | كلمة مرورك أنت |
| `resources/lang/ae/new-messages.php` | `your_word_for_it` | تأكيدك |
| `resources/lang/ae/new-messages.php` | `each_works_once_when_the_phone_is_lost` | يعمل كل منها مرة واحدة إن ضاع الهاتف |
| `resources/lang/ae/new-messages.php` | `it_is_in_force_only_after_this` | لا يسري إلا بعد هذا |
| `resources/lang/ae/new-messages.php` | `or_type_this_secret_into_the_app` | أو اكتب هذا المفتاح السري في التطبيق |
| `resources/lang/ae/new-messages.php` | `recovery_codes` | رموز الاسترداد |
| `resources/lang/ae/new-messages.php` | `scan_it_with_the_authenticator_app` | امسحه بتطبيق المصادقة |
| `resources/lang/ae/new-messages.php` | `second_factor` | العامل الثاني |
| `resources/lang/ae/new-messages.php` | `the_six_digits_the_app_shows` | الأرقام الستة الظاهرة في التطبيق |
| `resources/lang/ae/new-messages.php` | `this_is_shown_once_and_cannot_be_shown_again` | يظهر هذا مرة واحدة ولا يمكن إظهاره ثانية |
| `resources/lang/ae/new-messages.php` | `a_new_second_factor` | عامل ثانٍ جديد |
| `resources/lang/ae/new-messages.php` | `access_has_ended` | انتهت الصلاحية |
| `resources/lang/ae/new-messages.php` | `enrol_the_second_factor` | تسجيل العامل الثاني |
| `resources/lang/ae/new-messages.php` | `every_phone_of_this_person_is_signed_out_at_once` | يخرج كل هاتف لهذا الشخص من التطبيق فورًا |
| `resources/lang/ae/new-messages.php` | `give_access_again` | منح الصلاحية من جديد |
| `resources/lang/ae/new-messages.php` | `has_access` | له صلاحية |
| `resources/lang/ae/new-messages.php` | `has_no_access` | بلا صلاحية |
| `resources/lang/ae/new-messages.php` | `no_end` | بلا نهاية |
| `resources/lang/ae/new-messages.php` | `no_second_factor_yet` | لم يُسجَّل بعد |
| `resources/lang/ae/new-messages.php` | `phones_signed_in` | الهواتف الداخلة الآن |
| `resources/lang/ae/new-messages.php` | `recovery_codes_left` | رموز الاسترداد الباقية |
| `resources/lang/ae/new-messages.php` | `show_the_secret` | إظهار المفتاح السري |
| `resources/lang/ae/new-messages.php` | `sign_out_every_phone` | إخراج كل الهواتف |
| `resources/lang/ae/new-messages.php` | `the_one_that_exists_stops_working_and_every_phone_is_signed_out` | يتوقف العامل الحالي وتخرج كل الهواتف |
| `resources/lang/ae/new-messages.php` | `the_second_factor_is_in_force` | العامل الثاني سارٍ |
| `resources/lang/ae/new-messages.php` | `the_second_factor_waits_for_its_first_code` | العامل الثاني ينتظر أول رمز |
| `resources/lang/ae/new-messages.php` | `the_secret_is_shown_once_so_have_the_phone_of_this_person_at_hand` | يظهر المفتاح السري مرة واحدة، فليكن هاتف هذا الشخص في متناول اليد |
| `resources/lang/ae/new-messages.php` | `withdraw_the_access` | سحب الصلاحية |
| `resources/lang/ae/new-messages.php` | `access_was_given` | مُنحت الصلاحية |
| `resources/lang/ae/new-messages.php` | `access_was_not_given_read_the_page_again` | لم تُمنح الصلاحية. حدّث الصفحة وحاول من جديد |
| `resources/lang/ae/new-messages.php` | `access_was_withdrawn_and_every_phone_signed_out` | سُحبت الصلاحية وخرجت كل الهواتف |
| `resources/lang/ae/new-messages.php` | `every_phone_of_this_person_was_signed_out` | خرج كل هاتف لهذا الشخص |
| `resources/lang/ae/new-messages.php` | `give_this_person_access_first` | امنح هذا الشخص الصلاحية أولًا |
| `resources/lang/ae/new-messages.php` | `that_is_not_the_code_the_app_shows_now` | ليس هذا الرمز الظاهر في التطبيق الآن |
| `resources/lang/ae/new-messages.php` | `that_is_not_your_password` | كلمة المرور ليست صحيحة |
| `resources/lang/ae/new-messages.php` | `type_the_six_digits_the_app_shows` | اكتب الأرقام الستة الظاهرة في التطبيق |
| `resources/lang/ae/new-messages.php` | `choose_an_employee_whose_account_is_open` | اختر موظفًا حسابه مفعّل |
| `resources/lang/ae/new-messages.php` | `choose_at_least_one_key` | اختر مفتاحًا واحدًا على الأقل |
| `resources/lang/ae/new-messages.php` | `choose_at_least_one_market` | اختر سوقًا واحدة على الأقل |
| `resources/lang/ae/new-messages.php` | `say_where_the_approval_of_the_owner_is_written` | اكتب أين كُتبت موافقة المالك |
| `resources/lang/ae/new-messages.php` | `the_last_day_has_to_be_today_or_later` | يجب أن يكون اليوم الأخير اليوم أو بعده |
| `resources/lang/ae/new-messages.php` | `phone_line_grant_updated` | عُدّلت الصلاحية |
| `resources/lang/ae/new-messages.php` | `phone_line_grant_reactivated` | مُنحت الصلاحية من جديد |
| `resources/lang/ae/new-messages.php` | `phone_line_grant_revoked` | سُحبت الصلاحية |
| `resources/lang/ae/new-messages.php` | `phone_line_tokens_revoked` | أُخرجت الهواتف |
| `resources/lang/ae/new-messages.php` | `phone_line_mfa_enrolled` | سُجّل عامل ثانٍ |
| `resources/lang/ae/new-messages.php` | `phone_line_mfa_confirmed` | صار العامل الثاني ساريًا |
| `resources/lang/ae/new-messages.php` | `phone_line_mfa_confirm_failed` | رمز غير صحيح للعامل الثاني |
| `resources/lang/ae/new-messages.php` | `phone_line_mfa_reset` | أُزيل العامل الثاني |
| `resources/lang/ae/new-messages.php` | `phone_room_watching` | المتابعة |
| `resources/lang/ae/new-messages.php` | `phone_room_reading` | قراءة أعمال المتجر |
| `resources/lang/ae/new-messages.php` | `phone_room_orders` | خطوات الطلب |
| `resources/lang/ae/new-messages.php` | `phone_room_customers` | العملاء |
| `resources/lang/ae/new-messages.php` | `phone_room_day` | أعمال اليوم |
| `resources/lang/ae/new-messages.php` | `phone_room_products` | منتجات المتجر |
| `resources/lang/ae/new-messages.php` | `phone_room_offers` | العروض والقسائم |
| `resources/lang/ae/new-messages.php` | `phone_room_look` | واجهة المتجر |
| `resources/lang/ae/new-messages.php` | `phone_key_overview` | النظرة العامة |
| `resources/lang/ae/new-messages.php` | `phone_key_markets` | الأسواق وأرقامها |
| `resources/lang/ae/new-messages.php` | `phone_key_alerts` | التنبيهات |
| `resources/lang/ae/new-messages.php` | `phone_key_audit` | سجل العمليات |
| `resources/lang/ae/new-messages.php` | `phone_key_sessions` | الهواتف الداخلة |
| `resources/lang/ae/new-messages.php` | `phone_key_health` | الأعطال |
| `resources/lang/ae/new-messages.php` | `phone_key_reports` | التقارير |
| `resources/lang/ae/new-messages.php` | `phone_key_export` | تنزيل ملف الطلبات |
| `resources/lang/ae/new-messages.php` | `phone_key_orders` | الطلبات |
| `resources/lang/ae/new-messages.php` | `phone_key_returns` | المرتجعات |
| `resources/lang/ae/new-messages.php` | `phone_key_products` | المنتجات |
| `resources/lang/ae/new-messages.php` | `phone_key_inventory` | المخزون |
| `resources/lang/ae/new-messages.php` | `phone_key_sellers` | البائعون |
| `resources/lang/ae/new-messages.php` | `phone_key_logistics` | الشحن والمناديب |
| `resources/lang/ae/new-messages.php` | `phone_key_configuration` | إعدادات السوق |
| `resources/lang/ae/new-messages.php` | `phone_key_market_readiness` | ما ينقص السوق قبل فتحها |
| `resources/lang/ae/new-messages.php` | `phone_key_order_steps` | تأكيد الطلب وتجهيزه وإخراجه للتوصيل |
| `resources/lang/ae/new-messages.php` | `phone_key_order_delivery` | تعليم الطلب مُسلَّمًا |
| `resources/lang/ae/new-messages.php` | `phone_key_order_cancellation` | إلغاء الطلب |
| `resources/lang/ae/new-messages.php` | `phone_key_rider_appointment` | تعيين مندوب التوصيل |
| `resources/lang/ae/new-messages.php` | `phone_key_offline_payments` | تأكيد وصول الحوالة |
| `resources/lang/ae/new-messages.php` | `phone_key_customer_answers` | قراءة رسائل العملاء والرد عليها |
| `resources/lang/ae/new-messages.php` | `phone_key_support_assignment` | إسناد بلاغات الدعم |
| `resources/lang/ae/new-messages.php` | `phone_key_support_status` | تغيير حالة بلاغ الدعم |
| `resources/lang/ae/new-messages.php` | `phone_key_alert_acknowledgement` | تعليم التنبيه مقروءًا |
| `resources/lang/ae/new-messages.php` | `phone_key_stock_reviews` | طلب مراجعة المخزون |
| `resources/lang/ae/new-messages.php` | `phone_key_market_notes` | ملاحظات السوق |
| `resources/lang/ae/new-messages.php` | `phone_key_market_settings` | إعدادات السوق اليومية |
| `resources/lang/ae/new-messages.php` | `phone_key_seller_task_approvals` | الموافقة على طلبات البائعين |
| `resources/lang/ae/new-messages.php` | `phone_key_own_products` | فتح منتجات المتجر |
| `resources/lang/ae/new-messages.php` | `phone_key_product_drafts` | مسودة منتج جديد |
| `resources/lang/ae/new-messages.php` | `phone_key_product_words` | اسم المنتج ووصفه |
| `resources/lang/ae/new-messages.php` | `phone_key_product_details` | تفاصيل المنتج |
| `resources/lang/ae/new-messages.php` | `phone_key_product_pictures` | صور المنتج |
| `resources/lang/ae/new-messages.php` | `phone_key_product_visibility` | إظهار المنتج وإخفاؤه |
| `resources/lang/ae/new-messages.php` | `phone_key_product_figures` | قراءة السعر والكمية |
| `resources/lang/ae/new-messages.php` | `phone_key_product_prices` | تغيير السعر |
| `resources/lang/ae/new-messages.php` | `phone_key_product_stock` | تغيير الكمية |
| `resources/lang/ae/new-messages.php` | `phone_key_offers` | قراءة العروض |
| `resources/lang/ae/new-messages.php` | `phone_key_offer_drafts` | مسودة عرض |
| `resources/lang/ae/new-messages.php` | `phone_key_offer_changes` | تعديل عرض |
| `resources/lang/ae/new-messages.php` | `phone_key_offer_products` | منتجات العرض |
| `resources/lang/ae/new-messages.php` | `phone_key_offer_switch` | تشغيل العرض وإيقافه |
| `resources/lang/ae/new-messages.php` | `phone_key_coupons` | قراءة القسائم |
| `resources/lang/ae/new-messages.php` | `phone_key_coupon_drafts` | مسودة قسيمة |
| `resources/lang/ae/new-messages.php` | `phone_key_coupon_changes` | تعديل قسيمة |
| `resources/lang/ae/new-messages.php` | `phone_key_coupon_switch` | تشغيل القسيمة وإيقافها |
| `resources/lang/ae/new-messages.php` | `phone_key_product_sets` | قراءة مجموعات المنتجات |
| `resources/lang/ae/new-messages.php` | `phone_key_product_set_drafts` | مسودة مجموعة |
| `resources/lang/ae/new-messages.php` | `phone_key_product_set_changes` | تعديل مجموعة |
| `resources/lang/ae/new-messages.php` | `phone_key_product_set_switch` | تشغيل المجموعة وإيقافها |
| `resources/lang/ae/new-messages.php` | `phone_key_campaign_drafts` | مسودة حملة |
| `resources/lang/ae/new-messages.php` | `phone_key_banners` | قراءة اللافتات |
| `resources/lang/ae/new-messages.php` | `phone_key_banner_drafts` | مسودة لافتة |
| `resources/lang/ae/new-messages.php` | `phone_key_banner_words` | كلمات اللافتة |
| `resources/lang/ae/new-messages.php` | `phone_key_banner_pictures` | صورة اللافتة |
| `resources/lang/ae/new-messages.php` | `phone_key_banner_visibility` | إظهار اللافتة وإخفاؤها |
| `resources/lang/ae/new-messages.php` | `phone_key_themes` | قراءة تصميم المتجر |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_starts` | بدء أول تصميم لسوق |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_drafts` | مسودة تصميم |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_additions` | إضافة قسم إلى التصميم |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_words` | كلمات التصميم |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_arrangement` | ترتيب أقسام التصميم |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_look` | ألوان التصميم وخطوطه |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_versions` | قراءة نسخ التصميم |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_publication` | نشر التصميم للعملاء |
| `resources/lang/ae/new-messages.php` | `phone_key_theme_restoration` | إعادة تصميم سابق |
| `resources/lang/ae/new-messages.php` | `the_connection_is_back` | عاد الاتصال بالإنترنت |
| `resources/lang/ae/new-messages.php` | `in_the_other_languages` | بلغات المتجر الأخرى |
| `resources/lang/ae/new-messages.php` | `what_is_written_on_the_picture` | ما يُكتب على الصورة |
| `resources/lang/ae/new-messages.php` | `a_second_line` | سطر ثانٍ |
| `resources/lang/ae/new-messages.php` | `snapchat` | سناب شات |
| `resources/lang/ae/new-messages.php` | `network_x` | إكس |
| `resources/lang/ae/new-messages.php` | `threads` | ثريدز |
| `resources/lang/ae/new-messages.php` | `telegram` | تيليغرام |
| `resources/lang/ae/new-messages.php` | `social_networks_of_people` | حساباتهم على شبكات التواصل |
| `resources/lang/ae/new-messages.php` | `networks_are_shown_on_their_pages` | تظهر حساباتهم على صفحاتهم |
| `resources/lang/ae/new-messages.php` | `a_network_they_write_waits_for_your_yes` | ما يكتبونه من حسابات ينتظر موافقتك |
| `resources/lang/ae/new-messages.php` | `networks_that_may_be_shown` | الشبكات المسموح بعرضها |
| `resources/lang/ae/new-messages.php` | `they_may_write_their_networks` | يحق لهم كتابة حساباتهم على شبكات التواصل |
| `resources/lang/ae/new-messages.php` | `networks_on_a_card_too` | حسابات التواصل على البطاقة أيضًا |
| `resources/lang/ae/new-messages.php` | `accounts_on_social_networks` | حسابات التواصل |
| `resources/lang/ae/new-messages.php` | `write_the_address_or_the_name_there` | اكتب رابط الحساب، أو الاسم كما يظهر هناك |
| `resources/lang/ae/new-messages.php` | `this_is_no_address_on_a_network` | هذا ليس رابطًا على :network. انسخ رابط الحساب من الشبكة نفسها |
| `resources/lang/ae/new-messages.php` | `your_accounts_are_on_your_page` | أصبحت حساباتك ظاهرة على صفحتك |
| `resources/lang/ae/new-messages.php` | `opens_in_a_new_window` | يفتح في نافذة جديدة |
| `resources/lang/ae/new-messages.php` | `my_accounts_on_networks` | حساباتي على شبكات التواصل |
| `resources/lang/ae/new-messages.php` | `they_stand_on_your_page_as_soon_as_you_save` | تظهر على صفحتك فور الحفظ |
| `resources/lang/ae/new-messages.php` | `network_linkedin` | لينكد إن |
| `resources/lang/ae/new-messages.php` | `feature_profile_networks` | روابط حساباتهم على شبكات التواصل |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_networks` | تظهر على صفحاتهم وبطاقاتهم، ولا يُقبل إلا رابط الشبكة نفسها. |
| `resources/lang/ae/new-messages.php` | `network_whatsapp` | واتساب |
| `resources/lang/ae/new-messages.php` | `following_people` | متابعة الأشخاص |
| `resources/lang/ae/new-messages.php` | `customers_may_follow_people` | يستطيع العملاء متابعتهم |
| `resources/lang/ae/new-messages.php` | `whom_i_follow` | من أتابعهم |
| `resources/lang/ae/new-messages.php` | `you_follow_nobody_here_yet` | لا تتابع أحدًا هنا بعد |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_following` | يتابع العميل من يعجبه، ولا تُرسل المتابعة أي إشعار لأحد. |
| `resources/lang/ae/new-messages.php` | `they_are_among_whom_i_follow` | ضمن متابعاتي |
| `resources/lang/ae/new-messages.php` | `a_picture_or_a_film_beside_a_product` | صورة أو فيلم بجانب المنتج |
| `resources/lang/ae/new-messages.php` | `something_may_stand_beside_a_product_of_a_list` | يمكن وضع صورة أو فيلم بجانب كل منتج في قوائمهم |
| `resources/lang/ae/new-messages.php` | `what_may_stand_beside_a_product` | ما يمكن وضعه بجانب المنتج |
| `resources/lang/ae/new-messages.php` | `a_picture_they_upload` | صورة يرفعونها |
| `resources/lang/ae/new-messages.php` | `a_film_they_upload` | فيلم يرفعونه |
| `resources/lang/ae/new-messages.php` | `a_film_from_youtube` | فيلم من يوتيوب |
| `resources/lang/ae/new-messages.php` | `a_picture_or_a_short_film` | صورة أو فيلم قصير |
| `resources/lang/ae/new-messages.php` | `or_the_address_of_a_film_on_youtube` | أو رابط فيلم على يوتيوب |
| `resources/lang/ae/new-messages.php` | `this_is_not_the_address_of_a_film_on_youtube` | هذا ليس رابط فيلم على يوتيوب |
| `resources/lang/ae/new-messages.php` | `its_picture_or_film` | صورته أو فيلمه |
| `resources/lang/ae/new-messages.php` | `add_a_picture_or_a_film` | أضف صورة أو فيلمًا |
| `resources/lang/ae/new-messages.php` | `another_picture_or_film` | صورة أو فيلم آخر |
| `resources/lang/ae/new-messages.php` | `without_its_picture_or_film` | بلا صورته أو فيلمه |
| `resources/lang/ae/new-messages.php` | `picture_or_film_beside_a_product_of_a_list` | صورة أو فيلم بجانب منتج في قائمة |
| `resources/lang/ae/new-messages.php` | `feature_profile_beside` | صورة أو فيلم بجانب منتجات صنّاع المحتوى |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_beside` | يضع صاحب الصفحة صورة أو فيلمًا بجانب كل منتج في قوائمه، ولا يظهر قبل موافقة المتجر على القائمة. |
| `resources/lang/ae/new-messages.php` | `take_the_picture_or_film_away` | أزل الصورة أو الفيلم |
| `resources/lang/ae/new-messages.php` | `people_beside_each_other` | مقارنة الأشخاص |
| `resources/lang/ae/new-messages.php` | `the_administration_compares_people_with_each_other` | تقارن الإدارة نتائج الأشخاص في جدول واحد |
| `resources/lang/ae/new-messages.php` | `compare_people` | مقارنة |
| `resources/lang/ae/new-messages.php` | `who_brought_what_in_the_same_time` | ما جاء عن طريق كل شخص في المدة نفسها |
| `resources/lang/ae/new-messages.php` | `this_table_as_a_file` | تنزيل الجدول كملف |
| `resources/lang/ae/new-messages.php` | `orders_with_something_given_back` | طلبات فيها إرجاع |
| `resources/lang/ae/new-messages.php` | `customers_who_came_back` | عملاء عائدون |
| `resources/lang/ae/new-messages.php` | `nobody_shares_anything_yet` | لا أحد لديه رابط أو كود بعد |
| `resources/lang/ae/new-messages.php` | `a_person_stands_here_once_a_link_or_a_coupon_is_theirs` | يظهر الشخص هنا بعد أن يصبح له رابط أو كود. |
| `resources/lang/ae/new-messages.php` | `orders_that_were_cancelled_or_given_back_whole_are_not_in_the_sums` | الطلبات الملغاة أو المُرجعة بالكامل لا تدخل في الطلبات والمبالغ. |
| `resources/lang/ae/new-messages.php` | `a_new_customer_made_the_first_order_here_through_this_person` | العميل الجديد هو من كان أول طلب له في المتجر عن طريق هذا الشخص. |
| `resources/lang/ae/new-messages.php` | `guests_are_not_among_the_customers` | من يشتري دون حساب لا يدخل في عدد العملاء. |
| `resources/lang/ae/new-messages.php` | `what_they_earned_is_a_trial_and_nobody_is_paid` | الأرباح المعروضة تجربة فقط ولا يُدفع منها شيء. |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_compare` | جدول يضع الزيارات والطلبات والمبيعات والمرتجعات لكل شخص بجانب الآخرين. |
| `resources/lang/ae/new-messages.php` | `who_is_asked_for_most` | الأكثر طلبًا |
| `resources/lang/ae/new-messages.php` | `lists_and_sections_may_stand_by_what_is_asked_for_most` | يمكن ترتيب القوائم والأقسام حسب الأكثر طلبًا |
| `resources/lang/ae/new-messages.php` | `what_is_counted` | ما الذي يُحسب |
| `resources/lang/ae/new-messages.php` | `in_how_many_days` | خلال كم يوم |
| `resources/lang/ae/new-messages.php` | `named_only_from_this_number` | لا يظهر أحد قبل بلوغ هذا العدد |
| `resources/lang/ae/new-messages.php` | `trending_first` | الرائج أولًا |
| `resources/lang/ae/new-messages.php` | `the_most_followed_first` | الأكثر متابعة أولًا |
| `resources/lang/ae/new-messages.php` | `orders_that_came_by_them` | الطلبات التي جاءت عن طريقهم |
| `resources/lang/ae/new-messages.php` | `visitors_who_opened_their_links` | الزوار الذين فتحوا روابطهم |
| `resources/lang/ae/new-messages.php` | `feature_profile_trending` | الرائج والأكثر متابعة |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_trending` | ترتيب المشاهير وقوائمهم حسب أرقام حقيقية من آخر الأيام، ولا يظهر من لم يبلغ العدد الأدنى. |
| `resources/lang/ae/new-messages.php` | `the_people` | المشاهير |
| `resources/lang/ae/new-messages.php` | `their_lists` | قوائم منتجاتهم |
| `resources/lang/ae/new-messages.php` | `as_they_are_listed` | حسب ترتيب القائمة |
| `resources/lang/ae/new-messages.php` | `most_followed` | الأكثر متابعة |
| `resources/lang/ae/new-messages.php` | `trending_and_most_followed_name_only_those_who_reach_the_number_in_the_settings_of_the_people` | لا يظهر في الرائج والأكثر متابعة إلا من بلغ العدد المحدد في إعدادات المشاهير. |
| `resources/lang/ae/new-messages.php` | `nobody_reaches_the_number_yet_or_this_order_is_turned_off_in_the_settings_of_the_people` | لا أحد بلغ العدد المطلوب بعد، أو هذا الترتيب مغلق في إعدادات المشاهير. |
| `resources/lang/ae/new-messages.php` | `trending_now` | الرائج الآن |
| `resources/lang/ae/new-messages.php` | `agree_and_change_them` | موافقة وتغييرها |
| `resources/lang/ae/new-messages.php` | `as_the_step_above_says` | كما في الخطوة الأعلى |
| `resources/lang/ae/new-messages.php` | `ask_a_second_person_for_these_and_until_then_nobody_earns_by_them` | طلب موافقة شخص ثانٍ عليها، ولا يكسب بها أحد قبل ذلك |
| `resources/lang/ae/new-messages.php` | `bring_those_of_another_shop_in` | جلب إعدادات متجر آخر |
| `resources/lang/ae/new-messages.php` | `everything_is_as_it_was_before_the_file` | عاد كل شيء كما كان قبل الملف |
| `resources/lang/ae/new-messages.php` | `files_brought_in` | الملفات التي جُلبت |
| `resources/lang/ae/new-messages.php` | `it_is_in_force_here_already` | سارية هنا من قبل |
| `resources/lang/ae/new-messages.php` | `it_was_taken_back` | تم التراجع عنه |
| `resources/lang/ae/new-messages.php` | `left_out` | لم يؤخذ |
| `resources/lang/ae/new-messages.php` | `out_of_this_shop_and_into_another_without_any_person_or_account` | من هذا المتجر إلى متجر آخر، من غير أي شخص أو حساب |
| `resources/lang/ae/new-messages.php` | `settings_it_changed` | ما غيّره من إعدادات |
| `resources/lang/ae/new-messages.php` | `show_what_would_change` | عرض ما سيتغير |
| `resources/lang/ae/new-messages.php` | `take_the_file` | تنزيل الملف |
| `resources/lang/ae/new-messages.php` | `take_them_out` | إخراج الإعدادات |
| `resources/lang/ae/new-messages.php` | `taken_back_on` | تم التراجع في |
| `resources/lang/ae/new-messages.php` | `the_file_holds_the_settings_of_the_shop_its_countries_and_its_types_and_what_they_are_called` | في الملف إعدادات المتجر ودوله وأنواع الصفحات وأسماؤها. |
| `resources/lang/ae/new-messages.php` | `the_file_is_thrown_away_and_nothing_changed` | حُذف الملف ولم يتغير شيء |
| `resources/lang/ae/new-messages.php` | `the_file_says_what_people_earn_and_this_shop_has_that_off_so_it_is_left_out` | في الملف ما يكسبه الأشخاص، وهذا موقوف في متجرك، فلن يؤخذ. |
| `resources/lang/ae/new-messages.php` | `the_file_would_change_nothing_here` | لن يغيّر الملف شيئًا هنا |
| `resources/lang/ae/new-messages.php` | `the_settings_are_in_force_and_what_people_earn_waits_for_a_second_person` | الإعدادات سارية الآن، وما يكسبه الأشخاص ينتظر موافقة شخص ثانٍ |
| `resources/lang/ae/new-messages.php` | `the_word_of_the_platform` | الاسم الأصلي |
| `resources/lang/ae/new-messages.php` | `these_settings_as_a_file` | هذه الإعدادات في ملف |
| `resources/lang/ae/new-messages.php` | `they_may_be_taken_out_and_brought_into_another_shop` | يمكن إخراجها وجلبها إلى متجر آخر |
| `resources/lang/ae/new-messages.php` | `this_file_is_not_in_force` | هذا الملف غير سارٍ |
| `resources/lang/ae/new-messages.php` | `this_file_was_written_by_another_version_of_the_shop` | كُتب هذا الملف بإصدار آخر من المتجر |
| `resources/lang/ae/new-messages.php` | `this_is_no_file_of_these_settings` | هذا ليس ملفًا لهذه الإعدادات |
| `resources/lang/ae/new-messages.php` | `this_shop_says_the_same_already` | متجرك على الإعدادات نفسها |
| `resources/lang/ae/new-messages.php` | `throw_the_file_away` | حذف الملف |
| `resources/lang/ae/new-messages.php` | `turn_these_on_and_off_too_else_they_stay_as_they_are` | تشغيل هذه وإيقافها أيضًا، وإلا بقيت كما هي |
| `resources/lang/ae/new-messages.php` | `what_everybody_or_a_type_earns_too` | ومعها ما يكسبه الجميع أو نوع منهم |
| `resources/lang/ae/new-messages.php` | `what_is_on_and_what_is_off` | ما يعمل وما هو موقوف |
| `resources/lang/ae/new-messages.php` | `what_this_shop_does_not_know_and_leaves_out` | ما لا يعرفه هذا المتجر فلا يأخذه |
| `resources/lang/ae/new-messages.php` | `what_was_changed_after_the_file_stayed_as_it_is` | عاد الباقي، وبقي ما تغيّر بعد الملف كما هو |
| `resources/lang/ae/new-messages.php` | `what_would_change` | ما سيتغير |
| `resources/lang/ae/new-messages.php` | `you_see_what_would_change_first_and_nothing_changes_before_you_agree` | ترى ما سيتغير أولًا، ولا يتغير شيء قبل موافقتك. |
| `resources/lang/ae/new-messages.php` | `settings_of_the_profiles_saved_from_another_store` | إعدادات صفحات الأشخاص محفوظة من متجر آخر |
| `resources/lang/ae/new-messages.php` | `feature_profile_settings_file` | إعدادات صفحات الأشخاص في ملف |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_settings_file` | إخراج إعدادات صفحات الأشخاص في ملف وجلبها إلى متجر آخر، مع عرض ما سيتغير والتراجع عنه |
| `resources/lang/ae/new-messages.php` | `take_the_file_back` | تراجع |
| `resources/lang/ae/new-messages.php` | `the_file_of_the_other_shop` | ملف المتجر الآخر |
| `resources/lang/ae/new-messages.php` | `a_payment_to_you_was_recorded` | سُجلت دفعة لك |
| `resources/lang/ae/new-messages.php` | `change_them_and_send_them_again` | عدّلها وأرسلها مرة أخرى. |
| `resources/lang/ae/new-messages.php` | `day_it_was_paid` | يوم الدفع |
| `resources/lang/ae/new-messages.php` | `if_you_think_this_is_a_mistake_write_to_the_shop` | إن كان هذا خطأ فراسل المتجر. |
| `resources/lang/ae/new-messages.php` | `in_the_last_days` | المدة |
| `resources/lang/ae/new-messages.php` | `letters_to_whoever_looks_after_a_page` | رسائل البريد إلى أصحاب الصفحات |
| `resources/lang/ae/new-messages.php` | `number_of_the_statement` | رقم الكشف |
| `resources/lang/ae/new-messages.php` | `sign_in_with_your_email_and_your_password` | سجّل الدخول ببريدك وكلمة مرورك: |
| `resources/lang/ae/new-messages.php` | `the_shop_approved` | وافق المتجر على |
| `resources/lang/ae/new-messages.php` | `the_shop_closed_your_way_in_and_the_page_itself_stays` | أوقف المتجر دخولك، وبقيت الصفحة نفسها كما هي. |
| `resources/lang/ae/new-messages.php` | `the_shop_wrote` | كتب المتجر |
| `resources/lang/ae/new-messages.php` | `what_their_links_brought_on_the_first_of_the_month` | في أول كل شهر: ما جلبته روابطهم |
| `resources/lang/ae/new-messages.php` | `what_your_links_and_coupons_brought` | ما جلبته روابطك وكوبوناتك |
| `resources/lang/ae/new-messages.php` | `when_a_change_is_sent_back_with_the_reason` | عند إعادة تغيير إليهم، مع السبب |
| `resources/lang/ae/new-messages.php` | `when_a_payment_to_them_is_recorded` | عند تسجيل دفعة لهم |
| `resources/lang/ae/new-messages.php` | `when_a_product_a_film_or_another_change_is_approved` | عند الموافقة على منتج أو فيديو أو تغيير آخر |
| `resources/lang/ae/new-messages.php` | `when_they_are_let_in` | عند قبولهم |
| `resources/lang/ae/new-messages.php` | `when_they_are_stopped` | عند إيقافهم |
| `resources/lang/ae/new-messages.php` | `you_look_after_your_own_page_now` | صفحتك في المتجر بين يديك الآن |
| `resources/lang/ae/new-messages.php` | `you_no_longer_look_after_the_page` | لم تعد تدير صفحتك في المتجر |
| `resources/lang/ae/new-messages.php` | `your_changes_are_on_the_page` | تغييراتك على صفحتك الآن |
| `resources/lang/ae/new-messages.php` | `your_changes_came_back_to_you` | عادت إليك تغييراتك |
| `resources/lang/ae/new-messages.php` | `feature_profile_letters` | رسائل إلى أصحاب الصفحات |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_letters` | تخبرهم بالبريد بقبولهم أو إيقافهم، وبالموافقة على تغييراتهم أو إعادتها، وبأرقام الشهر، وبكل دفعة تُسجل لهم |
| `resources/lang/ae/new-messages.php` | `a_page_for_what_a_country_or_a_theme_says_otherwise` | صفحة لما تقوله دولة أو قالب بخلاف المتجر |
| `resources/lang/ae/new-messages.php` | `as_the_shop_says` | كما يقول المتجر |
| `resources/lang/ae/new-messages.php` | `everything_is_as_it_came` | كل شيء كما جاء |
| `resources/lang/ae/new-messages.php` | `from_the_settings_of_the_country` | من إعدادات الدولة |
| `resources/lang/ae/new-messages.php` | `neither_the_shop_nor_a_step_beneath_it_said_anything_here` | لم يغيّر المتجر ولا أي خطوة تحته شيئًا هنا. |
| `resources/lang/ae/new-messages.php` | `nobody` | لا أحد |
| `resources/lang/ae/new-messages.php` | `page_of_somebody` | صفحة شخص |
| `resources/lang/ae/new-messages.php` | `settings_of_a_country_and_of_a_theme` | إعدادات لكل دولة ولكل قالب |
| `resources/lang/ae/new-messages.php` | `settings_of_its_own` | إعدادات خاصة به |
| `resources/lang/ae/new-messages.php` | `show_why` | أظهر السبب |
| `resources/lang/ae/new-messages.php` | `the_nearer_step_wins` | الخطوة الأقرب إلى الشخص تغلب: المتجر، ثم الدولة، ثم القالب، ثم النوع، ثم صفحة الشخص. وما لا يسمح به المتجر لا يغلب أبدًا. |
| `resources/lang/ae/new-messages.php` | `the_one_customers_see_there` | القالب الذي يراه العملاء هناك |
| `resources/lang/ae/new-messages.php` | `the_shop_does_not_allow_what_was_asked_for` | لا يسمح المتجر بما طُلب |
| `resources/lang/ae/new-messages.php` | `what_customers_of_this_country_see_otherwise` | ما يراه عملاء هذه الدولة بشكل مختلف |
| `resources/lang/ae/new-messages.php` | `what_holds` | المعمول به |
| `resources/lang/ae/new-messages.php` | `what_is_otherwise_while_customers_see_this_theme` | ما يختلف ما دام العملاء يرون هذا القالب |
| `resources/lang/ae/new-messages.php` | `what_it_wins_over` | ما غلبته |
| `resources/lang/ae/new-messages.php` | `what_they_do_not_say_themselves_is_as_the_shop_says` | ما لا تحدده الدولة أو القالب يبقى كما يقول المتجر |
| `resources/lang/ae/new-messages.php` | `which_step_wins` | أي خطوة تغلب، ولماذا |
| `resources/lang/ae/new-messages.php` | `feature_profile_steps` | إعدادات الأشخاص لكل دولة ولكل قالب |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_steps` | تتيح لدولة أو قالب أن يختلف عن المتجر في شكل الأشخاص وما يظهر عنهم، وتبيّن أي خطوة تغلب ولماذا |
| `resources/lang/ae/new-messages.php` | `what_a_page_must_have_before_it_is_shown` | ما يجب أن تحويه الصفحة قبل ظهورها |
| `resources/lang/ae/new-messages.php` | `own_words_for_search_engines` | كلمات خاصة لمحركات البحث |
| `resources/lang/ae/new-messages.php` | `a_page_is_shown_only_with` | لا تظهر الصفحة إلا ومعها |
| `resources/lang/ae/new-messages.php` | `a_page_may_have_a_title_a_sentence_and_a_picture_for_search_engines` | يمكن أن يكون للصفحة عنوان وجملة وصورة لمحركات البحث |
| `resources/lang/ae/new-messages.php` | `this_page_is_not_whole_yet` | لم تكتمل الصفحة بعد، وينقصها |
| `resources/lang/ae/new-messages.php` | `a_list_with_a_product` | قائمة فيها منتج |
| `resources/lang/ae/new-messages.php` | `left_empty_the_words_and_the_picture_of_the_page_stand_there` | إن تُركت فارغة ظهرت كلمات الصفحة وصورتها |
| `resources/lang/ae/new-messages.php` | `title_in_the_results` | العنوان في نتائج البحث |
| `resources/lang/ae/new-messages.php` | `sentence_beneath_the_title` | الجملة تحت العنوان |
| `resources/lang/ae/new-messages.php` | `feature_profile_search` | كلمات خاصة للصفحات في محركات البحث |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_search` | تتيح أن يكون لصفحة الشخص عنوان وجملة وصورة خاصة في نتائج البحث وعند مشاركة رابطها |
| `resources/lang/ae/new-messages.php` | `pages_nobody_uses` | صفحات لا يستعملها أحد |
| `resources/lang/ae/new-messages.php` | `days_without_a_change_an_opened_link_or_an_order` | أيام بلا تغيير ولا رابط مفتوح ولا طلب |
| `resources/lang/ae/new-messages.php` | `this_shop_does_not_count_how_often_a_link_is_opened_so_look_at_each_page_first` | لا يحسب هذا المتجر مرات فتح الروابط، فافتح كل صفحة قبل إخفائها. |
| `resources/lang/ae/new-messages.php` | `every_page_is_used` | كل الصفحات مستعملة |
| `resources/lang/ae/new-messages.php` | `pages_stand_here_once_nothing_happened_on_them_for_so_long` | تظهر الصفحة هنا إذا مرت عليها هذه المدة دون أي حركة. |
| `resources/lang/ae/new-messages.php` | `a_hidden_page_loses_nothing_and_can_be_shown_again_at_any_time` | الصفحة المخفية لا تفقد شيئًا، ويمكن إظهارها من جديد في أي وقت. |
| `resources/lang/ae/new-messages.php` | `hide_the_chosen_pages` | إخفاء الصفحات المختارة |
| `resources/lang/ae/new-messages.php` | `pages_hidden_now` | صفحات أُخفيت الآن |
| `resources/lang/ae/new-messages.php` | `propose_to_hide_pages_nobody_uses` | اقتراح إخفاء الصفحات التي لا يستعملها أحد |
| `resources/lang/ae/new-messages.php` | `hide_them_by_itself_every_night` | إخفاؤها تلقائيًا كل ليلة |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_quiet` | يعرض صفحات الأشخاص التي مرت عليها مدة طويلة دون تغيير ولا رابط مفتوح ولا طلب، ويقترح إخفاءها |
| `resources/lang/ae/new-messages.php` | `the_address_of_a_page_opens_the_app_of_the_customers` | رابط صفحة الشخص يفتح تطبيق العملاء. فعّله بعد أن يصدر تطبيق يعرف هذه الصفحات. |
| `resources/lang/ae/new-messages.php` | `a_whole_category_or_brand_may_be_added_to_a_list` | يمكن إضافة قسم كامل أو ماركة كاملة إلى قائمة |
| `resources/lang/ae/new-messages.php` | `added_to_the_list` | أُضيف إلى القائمة |
| `resources/lang/ae/new-messages.php` | `a_whole_category` | قسم كامل |
| `resources/lang/ae/new-messages.php` | `a_whole_brand` | ماركة كاملة |
| `resources/lang/ae/new-messages.php` | `add_them_all` | إضافة الكل |
| `resources/lang/ae/new-messages.php` | `the_coupon_of_the_person_whose_link_was_opened_is_written_in_the_basket` | يُكتب في السلة كوبون الشخص الذي فُتح رابطه، ويضغط العميل على تطبيق |
| `resources/lang/ae/new-messages.php` | `the_coupon_of` | كوبون |
| `resources/lang/ae/new-messages.php` | `press_apply_to_use_it` | اضغط تطبيق لاستعماله. |
| `resources/lang/ae/new-messages.php` | `feature_profile_open_app` | روابط الأشخاص تفتح التطبيق |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_open_app` | تجعل عناوين صفحات الأشخاص بين الروابط التي تفتح تطبيق العملاء على الهاتف |
| `resources/lang/ae/new-messages.php` | `others_like_them_at_the_end_of_the_page` | أشخاص مشابهون في آخر الصفحة |
| `resources/lang/ae/new-messages.php` | `how_many_others_at_most` | أكبر عدد من المشابهين |
| `resources/lang/ae/new-messages.php` | `others_like_them` | أشخاص مشابهون |
| `resources/lang/ae/new-messages.php` | `a_form_where_people_ask_for_a_page_of_their_own` | نموذج يطلب فيه الأشخاص صفحة خاصة بهم |
| `resources/lang/ae/new-messages.php` | `a_page_of_your_own_here` | صفحة باسمك في المتجر |
| `resources/lang/ae/new-messages.php` | `recommend_the_products_you_use_and_the_shop_sells_and_sends_them` | رشّح المنتجات التي تستعملها، والمتجر يبيعها ويوصلها. |
| `resources/lang/ae/new-messages.php` | `the_shop_has_what_you_wrote` | وصل طلبك إلى المتجر |
| `resources/lang/ae/new-messages.php` | `when_the_shop_says_yes_you_get_a_link_to_choose_your_password` | إذا وافق المتجر، يعطيك رابطًا تختار منه كلمة المرور. |
| `resources/lang/ae/new-messages.php` | `what_describes_you_best` | ما أقرب وصف لك؟ |
| `resources/lang/ae/new-messages.php` | `a_word_about_you` | نبذة عنك |
| `resources/lang/ae/new-messages.php` | `leave_this_field_empty` | اترك هذا الحقل فارغًا |
| `resources/lang/ae/new-messages.php` | `the_shop_keeps_this_only_until_it_has_answered` | يحتفظ المتجر بما كتبته إلى أن يرد على طلبك. |
| `resources/lang/ae/new-messages.php` | `they_ask_for_a_page` | يطلبون صفحة خاصة بهم |
| `resources/lang/ae/new-messages.php` | `nobody_asks_now` | لا توجد طلبات الآن |
| `resources/lang/ae/new-messages.php` | `the_form_stands_at` | عنوان النموذج: |
| `resources/lang/ae/new-messages.php` | `a_yes_makes_a_page_nobody_sees_yet_and_a_link_you_give_to_them` | بالموافقة تُنشأ صفحة لا يراها أحد بعد، ورابط تعطيه أنت لهذا الشخص. |
| `resources/lang/ae/new-messages.php` | `what_this_person_wrote_is_deleted_question` | سيُحذف ما كتبه هذا الشخص. هل تريد المتابعة؟ |
| `resources/lang/ae/new-messages.php` | `say_no` | رفض الطلب |
| `resources/lang/ae/new-messages.php` | `say_yes` | الموافقة وإنشاء الرابط |
| `resources/lang/ae/new-messages.php` | `what_this_person_wrote_is_gone` | حُذف الطلب |
| `resources/lang/ae/new-messages.php` | `ask_for_a_page_of_your_own` | اطلب صفحة باسمك |
| `resources/lang/ae/new-messages.php` | `feature_profile_apply` | طلب صفحة خاصة |
| `resources/lang/ae/new-messages.php` | `feature_what_profile_apply` | نموذج يطلب فيه المؤثرون صفحة، ويوافق المتجر أو يرفض |
| `resources/lang/ae/new-messages.php` | `the_list_goes_on_by_itself_when_its_end_is_near` | تكتمل القائمة تلقائيًا عند الاقتراب من آخرها |
| `resources/lang/ae/new-messages.php` | `look_option_the_people` | الأشخاص |
| `resources/lang/ae/new-messages.php` | `look_option_their_lists` | قوائمهم |
| `resources/lang/ae/new-messages.php` | `look_option_as_they_are_listed` | بترتيب القائمة |
| `resources/lang/ae/new-messages.php` | `called_off_and_not_paid_back` | ألغيت ولم يعد ثمنها |
| `resources/lang/ae/new-messages.php` | `these_customers_paid_for_an_order_that_was_called_off_and_have_not_got_their_money_back` | هؤلاء العملاء دفعوا ثمن طلب ألغي ولم يعد إليهم مالهم بعد |
| `resources/lang/ae/new-messages.php` | `nobody_waits_for_their_money` | لا أحد ينتظر ماله |
| `resources/lang/ae/new-messages.php` | `an_order_comes_here_when_it_was_paid_and_then_called_off_and_its_money_could_not_go_back_by_itself` | يظهر الطلب هنا إذا دفع ثمنه ثم ألغي ولم يمكن أن يعود المال وحده |
| `resources/lang/ae/new-messages.php` | `why_it_waits_for_you` | لماذا ينتظرك |
| `resources/lang/ae/new-messages.php` | `a_guest_has_no_wallet` | الزائر ليست له محفظة |
| `resources/lang/ae/new-messages.php` | `here_money_goes_back_the_way_it_was_paid_unless_the_customer_agrees_to_the_wallet` | في هذا البلد يعود المال بالطريقة التي دفع بها، إلا إذا وافق العميل على المحفظة |
| `resources/lang/ae/new-messages.php` | `it_did_not_go_to_the_wallet_by_itself` | لم يذهب إلى المحفظة وحده |
| `resources/lang/ae/new-messages.php` | `write_down_how_the_money_went_back` | سجل كيف عاد المال |
| `resources/lang/ae/new-messages.php` | `how_it_went_back` | كيف عاد |
| `resources/lang/ae/new-messages.php` | `the_money_went_back_into_the_wallet` | إلى المحفظة، وقد وافق العميل |
| `resources/lang/ae/new-messages.php` | `the_money_went_back_the_way_it_was_paid` | بالطريقة التي دفع بها |
| `resources/lang/ae/new-messages.php` | `the_money_went_back_by_bank_transfer` | بحوالة مصرفية |
| `resources/lang/ae/new-messages.php` | `the_money_went_back_in_cash` | نقدا |
| `resources/lang/ae/new-messages.php` | `the_money_went_back_nothing_is_owed` | لا شيء مستحق |
| `resources/lang/ae/new-messages.php` | `the_wallet_is_paid_when_you_press_the_button_choose_it_when_the_customer_agreed` | يدفع إلى المحفظة عند ضغط الزر، فلا تختره إلا إذا وافق العميل. |
| `resources/lang/ae/new-messages.php` | `the_number_of_the_transfer_or_why_nothing_is_owed` | رقم الحوالة أو من تسلم النقد أو لماذا لا يستحق شيء |
| `resources/lang/ae/new-messages.php` | `this_order_is_off_the_list` | رفع هذا الطلب من القائمة |
| `resources/lang/ae/new-messages.php` | `nothing_was_paid_look_at_this_order_again` | لم يدفع شيء، انظر في هذا الطلب مرة أخرى. |
| `resources/lang/ae/new-messages.php` | `orders_called_off_and_goods_sent_back` | الطلبات الملغاة والبضاعة المرتجعة |
| `resources/lang/ae/new-messages.php` | `what_happens_to_money_coupons_and_goods_when_an_order_does_not_stay_with_the_customer` | ما يحدث للمال والقسيمة والبضاعة حين لا يبقى الطلب عند العميل |
| `resources/lang/ae/new-messages.php` | `what_happens_to_the_money_of_a_paid_order_that_is_called_off` | مال الطلب المدفوع إذا ألغي |
| `resources/lang/ae/new-messages.php` | `in_the_european_union_only_what_the_wallet_paid_goes_there_by_itself_the_rest_waits_for_you_on_a_list` | في الاتحاد الأوروبي لا يعود إلى المحفظة وحده إلا ما دفع منها، والباقي ينتظرك في قائمة. |
| `resources/lang/ae/new-messages.php` | `manual_as_today` | يعيده شخص |
| `resources/lang/ae/new-messages.php` | `every_paid_cancellation` | يذهب إلى المحفظة وحده |
| `resources/lang/ae/new-messages.php` | `wallet_payments_only` | لا يعود إلى المحفظة وحده إلا ما دفع منها |
| `resources/lang/ae/new-messages.php` | `a_coupon_may_be_used_again_when_its_order_is_called_off` | يمكن استعمال القسيمة مرة أخرى إذا ألغي طلبها |
| `resources/lang/ae/new-messages.php` | `off_a_coupon_that_works_once_is_lost_with_the_order_it_was_used_on` | عند الإيقاف: القسيمة التي تعمل مرة واحدة تضيع مع الطلب الذي استعملت فيه |
| `resources/lang/ae/new-messages.php` | `this_one_is_not_there_any_more_choose_another_or_ask_for_the_money` | هذا النوع لم يعد متوفرًا. اختر غيره أو اطلب المبلغ |
| `resources/lang/ae/new-messages.php` | `this_exchange_was_answered_already` | سبق الرد على طلب الاستبدال هذا |
| `resources/lang/ae/new-messages.php` | `another_one_was_sent_with_order` | أُرسلت قطعة بديلة مع الطلب |
| `resources/lang/ae/new-messages.php` | `a_customer_may_send_back_some_of_the_pieces_of_a_line` | يستطيع العميل إرجاع بعض القطع التي اشتراها |
| `resources/lang/ae/new-messages.php` | `off_a_line_is_always_sent_back_as_a_whole` | عند الإيقاف: تُرجع كل قطع المنتج معًا |
| `resources/lang/ae/new-messages.php` | `a_customer_chooses_the_reason_from_a_list` | يختار العميل سبب الإرجاع من قائمة |
| `resources/lang/ae/new-messages.php` | `off_a_customer_writes_the_reason_in_their_own_words` | عند الإيقاف: يكتب العميل السبب بكلماته |
| `resources/lang/ae/new-messages.php` | `the_reasons_on_the_list` | الأسباب الظاهرة في القائمة |
| `resources/lang/ae/new-messages.php` | `a_customer_may_ask_for_another_one_in_the_place_of_the_money` | يستطيع العميل طلب قطعة بديلة بدلًا من المبلغ |
| `resources/lang/ae/new-messages.php` | `an_accepted_exchange_becomes_a_second_order_that_costs_nothing` | يتحول الاستبدال المقبول إلى طلب ثانٍ لا يكلف شيئًا |
| `resources/lang/ae/new-messages.php` | `how_many_do_you_send_back` | كم قطعة تريد إرجاعها؟ |
| `resources/lang/ae/new-messages.php` | `you_asked_for_the_others_already` | سبق أن أرسلت طلبًا للقطع الأخرى |
| `resources/lang/ae/new-messages.php` | `choose_a_reason` | اختر سببًا |
| `resources/lang/ae/new-messages.php` | `tell_the_shop_more_about_it` | أخبر المتجر بالمزيد |
| `resources/lang/ae/new-messages.php` | `what_would_you_like_for_it` | ماذا تريد مقابلها؟ |
| `resources/lang/ae/new-messages.php` | `my_money_back` | استرداد المبلغ |
| `resources/lang/ae/new-messages.php` | `another_one_instead` | قطعة بديلة |
| `resources/lang/ae/new-messages.php` | `it_is_sent_to_the_address_of_the_order_and_costs_nothing` | تُرسل إلى عنوان الطلب ولا تكلف شيئًا |
| `resources/lang/ae/new-messages.php` | `which_one_would_you_like` | أي نوع تريد؟ |
| `resources/lang/ae/new-messages.php` | `another_one_was_sent_and_no_money_went_back` | أُرسلت قطعة بديلة ولم يُسترد أي مبلغ |
| `resources/lang/ae/new-messages.php` | `this_is_for_some_of_the_pieces_and_the_receipt_below_is_of_the_whole_line` | هذا المبلغ لبعض القطع، والتفصيل أدناه لجميعها |
| `resources/lang/ae/new-messages.php` | `sent_in_the_place_of_goods_of_order` | أُرسل بدلًا من بضاعة الطلب |
| `resources/lang/ae/new-messages.php` | `so_many_pieces_are_not_left_to_send_back` | لا يتبقى هذا العدد من القطع للإرجاع |
| `resources/lang/ae/new-messages.php` | `it_arrived_damaged` | وصلت تالفة |
| `resources/lang/ae/new-messages.php` | `it_does_not_work` | لا تعمل |
| `resources/lang/ae/new-messages.php` | `the_wrong_item_came` | وصل منتج مختلف |
| `resources/lang/ae/new-messages.php` | `the_wrong_shade_or_size_came` | وصلت درجة أو مقاس مختلف |
| `resources/lang/ae/new-messages.php` | `it_is_not_as_described` | ليست كما في الوصف |
| `resources/lang/ae/new-messages.php` | `it_came_too_late` | وصلت متأخرة |
| `resources/lang/ae/new-messages.php` | `it_is_past_its_date` | منتهية الصلاحية |
| `resources/lang/ae/new-messages.php` | `i_ordered_by_mistake` | طلبتها بالخطأ |
| `resources/lang/ae/new-messages.php` | `i_changed_my_mind` | غيّرت رأيي |
| `resources/lang/ae/new-messages.php` | `the_shop_waits_for_your_parcel` | المتجر بانتظار شحنتك |
| `resources/lang/ae/new-messages.php` | `your_parcel_is_on_its_way_to_the_shop` | شحنتك في الطريق إلى المتجر |
| `resources/lang/ae/new-messages.php` | `your_parcel_arrived_at_the_shop` | وصلت شحنتك إلى المتجر |
| `resources/lang/ae/new-messages.php` | `the_shop_did_not_accept_the_parcel` | لم يقبل المتجر الشحنة |
| `resources/lang/ae/new-messages.php` | `another_one_is_sent_to_you` | تُرسل إليك قطعة بديلة |
| `resources/lang/ae/new-messages.php` | `the_shop_said_yes_and_sends_you_another_one` | وافق المتجر وسيرسل إليك قطعة بديلة |
| `resources/lang/ae/new-messages.php` | `the_shop_did_not_accept_it` | لم يقبل المتجر الطلب |
| `resources/lang/ae/new-messages.php` | `what_the_shop_asks_of_you` | تعليمات المتجر |
| `resources/lang/ae/new-messages.php` | `the_parcel_you_send_back` | الشحنة المرتجعة |
| `resources/lang/ae/new-messages.php` | `number_of_the_return` | رقم الإرجاع |
| `resources/lang/ae/new-messages.php` | `pieces_you_send_back` | القطع التي ترجعها |
| `resources/lang/ae/new-messages.php` | `what_the_customer_asked_for` | ما طلبه العميل |
| `resources/lang/ae/new-messages.php` | `pieces_that_come_back` | القطع المرتجعة |
| `resources/lang/ae/new-messages.php` | `the_same_one` | نفس النوع |
| `resources/lang/ae/new-messages.php` | `sending_it_writes_a_second_order_that_costs_nothing_and_no_money_goes_back` | عند الإرسال يُنشأ طلب ثانٍ لا يكلف شيئًا ولا يُسترد أي مبلغ |
| `resources/lang/ae/new-messages.php` | `send_the_other_one` | أرسل القطعة البديلة |
| `resources/lang/ae/new-messages.php` | `accept_the_request_and_you_can_send_the_other_one` | اقبل الطلب لتتمكن من إرسال القطعة البديلة |
| `resources/lang/ae/new-messages.php` | `give_back_more_of_it` | إرجاع قطع أخرى |
| `resources/lang/ae/new-messages.php` | `a_guest_may_call_off_an_order_and_send_goods_back` | يستطيع الزائر إلغاء طلب وإرجاع المنتجات |
| `resources/lang/ae/new-messages.php` | `after_a_code_that_goes_to_the_phone_and_the_e_mail_of_the_order` | بعد إدخال رمز يُرسل إلى هاتف الطلب وبريده الإلكتروني |
| `resources/lang/ae/new-messages.php` | `call_it_off_or_send_something_back` | إلغاء الطلب أو إرجاع منتج |
| `resources/lang/ae/new-messages.php` | `we_send_a_code_to_the_phone_and_the_e_mail_of_this_order_first` | نرسل أولًا رمزًا إلى هاتف هذا الطلب وبريده الإلكتروني |
| `resources/lang/ae/new-messages.php` | `send_me_the_code` | أرسل لي الرمز |
| `resources/lang/ae/new-messages.php` | `the_code_could_not_be_sent_so_write_to_the_shop` | تعذر إرسال الرمز. يرجى التواصل مع المتجر |
| `resources/lang/ae/new-messages.php` | `we_sent_you_a_code` | أرسلنا إليك رمزًا |
| `resources/lang/ae/new-messages.php` | `wait_a_little_before_you_ask_for_another_code` | انتظر قليلًا قبل طلب رمز آخر |
| `resources/lang/ae/new-messages.php` | `this_code_is_not_right_or_no_longer_good` | الرمز غير صحيح أو انتهت صلاحيته |
| `resources/lang/ae/new-messages.php` | `enter_the_code_we_sent_you` | أدخل الرمز الذي أرسلناه إليك |
| `resources/lang/ae/new-messages.php` | `open_the_order` | فتح الطلب |
| `resources/lang/ae/new-messages.php` | `the_shop_has_not_started_on_this_order_yet` | لم يبدأ المتجر بتجهيز هذا الطلب بعد، ويمكنك إلغاؤه |
| `resources/lang/ae/new-messages.php` | `it_can_be_sent_back_after_it_arrives` | يمكن إرجاعه بعد وصوله |
| `resources/lang/ae/new-messages.php` | `a_guest_has_no_wallet_so_choose_another_way_to_give_the_money_back` | ليس لدى الزائر محفظة. اختر طريقة أخرى لإعادة المبلغ |
| `resources/lang/ae/new-messages.php` | `the_platform_reads_your_answer_with_the_request` | تم الإرسال. ستقرأ الإدارة ردك مع الطلب |
| `resources/lang/ae/new-messages.php` | `this_request_takes_no_answer_any_more` | لم يعد هذا الطلب يقبل ردًا |
| `resources/lang/ae/new-messages.php` | `days_in_which_a_customer_may_ask_the_platform_to_look_at_a_refused_return_again` | الأيام المتاحة للعميل ليطلب من الإدارة مراجعة إرجاع مرفوض |
| `resources/lang/ae/new-messages.php` | `zero_and_the_answer_of_the_shop_is_the_last_one` | عند 0 يكون رد البائع نهائيًا |
| `resources/lang/ae/new-messages.php` | `customers_who_ask_for_a_second_look` | عملاء يطلبون من الإدارة مراجعة القرار |
| `resources/lang/ae/new-messages.php` | `the_platform_looks_at_this_return_and_decides_it` | تراجع الإدارة هذا الإرجاع وستتخذ القرار |
| `resources/lang/ae/new-messages.php` | `this_return_cannot_be_looked_at_again` | لا يمكن مراجعة هذا الإرجاع مرة أخرى |
| `resources/lang/ae/new-messages.php` | `the_platform_looks_at_your_return_again` | تراجع الإدارة طلب الإرجاع مرة أخرى |
| `resources/lang/ae/new-messages.php` | `the_platform_looked_at_your_return_again` | راجعت الإدارة طلب الإرجاع مرة أخرى |
| `resources/lang/ae/new-messages.php` | `ask_the_platform_to_look_again` | اطلب مراجعة القرار |
| `resources/lang/ae/new-messages.php` | `the_platform_reads_what_you_and_the_shop_say_and_decides_you_can_ask_once` | نقرأ ما تقوله أنت والبائع ثم نقرر. يمكنك الطلب مرة واحدة. |
| `resources/lang/ae/new-messages.php` | `what_should_the_platform_know` | ماذا يجب أن نعرف؟ |
| `resources/lang/ae/new-messages.php` | `send_it_to_the_platform` | إرسال |
| `resources/lang/ae/new-messages.php` | `the_shop_did_not_answer_in_time_and_the_customer_asks_the_platform` | لم يرد البائع في الوقت المحدد ويطلب العميل تدخل الإدارة |
| `resources/lang/ae/new-messages.php` | `the_customer_asks_the_platform_to_look_again` | يطلب العميل من الإدارة مراجعة القرار |
| `resources/lang/ae/new-messages.php` | `has_time_to_answer_until` | يمكنه الرد حتى |
| `resources/lang/ae/new-messages.php` | `said_nothing` | لم يرد |
| `resources/lang/ae/new-messages.php` | `say_your_side_to_the_platform` | وضّح للإدارة وجهة نظرك |
| `resources/lang/ae/new-messages.php` | `you_can_answer_once` | يمكنك الرد مرة واحدة |
| `resources/lang/ae/new-messages.php` | `send_your_answer` | أرسل ردك |
| `resources/lang/ae/new-messages.php` | `the_sheets_of_couriers_are_laid_beside_the_cash_they_took` | تُطابَق كشوف شركات التوصيل مع النقد الذي حصّلته |
| `resources/lang/ae/new-messages.php` | `a_page_beside_the_orders_shows_what_each_courier_paid_and_what_it_still_owes_and_no_money_moves` | صفحة بجانب الطلبات تبيّن ما دفعته كل شركة توصيل وما بقي عليها. لا يتحرّك أي مال من تلقاء نفسه. |
| `resources/lang/ae/new-messages.php` | `sheet_a_courier_sends_of_the_cash_it_took` | كشف شركة توصيل |
| `resources/lang/ae/new-messages.php` | `the_courier_says_delivered` | شركة التوصيل تقول: سُلِّم |
| `resources/lang/ae/new-messages.php` | `the_courier_says_called_off` | شركة التوصيل تقول: أُلغي |
| `resources/lang/ae/new-messages.php` | `waits_for_you` | بانتظارك |
| `resources/lang/ae/new-messages.php` | `cash_that_couriers_owe` | النقد لدى شركات التوصيل |
| `resources/lang/ae/new-messages.php` | `it_counts_from_that_day_now` | تُحسب الطلبات من ذلك اليوم الآن |
| `resources/lang/ae/new-messages.php` | `this_sheet_counts_no_more` | لم يعد هذا الكشف محسوبًا |
| `resources/lang/ae/new-messages.php` | `this_sheet_was_taken_back_already` | سُحب هذا الكشف من قبل |
| `resources/lang/ae/new-messages.php` | `this_very_sheet_was_taken_already` | رُفع هذا الكشف من قبل |
| `resources/lang/ae/new-messages.php` | `nothing_is_owed_for_this_order` | لا شيء مستحقّ عن هذا الطلب |
| `resources/lang/ae/new-messages.php` | `write_a_sum_that_is_not_more_than_what_is_still_owed` | اكتب مبلغًا لا يزيد على ما بقي مستحقًّا |
| `resources/lang/ae/new-messages.php` | `no_line_of_the_sheet_names_these_columns_write_what_the_courier_calls_them` | لا يوجد في الكشف سطر بأسماء هذه الأعمدة. اكتب أسماءها عند شركة التوصيل |
| `resources/lang/ae/new-messages.php` | `the_sheet_has_no_lines` | لا أسطر في الكشف |
| `resources/lang/ae/new-messages.php` | `the_sheet_is_too_long_split_it` | الكشف طويل جدًّا. قسّمه إلى أجزاء |
| `resources/lang/ae/new-messages.php` | `it_is_not_clear_what_the_figures_of_these_lines_mean` | لا يمكن قراءة أرقام هذه الأسطر |
| `resources/lang/ae/new-messages.php` | `paid_in_full` | دُفع كاملًا |
| `resources/lang/ae/new-messages.php` | `less_than_was_owed` | أقل من المستحقّ |
| `resources/lang/ae/new-messages.php` | `more_than_was_owed` | أكثر من المستحقّ |
| `resources/lang/ae/new-messages.php` | `not_delivered_in_the_shop` | غير مسلَّم في المتجر |
| `resources/lang/ae/new-messages.php` | `the_order_is_in_another_currency` | الطلب بعملة أخرى |
| `resources/lang/ae/new-messages.php` | `no_order_was_found_for_it` | لم يُعثر على طلب |
| `resources/lang/ae/new-messages.php` | `lay_a_sheet_beside_it` | رفع كشف |
| `resources/lang/ae/new-messages.php` | `the_sheet_of_the_courier` | كشف شركة التوصيل |
| `resources/lang/ae/new-messages.php` | `a_line_for_each_order_with_its_number_or_tracking_and_the_cash_that_was_taken` | سطر لكل طلب فيه رقمه أو رقم التتبّع والنقد المحصَّل |
| `resources/lang/ae/new-messages.php` | `number_or_name_of_the_sheet` | رقم الكشف أو اسمه |
| `resources/lang/ae/new-messages.php` | `what_reached_the_bank` | المبلغ الواصل إلى المصرف |
| `resources/lang/ae/new-messages.php` | `it_is_compared_with_the_cash_less_the_fees` | يُقارَن بالنقد بعد خصم الأجور |
| `resources/lang/ae/new-messages.php` | `the_day_it_was_paid` | تاريخ الدفع |
| `resources/lang/ae/new-messages.php` | `what_this_courier_calls_its_columns` | أسماء الأعمدة عند شركة التوصيل هذه |
| `resources/lang/ae/new-messages.php` | `leave_them_empty_when_the_names_are_the_usual_english_ones` | اتركها فارغة إن كانت الأسماء هي الإنجليزية المعتادة |
| `resources/lang/ae/new-messages.php` | `column_of_the_order_or_tracking_number` | رقم الطلب أو التتبّع |
| `resources/lang/ae/new-messages.php` | `column_of_the_cash_taken` | النقد المحصَّل |
| `resources/lang/ae/new-messages.php` | `column_of_the_fees` | أجور شركة التوصيل |
| `resources/lang/ae/new-messages.php` | `still_owed_to_the_shop` | ما زال مستحقًّا للمتجر |
| `resources/lang/ae/new-messages.php` | `it_owes_nothing` | لا شيء مستحقّ عليها |
| `resources/lang/ae/new-messages.php` | `orders_on_no_sheet` | طلبات لا كشف لها |
| `resources/lang/ae/new-messages.php` | `orders_paid_in_part` | طلبات دُفع بعضها |
| `resources/lang/ae/new-messages.php` | `nothing_is_owed_here` | لا شيء مستحقّ هنا |
| `resources/lang/ae/new-messages.php` | `taken_at_the_door` | المحصَّل عند الباب |
| `resources/lang/ae/new-messages.php` | `paid_so_far` | المدفوع حتى الآن |
| `resources/lang/ae/new-messages.php` | `still_owed` | المتبقّي |
| `resources/lang/ae/new-messages.php` | `write_a_payment_down` | تسجيل دفعة |
| `resources/lang/ae/new-messages.php` | `its_sheets` | الكشوف |
| `resources/lang/ae/new-messages.php` | `no_sheet_was_taken_yet` | لم يُرفع أي كشف بعد |
| `resources/lang/ae/new-messages.php` | `what_was_paid_for_order` | المدفوع عن الطلب |
| `resources/lang/ae/new-messages.php` | `how_it_came_or_why_nobody_waits_for_it` | كيف وصل، أو لماذا لم يعد منتظَرًا |
| `resources/lang/ae/new-messages.php` | `what_couriers_took_at_the_doors_and_have_not_paid_to_the_shop_yet` | ما حصّلته شركات التوصيل عند الأبواب ولم تدفعه للمتجر بعد |
| `resources/lang/ae/new-messages.php` | `orders_placed_since` | الطلبات منذ |
| `resources/lang/ae/new-messages.php` | `no_courier_has_taken_cash_yet` | لم تحصّل أي شركة توصيل نقدًا بعد |
| `resources/lang/ae/new-messages.php` | `a_courier_comes_here_with_the_first_cash_order_it_carries` | تظهر شركة التوصيل هنا مع أول طلب نقدي توصله |
| `resources/lang/ae/new-messages.php` | `take_this_sheet_back` | سحب هذا الكشف |
| `resources/lang/ae/new-messages.php` | `this_sheet_was_taken_back_and_counts_no_more` | سُحب هذا الكشف ولم يعد محسوبًا |
| `resources/lang/ae/new-messages.php` | `cash_on_the_sheet` | النقد في الكشف |
| `resources/lang/ae/new-messages.php` | `fees` | الأجور |
| `resources/lang/ae/new-messages.php` | `it_should_have_paid` | الواجب دفعه |
| `resources/lang/ae/new-messages.php` | `on_the_sheet` | في الكشف |
| `resources/lang/ae/new-messages.php` | `the_courier_says` | تقول شركة التوصيل |
| `resources/lang/ae/new-messages.php` | `weekly` | كل أسبوع |
| `resources/lang/ae/new-messages.php` | `twice_a_month` | مرتان في الشهر (يوم 1 ويوم 16) |
| `resources/lang/ae/new-messages.php` | `monthly` | كل شهر |
| `resources/lang/ae/new-messages.php` | `monday` | الاثنين |
| `resources/lang/ae/new-messages.php` | `tuesday` | الثلاثاء |
| `resources/lang/ae/new-messages.php` | `wednesday` | الأربعاء |
| `resources/lang/ae/new-messages.php` | `thursday` | الخميس |
| `resources/lang/ae/new-messages.php` | `friday` | الجمعة |
| `resources/lang/ae/new-messages.php` | `saturday` | السبت |
| `resources/lang/ae/new-messages.php` | `sunday` | الأحد |
| `resources/lang/ae/new-messages.php` | `settlements_are_drawn_on_set_days` | تُحسب تسويات المتاجر في أيام محددة |
| `resources/lang/ae/new-messages.php` | `on_these_days_a_settlement_is_drawn_and_waits_for_your_approval_nobody_is_paid_by_it_off_draws_every_night_as_before` | في هذه الأيام تُحسب التسوية وتنتظر موافقتك، ولا يُدفع بها لأحد. عند إيقاف هذا الخيار تُحسب التسويات كل ليلة كما كانت. |
| `resources/lang/ae/new-messages.php` | `how_often_settlements_are_drawn` | كم مرة تُحسب التسويات |
| `resources/lang/ae/new-messages.php` | `a_shop_can_have_days_of_its_own_on_the_page_of_its_ledger` | يمكن أن يكون للمتجر أيامه الخاصة، وتختارها من صفحة دفتر حسابه |
| `resources/lang/ae/new-messages.php` | `day_of_the_week_for_weekly_settlements` | يوم الأسبوع للتسويات الأسبوعية |
| `resources/lang/ae/new-messages.php` | `day_of_the_month_for_monthly_settlements` | يوم الشهر للتسويات الشهرية |
| `resources/lang/ae/new-messages.php` | `approved_settlements_can_be_taken_out_as_a_bank_file` | يمكن تنزيل التسويات الموافق عليها ملفًا للبنك |
| `resources/lang/ae/new-messages.php` | `the_file_names_the_account_and_the_amount_of_each_shop_and_changes_nothing_here` | يحمل الملف حساب كل متجر ومبلغه، ولا يغيّر شيئًا هنا |
| `resources/lang/ae/new-messages.php` | `the_platform_invoices_its_commission` | تُصدر المنصة فاتورة بعمولتها |
| `resources/lang/ae/new-messages.php` | `each_approved_settlement_gets_one_invoice_in_the_series_of_your_company_ask_your_accountant_whether_your_country_requires_it` | لكل تسوية موافق عليها فاتورة واحدة مرقّمة ضمن سلسلة شركتك. اسأل محاسبك إن كان بلدك يطلبها. |
| `resources/lang/ae/new-messages.php` | `tax_percent_contained_in_the_commission` | الضريبة المشمولة في العمولة، بالنسبة المئوية |
| `resources/lang/ae/new-messages.php` | `the_invoice_shows_this_tax_inside_the_commission_already_charged_and_charges_nothing_more_zero_shows_no_tax` | تُظهر الفاتورة هذه الضريبة ضمن العمولة المخصومة أصلًا ولا تضيف شيئًا. الصفر لا يُظهر ضريبة. |
| `resources/lang/ae/new-messages.php` | `the_days_were_saved` | حُفظت الأيام |
| `resources/lang/ae/new-messages.php` | `the_invoice_of_the_commission_is_written` | صدرت فاتورة العمولة |
| `resources/lang/ae/new-messages.php` | `the_invoice_could_not_be_written_try_again` | تعذّر إصدار الفاتورة. حاول مرة أخرى. |
| `resources/lang/ae/new-messages.php` | `the_commission_is_invoiced_once_the_settlement_is_approved` | تصدر فاتورة العمولة بعد الموافقة على التسوية |
| `resources/lang/ae/new-messages.php` | `this_settlement_holds_more_than_one_currency_and_cannot_be_invoiced_as_one` | في هذه التسوية أكثر من عملة، فلا تصدر بها فاتورة واحدة |
| `resources/lang/ae/new-messages.php` | `no_commission_is_left_to_invoice_in_this_settlement` | لا عمولة تُصدر بها فاتورة في هذه التسوية |
| `resources/lang/ae/new-messages.php` | `write_down_your_company_and_the_name_of_its_invoice_series_first` | أدخل شركتك واسم سلسلة فواتيرها أولًا |
| `resources/lang/ae/new-messages.php` | `file_for_the_bank` | ملف للبنك |
| `resources/lang/ae/new-messages.php` | `a_transfer_for_every_approved_settlement_mark_each_paid_once_the_bank_has_sent_it` | تحويل واحد لكل تسوية موافق عليها. ضع على كل تسوية علامة «مدفوعة» بعد أن يرسلها البنك. |
| `resources/lang/ae/new-messages.php` | `transfers` | التحويلات |
| `resources/lang/ae/new-messages.php` | `left_out_because_the_account_is_missing_or_new_or_the_papers_are_not_complete` | لم تدخل الملف، لأن الحساب ناقص أو تغيّر قبل وقت قصير، أو لأن أوراق المتجر غير مكتملة |
| `resources/lang/ae/new-messages.php` | `invoice_for_commission` | فاتورة عمولة |
| `resources/lang/ae/new-messages.php` | `invoices_for_commission` | فواتير العمولة |
| `resources/lang/ae/new-messages.php` | `write_the_invoice` | أصدر الفاتورة |
| `resources/lang/ae/new-messages.php` | `days_of_the_settlements` | أيام التسويات |
| `resources/lang/ae/new-messages.php` | `a_settlement_is_drawn_on_these_days_and_waits_for_your_approval` | تُحسب التسوية في هذه الأيام وتنتظر موافقتك. |
| `resources/lang/ae/new-messages.php` | `next_one` | التالية |
| `resources/lang/ae/new-messages.php` | `as_the_platform_does` | كما في المنصة |
| `resources/lang/ae/new-messages.php` | `invoiced_to` | صادرة إلى |
| `resources/lang/ae/new-messages.php` | `commission_charged_on_the_sales_of_this_period` | العمولة المخصومة من مبيعات هذه الفترة |
| `resources/lang/ae/new-messages.php` | `commission_given_back_for_returned_goods` | عمولة رُدّت عن بضاعة مرتجعة |
| `resources/lang/ae/new-messages.php` | `this_amount_is_already_taken_from_the_settlement_nothing_is_left_to_pay` | هذا المبلغ محسوب ضمن التسوية، ولا يبقى شيء للدفع. |
| `resources/lang/ae/new-messages.php` | `amount_before_tax` | المبلغ قبل الضريبة |
| `resources/lang/ae/new-messages.php` | `the_customer_reads_this_note` | يقرأ العميل هذه الملاحظة. |
| `resources/lang/ae/new-messages.php` | `rule_apps_fault_traces` | اسمح للتطبيق أن يذكر الموضع الذي تعطل فيه من برمجته |
| `resources/lang/ae/new-messages.php` | `the_app_of_the_customers` | تطبيق الزبائن |
| `resources/lang/ae/new-messages.php` | `only_the_place_in_the_code_is_sent_never_words_names_or_the_phone_and_only_for_a_customer_who_agreed_to_being_measured` | يُرسل موضع العطل في البرمجة فقط، ولا تُرسل كلمات ولا أسماء ولا هوية الهاتف، ولا يُرسل شيء إلا عن زبون وافق على القياس |
| `resources/lang/ae/new-messages.php` | `how_the_search_understands_words` | كيف يفهم البحث الكلمات |
| `resources/lang/ae/new-messages.php` | `what_did_they_mean` | ماذا كانوا يقصدون؟ |
| `resources/lang/ae/new-messages.php` | `the_word_this_shop_uses_for_it` | الكلمة التي يستعملها هذا المتجر لها |
| `resources/lang/ae/new-messages.php` | `words_that_mean_the_same` | كلمات لها المعنى نفسه |
| `resources/lang/ae/new-messages.php` | `one_line_for_each_group_with_an_equals_sign_between_the_words` | سطر لكل مجموعة، وبين الكلمات علامة = |
| `resources/lang/ae/new-messages.php` | `forgive_one_wrong_letter` | التسامح مع حرف واحد خاطئ |
| `resources/lang/ae/new-messages.php` | `only_where_the_word_as_it_was_typed_finds_nothing` | فقط حين لا تجد الكلمة كما كُتبت شيئًا |
| `resources/lang/ae/new-messages.php` | `the_search_goes_by_these_words_now` | صار البحث يعمل بهذه الكلمات |
| `resources/lang/ae/new-messages.php` | `only_what_is_in_stock` | متوفر الآن |
| `resources/lang/ae/new-messages.php` | `only_what_is_on_offer` | عليه خصم |
| `resources/lang/ae/new-messages.php` | `from_:stars_stars` | من :stars نجوم |
| `resources/lang/ae/new-messages.php` | `shade` | الدرجة |
| `resources/lang/ae/new-messages.php` | `search_by_shade` | ابحث عن درجة |
| `resources/lang/ae/new-messages.php` | `feature_more_filters` | تصفية أوسع |
| `resources/lang/ae/new-messages.php` | `feature_what_more_filters` | يمكن تصفية قائمة المنتجات بالمتوفر والخصم والتقييم والدرجة وخصائص متجرك. ولا تظهر تصفية لا ينطبق عليها أي منتج. |
| `resources/lang/ae/new-messages.php` | `what_products_tell` | مواصفات المنتجات |
| `resources/lang/ae/new-messages.php` | `what_the_product_tells` | مواصفات المنتج |
| `resources/lang/ae/new-messages.php` | `ingredients_how_to_use_skin_type_each_in_a_field_of_its_own` | المكونات وطريقة الاستعمال ونوع البشرة، كلٌّ في خانته |
| `resources/lang/ae/new-messages.php` | `a_new_field` | خانة جديدة |
| `resources/lang/ae/new-messages.php` | `nothing_of_this_is_asked_for_or_shown_yet` | هذه الميزة مطفأة: لا تطلبها نماذج المنتجات ولا يراها العملاء |
| `resources/lang/ae/new-messages.php` | `no_field_yet` | لا توجد خانات بعد |
| `resources/lang/ae/new-messages.php` | `write_the_first_one_such_as_ingredients_or_skin_type` | اكتب الخانة الأولى، مثل المكونات أو نوع البشرة |
| `resources/lang/ae/new-messages.php` | `customers_filter_by_it` | يستخدمها العملاء في التصفية |
| `resources/lang/ae/new-messages.php` | `a_text_of_its_own` | نص لكل منتج |
| `resources/lang/ae/new-messages.php` | `picked_from_a_list` | اختيار من قائمة |
| `resources/lang/ae/new-messages.php` | `how_it_is_filled_in` | كيف تُعبّأ |
| `resources/lang/ae/new-messages.php` | `ingredients_or_how_to_use_written_for_each_product` | المكونات أو طريقة الاستعمال، تُكتب لكل منتج |
| `resources/lang/ae/new-messages.php` | `skin_type_or_scent_picked_from_your_list` | نوع البشرة أو الرائحة، تُختار من قائمتك |
| `resources/lang/ae/new-messages.php` | `one_choice` | خيار |
| `resources/lang/ae/new-messages.php` | `one_more_choice` | خيار آخر |
| `resources/lang/ae/new-messages.php` | `a_choice_left_empty_is_taken_away_from_the_products_too` | الخيار الذي يُترك فارغًا يُحذف، ومن المنتجات أيضًا |
| `resources/lang/ae/new-messages.php` | `where_it_is_asked_for` | أين تظهر الخانة |
| `resources/lang/ae/new-messages.php` | `leave_it_empty_for_all_categories` | اتركها فارغة لكل الأقسام |
| `resources/lang/ae/new-messages.php` | `shown_among_the_filters_when_more_filters_is_on` | تظهر بين خيارات التصفية ما دامت ميزة «تصفية أوسع» تعمل |
| `resources/lang/ae/new-messages.php` | `skin_type` | نوع البشرة |
| `resources/lang/ae/new-messages.php` | `write_its_name` | اكتب الاسم |
| `resources/lang/ae/new-messages.php` | `it_stands_on_the_page_of_a_product_and_in_the_app` | تظهر في صفحة المنتج وفي التطبيق |
| `resources/lang/ae/new-messages.php` | `feature_what_product_facts` | المكونات وطريقة الاستعمال ونوع البشرة وما تختاره غيرها: تُطلب مع كل منتج وتظهر في صفحته وفي التطبيق |
| `resources/lang/ae/new-messages.php` | `a_question_about_a_product` | سؤال عن منتج |
| `resources/lang/ae/new-messages.php` | `everybody_can_read_the_answer_now` | صار الجواب ظاهرًا للجميع |
| `resources/lang/ae/new-messages.php` | `your_answer_is_shown_once_it_was_approved` | يظهر جوابك بعد الموافقة عليه |
| `resources/lang/ae/new-messages.php` | `your_question_was_sent_and_the_answer_comes_to_your_inbox` | أُرسل سؤالك، وسيصلك الجواب في رسائلك. |
| `resources/lang/ae/new-messages.php` | `the_answers_are_general_and_take_the_place_of_no_doctor_or_pharmacist` | الأجوبة معلومات عامة وليست نصيحة طبية. لحالتك الخاصة اسأل الطبيب أو الصيدلي. |
| `resources/lang/ae/new-messages.php` | `products_side_by_side` | مقارنة المنتجات |
| `resources/lang/ae/new-messages.php` | `up_to_three_products_the_oldest_makes_room_for_a_fourth` | حتى ثلاثة منتجات، والرابع يحلّ محلّ الأقدم. |
| `resources/lang/ae/new-messages.php` | `no_product_stands_here_yet` | لا يوجد ما تقارنه بعد |
| `resources/lang/ae/new-messages.php` | `open_a_product_and_put_it_beside_another` | افتح منتجًا واضغط «قارن» |
| `resources/lang/ae/new-messages.php` | `put_it_beside_another_product` | قارن |
| `resources/lang/ae/new-messages.php` | `nobody_asked_about_it_yet` | لا أسئلة بعد |
| `resources/lang/ae/new-messages.php` | `ask` | اسأل |
| `resources/lang/ae/new-messages.php` | `sign_in_to_ask` | سجّل الدخول لتسأل |
| `resources/lang/ae/new-messages.php` | `wait_for_an_answer` | بانتظار الجواب |
| `resources/lang/ae/new-messages.php` | `answered_and_not_approved_yet` | بانتظار الموافقة |
| `resources/lang/ae/new-messages.php` | `answer_this_question` | أجب عن السؤال |
| `resources/lang/ae/new-messages.php` | `read_it_through_and_show_it` | راجع الجواب واعرضه |
| `resources/lang/ae/new-messages.php` | `change_the_answer` | عدّل الجواب |
| `resources/lang/ae/new-messages.php` | `write_the_answer` | اكتب الجواب |
| `resources/lang/ae/new-messages.php` | `everybody_who_opens_the_product_reads_it_and_the_asker_is_told` | يقرؤه كل من يفتح المنتج، ويصل إلى العميل الذي سأل كرسالة. |
| `resources/lang/ae/new-messages.php` | `approve_and_show` | وافق واعرض |
| `resources/lang/ae/new-messages.php` | `hide_this_question` | أخفِ هذا السؤال |
| `resources/lang/ae/new-messages.php` | `no_question_here` | لا أسئلة هنا |
| `resources/lang/ae/new-messages.php` | `customers_ask_on_the_page_of_a_product` | يسأل العملاء من صفحة المنتج |
| `resources/lang/ae/new-messages.php` | `questions_about_the_products` | أسئلة المنتجات |
| `resources/lang/ae/new-messages.php` | `an_answer_is_read_by_everybody_only_after_it_was_approved_here` | لا يظهر جواب للعملاء إلا بعد موافقتك عليه هنا |
| `resources/lang/ae/new-messages.php` | `customers_cannot_ask_yet` | لا يستطيع العملاء السؤال بعد: الميزة مطفأة |
| `resources/lang/ae/new-messages.php` | `feature_product_questions` | أسئلة وأجوبة عن المنتج |
| `resources/lang/ae/new-messages.php` | `feature_what_product_questions` | يسأل العميل المسجّل من صفحة المنتج، ويجيب البائع، وتوافق أنت على الجواب قبل ظهوره |
| `resources/lang/ae/new-messages.php` | `feature_what_product_compare` | يضع العميل المسجّل حتى ثلاثة منتجات جنبًا إلى جنب في الموقع |
| `resources/lang/ae/new-messages.php` | `lists_to_fetch` | قوائم جاهزة للتنزيل |
| `resources/lang/ae/new-messages.php` | `a_long_list_is_prepared_behind_the_shop_and_waits_here_for_you` | تُجهَّز القائمة الطويلة في الخلفية وتنتظرك هنا |
| `resources/lang/ae/new-messages.php` | `this_list_is_long_and_is_being_prepared` | هذه القائمة طويلة ويجري تجهيزها. ستجدها هنا بعد دقائق. |
| `resources/lang/ae/new-messages.php` | `no_list_waits_for_you` | لا توجد قوائم بانتظارك |
| `resources/lang/ae/new-messages.php` | `a_list_of_more_than_:count_lines_is_prepared_here` | كل قائمة تزيد على :count سطر تُجهَّز في الخلفية وتظهر هنا |
| `resources/lang/ae/new-messages.php` | `asked_for_at` | وقت الطلب |
| `resources/lang/ae/new-messages.php` | `it_is_being_prepared` | قيد التجهيز |
| `resources/lang/ae/new-messages.php` | `it_could_not_be_prepared_ask_for_it_again` | تعذّر تجهيزها، اطلبها مرة أخرى |
| `resources/lang/ae/new-messages.php` | `a_file_is_kept_for_:days_days` | يُحفظ الملف :days أيام ثم يُحذف. |
| `resources/lang/ae/new-messages.php` | `feature_long_sheets` | تجهيز القوائم الطويلة في الخلفية |
| `resources/lang/ae/new-messages.php` | `feature_what_long_sheets` | القائمة التي تزيد على 1000 سطر لا تنزل فورًا، بل تُجهَّز في الخلفية وتُنزَّل بعد قليل، فلا يبطئ التصدير الكبير المتجر |
| `resources/lang/ae/new-messages.php` | `task_throws_away_what_was_remembered_too_long` | يمسح النسخ المؤقتة المنتهية |
| `resources/lang/ae/new-messages.php` | `task_writes_the_long_lists_people_asked_for` | يجهّز القوائم الطويلة التي طُلبت |
| `resources/lang/ae/new-messages.php` | `packing_slip` | ورقة تجهيز |
| `resources/lang/ae/new-messages.php` | `packing_slips` | أوراق التجهيز |
| `resources/lang/ae/new-messages.php` | `print_invoices` | طباعة الفواتير |
| `resources/lang/ae/new-messages.php` | `all_pieces` | عدد القطع في الطرد |
| `resources/lang/ae/new-messages.php` | `paid_nothing_to_collect` | مدفوع، لا يوجد مبلغ للتحصيل |
| `resources/lang/ae/new-messages.php` | `notes_of_the_staff` | ملاحظات فريق العمل |
| `resources/lang/ae/new-messages.php` | `only_the_staff_reads_this` | يقرؤها فريق الإدارة فقط، ولا تظهر للعميل ولا للمتجر. |
| `resources/lang/ae/new-messages.php` | `confirmed_by_phone` | تم التأكيد هاتفيًا |
| `resources/lang/ae/new-messages.php` | `not_confirmed_yet` | لم يُؤكَّد بعد |
| `resources/lang/ae/new-messages.php` | `the_customer_did_not_answer` | لم يرد العميل |
| `resources/lang/ae/new-messages.php` | `did_the_customer_confirm_by_phone` | هل أكد العميل الطلب هاتفيًا؟ |
| `resources/lang/ae/new-messages.php` | `add_the_note` | إضافة الملاحظة |
| `resources/lang/ae/new-messages.php` | `your_note_is_on_the_order` | أُضيفت ملاحظتك إلى الطلب |
| `resources/lang/ae/new-messages.php` | `change_many_at_once` | تعديل جماعي |
| `resources/lang/ae/new-messages.php` | `prices_and_stock` | الأسعار والكميات |
| `resources/lang/ae/new-messages.php` | `you_change_:count_products_of_your_shop` | سيشمل التعديل :count من منتجات متجرك |
| `resources/lang/ae/new-messages.php` | `what_do_you_change` | ما الذي تريد تعديله؟ |
| `resources/lang/ae/new-messages.php` | `the_prices` | الأسعار |
| `resources/lang/ae/new-messages.php` | `that_is_too_many_products_at_once` | عدد المنتجات أكبر من المسموح في المرة الواحدة. ضيّق القائمة أولًا. الحد الأقصى: |
| `resources/lang/ae/new-messages.php` | `how_the_stock_changes` | كيف تتغير الكميات |
| `resources/lang/ae/new-messages.php` | `how_the_prices_change` | كيف تتغير الأسعار |
| `resources/lang/ae/new-messages.php` | `each_size_and_colour_is_changed_by_the_same_count` | يُطبَّق العدد نفسه على كل مقاس ولون |
| `resources/lang/ae/new-messages.php` | `the_price_of_each_size_and_colour_changes_with_it` | يتغير معه سعر كل مقاس ولون |
| `resources/lang/ae/new-messages.php` | `raise_by_percent` | زيادة بنسبة |
| `resources/lang/ae/new-messages.php` | `lower_by_percent` | تخفيض بنسبة |
| `resources/lang/ae/new-messages.php` | `raise_by_an_amount` | زيادة بمبلغ |
| `resources/lang/ae/new-messages.php` | `lower_by_an_amount` | تخفيض بمبلغ |
| `resources/lang/ae/new-messages.php` | `one_price_for_all` | سعر واحد للكل |
| `resources/lang/ae/new-messages.php` | `add_pieces` | إضافة قطع |
| `resources/lang/ae/new-messages.php` | `take_pieces_off` | خصم قطع |
| `resources/lang/ae/new-messages.php` | `set_the_count` | تحديد العدد |
| `resources/lang/ae/new-messages.php` | `by_how_much` | المقدار |
| `resources/lang/ae/new-messages.php` | `round_the_new_price` | تقريب السعر الجديد إلى |
| `resources/lang/ae/new-messages.php` | `ends_with` | ينتهي بـ |
| `resources/lang/ae/new-messages.php` | `what_it_will_be` | النتيجة قبل التطبيق |
| `resources/lang/ae/new-messages.php` | `nothing_is_changed_until_you_press_the_button_below` | لن يتغير شيء قبل الضغط على الزر أدناه |
| `resources/lang/ae/new-messages.php` | `type_a_figure_to_see_it_here` | اكتب المقدار لتظهر النتيجة هنا |
| `resources/lang/ae/new-messages.php` | `change_them_now` | تطبيق التعديل |
| `resources/lang/ae/new-messages.php` | `changed_lately` | آخر التعديلات |
| `resources/lang/ae/new-messages.php` | `what_was_done` | التعديل |
| `resources/lang/ae/new-messages.php` | `done_but_not_for_all` | تم لبعض المنتجات فقط |
| `resources/lang/ae/new-messages.php` | `being_taken_back` | جارٍ التراجع |
| `resources/lang/ae/new-messages.php` | `:count_of_them_cannot_be_changed_and_stay_as_they_are` | عدد المنتجات التي لا يمكن تعديلها وستبقى كما هي: :count |
| `resources/lang/ae/new-messages.php` | `and_:count_more_in_the_same_way` | وبالطريقة نفسها على :count أخرى |
| `resources/lang/ae/new-messages.php` | `it_goes_on_by_itself_when_you_leave_this_page` | يستمر التنفيذ من تلقاء نفسه إذا غادرت هذه الصفحة |
| `resources/lang/ae/new-messages.php` | `stayed_as_they_were` | بقيت كما هي |
| `resources/lang/ae/new-messages.php` | `it_was_changed_again_since` | تغيّر مرة أخرى بعد ذلك، فبقي كما هو |
| `resources/lang/ae/new-messages.php` | `the_prices_of_its_files_are_set_on_its_page` | أسعار ملفاته تُحدَّد من صفحة المنتج |
| `resources/lang/ae/new-messages.php` | `a_file_is_not_counted` | المنتج الرقمي ليس له كمية |
| `resources/lang/ae/new-messages.php` | `bulk_reason_stock_is_set_by_the_warehouse_sync` | كميته يحددها مستودع المزوّد |
| `resources/lang/ae/new-messages.php` | `bulk_reason_product_variant_not_found` | لم يعد هذا المقاس أو اللون موجودًا |
| `resources/lang/ae/new-messages.php` | `there_is_nothing_to_take_back` | لا يوجد ما يمكن التراجع عنه |
| `resources/lang/ae/new-messages.php` | `kind_of_change` | نوع التعديل |
| `resources/lang/ae/new-messages.php` | `undo_this_change` | التراجع عن التعديل |
| `resources/lang/ae/new-messages.php` | `the_products_i_have` | منتجاتي الموجودة |
| `resources/lang/ae/new-messages.php` | `change_them_in_the_sheet_and_bring_it_back` | عدّلها في الملف ثم أعد رفعه |
| `resources/lang/ae/new-messages.php` | `the_product_has_no_such_kind` | لا يوجد هذا الخيار في المنتج |
| `resources/lang/ae/new-messages.php` | `the_shop_has_nothing_by_that_name` | لا يوجد في المتجر شيء بهذا الرقم أو الاسم |
| `resources/lang/ae/new-messages.php` | `this_cell_holds_what_it_cannot` | هذه القيمة غير مقبولة هنا |
| `resources/lang/ae/new-messages.php` | `this_cell_is_too_long` | هذا النص أطول من المسموح |
| `resources/lang/ae/new-messages.php` | `the_pictures_of_its_colours_are_set_on_its_page` | صور المنتج ذي الألوان تُعدَّل من صفحته |
| `resources/lang/ae/new-messages.php` | `its_stock_is_written_beside_each_of_its_kinds` | لهذا المنتج خيارات: اكتب المخزون أمام كل خيار |
| `resources/lang/ae/new-messages.php` | `another_product_has_this_code` | منتج آخر يحمل هذا الرمز |
| `resources/lang/ae/new-messages.php` | `this_code_stands_twice_in_the_sheet` | هذا الرمز مكرر في الملف |
| `resources/lang/ae/new-messages.php` | `more_than_one_product_has_this_code` | أكثر من منتج يحمل هذا الرمز |
| `resources/lang/ae/new-messages.php` | `there_is_a_product_with_this_code_already` | يوجد منتج بهذا الرمز من قبل |
| `resources/lang/ae/new-messages.php` | `there_is_no_product_with_this_code` | لا يوجد لديك منتج بهذا الرمز |
| `resources/lang/ae/new-messages.php` | `the_line_names_no_code` | لا يوجد في السطر رمز منتج أو باركود |
| `resources/lang/ae/new-messages.php` | `a_product_with_kinds_is_begun_on_its_page` | المنتج الجديد ذو الخيارات يُضاف أولًا من صفحته |
| `resources/lang/ae/new-messages.php` | `a_sheet_holds_at_most_this_many_lines` | الملف طويل. أكبر عدد من السطور في المرة الواحدة: |
| `resources/lang/ae/new-messages.php` | `what_this_sheet_does` | ما سيفعله هذا الملف |
| `resources/lang/ae/new-messages.php` | `sheet_of_products` | ملف المنتجات |
| `resources/lang/ae/new-messages.php` | `take_the_refused_lines` | تنزيل السطور المرفوضة |
| `resources/lang/ae/new-messages.php` | `as_they_were` | بلا تغيير |
| `resources/lang/ae/new-messages.php` | `refused_lines` | مرفوضة |
| `resources/lang/ae/new-messages.php` | `nothing_is_changed_yet` | لم يتغيّر شيء بعد. |
| `resources/lang/ae/new-messages.php` | `the_refused_lines_are_left_out` | ستُترك السطور المرفوضة. |
| `resources/lang/ae/new-messages.php` | `do_it_now` | طبّق الآن |
| `resources/lang/ae/new-messages.php` | `the_sheet_says_what_stands_already` | كل ما في الملف مطابق لما في المتجر. |
| `resources/lang/ae/new-messages.php` | `lines_of_the_sheet` | سطور الملف |
| `resources/lang/ae/new-messages.php` | `what_changes` | ما سيتغيّر |
| `resources/lang/ae/new-messages.php` | `what_does_the_sheet_do` | ماذا يفعل الملف؟ |
| `resources/lang/ae/new-messages.php` | `bring_new_products` | إضافة منتجات جديدة |
| `resources/lang/ae/new-messages.php` | `change_those_i_have` | تحديث منتجاتي |
| `resources/lang/ae/new-messages.php` | `both_of_them` | الاثنان معًا |
| `resources/lang/ae/new-messages.php` | `how_a_sheet_finds_and_changes_products` | للتحديث يُعرف المنتج برمزه أو بالباركود، ولا يتغيّر إلا ما ملأته من الخلايا. سترى كل تغيير قبل تطبيقه. |
| `resources/lang/ae/new-messages.php` | `tell_me_when_there_are_left` | نبّهني عندما يبقى |
| `resources/lang/ae/new-messages.php` | `empty_means_the_number_of_the_shop` | اتركه فارغًا ليُستخدم حدّ المتجر |
| `resources/lang/ae/new-messages.php` | `a_letter_about_your_own_goods_that_run_low` | رسالة بريد عن منتجاتك التي توشك على النفاد |
| `resources/lang/ae/new-messages.php` | `as_soon_as_something_runs_low` | فور انخفاض مخزون أي منتج |
| `resources/lang/ae/new-messages.php` | `every_morning` | كل صباح |
| `resources/lang/ae/new-messages.php` | `what_is_running_low_today` | المنتجات التي توشك على النفاد اليوم |
| `resources/lang/ae/new-messages.php` | `these_products_have_just_run_low` | هذه المنتجات انخفض مخزونها للتو |
| `resources/lang/ae/new-messages.php` | `only_:count_left` | بقي :count فقط |
| `resources/lang/ae/new-messages.php` | `see_them_all` | عرضها كلها |
| `resources/lang/ae/new-messages.php` | `you_choose_these_letters_in_the_product_settings` | تختار هذه الرسائل من إعدادات المنتجات |
| `resources/lang/ae/new-messages.php` | `deleted_products` | منتجات محذوفة |
| `resources/lang/ae/new-messages.php` | `what_was_sold_before_it_was_deleted_is_kept_here` | ما بيع قبل حذفه محفوظ هنا، فتبقى صورته في طلباته ويمكن إرجاعه. |
| `resources/lang/ae/new-messages.php` | `no_deleted_product_is_kept` | لا يوجد منتج محذوف محفوظ هنا |
| `resources/lang/ae/new-messages.php` | `the_product_is_back_already` | هذا المنتج رجع من قبل |
| `resources/lang/ae/new-messages.php` | `another_product_has_its_code_now` | منتج آخر يحمل رمزه أو باركوده الآن. غيّر رمز المنتج الآخر أولًا. |
| `resources/lang/ae/new-messages.php` | `the_product_is_back_and_still_hidden` | رجع المنتج، وهو مخفي حتى تُظهره. |
| `resources/lang/ae/new-messages.php` | `the_product_was_deleted_and_is_kept_because_it_was_sold` | حُذف المنتج. ولأنه بيع من قبل بقيت منه نسخة محفوظة لطلباته. |
| `resources/lang/ae/new-messages.php` | `all_movements` | كل الحركات |
| `resources/lang/ae/new-messages.php` | `by_itself` | تلقائيًا |
| `resources/lang/ae/new-messages.php` | `the_batch_left_the_stock` | سُحبت الدفعة وخرج ما بقي منها من المخزون |
| `resources/lang/ae/new-messages.php` | `the_batch_is_sold_again` | عادت الدفعة للبيع |
| `resources/lang/ae/new-messages.php` | `the_batches_do_not_follow_the_sales` | الدفعات لا تتبع المبيعات بعد |
| `resources/lang/ae/new-messages.php` | `every_unit_stands_in_a_warehouse_move_it_to_another` | كل وحدة موجودة في مستودع. انقلها إلى مستودع آخر |
| `resources/lang/ae/new-messages.php` | `called_back_and_not_for_sale` | مسحوبة وليست للبيع |
| `resources/lang/ae/new-messages.php` | `called_back` | مسحوبة |
| `resources/lang/ae/new-messages.php` | `this_names_units_that_stand_in_the_stock_already_what_arrives_new_is_received_by_its_purchase_order` | هذا يحدد دفعة لوحدات موجودة في المخزون. البضاعة الجديدة تُستلم من أمر الشراء. |
| `resources/lang/ae/new-messages.php` | `whose_warehouse_it_is` | لمن هذا المستودع |
| `resources/lang/ae/new-messages.php` | `in_house` | تابع للمتجر |
| `resources/lang/ae/new-messages.php` | `main_warehouse` | المستودع الرئيسي |
| `resources/lang/ae/new-messages.php` | `that_many_units_do_not_stand_without_a_batch` | لا توجد وحدات كافية بلا دفعة |
| `resources/lang/ae/new-messages.php` | `its_units_go_back_into_the_stock` | تعود وحداتها إلى المخزون وتُباع من جديد |
| `resources/lang/ae/new-messages.php` | `sell_it_again` | أعدها للبيع |
| `resources/lang/ae/new-messages.php` | `what_is_left_of_it_leaves_the_stock` | يخرج ما بقي منها من المخزون |
| `resources/lang/ae/new-messages.php` | `call_it_back` | اسحب الدفعة |
| `resources/lang/ae/new-messages.php` | `units_when_it_came` | الوحدات عند وصولها |
| `resources/lang/ae/new-messages.php` | `units_with_customers` | وحدات لدى العملاء |
| `resources/lang/ae/new-messages.php` | `orders_that_hold_it` | الطلبات التي تحويها |
| `resources/lang/ae/new-messages.php` | `no_order_holds_a_unit_of_it` | لا يوجد طلب فيه وحدة منها |
| `resources/lang/ae/new-messages.php` | `these_are_records` | هذه سجلات فقط. |
| `resources/lang/ae/new-messages.php` | `let_them_follow_the_sales` | اجعلها تتبع المبيعات |
| `resources/lang/ae/new-messages.php` | `a_sale_does_not_change_the_batches_what_stands_here_is_what_somebody_wrote_down` | البيع لا يغير الدفعات. ما تراه هنا هو ما كتبه أحد الموظفين. |
| `resources/lang/ae/new-messages.php` | `a_sale_takes_from_no_warehouse_what_stands_here_is_what_somebody_placed` | البيع لا يخصم من أي مستودع. ما تراه هنا هو ما وضعه أحد الموظفين. |
| `resources/lang/ae/new-messages.php` | `who_has_it` | من لديه منها |
| `resources/lang/ae/new-messages.php` | `its_orders` | طلباتها |
| `resources/lang/ae/new-messages.php` | `every_sale_leaves_the_batch_that_expires_first` | كل بيع يخرج من الدفعة الأقرب انتهاءً |
| `resources/lang/ae/new-messages.php` | `the_batches_and_the_warehouses_then_always_hold_what_the_product_holds_until_then_they_are_records_a_sale_does_not_change` | عندها تساوي الدفعات والمستودعات مخزون المنتج دائمًا. وقبل ذلك هي سجلات لا يغيرها البيع. |
| `resources/lang/ae/new-messages.php` | `expired_batches_leave_the_stock_by_themselves` | تخرج الدفعات المنتهية من المخزون تلقائيًا |
| `resources/lang/ae/new-messages.php` | `only_while_the_batches_follow_the_sales` | فقط عندما تتبع الدفعات المبيعات |
| `resources/lang/ae/new-messages.php` | `the_page_of_a_product_says_the_shortest_expiry` | تعرض صفحة المنتج أقرب تاريخ انتهاء |
| `resources/lang/ae/new-messages.php` | `sold_until_at_least` | ينتهي بعد |
| `resources/lang/ae/new-messages.php` | `nearest_expiry` | أقرب انتهاء |
| `resources/lang/ae/new-messages.php` | `batches_that_expire_soon` | دفعات تنتهي قريبًا |
| `resources/lang/ae/new-messages.php` | `nothing_of_this_order_is_left_to_pack` | لم يبق شيء من هذا الطلب للتغليف |
| `resources/lang/ae/new-messages.php` | `choose_no_more_units_than_are_left_to_pack` | اختر وحدة واحدة على الأقل ولا تتجاوز ما بقي للتغليف |
| `resources/lang/ae/new-messages.php` | `your_role_does_not_move_orders` | صلاحيتك لا تسمح بتغيير حالة الطلبات |
| `resources/lang/ae/new-messages.php` | `this_order_is_closed_and_nothing_goes_out_for_it` | هذا الطلب مغلق ولا يخرج له شيء. |
| `resources/lang/ae/new-messages.php` | `the_order_cannot_go_out` | لا يمكن إخراج الطلب |
| `resources/lang/ae/new-messages.php` | `orders_are_packed_on_the_packing_table` | تُغلّف الطلبات على طاولة التغليف |
| `resources/lang/ae/new-messages.php` | `off_takes_the_table_out_of_the_menu_and_off_the_page_of_an_order` | عند الإيقاف تختفي الطاولة من القائمة ومن صفحة الطلب |
| `resources/lang/ae/new-messages.php` | `an_order_goes_out_with_its_last_parcel` | يخرج الطلب مع آخر طرد له |
| `resources/lang/ae/new-messages.php` | `the_order_is_then_out_for_delivery_with_the_company_and_the_tracking_number_of_its_parcels_and_the_customer_is_told` | يصبح الطلب عندها خارجًا للتوصيل مع اسم الشركة ورقم التتبع، ويُبلَّغ العميل. لا يقوم بذلك إلا من تشمل صلاحيته الطلبات. |
| `resources/lang/ae/new-messages.php` | `what_lies_in_it` | محتويات الطرد |
| `resources/lang/ae/new-messages.php` | `the_packing_table` | طاولة التغليف |
| `resources/lang/ae/new-messages.php` | `this_category_asks_for_choices_that_are_set_on_the_page_of_the_product` | هذا القسم يطلب خيارات للمنتج، وهي تُضبط من صفحة المنتج نفسه |
| `resources/lang/ae/new-messages.php` | `:count_more_of_your_wishes_cost_less_now` | :count أخرى من أمنياتك أصبحت أقل سعرًا |
| `resources/lang/ae/new-messages.php` | `:product_now_costs_:price_instead_of_:before` | :product أصبح بسعر :price بدلًا من :before |
| `resources/lang/ae/new-messages.php` | `:product_which_you_waited_for_is_in_stock_again` | :product الذي انتظرته متوفر من جديد. |
| `resources/lang/ae/new-messages.php` | `a_letter_as_soon_as_the_order_leaves_for_the_customer_also_for_guests` | رسالة بريد فور خروج الطلب إلى العميل، وللضيوف أيضًا |
| `resources/lang/ae/new-messages.php` | `a_letter_once_the_order_is_with_the_customer_also_for_guests` | رسالة بريد بعد وصول الطلب إلى العميل، وللضيوف أيضًا |
| `resources/lang/ae/new-messages.php` | `a_letter_when_an_order_is_cancelled_whoever_cancelled_it` | رسالة بريد عند إلغاء الطلب، أيًا كان من ألغاه |
| `resources/lang/ae/new-messages.php` | `a_letter_when_the_money_of_a_return_was_given_back` | رسالة بريد عند ردّ مبلغ المرتجع |
| `resources/lang/ae/new-messages.php` | `a_message_to_a_group` | رسالة إلى مجموعة |
| `resources/lang/ae/new-messages.php` | `a_product_somebody_waited_for_is_back` | عودة منتج كان العميل ينتظره |
| `resources/lang/ae/new-messages.php` | `a_wished_product_costs_less` | انخفاض سعر منتج في قائمة الأمنيات |
| `resources/lang/ae/new-messages.php` | `an_invitation_to_review` | دعوة إلى كتابة تقييم |
| `resources/lang/ae/new-messages.php` | `at_most_for_one_customer_in_seven_days` | الحد الأعلى للعميل الواحد في سبعة أيام |
| `resources/lang/ae/new-messages.php` | `follow_my_order` | تتبّع طلبي |
| `resources/lang/ae/new-messages.php` | `for_all_of_them` | لجميعها |
| `resources/lang/ae/new-messages.php` | `for_order_:order_we_gave_back_:amount` | أعدنا إليك :amount عن الطلب :order. |
| `resources/lang/ae/new-messages.php` | `how_was_it` | كيف كانت تجربتك؟ |
| `resources/lang/ae/new-messages.php` | `it_is_there_again` | عاد إلى المتجر |
| `resources/lang/ae/new-messages.php` | `it_was_no_longer_true_when_it_should_leave` | لم يعد صحيحًا وقت الإرسال |
| `resources/lang/ae/new-messages.php` | `it_was_switched_off_in_the_meantime` | أُوقف في هذه الأثناء |
| `resources/lang/ae/new-messages.php` | `its_lowest_price_in_the_last_30_days_was` | أقل سعر له في آخر 30 يومًا كان |
| `resources/lang/ae/new-messages.php` | `link_the_message_opens` | الرابط الذي تفتحه الرسالة |
| `resources/lang/ae/new-messages.php` | `messages_to_customers` | الرسائل إلى العملاء |
| `resources/lang/ae/new-messages.php` | `no_channel_reaches_the_customer` | لا توجد قناة تصل إلى العميل |
| `resources/lang/ae/new-messages.php` | `no_offer_leaves_yet_because_customers_are_not_asked_for_their_consent_on_this_installation` | لا يُرسل أي عرض بعد، لأن العملاء لا يُسألون عن موافقتهم في هذا المتجر. |
| `resources/lang/ae/new-messages.php` | `none_in_the_last_30_days` | لا شيء في آخر 30 يومًا |
| `resources/lang/ae/new-messages.php` | `not_sent` | لم تُرسل |
| `resources/lang/ae/new-messages.php` | `offers_to_whoever_agreed` | عروض لمن وافق عليها |
| `resources/lang/ae/new-messages.php` | `once_for_an_order_some_days_after_it_arrived_to_customers_who_agreed_to_offers` | مرة واحدة لكل طلب، بعد وصوله بأيام، لمن وافق على العروض |
| `resources/lang/ae/new-messages.php` | `order_:order_has_left_us_you_can_follow_it_at_any_time` | خرج الطلب :order من عندنا، ويمكنك تتبّعه في أي وقت. |
| `resources/lang/ae/new-messages.php` | `order_:order_was_handed_over_we_hope_you_enjoy_it` | سُلّم الطلب :order. نتمنى أن ينال رضاك. |
| `resources/lang/ae/new-messages.php` | `order_:order_will_not_be_sent_if_you_did_not_expect_this_write_to_us` | لن يُرسل الطلب :order. إن لم تتوقع ذلك فراسلنا. |
| `resources/lang/ae/new-messages.php` | `price_of_the_product_now` | سعر المنتج الآن |
| `resources/lang/ae/new-messages.php` | `read_its_letter` | اقرأ رسالتها |
| `resources/lang/ae/new-messages.php` | `see_my_order` | عرض طلبي |
| `resources/lang/ae/new-messages.php` | `something_you_wished_for_costs_less` | انخفض سعر منتج تتمناه |
| `resources/lang/ae/new-messages.php` | `text_of_the_message` | نص الرسالة |
| `resources/lang/ae/new-messages.php` | `the_account_is_closed_or_has_no_address` | الحساب مغلق أو بلا عنوان |
| `resources/lang/ae/new-messages.php` | `the_channel_did_not_take_it` | لم تقبلها قناة الإرسال |
| `resources/lang/ae/new-messages.php` | `the_customer_did_not_agree_to_offers` | لم يوافق العميل على العروض |
| `resources/lang/ae/new-messages.php` | `the_customer_had_the_highest_number_already` | بلغ العميل الحد الأعلى |
| `resources/lang/ae/new-messages.php` | `the_money_was_given_back` | رُدّ المبلغ |
| `resources/lang/ae/new-messages.php` | `the_order_has_arrived` | وصل الطلب |
| `resources/lang/ae/new-messages.php` | `the_order_is_on_its_way` | الطلب في الطريق |
| `resources/lang/ae/new-messages.php` | `the_order_was_cancelled` | أُلغي الطلب |
| `resources/lang/ae/new-messages.php` | `they_leave_within_the_hours_below_and_every_one_can_be_stopped_by_its_reader` | تُرسل ضمن الساعات المحددة أدناه، ويستطيع كل قارئ إيقافها. |
| `resources/lang/ae/new-messages.php` | `title_of_the_message` | عنوان الرسالة |
| `resources/lang/ae/new-messages.php` | `to_customers_who_keep_it_on_their_wish_list_and_agreed_to_offers` | لمن يحتفظ به في قائمة أمنياته ووافق على العروض |
| `resources/lang/ae/new-messages.php` | `to_everybody_who_asked_to_be_told_once_the_product_or_its_shade_is_there_again` | لكل من طلب التنبيه، حين يعود المنتج أو درجته |
| `resources/lang/ae/new-messages.php` | `view_product` | عرض المنتج |
| `resources/lang/ae/new-messages.php` | `waiting` | في الانتظار |
| `resources/lang/ae/new-messages.php` | `what_a_customer_asked_for_or_is_owed` | ما طلبه العميل أو من حقه أن يعرفه |
| `resources/lang/ae/new-messages.php` | `what_the_shop_says_by_itself_each_thing_once_on_one_channel` | ما يقوله المتجر من تلقاء نفسه: كل أمر مرة واحدة وعلى قناة واحدة |
| `resources/lang/ae/new-messages.php` | `when_a_cart_was_left_and_the_reminder_goes_by_whatsapp` | عند ترك سلة وإرسال التذكير عبر واتساب |
| `resources/lang/ae/new-messages.php` | `when_somebody_of_the_shop_sends_it` | حين يرسلها أحد موظفي المتجر |
| `resources/lang/ae/new-messages.php` | `write_a_review` | اكتب تقييمًا |
| `resources/lang/ae/new-messages.php` | `you_asked_us_to_tell_you_and_this_is_the_only_letter_about_it` | طلبت منا إبلاغك، وهذه هي الرسالة الوحيدة عن ذلك. |
| `resources/lang/ae/new-messages.php` | `you_have_had_:product_for_some_days_a_word_from_you_helps_others_to_choose` | مضت أيام على وصول :product إليك. كلمة منك تساعد غيرك على الاختيار. |
| `resources/lang/ae/new-messages.php` | `you_receive_this_because_it_is_on_your_wish_list_and_you_agreed_to_offers` | تصلك هذه الرسالة لأن المنتج في قائمة أمنياتك ولأنك وافقت على العروض. |
| `resources/lang/ae/new-messages.php` | `you_receive_this_once_for_an_order_because_you_agreed_to_offers_and_news` | تصلك هذه الرسالة مرة واحدة لكل طلب لأنك وافقت على العروض والأخبار. |
| `resources/lang/ae/new-messages.php` | `your_money_was_given_back` | أُعيد إليك مبلغك |
| `resources/lang/ae/new-messages.php` | `your_order_was_cancelled` | أُلغي طلبك |
| `resources/lang/ae/new-messages.php` | `days_after_the_delivery_the_invitation_to_review_leaves` | عدد الأيام بعد التسليم لإرسال دعوة التقييم |
| `resources/lang/ae/new-messages.php` | `every_kind_is_off_until_you_switch_it_on_and_offers_only_reach_customers_who_agreed_to_them` | كل نوع متوقف حتى تشغّله، ولا تصل العروض إلا إلى من وافق عليها |
| `resources/lang/ae/new-messages.php` | `how_much_of_the_lowest_price_of_the_last_30_days_has_to_fall_away` | نسبة الانخفاض المطلوبة عن أقل سعر في آخر 30 يومًا |
| `resources/lang/ae/new-messages.php` | `invite_customers_to_review_what_they_bought` | دعوة العملاء إلى تقييم ما اشتروه |
| `resources/lang/ae/new-messages.php` | `no_offer_leaves_after` | لا يُرسل أي عرض بعد الساعة |
| `resources/lang/ae/new-messages.php` | `no_offer_leaves_before` | لا يُرسل أي عرض قبل الساعة |
| `resources/lang/ae/new-messages.php` | `one_message_takes_one_channel_the_first_that_reaches_the_customer_letters_about_orders_always_go_by_email` | تُرسل كل رسالة على قناة واحدة، أول قناة تصل إلى العميل. أما رسائل الطلبات فبالبريد الإلكتروني دائمًا |
| `resources/lang/ae/new-messages.php` | `send_a_letter_when_an_order_has_arrived` | إرسال رسالة عند وصول الطلب |
| `resources/lang/ae/new-messages.php` | `send_a_letter_when_an_order_is_cancelled` | إرسال رسالة عند إلغاء الطلب |
| `resources/lang/ae/new-messages.php` | `send_a_letter_when_an_order_is_on_its_way` | إرسال رسالة عند خروج الطلب |
| `resources/lang/ae/new-messages.php` | `send_a_letter_when_money_was_given_back` | إرسال رسالة عند ردّ المبلغ |
| `resources/lang/ae/new-messages.php` | `tell_customers_that_a_product_they_waited_for_is_back` | إبلاغ العملاء بعودة منتج انتظروه |
| `resources/lang/ae/new-messages.php` | `tell_customers_that_a_wished_product_costs_less` | إبلاغ العملاء بانخفاض سعر منتج يتمنونه |
| `resources/lang/ae/new-messages.php` | `the_channels_a_message_may_take` | القنوات المسموح بها للرسائل |
| `resources/lang/ae/new-messages.php` | `the_earlier_price_in_the_message_is_that_lowest_price_and_never_another` | السعر السابق المذكور في الرسالة هو ذلك السعر الأقل ولا شيء غيره |
| `resources/lang/ae/new-messages.php` | `the_most_of_these_one_customer_gets_in_seven_days` | أقصى عدد منها للعميل الواحد في سبعة أيام |
| `resources/lang/ae/new-messages.php` | `the_most_offers_of_all_kinds_together_one_customer_gets_in_seven_days` | أقصى عدد من العروض بكل أنواعها للعميل الواحد في سبعة أيام |
| `resources/lang/ae/new-messages.php` | `how_the_reminder_reaches_them` | كيف يصل التذكير |
| `resources/lang/ae/new-messages.php` | `push_and_whatsapp_carry_no_reminder_until_the_shop_asks_customers_for_their_consent` | لا يُرسل التذكير كإشعار أو عبر واتساب قبل أن يطلب المتجر موافقة العملاء |
| `resources/lang/ae/new-messages.php` | `one_reminder_goes_by_one_channel_the_first_that_reaches_the_customer_and_that_they_agreed_to` | يُرسل كل تذكير عبر قناة واحدة: أول قناة تصل إلى العميل ووافق عليها |
| `resources/lang/ae/new-messages.php` | `the_second_reminder_waits_after_the_first` | ينتظر التذكير الثاني بعد الأول |
| `resources/lang/ae/new-messages.php` | `the_most_reminders_one_customer_gets_in_seven_days` | أقصى عدد من التذكيرات للعميل الواحد في سبعة أيام |
| `resources/lang/ae/new-messages.php` | `zero_means_no_limit` | 0 يعني بلا حد |
| `resources/lang/ae/new-messages.php` | `carts_that_were_reminded` | سلال أُرسل تذكير بها |
| `resources/lang/ae/new-messages.php` | `opened_from_the_reminder` | فُتحت من التذكير |
| `resources/lang/ae/new-messages.php` | `bought_after_opening_it` | تم الشراء بعد فتح التذكير |
| `resources/lang/ae/new-messages.php` | `bought_without_opening_it` | تم الشراء دون فتح التذكير |
| `resources/lang/ae/new-messages.php` | `value_of_what_was_bought_after_opening_it` | قيمة ما تم شراؤه بعد فتح التذكير |
| `resources/lang/ae/new-messages.php` | `what_you_chose_is_still_in_your_basket_open_it_and_go_on_where_you_stopped` | ما اخترته ما زال في سلتك. افتحها وأكمل من حيث توقفت. |
| `resources/lang/ae/new-messages.php` | `most_stars_first` | الأعلى تقييمًا أولًا |
| `resources/lang/ae/new-messages.php` | `fewest_stars_first` | الأقل تقييمًا أولًا |
| `resources/lang/ae/new-messages.php` | `with_photos_first` | المرفقة بصور أولًا |
| `resources/lang/ae/new-messages.php` | `bought_here` | اشترى من هنا |
| `resources/lang/ae/new-messages.php` | `sort_reviews` | ترتيب التقييمات |
| `resources/lang/ae/new-messages.php` | `this_address_is_offered_first_from_now_on` | سيظهر هذا العنوان أولًا من الآن. |
| `resources/lang/ae/new-messages.php` | `offered_first` | العنوان الأول |
| `resources/lang/ae/new-messages.php` | `offer_this_first` | اجعله العنوان الأول |
| `resources/lang/ae/new-messages.php` | `only_:count_of_:product_were_left_and_they_are_in_your_basket` | لم يبقَ من «:product» إلا :count، وأضفناها إلى سلتك. |
| `resources/lang/ae/new-messages.php` | `not_everything_of_that_order_is_here` | لم يُضف كل ما في ذلك الطلب |
| `resources/lang/ae/new-messages.php` | `search_your_orders` | البحث في طلباتك |
| `resources/lang/ae/new-messages.php` | `order_number_or_product` | رقم الطلب أو اسم المنتج |
| `resources/lang/ae/new-messages.php` | `on_their_way` | في الطريق |
| `resources/lang/ae/new-messages.php` | `none_of_your_orders_fits_that` | لا يوجد طلب بهذا الوصف |
| `resources/lang/ae/new-messages.php` | `show_all_orders` | كل الطلبات |
| `resources/lang/ae/new-messages.php` | `it_was_stopped_before_it_left` | أُوقفت قبل أن تُرسل |
| `resources/lang/ae/new-messages.php` | `the_heading_you_write` | العنوان الذي تكتبه |
| `resources/lang/ae/new-messages.php` | `the_words_you_write` | النص الذي تكتبه |
| `resources/lang/ae/new-messages.php` | `a_coupon_may_be_for_one_group_of_customers` | يمكن تخصيص القسيمة لمجموعة من العملاء |
| `resources/lang/ae/new-messages.php` | `off_the_form_of_a_coupon_asks_for_no_group_and_a_coupon_that_has_one_stays_its_own` | عند الإيقاف لا يظهر اختيار المجموعة في نموذج القسيمة، والقسيمة المخصصة لمجموعة تبقى لها وحدها. |
| `resources/lang/ae/new-messages.php` | `let_the_administration_write_to_a_group_of_customers` | السماح للإدارة بمراسلة مجموعة من العملاء |
| `resources/lang/ae/new-messages.php` | `write_to_a_group_instead` | راسل مجموعة بدلًا من الجميع |
| `resources/lang/ae/new-messages.php` | `you_receive_this_because_you_agreed_to_offers_and_news` | تصلك هذه الرسالة لأنك وافقت على استلام العروض والأخبار. |
| `resources/lang/ae/new-messages.php` | `groups_and_newsletter` | المجموعات والنشرة البريدية |
| `resources/lang/ae/new-messages.php` | `the_test_reached_you_on_no_channel` | لم تصلك الرسالة التجريبية على أي قناة. راجع بريد حسابك ورقمك وإعدادات القنوات. |
| `resources/lang/ae/new-messages.php` | `the_test_was_sent_to_you` | أُرسلت الرسالة التجريبية إليك |
| `resources/lang/ae/new-messages.php` | `it_leaves_at_the_hour_you_chose` | ستُرسل في الوقت الذي اخترته |
| `resources/lang/ae/new-messages.php` | `whoever_did_not_get_it_yet_will_not` | من لم تصله بعد فلن تصله |
| `resources/lang/ae/new-messages.php` | `every_customer` | جميع العملاء |
| `resources/lang/ae/new-messages.php` | `the_list_of_the_newsletter` | قائمة النشرة البريدية |
| `resources/lang/ae/new-messages.php` | `a_group_that_no_longer_exists` | مجموعة لم تعد موجودة |
| `resources/lang/ae/new-messages.php` | `messages_to_a_group_are_switched_off` | مراسلة المجموعات متوقفة. فعّلها من صفحة الرسائل إلى العملاء. |
| `resources/lang/ae/new-messages.php` | `for_which_group_of_customers` | لأي مجموعة من العملاء |
| `resources/lang/ae/new-messages.php` | `only_customers_who_stand_in_the_group_as_they_order_see_it_and_can_use_it` | لا يراها ولا يستخدمها إلا من كان ضمن المجموعة وقت الطلب. |
| `resources/lang/ae/new-messages.php` | `it_leaves_at` | تُرسل في |
| `resources/lang/ae/new-messages.php` | `it_is_leaving` | جارٍ الإرسال |
| `resources/lang/ae/new-messages.php` | `stopped` | متوقفة |
| `resources/lang/ae/new-messages.php` | `write_once_choose_who_reads_it_try_it_on_yourself_and_then_let_it_leave` | اكتبها مرة، واختر من يقرؤها، وجرّبها على نفسك، ثم أرسلها. |
| `resources/lang/ae/new-messages.php` | `the_groups_of_customers` | مجموعات العملاء |
| `resources/lang/ae/new-messages.php` | `the_words` | النص |
| `resources/lang/ae/new-messages.php` | `the_page_it_opens` | الصفحة التي تفتحها |
| `resources/lang/ae/new-messages.php` | `empty_means_the_front_page_of_the_shop` | إن تُرك فارغًا تُفتح الصفحة الرئيسية للمتجر |
| `resources/lang/ae/new-messages.php` | `who_reads_it` | من يقرؤها |
| `resources/lang/ae/new-messages.php` | `only_those_of_them_who_agreed_to_offers_get_it` | لا تصل إلا إلى من وافق منهم على استلام العروض. |
| `resources/lang/ae/new-messages.php` | `the_shop_that_speaks` | المتجر الذي يراسل |
| `resources/lang/ae/new-messages.php` | `the_group` | المجموعة |
| `resources/lang/ae/new-messages.php` | `how_it_reaches_them` | كيف تصل إليهم |
| `resources/lang/ae/new-messages.php` | `each_person_gets_it_once_by_the_first_of_these_that_reaches_them_the_newsletter_always_goes_by_email` | تصل كل شخص مرة واحدة عبر أول قناة متاحة له منها. النشرة البريدية تُرسل دائمًا بالبريد الإلكتروني. |
| `resources/lang/ae/new-messages.php` | `keep_it_and_see_who_gets_it` | احفظ واعرف من ستصله |
| `resources/lang/ae/new-messages.php` | `nothing_leaves_before_you_say_so_on_the_next_page` | لا يُرسل شيء قبل أن تؤكد ذلك في الصفحة التالية. |
| `resources/lang/ae/new-messages.php` | `what_was_written` | ما كُتب |
| `resources/lang/ae/new-messages.php` | `nothing_written_yet` | لم يُكتب شيء بعد |
| `resources/lang/ae/new-messages.php` | `how_many_they_are_is_shown_to_whoever_may_read_the_customers` | يظهر عددهم لمن له صلاحية عرض العملاء فقط. |
| `resources/lang/ae/new-messages.php` | `in_the_group` | في المجموعة |
| `resources/lang/ae/new-messages.php` | `can_be_reached_and_agreed` | يمكن الوصول إليهم ووافقوا |
| `resources/lang/ae/new-messages.php` | `the_group_is_large_so_each_one_is_asked_about_as_the_message_leaves` | المجموعة كبيرة، لذلك تُراجع موافقة كل شخص عند الإرسال. |
| `resources/lang/ae/new-messages.php` | `the_highest_number_for_one_customer_and_the_hours_are_kept_as_it_leaves` | يُراعى عند الإرسال الحد الأقصى لكل عميل وساعات الإرسال. |
| `resources/lang/ae/new-messages.php` | `try_it_on_yourself` | جرّبها على نفسك |
| `resources/lang/ae/new-messages.php` | `it_goes_to_your_own_address_and_number_and_to_nobody_else` | تُرسل إلى بريدك ورقمك أنت فقط. |
| `resources/lang/ae/new-messages.php` | `send_me_a_test` | أرسل لي نسخة تجريبية |
| `resources/lang/ae/new-messages.php` | `let_it_leave` | أرسلها |
| `resources/lang/ae/new-messages.php` | `throw_it_away` | حذف المسودة |
| `resources/lang/ae/new-messages.php` | `bought_after_opening` | طلبوا بعد فتحها |
| `resources/lang/ae/new-messages.php` | `within_:days_days` | خلال :days أيام |
| `resources/lang/ae/new-messages.php` | `who_did_not_get_it_and_why` | من لم تصله، ولماذا |
| `resources/lang/ae/new-messages.php` | `nobody_was_left_out` | لم يُستثنَ أحد. |
| `resources/lang/ae/new-messages.php` | `left_empty_it_leaves_now` | إن تُرك فارغًا تُرسل الآن. |
| `resources/lang/ae/new-messages.php` | `what_the_houses_that_sell_adverts_are_told_and_what_never` | ما تعرفه منصات الإعلان عن متجرك، وما لا تعرفه أبدًا |
| `resources/lang/ae/new-messages.php` | `tell_the_advertisers_what_is_looked_at_and_bought` | إبلاغ منصات الإعلان بما يُشاهد ويُشترى |
| `resources/lang/ae/new-messages.php` | `only_of_visitors_who_may_be_measured_and_never_of_the_goods_you_keep_out` | للزوار الذين يجوز قياس زياراتهم فقط، ولا يشمل أبدًا المنتجات التي تستثنيها |
| `resources/lang/ae/new-messages.php` | `keep_a_list_of_the_goods_for_google_and_meta` | قائمة منتجات لجوجل وميتا |
| `resources/lang/ae/new-messages.php` | `one_address_for_each_country_and_language_written_anew_every_hour` | عنوان لكل دولة ولغة، ويُحدَّث كل ساعة |
| `resources/lang/ae/new-messages.php` | `say_first_which_goods_are_never_advertised` | حدّد أولًا المنتجات التي لا يُعلن عنها أبدًا |
| `resources/lang/ae/new-messages.php` | `write_only_the_numbers_of_the_products_with_a_comma_between_them` | اكتب أرقام المنتجات فقط، وبينها فاصلة |
| `resources/lang/ae/new-messages.php` | `there_is_no_product_with_this_number` | لا يوجد منتج بهذا الرقم |
| `resources/lang/ae/new-messages.php` | `never_advertised` | لا يُعلن عنها |
| `resources/lang/ae/new-messages.php` | `hidden_from_search_engines` | مخفية عن محركات البحث |
| `resources/lang/ae/new-messages.php` | `without_a_picture` | بلا صورة |
| `resources/lang/ae/new-messages.php` | `without_a_price` | بلا سعر |
| `resources/lang/ae/new-messages.php` | `goods_that_are_never_advertised` | منتجات لا يُعلن عنها أبدًا |
| `resources/lang/ae/new-messages.php` | `advertisers_refuse_medicines_and_who_looks_at_one_is_nobodys_business_what_stands_here_is_named_to_nobody` | منصات الإعلان ترفض الأدوية، ومن يطّلع على دواء فذلك من خصوصيته. ما تختاره هنا لا يُذكر لأي منصة. |
| `resources/lang/ae/new-messages.php` | `nothing_below_can_be_switched_on_until_this_is_saved_once_save_it_empty_if_you_sell_nothing_of_the_kind` | لا يمكن تفعيل شيء في هذه الصفحة قبل حفظ هذه القائمة مرة واحدة. إن كنت لا تبيع منتجات من هذا النوع فاحفظها فارغة. |
| `resources/lang/ae/new-messages.php` | `only_a_part_of_it` | جزء منها فقط |
| `resources/lang/ae/new-messages.php` | `single_products_by_their_number` | منتجات بعينها، بأرقامها |
| `resources/lang/ae/new-messages.php` | `with_a_comma_between_them` | افصل بينها بفاصلة |
| `resources/lang/ae/new-messages.php` | `a_product_that_is_opened_one_that_goes_into_the_basket_and_an_order_with_what_it_came_to_only_of_visitors_who_may_be_measured` | فتح المنتج، وإضافته إلى السلة، والطلب مع قيمته. للزوار الذين يجوز قياس زياراتهم فقط. |
| `resources/lang/ae/new-messages.php` | `off_in_the_marketing_tools` | متوقف في أدوات التسويق |
| `resources/lang/ae/new-messages.php` | `hears_of_a_sale_from_the_browser_and_from_the_shop_itself` | يعرف بالبيع من المتصفح ومن المتجر نفسه |
| `resources/lang/ae/new-messages.php` | `hears_of_a_sale_from_the_browser_only` | يعرف بالبيع من المتصفح فقط |
| `resources/lang/ae/new-messages.php` | `change_its_key` | تغيير المفتاح |
| `resources/lang/ae/new-messages.php` | `give_its_key` | إضافة المفتاح |
| `resources/lang/ae/new-messages.php` | `sales_the_shop_itself_told_in_30_days` | مبيعات أبلغ عنها المتجر نفسه خلال 30 يومًا |
| `resources/lang/ae/new-messages.php` | `not_taken` | لم تُقبل |
| `resources/lang/ae/new-messages.php` | `google_merchant_and_the_catalogue_of_meta_fetch_it_from_its_address_with_the_price_the_stock_the_brand_and_the_barcode_it_is_written_anew_every_hour` | يجلبها Google Merchant Center وكتالوج ميتا من عنوانها، وفيها السعر والمخزون والعلامة التجارية والباركود. تُحدَّث كل ساعة. |
| `resources/lang/ae/new-messages.php` | `it_is_written_within_the_hour` | تجهز خلال ساعة |
| `resources/lang/ae/new-messages.php` | `copy_its_address` | نسخ العنوان |
| `resources/lang/ae/new-messages.php` | `the_key_of` | مفتاح |
| `resources/lang/ae/new-messages.php` | `with_it_the_shop_itself_tells_of_a_sale_so_that_one_paid_on_the_page_of_a_bank_is_not_lost` | بهذا المفتاح يبلّغ المتجر نفسه عن البيع، فلا يضيع بيع دُفع في صفحة البنك. |
| `resources/lang/ae/new-messages.php` | `a_key_is_kept_it_is_shown_to_nobody_a_new_one_takes_its_place` | يوجد مفتاح محفوظ ولا يُعرض لأحد. المفتاح الجديد يحل محله. |
| `resources/lang/ae/new-messages.php` | `it_is_kept_encrypted_and_shown_to_nobody` | يُحفظ مشفّرًا ولا يُعرض لأحد |
| `resources/lang/ae/new-messages.php` | `forget_the_key` | إزالة المفتاح المحفوظ |
| `resources/lang/ae/new-messages.php` | `accepted_by_them` | قُبلت |
| `resources/lang/ae/new-messages.php` | `buyers` | المشترون |
| `resources/lang/ae/new-messages.php` | `who_buys_again` | من يشتري مرة أخرى؟ |
| `resources/lang/ae/new-messages.php` | `how_many_buy_again_after_how_many_days_and_what_a_customer_is_worth` | كم عميلًا يشتري مرة أخرى، وبعد كم يوم، وكم يساوي العميل |
| `resources/lang/ae/new-messages.php` | `nobody_with_an_account_has_bought_yet` | لم يشترِ أي عميل لديه حساب بعد |
| `resources/lang/ae/new-messages.php` | `the_first_order_of_a_customer_with_an_account_opens_this_page` | تبدأ هذه الصفحة بأول طلب من عميل لديه حساب. |
| `resources/lang/ae/new-messages.php` | `of_those_who_bought_came_back_and_bought_again` | من العملاء عادوا واشتروا مرة أخرى |
| `resources/lang/ae/new-messages.php` | `one_basket_is_one_purchase_and_an_order_that_was_cancelled_or_came_back_is_none` | السلة الواحدة شراء واحد ولو وصلت من عدة متاجر. والطلبات الملغاة أو التي تعذّر توصيلها أو أُرجعت لا تُحسب. |
| `resources/lang/ae/new-messages.php` | `purchases_without_an_account_which_nobody_can_recognise` | مشتريات بلا حساب، ولا يمكن ربطها بشخص |
| `resources/lang/ae/new-messages.php` | `what_a_customer_is_worth_so_far` | ما أنفقه العميل الواحد حتى الآن |
| `resources/lang/ae/new-messages.php` | `customers_who_bought` | عملاء اشتروا |
| `resources/lang/ae/new-messages.php` | `purchases_for_each_customer` | مشتريات العميل الواحد |
| `resources/lang/ae/new-messages.php` | `days_between_two_purchases` | الأيام بين عمليتي شراء |
| `resources/lang/ae/new-messages.php` | `by_the_month_of_the_first_purchase` | حسب شهر أول شراء |
| `resources/lang/ae/new-messages.php` | `by_the_source_of_the_first_purchase` | حسب مصدر أول شراء |
| `resources/lang/ae/new-messages.php` | `bought_again` | اشتروا مرة أخرى |
| `resources/lang/ae/new-messages.php` | `whoever_bought_first_lately_has_had_less_time_to_come_back` | الأشهر الأحدث أقل لأن عملاءها لم يمضِ عليهم وقت كافٍ ليعودوا. |
| `resources/lang/ae/new-messages.php` | `their_visit_was_not_measured_or_is_no_longer_kept` | زيارتهم لم تُقَس، أو لم يعد سجلها محفوظًا |
| `resources/lang/ae/new-messages.php` | `parts_of_the_pages` | أجزاء الصفحات |
| `resources/lang/ae/new-messages.php` | `which_part_of_a_page_sells` | أي جزء من الصفحة يبيع؟ |
| `resources/lang/ae/new-messages.php` | `which_part_of_a_page_was_seen_clicked_put_in_the_basket_and_bought_from` | أي جزء من الصفحة شوهد ونُقر وأُضيف منه إلى السلة واشتُري منه |
| `resources/lang/ae/new-messages.php` | `clicked_in_it` | نقروا فيه |
| `resources/lang/ae/new-messages.php` | `put_something_in_the_basket` | أضافوا منه إلى السلة |
| `resources/lang/ae/new-messages.php` | `visitors_who_saw_it` | زوار شاهدوه |
| `resources/lang/ae/new-messages.php` | `part_of_the_page` | الجزء من الصفحة |
| `resources/lang/ae/new-messages.php` | `page_of_a_product` | صفحة المنتج |
| `resources/lang/ae/new-messages.php` | `orders_hold_a_product_that_was_taken_from` | طلبات فيها منتج أُخذ من |
| `resources/lang/ae/new-messages.php` | `something_in_a_part_of_the_page_was_taken` | نُقر شيء في جزء من الصفحة |
| `resources/lang/ae/new-messages.php` | `follow_a_product_from_the_part_of_a_page_it_was_taken_from` | تتبّع المنتج من جزء الصفحة الذي أُخذ منه |
| `resources/lang/ae/new-messages.php` | `the_basket_and_the_order_then_say_which_part_it_was_only_of_visitors_who_may_be_measured` | تذكر السلة والطلب عندها أي جزء كان. للزوار الذين يجوز قياس زياراتهم فقط. |
| `resources/lang/ae/new-messages.php` | `bought_from_more_often_than_version_a` | اشتُري منها أكثر من النسخة A |
| `resources/lang/ae/new-messages.php` | `the_difference_is_larger_than_chance_usually_makes_it` | الفرق أكبر مما تصنعه الصدفة عادةً. |
| `resources/lang/ae/new-messages.php` | `no_version_is_ahead_yet_by_more_than_chance_makes_it_let_it_run_on` | لا تتقدم أي نسخة على A بأكثر مما قد تفسّره الصدفة. |
| `resources/lang/ae/new-messages.php` | `products_are_not_followed_from_the_part_they_were_taken_from_so_only_who_saw_a_part_is_counted` | لا يُتتبَّع المنتج من الجزء الذي أُخذ منه، لذلك لا يُحسب إلا من شاهد الجزء. |
| `resources/lang/ae/new-messages.php` | `switch_it_on_in_the_settings` | شغّله من الإعدادات |
| `resources/lang/ae/new-messages.php` | `no_part_of_a_page_was_seen_in_this_period` | لم يُشاهَد أي جزء من الصفحات في هذه الفترة |
| `resources/lang/ae/new-messages.php` | `only_visitors_who_may_be_measured_are_counted` | لا يُحسب إلا الزوار الذين يجوز قياس زياراتهم. |
| `resources/lang/ae/new-messages.php` | `each_visitor_is_counted_once_and_an_order_that_was_cancelled_or_came_back_is_left_out` | يُحسب كل زائر مرة واحدة، ولا يُحسب طلب أُلغي أو أُرجع. |
| `resources/lang/ae/new-messages.php` | `a_product_belongs_to_the_part_it_was_taken_from_last_within_a_day` | يُنسب المنتج إلى آخر جزء أُخذ منه خلال يوم. |
| `resources/lang/ks/new-messages.php` | `trending` | الرائج |
| `resources/lang/sa/new-messages.php` | `العربية` | العربية |

### The repairs of the long check of the core, carried into this shop

`95a05107a0a47a99914b29de488778edc3265c6f`, 12 lines.

| File | Key | Text |
|---|---|---|
| `resources/lang/ae/new-messages.php` | `the_employee_who_asked_for_this_has_no_open_account_any_more` | الموظف الذي طلب هذا لم يعد لديه حساب مفتوح |
| `resources/lang/ae/new-messages.php` | `the_employee_who_asked_for_this_may_not_change_products_any_more` | الموظف الذي طلب هذا لم يعد يملك صلاحية تعديل المنتجات |
| `resources/lang/ae/new-messages.php` | `the_employee_who_asked_for_this_does_not_work_with_the_country_of_this_product_now` | الموظف الذي طلب هذا لا يعمل الآن على بلد هذا المنتج |

## Arabic outside the translation files

13 texts, each named once.

`Modules/AI/app/Services/CreatorAdvice/AdviceInAFewWords.php`

```php
$latin = strtr($text, array_combine(mb_str_split('٠١٢٣٤٥٦٧٨٩۰۱۲۳۴۵۶۷۸۹०१२३४५६७८९০১২৩৪৫৬৭৮৯'), [...range(0, 9), ...range(0, 9), ...range(0, 9), ...range(0, 9)]));
preg_match_all('/\d+(?:[.,٫٬]\d+)*/u', $latin, $found);
```

`app/Http/Requests/Admin/GoodsKeptOutOfAdvertsRequest.php`

```php
'products' => ['nullable', 'string', 'max:5000', 'regex:/^[\d\s,،]*$/u'],
```

`app/Services/Localization/AmountInWords.php`

```php
private const PARTS = '/^(\D*)([\d,٬٠-٩]+)([.٫][\d٠-٩]+)?(\D*)$/u';
```

`app/Services/Search/ArabicTextNormalizer.php`

```php
/** The word without the Arabic article and what is written together with it: "للبشره" and "البشره" are both "بشره". */
return preg_replace('/^(?:[وفبك]?ال|لل)(?=\p{Arabic}{3})/u', '', $word) ?? $word;
```

`app/Services/Search/EqualWords.php`

```php
* Words the shop has said to mean the same, one group in a line: `شامبو = shampoo = غسول شعر`. A search for one finds the others.
```

`app/Services/Storefront/ComparedProducts.php`

```php
$this->line(name: translate('shade'), says: $products->map(static fn (Product $product): string => $shades->only(self::codesOf(product: $product))->implode('، '))),
$lines[] = $this->line(name: (string) $attribute->name, says: $options->map(static fn (array $ofOne): string => implode('، ', $ofOne[$attribute->id] ?? [])));
$lines[] = $this->line(name: $fact['name'], says: $told->map(static fn (Collection $ofOne): string => implode('، ', array_filter([$ofOne[$fact['id']]['text'] ?? '', ...array_column($ofOne[$fact['id']]['choices'] ?? [], 'name')]))));
```

`app/Services/Theme/Starters/definitions/forest.php`

```php
['slide', ['image' => ['picture' => 'wide-forest'], 'image_mobile' => ['photo' => 'fragrance', 'cut' => 'phone'], 'eyebrow' => ['ar' => 'سوريا كوزمتكس في المساء', 'en' => AuraIdentity::NAME . ' Evening'], 'title' => ['ar' => 'عمق الطبيعة في عنايتك', 'en' => 'The depth of nature in your care'], 'button_text' => ['ar' => 'ادخل عالمنا', 'en' => 'Step inside'], 'link' => ['to' => 'collection', 'of' => 'all'], 'align' => 'center', 'overlay' => 50]],
```

`resources/views/admin-views/analytics/sections/parts.blade.php`

```php
<th scope="row"><bdi>{{ $part['title'] ?? $part['name'] }}</bdi><small>{{ implode(isReadFromTheRight() ? '، ' : ', ', array_filter([$part['title'] === null ? null : $part['name'], $part['page']])) }}</small></th>
```

`resources/views/admin-views/settings/phone-access.blade.php`

```php
$comma = session('direction') === 'rtl' ? '، ' : ', ';
```

### In the libraries of others (0)

They came with the libraries and nobody has to read them.

## Open pull requests

None beside the port itself, whose lines stand above.

## The Flutter apps

Generated by `docs/gcc/tools/list_arabic_strings.py --apps`. An app has no pull request refs in an ordinary clone, so this half is read from the REMOTE
BRANCHES of each app: for every branch of `origin` except `main`, the lines it adds to `assets/language` compared with `main`, listed once under the first
branch (by name) that adds each. Every branch is read, not a named one, so a string on a branch nobody mentioned is still on this list.

Regenerated on 2026-12-07: no branch of either app adds a line with Arabic text any more, because both apps' integration branches merged into `main` on 2026-12-06. The
rows below are the tool's output of 2026-11-29, frozen for the reason part 1 gives -- the merge did not read them.

### lavkooapp (customer)

10 line(s) with Arabic text, on 1 of the 31 branches of `origin` that are not `main`, read at 446ea00.

| Branch | File | Key | Text |
|---|---|---|---|
| `origin/gcc/development` | `assets/language/ar.json` | `deep_link_other_market_title` | هذا الرابط لمتجر آخر |
| `origin/gcc/development` | `assets/language/ar.json` | `deep_link_other_market_body` | يفتح هذا الرابط صفحة من متجر {store}، وله منتجاته وأسعاره وسلته الخاصة. هل تريد فتحه هناك أم البقاء في متجرك الحالي؟ |
| `origin/gcc/development` | `assets/language/ar.json` | `deep_link_open_there` | افتحه هناك |
| `origin/gcc/development` | `assets/language/ar.json` | `deep_link_stay_here` | ابق هنا |
| `origin/gcc/development` | `assets/language/ar.json` | `address_region` | المنطقة |
| `origin/gcc/development` | `assets/language/ar.json` | `address_city_from_catalog` | المدينة |
| `origin/gcc/development` | `assets/language/ar.json` | `address_district` | الحي |
| `origin/gcc/development` | `assets/language/ar.json` | `national_address` | العنوان الوطني |
| `origin/gcc/development` | `assets/language/ar.json` | `national_address_hint` | الرمز المختصر للعنوان الوطني |
| `origin/gcc/development` | `assets/language/ar.json` | `address_catalog_choice_required` | اختر واحدًا |

### lavkooappseller (seller)

10 line(s) with Arabic text, on 1 of the 25 branches of `origin` that are not `main`, read at 30cbe2a.

| Branch | File | Key | Text |
|---|---|---|---|
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_app_too_old` | هذا الإصدار من التطبيق أقدم من أن تقبله المنصة. |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_app_too_old_hint` | حدّث التطبيق للمتابعة. إعادة تسجيل الدخول لن تُفيد. |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_stock_oversold` | منتجات بِيعت تحت الصفر |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_stock_oversold_units` | وحدات مَبيعة وغير متوفرة |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_stock_reserved_holds` | حجوزات مخزون لأجل الطلبات |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_stock_reserved_units` | وحدات محجوزة لأجل الطلبات |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_stock_pools` | مجموعات مخزون مشتركة |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_stock_pools_short` | مجموعات لم تستطع منح كل قناة نصيبها |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_stock_pools_short_units` | وحدات ناقصة في تلك المجموعات |
| `origin/gcc/development` | `assets/language/ar.json` | `platform_admin_stock_inventory_not_recorded` | حجوزات المخزون والمجموعات المشتركة غير مسجّلة بالكامل على هذه المنصة. |
