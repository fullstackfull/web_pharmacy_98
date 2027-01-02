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

`app/Http/Controllers/Admin/Fulfillment/OtoAccountController.php`

```php
$words = is_array($written) ? $written : preg_split('/[,،\n]+/u', (string) $written);
```

`app/Http/Controllers/Admin/Geography/PlacesImportController.php`

```php
$line = ['country' => $this->coverage->near()[0] ?? '', 'level' => 'district', 'name' => 'حي المثال', 'name_ar' => 'حي المثال', 'name_en' => 'Example District', 'region' => 'منطقة المثال', 'city' => 'مدينة المثال', 'latitude' => '12.34567', 'longitude' => '45.67891'];
```

`app/Http/Controllers/Admin/Marketplace/SuggestedOrderController.php`

```php
ToastMagic::success(translate('drafts_written') . ': ' . $written['orders']->map(static fn (PurchaseOrder $order): string => $order->reference)->implode('، '));
```

`app/Http/Requests/Admin/Payments/GatewaySectionRequest.php`

```php
'rows.*.countries' => ['nullable', 'string', 'max:400', 'regex:/^[A-Za-z\s,،]*$/u'],
'rows.*.products' => ['nullable', 'string', 'max:1000', 'regex:/^[\w.:\-\s,،]*$/u'],
if (preg_match('/^([A-Za-z]{2}([\s,،]+|$))*$/u', trim((string) ($row['countries'] ?? ''))) !== 1) {
$row[$field] = preg_split('/[\s,،]+/u', (string) $row[$field], flags: PREG_SPLIT_NO_EMPTY);
```

`app/Http/Requests/Admin/Payments/PayPlanSettingsRequest.php`

```php
$rules["$side.products"] = $rules["$side.sellers"] = ['nullable', 'string', 'max:4000', 'regex:/^[\d\s,،]*$/u'];
$parts = is_array($written) ? $written : preg_split('/[\s,،]+/u', (string) $written, -1, PREG_SPLIT_NO_EMPTY);
```

`app/Http/Requests/Admin/Payments/ProvedCountryRequest.php`

```php
private const CODES = '/[\s,،]+/u';
```

`app/Services/Fulfillment/Providers/Entrusted/EntrustedPlaces.php`

```php
$plain = strtr(mb_strtolower($word), ['أ' => 'ا', 'إ' => 'ا', 'آ' => 'ا', 'ى' => 'ي', 'ة' => 'ه']);
```

`app/Services/Fulfillment/Statements/SheetOfACarrier.php`

```php
'order' => ['order_reference', 'order_number', 'order_id', 'order_no', 'order', 'reference', 'reference_number', 'customer_reference', 'رقم_الطلب', 'المرجع'],
'shipment' => ['awb', 'awb_number', 'waybill', 'waybill_number', 'tracking_number', 'tracking_no', 'shipment_number', 'shipment_id', 'shipment', 'رقم_البوليصة', 'رقم_الشحنة', 'رقم_التتبع'],
'day' => ['date', 'delivery_date', 'delivered_on', 'transaction_date', 'day', 'التاريخ', 'تاريخ_التسليم'],
'transfer' => ['transfer_reference', 'transfer', 'remittance_reference', 'remittance', 'payment_reference', 'bank_reference', 'رقم_الحوالة', 'مرجع_التحويل'],
'currency' => ['currency', 'currency_code', 'العملة'],
'cash' => ['cod_amount', 'cod', 'cash_collected', 'collected_amount', 'cash', 'مبلغ_التحصيل', 'المبلغ_المحصل'],
'shipping' => ['shipping_fee', 'shipping_fees', 'shipping_charge', 'delivery_fee', 'freight', 'shipping', 'رسوم_الشحن', 'رسوم_التوصيل'],
'collecting' => ['cod_fee', 'cod_fees', 'cod_charge', 'collection_fee', 'رسوم_التحصيل'],
'returning' => ['return_fee', 'return_fees', 'rto_fee', 'return_charge', 'رسوم_الإرجاع', 'رسوم_الارجاع'],
'storing' => ['storage_fee', 'storage_fees', 'storage', 'رسوم_التخزين'],
'receiving' => ['receiving_fee', 'receiving_fees', 'inbound_fee', 'رسوم_الاستلام'],
'packing' => ['packing_fee', 'packing_fees', 'packaging_fee', 'رسوم_التغليف'],
'other' => ['other_fee', 'other_fees', 'رسوم_أخرى'],
'tax' => ['tax', 'vat', 'vat_amount', 'tax_amount', 'الضريبة', 'ضريبة_القيمة_المضافة'],
'discount' => ['discount', 'discounts', 'discount_amount', 'الخصم'],
'net' => ['net', 'net_amount', 'net_payable', 'net_due', 'الصافي'],
```

`app/Services/Geography/Directory/PlaceReader.php`

```php
$names[(int) $row->place_id][$row->language] ??= preg_replace(self::MARKS_OF_READING, '', str_replace('ٱ', 'ا', $row->name));
```

`app/Services/Geography/Directory/PlaceText.php`

```php
ا', 'إ' => 'ا', 'آ' => 'ا', 'ٱ' => 'ا', 'ى' => 'ي', 'ئ' => 'ي', 'ؤ' => 'و', 'ة' => 'ه
ي', 'ک' => 'ك', 'ھ' => 'ه', 'ہ' => 'ه', 'ە' => 'ه', 'ۀ' => 'ه', 'ۃ' => 'ه
0', '١' => '1', '٢' => '2', '٣' => '3', '٤' => '4', '٥' => '5', '٦' => '6', '٧' => '7', '٨' => '8', '٩' => '9
0', '۱' => '1', '۲' => '2', '۳' => '3', '۴' => '4', '۵' => '5', '۶' => '6', '۷' => '7', '۸' => '8', '۹' => '9
if (str_starts_with($word, 'ال') && mb_strlen($word) > 3) {
return str_starts_with($key, 'ال') && mb_strlen($key) > 3 ? [$key, mb_substr($key, 2)] : [$key];
```

`app/Services/Geography/Matching/AutomaticLinks.php`

```php
* same one, it may be chosen, and nobody ever decided about it. «الـ», a transliteration or a likeness finds a candidate and never links it. Our places are
```

`app/Services/Geography/Matching/FilesOfCarriers.php`

```php
ColumnsOfAFile::NUMBER => ['City Code', 'City ID', 'City Number', 'رقم المدينة', 'رمز المدينة', 'كود المدينة'],
ColumnsOfAFile::ARABIC => ['اسم المدينة', 'المدينة', 'City Arabic', 'City AR', 'City Name AR', 'City Name Arabic'],
ColumnsOfAFile::PARENT_NUMBER => ['Region ID', 'Region Code', 'State ID', 'State Code', 'رقم المنطقة', 'رمز المنطقة'],
ColumnsOfAFile::REGION => ['Region Name', 'State Name', 'Province Name', 'اسم المنطقة'],
```

`app/Services/Geography/Matching/PlaceNames.php`

```php
* `wide()` finds everything that could be meant and so finds the rivals: it lets go of «الـ», of "city of" and of the spaces. It never links by itself. `exact()`
* evens out only how a letter is written -- marks, tatweel, hamza, digits, case, dots and dashes -- and keeps every word, so that «الرحاب الجديدة» stays another
* place than «الرحاب» and «رياض» another name than «الرياض».
```

`app/Services/Geography/Uploads/ColumnsOfAFile.php`

```php
self::NUMBER => ['id', 'ref', 'code', 'الرقم', 'المعرف'],
self::PARENT_NUMBER => ['parentid', 'parent', 'parentref', 'parentcode', 'رقمالاب'],
self::COUNTRY => ['countrycode', 'iso2', 'الدوله'],
self::LEVEL => ['type', 'kind', 'المستوي', 'النوع'],
self::NAME => ['title', 'originalname', 'الاسم', 'district', 'quarter', 'neighbourhood', 'الحي'],
self::ARABIC => ['arabicname', 'namearabic', 'arname', 'ar', 'الاسمالعربي', 'الاسمبالعربيه'],
self::ENGLISH => ['englishname', 'nameenglish', 'enname', 'en', 'latinname', 'الاسمالانجليزي', 'الاسمبالانجليزيه'],
self::OTHERS => ['aliases', 'alternatenames', 'altnames', 'اسماءاخري'],
self::REGION => ['governorate', 'state', 'province', 'emirate', 'admin1', 'المنطقه', 'المحافظه', 'الاماره'],
self::CITY => ['town', 'locality', 'المدينه'],
self::LATITUDE => ['lat', 'y', 'خطالعرض'],
self::LONGITUDE => ['lon', 'lng', 'long', 'x', 'خطالطول'],
self::POPULATION => ['pop', 'inhabitants', 'السكان'],
self::POSTCODES => ['postcode', 'postalcode', 'zip', 'zipcode', 'الرمزالبريدي', 'الرمز', 'رمز'],
self::STATUS => ['state', 'active', 'الحاله'],
```

`app/Services/Geography/Uploads/PackageOfAFile.php`

```php
's' => in_array(PlaceText::key($row[ColumnsOfAFile::STATUS] ?? ''), ['historic', 'abandoned', 'تاريخي', 'مهجور'], true) ? 'historic' : 'active',
return array_slice(array_values(array_unique(array_filter(array_map(trim(...), preg_split('/[|;,،]/u', $text) ?: [])))), 0, 50);
```

`app/Services/Geography/Uploads/WordsForALevel.php`

```php
'admin1' => ['region', 'governorate', 'emirate', 'province', 'state', 'منطقه', 'محافظه', 'اماره', 'ولايه'],
'admin2' => ['county', 'markaz', 'department', 'wilayat', 'مركز', 'قضاء', 'منطقهاداريه'],
'admin3' => ['subdistrict', 'nahiya', 'ناحيه'],
'locality' => ['city', 'town', 'village', 'settlement', 'مدينه', 'قريه', 'بلده'],
'district' => ['neighbourhood', 'neighborhood', 'quarter', 'suburb', 'حي', 'ضاحيه'],
'block' => ['sector', 'قطعه', 'بلوك'],
```

`app/Services/Odoo/Channels/Bank/BankReader.php`

```php
'booked_on' => ['booking_date', 'transaction_date', 'posting_date', 'date', 'التاريخ'],
'reference' => ['reference', 'transaction_reference', 'reference_number', 'transaction_id', 'المرجع'],
'description' => ['description', 'details', 'narrative', 'transaction_details', 'الوصف'],
'amount' => ['amount', 'transaction_amount', 'المبلغ'],
'debit' => ['debit', 'withdrawal', 'withdrawals', 'مدين'],
'credit' => ['credit', 'deposit', 'deposits', 'دائن'],
private const NOT_BOOKED_YET = '/^(pending|hold|authori[sz]ed|معلق)/iu';
```

`app/Services/Odoo/Channels/Statements/KindsOfMovements.php`

```php
private const TAX_OF_A_FEE = '/\b(vat|gst|tax|kdv)\b|ضريبة/iu';
'/with-?holding ?tax|tax withheld|\bstopaj\b|استقطاع/iu' => MovementKind::TaxWithheld,
'/opening balance|brought forward|رصيد (سابق|افتتاحي)/iu' => MovementKind::BroughtForward,
'/reserve released|release of (the )?reserve|\breleased?\b|إفراج/iu' => MovementKind::Release,
'/\breserved?\b|\bdeferred\b|\bwithheld\b|held back|\bon hold\b|محتجز/iu' => MovementKind::Hold,
'/(refund|void)(ed|ing)?[ _-]?(processing[ _-]?)?(fee|charge)|رسوم (الاسترداد|رد المبلغ)/iu' => MovementKind::RefundFee,
'/(chargeback|dispute)[ _-]?(fee|charge)|رسوم (النزاع|الاعتراض)/iu' => MovementKind::DisputeFee,
'/(payout|transfer|settlement|withdrawal)[ _-]?(fee|charge)|رسوم (التحويل|الحوالة)/iu' => MovementKind::TransferFee,
'/(conversion|exchange|\bfx\b|cross[ _-]?border|cross[ _-]?currency)[ _-]?(fee|charge|markup)|رسوم (الصرف|تحويل العملة)/iu' => MovementKind::ConversionFee,
'/reimburse?ment|compensation|تعويض/iu' => MovementKind::Reimbursement,
'/penalt(y|ies)|\bfine\b|\bceza\b|غرامة/iu' => MovementKind::Penalty,
'/advertis(ing|ement)|sponsored|\bads?\b|\breklam\b|إعلان/iu' => MovementKind::Advertising,
'/subscription|اشتراك/iu' => MovementKind::Subscription,
'/\bremoval\b|disposal|إتلاف|سحب المخزون/iu' => MovementKind::Removal,
'/returns? (fee|handling|processing|shipping|charge)|refund administration|رسوم الإرجاع/iu' => MovementKind::ReturnHandling,
'/storage|\bdepolama\b|تخزين/iu' => MovementKind::Storage,
'/packaging|تغليف/iu' => MovementKind::Packaging,
'/instal+ments?|\btaksit\b|تقسيط/iu' => MovementKind::Instalment,
'/fulfil+ment|outbound|pick (and|&) pack|تجهيز/iu' => MovementKind::Fulfilment,
'/commission|referral|\bkomisyon\b|عمولة/iu' => MovementKind::Commission,
'/\bcod (fee|charge)|collection (fee|charge)|payment processing|رسوم التحصيل/iu' => MovementKind::Collection,
'/(shipping|delivery|freight|cargo|kargo).*(fee|charge|label|bedeli)|رسوم الشحن/iu' => MovementKind::Shipping,
'/\badjust(ment|ed)\b|\bcorrection\b|تسوية يدوية|تصحيح/iu' => MovementKind::Adjustment,
'/\bpayout\b|\btransfer(red)?\b|disbursement|حوالة|تحويل/iu' => MovementKind::Transfer,
'/\bdiscounts?\b|\bcoupons?\b|\bvouchers?\b|\bpromo(tion)?\b|خصم|قسيمة/iu' => MovementKind::Discount,
'/\brefund(ed)?\b|\breturns?\b|\biade\b|مرتجع/iu' => MovementKind::Refund,
'/^\s*(sales?|orders?|principal|product (price|charges?)|satış|مبيعات)\s*$/iu' => MovementKind::Sale,
```

`app/Services/Payments/Panel/Data/ContractFacts.php`

```php
static fn (mixed $list): array => is_string($list) ? preg_split('/[\s,،]+/u', $list, flags: PREG_SPLIT_NO_EMPTY) : array_merge(
...array_map(static fn (?string $one): array => preg_split('/[\s,،]+/u', (string) $one, flags: PREG_SPLIT_NO_EMPTY), array_values((array) $list)),
```

`config/fulfillment.php`

```php
أوتو
بوسطة
فلكستوك
مايلرز
أرامكس
```

`database/data/geography/templates.json`

```php
التقسيم الأول
التقسيم الثاني
التقسيم الثالث
التقسيم الرابع
التقسيم الخامس
المدينة أو القرية
الشارع
المبنى
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
المحافظة
المدينة أو القرية
الشارع
رقم المبنى
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
العنوان الوطني المختصر
الإمارة
المجتمع السكني
الشارع
المبنى أو الفيلا
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
المحافظة
المدينة أو الموقع
الشارع
الجادة
المنزل أو المبنى
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
البلدية
رقم المنطقة
رقم الشارع أو اسمه
رقم المبنى
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
المحافظة
المدينة أو القرية
المجمع
المبنى أو المنزل
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
المحافظة
الولاية
المدينة أو القرية
الشارع
المبنى
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
المحافظة
المركز أو القسم
المدينة أو القرية
الحي أو المنطقة
الشارع
المبنى
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
المحافظة
الناحية
المدينة أو القرية
الشارع
المبنى
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
المحافظة
القضاء
الناحية
المدينة أو القرية
الحي أو المحلة
الزقاق
الشارع
رقم الدار أو المبنى
الطابق
الشقة
علامة مميزة
وصف الموقع
الموقع على الخريطة
الرمز البريدي
```

`database/seeders/TestWorld/MarketProfile.php`

```php
EG' => ['name  Egypt', 'arabic' => 'مصر', 'currency' => 'EGP', 'decimals' => 2, 'price' => 13.0, 'coin' => 500, 'dial' => '20', 'mobile' => ['10', '11', '12', '15'], 'digits' => 10, 'postal' => 7, 'tax' => 14, 'timezone' => 'Africa/Cairo
SY' => ['name  Syria', 'arabic' => 'سوريا', 'currency' => 'SYP', 'decimals' => 2, 'price' => 3000.0, 'coin' => 50000, 'dial' => '963', 'mobile' => ['93', '94', '99'], 'digits' => 9, 'postal' => 0, 'tax' => 0, 'timezone' => 'Asia/Damascus
```

`resources/data/odoo/tax-proposals.json`

```php
No VAT is in force; the indirect tax is the consumption spending fee (رسم الإنفاق الاستهلاكي) on goods and services listed in Tables 1-4 of Legislative Decree 11/2015, amended by Law 15/2024.
https://www.syria.tv/ (article \"المالية السورية تصدر تعليمات محدثة لمرسوم الإنفاق الاستهلاكي\")
https://tax.mof.gov.iq/ (page \"تعليمات رقم 2 لسنة 2008\")
In the words of the search, not surely of the page: وجدير بالذكر أن الأحكام المعدلة المتعلقة بتطبيق أحكام الفقرة الثالثة من المادة السابعة والأربعين من اللائحة ستدخل حيز النفاذ بدءًا من الأول من يناير 2026
اللائحة م. 47(3)
In the words of the search, not surely of the page: ووفق تلك المعايير والأحكام فلن يُعتبر السوق الإلكتروني أنه يتصرف بصفة المورد المفترض في حال استيفاء كل الشروط التالية مجتمعة
اللائحة م. 47(3)
In the words of the search, not surely of the page: إذا لم يكن السوق الإلكتروني هو الذي يضع الشروط والأحكام المتعلقة بتوريد الخدمات الموردة من خلاله ولا يقوم بتحديد مقابل توريد تلك الخدمات
اللائحة م. 47(3)
In the words of the search, not surely of the page: صدر المرسوم التشريعي رقم 11 لعام 2015 الذي خفض رسم الانفاق الاستهلاكي الى ٥٪
العمل بالمرسوم سيستمر حتى نهاية العام الحالي فقط، على أن تطبق بعد ذلك ضريبة المبيعات
In the words of the search, not surely of the page: تم إلغاء رسم الإنفاق الاستهلاكي المعمول به منذ أكثر من 35 عاماً واستبداله بضريبة المبيعات
In the words of the search, not surely of the page: الخدمة المستوردة تخضع للضريبة بالسعر العام 14%
In the words of the search, not surely of the page: وافق مجلس النواب على تعديلات تُخضع الأجهزة الطبية والأجهزة المستخدمة في الأغراض الطبية لضريبة القيمة المضافة بفئة 5% بدلاً من السعر العام
قيمة البضاعة المستوردة بالعملة الاجنبية × سعر الصرف × 15 % = ضريبة المبيعات
\"الزكاة والدخل\": ضريبة القيمة المضافة بنسبة 15% تدخل حيّز التنفيذ
In the words of the search, not surely of the page: وذلك بعد الإعلان عن الأمر الملكي رقم أ/638 بتعديل المادة (الثانية) من نظام ضريبة القيمة المضافة، والمتضمن رفع نسبة الضريبة من 5% إلى 15% في الحادي عشر من شهر مايو الماضي
\"الزكاة والدخل\": ضريبة القيمة المضافة بنسبة 15% تدخل حيّز التنفيذ
In the words of the search, not surely of the page: وذلك بعد الإعلان عن الأمر الملكي رقم أ/638 بتعديل المادة (الثانية) من نظام ضريبة القيمة المضافة، والمتضمن رفع نسبة الضريبة من 5% إلى 15% في الحادي عشر من شهر مايو الماضي
قرار مجلس الوزراء رقم 56 لسنة 2017 في شأن الأدوية والمعدات الطبية الخاضعة للضريبة بنسبة الصفر
الجهاز الوطني للإيرادات - الأسئلة الشائعة للقيمة المضافة
الجهاز الوطني للإيرادات - سياسات ومعاملات القيمة المضافة
In the words of the search, not surely of the page: تُدرج الهيئة تصدير السلع والخدمات ضمن التوريدات الخاضعة للنسبة الصفرية
الجهاز الوطني للإيرادات - سياسات ومعاملات القيمة المضافة
In the words of the search, not surely of the page: يُطبَّق الصفر في المئة على التوريد المحلي والاستيراد للأدوية والأجهزة والمنتجات الطبية المدرجة في القوائم التي ينشرها الجهاز
investors-guide (دليل المستثمر، الهيئة العامة للضرائب)
لا تُطبق ضريبة القيمة المضافة (VAT) في دولة قطر.
investors-guide (دليل المستثمر، الهيئة العامة للضرائب)
لا تُطبق ضريبة القيمة المضافة (VAT) في دولة قطر.
investors-guide (دليل المستثمر، الهيئة العامة للضرائب)
لا تُطبق ضريبة القيمة المضافة (VAT) في دولة قطر.
الكمارك تعلن المباشرة بتطبيق قرار توحيد التعرفة الكمركية بنسبة 5% » وكالة الانباء العراقية (واع)
```

`resources/lang/ae/new-messages.php`

```php
Product thumbnail is required!  الصورة المصغرة للمنتج مطلوبة!
شبكة غير متماثلة، بلاطة كبيرة بجانب أخرى أصغر
حدّ أدنى فوق مدة إرجاع القسم، القيمة صفر تترك مدة الإرجاع كما هي
صف من المنتجات، اختر المصدر (الجديد، الأكثر مبيعًا، قسم)
مهملة، الذاكرة المؤقتة ممتلئة
كل ما هنا مُنقّح قبل عرضه، أثر الاستدعاء مكان شائع لتسرّب المفاتيح
كل تغيير يحمل الرصيد الناتج عنه، يُقرأ السجل دون إعادة تشغيله.
عرض شرائح بعرض الشاشة، أضف شريحة لكل حملة
مخفي، الصفحة الرئيسية المركّبة استبدلت موضعه
حجم ما تفحصه المنصة في المرور الواحد، ارفعها مع نمو السوق
صورة في جهة ونص في الأخرى، مظهر تحريري
تغيّر السعر من :from إلى :to، بنسبة :percent%، عبر :source.
المراقبة: تعديل الإعدادات
المراقبة: قراءة السجلات
المراقبة: عرض اللوحات
المراقبة: عرض الأخطاء والتتبّعات
المراقبة: عرض البنية التحتية
المراقبة: عرض الأمان
عدم تحديد شيء يعني كل الواجهات، استخدم هذا فقط لإخفاء قسم عن تطبيق واحد
لا شيء لفعله، قد تكون الحادثة في تلك الحالة أصلًا.
لم تُسوَّ بعد، هذا ما ستكون عليه.
لم تختر قسم منتجات بعد، اختر واحدًا ليظهر هذا الجزء.
لا يوجد بانر مرتبط، استخدم الصورة بالأسفل
لم تختر بائعًا بعد، اختر واحدًا ليظهر هذا القسم.
عرض فلاش واحد فقط يمكن تفعيله، اختر عرضًا هنا لإظهار عرض مختلف
في وضع العملة الواحدة لا تُطبَّق أسعار الصرف في أي مكان، حتى حيث تكون مخزّنة
اختياري، تظهر في شريط التصنيفات الفرعية على المتجر
«اطلب خلال كذا ليُشحن اليوم»، عد تنازلي حتى وقت الإغلاق
اختر منتجين على الأقل، تُضاف إلى السلة معًا
البحث غير متاح، أعد المحاولة
أُلغي التحديد، تغيّرت الفلاتر
بعض النقاط لا تُرسَل مهما كانت الإعدادات: المال والهوية والحذف. هذه القائمة غير قابلة للضبط عمدًا
كشف حساب
وضع الاختبار، لا ينتقل أي مال
لم تعد هذه المهمة في قائمة الفاشلة، ربما عالجها شخص آخر.
لم تستجب خدمة العمليات. شاشات الطلبات والمخزون غير متأثرة، هذه الصفحة تجمّعها فقط.
حجز المنصة ضد استيلاء الحسابات، مدّته ما يعيد فريق المخاطر ضبطه بعد أي حادثة
سيطابق هذا :matched منتجًا، وهو أكثر من :cap المسموح بها في التشغيلة، لن يُطبَّق أي شيء.
غير منشور، لن يظهر
ماذا يعمل
عنوان الواجهة البرمجية
الرقم التسلسلي
القيمة الدقيقة التي تتوقعها واجهة التنفيذ للدفع عند الاستلام. غير موثّقة، انسخها من LogesTechs. تبقى طلبات الدفع عند الاستلام معلّقة ما دام الحقل فارغًا.
لا توجد مخططات للاستجابات، يجب التحقق من ربط الحقول مقابل استجابات حقيقية
مورّد دروب شيبينغ، تشحنه M5AZN إلى عميلك.
مستودع تورود بوينت، يحتفظ بمخزونك ويجهّز المنتج ويشحنه.
بانتظار تأكيد الحجز
متوقف، لا يوجد أي اتصال خارجي
قراءة فقط، أي تسجيل دخول وقراءات؛ لا يُكتب أي شيء لدى المزوّد
مباشر، الكتابة لدى المزوّدين مسموحة (تحكمها مفاتيح المزوّد)
مورّد دروب شيبينغ، يشحن إلى عميلك من مخزونه.
مستودع تنفيذ، يحتفظ بمخزونك ويجهّز الطلبات ويشحنها.
للعرض فقط، لا يُعلّم الطلب كمُسلَّم أبدًا
تم إنشاء سرّ ويب هوك، انسخ الروابط الآن
لم يُمكن الوصول إلى الكتالوج، فلا شيء معروف في الاتجاهين. لا يعني هذا أنه فارغ
غير مربوط، فلا يُرحَّل عنه شيء، والرفض يسمّيه.
محفوظ، اتركه فارغًا للإبقاء عليه
ماي فاتورة: السعودية
من فعل ماذا، لأي سجلّ، ومتى، إضافة فقط
أطفئه
العملة الجديدة أم القديمة
العملة الجديدة تحمل رمز القديمة نفسه. حدّد بأيهما كُتبت الأسعار، وبأيهما تحسب كل شركة دفع وشحن. لا يُحوَّل أي مبلغ.
الجميع يحسب بالعملة نفسها
لا يبدأ البيع هنا حتى يحسب الجميع بالعملة نفسها
الأسعار وتكاليف الشحن والحدود
حُفظ الاختيار، ولم يتغير أي مبلغ.
مطلوب دائمًا
فقط إذا احتاجته وسيلة الدفع
غير مطلوب
يُتحقق منه قبل إرسال الطلب أو بدء الدفع. ولا يُسأل عنه من حُفظ بريده من قبل.
هل هو مطلوب؟
لم يُحدَّد: كما كان من قبل
حُفظت قاعدة البريد الإلكتروني
اكتب بريدك الإلكتروني للمتابعة
البريد الإلكتروني غير صحيح. راجعه وحاول مرة أخرى.
لسوق آخر المسار نفسه
محامٍ في ذلك البلد
مستشار ضريبي في ذلك البلد
من له صلاحية اعتماد النصوص القانونية
المدير المالي
مدير العمليات
مدير المتجر
المدير التقني
يختلف عن المسودة ويبقى كما كُتب
مسودات أسواق جديدة
كل مبلغ بعملة هذا السوق، ولا يُحوَّل من عملة أخرى.
كل ما في المسودات موجود، ولا شيء يُضاف.
محافظات / مدن ستُضاف
جهّزه شخص أو فتحه أو أوقفه، فلا تغيّر المسودة فيه شيئًا.
أُخرج هذا السوق من الخدمة، والمسودة لا تعيده.
يمكن اختيار محافظاته ومدنه من قائمة
أضف المسودات
شحن مجاني ابتداءً من
أكبر شحن للمحفظة
أصغر شحن للمحفظة
أقل طلب
أماكن العنوان
كسور العملة
اللغة الأولى
الأسماء بكل لغة
أرقام الهاتف
الرمز البريدي
المنطقة الزمنية
لا شركة ولا ضريبة ولا سعر ولا سعر صرف ولا تكلفة شحن ولا حساب دفع. يُدخل كلًّا منها صاحب القرار فيه من صفحة إعداد السوق.
لم يُحدَّد بعد، فلا يوجد
راجع ما سيُضاف وما سيبقى قبل الحفظ. لا يُفتح أي سوق من هنا.
رموز الدخول تُرسل من حساب رسائل خاص به
أقل طلب والشحن المجاني والحدود
يبقى كما هو
عنوان استلام المرتجعات متفق عليه
مبلغ الشحن المجاني محدد
حُفظت مبالغ السوق
إعدادات الخادم تعرّفه مسبقًا
شركة الشحن حددت المدن التي تصلها وعدد الأيام
أُضيفت المسودات، ولم يُفتح أي سوق.
سجل الأسواق متوقف. فعّل البيع في عدة دول أولًا.
أقل طلب بعملته محدد
لا يستطيع النظام التحقق منه، فاسأل عنه
ما لا تتضمنه المسودة
سيُملأ الناقص
سيُضاف كمسودة
صاحب القرار
قرارات أخرى مطلوبة
يمكن فتح السوق بدونها، لكن يلزم من يقررها.
سيُملأ
جلب ما تغيّر في Odoo
إبلاغ Odoo بما حدث في المتجر
تحرير القطع التي حجزها Odoo لعمليات دفع انتهت
البحث عن مبيعات لم يُبلَّغ بها Odoo
قراءة الرفوف التي يعدّها Odoo
يُسأل Paymob عن الدفعة بهذا المفتاح. لا يُعرض المفتاح المحفوظ أبدًا، وترك الحقل فارغًا يبقيه كما هو
مفتاح API
مقارنة المتجر مع Odoo لكل شركة
البحث عن مبالغ لم تصل إلى Odoo
تحديد ضريبة ما بيع
كتابة مسودات المصروفات المتكررة
العناوين ومطابقة الشحن
ماذا تسمّي كل شركة شحن مدننا، والحالات القليلة التي تحتاج قرارك
دولة بهذا الحجم تُقارن بالأمر geography:compare
الدولة تبقى دولة
يمكن للعميل اختيار مكان من هذا المستوى
إذا لم يذكر المصدر العالمي أماكن مستوى ما، فملف منك يكمله
رفع ملف
تحدد معنى كل عمود وترى النتيجة قبل أن يتغير أي شيء
الاسم يحتاج إلى حروف، 200 على الأكثر
اكتب اسمًا أو رقم المكان
لا يمكن أن يتبع المكان نفسه
حدد هل المكان مشكوك فيه أم لم يعد مسكونًا
المكان يتبع مكانًا من مستوى أكبر
وجود المكان في الدليل لا يفتح سوقًا ولا شحنًا
أضف مكانًا هنا
أضف منطقة
أضف ترجمة أو اسمًا آخر
أضف الاسم
أضف المكان
رابط المصدر
كل الدول
حسب مستويات الدولة
العودة إلى البداية
العودة إلى المستويات الأصلية
ستُلغى المستويات التي كتبتها لهذه الدولة وتعود الأصلية. هل تتابع؟
استورد الأماكن
أعد المكان
سيعود المكان إلى الاستخدام والعرض. هل تتابع؟
استيراد العالم
ستُنزّل ملفات العالم كله وتدخل كل دولة وحدها. الدولة التي ستفقد أماكن كثيرة تنتظر قرارك. وما عدّلته بيدك يبقى. هل تتابع؟
تحديث الدولة
حسب المستوى
رمز الاتصال
قارن بينهما
استكمال المستويات الناقصة
يجلب الدول التي لم تُستورد، والقديمة التي ينقصها مستوى
تصحيح الاسم
الدول المستوردة
الدول المنتهية
دول ينقصها مستوى
الدول المجهزة
الدول التي تبيع فيها
هذه الأرقام تعني ما يذكره المصدر، لا أن كل أحياء الدولة موجودة
دليل الأماكن
كل دولة حتى قراها وأحيائها
يحتفظ المكان برقمه وعناوينه. وما تحدده ينتقل إلى الجديد.
قسّمه إلى مكانين
نزّل جدولًا فارغًا
الفارغ يعني اليوم
أول أسطر الملف
شكل الرمز البريدي
من أي يوم
استعادة الإصدار السابق
ستعود الدولة إلى الإصدار السابق. أرقام الأماكن تبقى، وما عدّلته بيدك يبقى. هل تتابع؟
راجعته وهو صحيح
الاستيراد والتغطية
ما في الدليل من كل دولة، وكيف يزيد
في العنوان
مشكوك فيه
هو نفسه مكان آخر
الترخيص يسمح لمتاجر أخرى باستخدامه
عناوينه تذهب إلى
احفظ المستوى
احفظ المستويات
ستتغير فورًا الأماكن التي يختارها العملاء في هذه الدولة. هل تتابع؟
احفظ الاسم
احفظ الموقع
انقله هناك
انقله تحت مكان آخر
المستوى والموقع على الخريطة
المستوى
مستويات العنوان
ماذا يسمّي الناس كل مستوى، وأيها يُطلب في العنوان
تغيّر شيء هنا في هذه الأثناء. راجع ما يرتبط بالمكان ثم أعد المحاولة.
راجعه شخص
أنشئ المكان الجديد
هل يختاره العميل
اختر مكانًا آخر مستخدمًا في الدولة نفسها
يبقى هذا الرقم للطلبات القديمة ويقود إلى المكان الباقي
لن يُعرض هذا المكان بعد الآن، وستقود عناوينه إلى الآخر. يمكنك إعادته. هل تتابع؟
ادمج المكانين
اسم المكان الجديد
لا يستخدمه أي عنوان محفوظ ولا شركة شحن بعد
كما يُكتب محليًا
لم يعد المصدر يذكره
لا يوجد مكان بهذا الاسم
جرّب كتابة أخرى، أو ابحث في الدولة كلها
لم يُقرأ أي سطر في الملف كمكان
لم يغيّره أحد بعد
لم يعد أحد يسكنه
لا مصدر موثوق يذكر كم عددها
لم تُستورد بعد
ليس في الملف
لا يُعرض للعملاء
غير مستخدم
يُقرأ الملف أولًا. لا يتغير شيء حتى تنشره.
لا شيء تحت هذا المكان بعد
أضف مكانًا هنا أو ارفع ملفًا بالأماكن
عن الملف كله
أقدم من نصف سنة
بأي شروط تستخدمه، مثل CC BY 4.0
حدد العمود الذي فيه الاسم
العمود الواحد له معنى واحد
يُقسّم المكان المستخدم فقط
افتح المكان
عدد السكان
المكان الذي يتبعه
الأماكن
مكان في الدليل
لم يعد مذكورًا
مُستبعد
أماكن تحته
الرموز البريدية
انشر
ستدخل الأماكن المعروضة هنا إلى الدليل. يمكنك استعادة الإصدار السابق. هل تتابع؟
أوقف المكان
لن يُعرض بعد الآن. العناوين والطلبات القديمة تحتفظ به، ويمكنك إعادته.
لن يستطيع العملاء اختيار هذا المكان. هل تتابع؟
اقرأ الملف
الإصدارات
ابحث عن دولة
ابحث بأي اسم
ابحث في
اعرض التالي
ملف JSON بهذا الحجم يحتاج كائنًا واحدًا في كل سطر
يتوقف العمل بعد الدولة الحالية. يمكنك استئنافه. هل تتابع؟
أوقف استخدام هذا الاسم
تعذّرت قراءة الملف المضغوط
يجب أن يحتوي الملف المضغوط على جدول واحد فقط
الملف المضغوط يحتوي على ملفات كثيرة جدًا
لا يمكن أن يكون يوم الدمج في المستقبل
الدليل ما زال فارغًا
استورد العالم مرة واحدة لتظهر الدول هنا
تعذّر حفظ الملف. حاول مرة أخرى.
يجب أن يكون ملف JSON قائمة كائنات
الملف فارغ
الملف كبير جدًا
الملف كبير جدًا بعد فك الضغط
هذه أولها
يجب أن يسمّي السطر الأول الأعمدة
احفظ الملف بترميز UTF-8 ثم ارفعه مرة أخرى
حُفظت مستويات الدولة
الاسم الذي يستخدمه أهله
يجب أن يكون المكان الأعلى مستخدمًا وفي الدولة نفسها
المكان الذي يبقى
أُضيف المكان
تغيّر المكان
استخدم الاسم نفسه في المرة القادمة لتُحدَّث الأماكن نفسها
تعذّرت قراءة الجدول
المصدر لا يذكر أيًا منها
في الجدول أعمدة كثيرة جدًا
في الجدول أسطر كثيرة جدًا. قسّم الملف.
يبدأ العمل خلال دقيقة
تُستورد هذه الدولة الآن. حاول بعد دقائق.
لم يعد هذا الملف هنا. ارفعه مرة أخرى.
اكتب اللغة بحرفين، مثل ar
هذا النوع من الملفات لا يُقرأ هنا
لن يُعثر على المكان بهذا الاسم، حتى بعد الاستيراد القادم. هل تتابع؟
لم يعد هذا الاسم موجودًا
لا يمكن دمج هذا المكان مع ذاك
لا يمكن إيقاف هذا المكان
هذا المكان ليس في الدليل
هذه الإحداثيات غير ممكنة
ملف هذا الإصدار لم يعد على الخادم
تقدّم هذا العمل في هذه الأثناء. راجعه مرة أخرى.
حرفان، مثل ar أو en
ارفع الملف
شاهد أماكنها
ينتقل فقط ما يتبع هذا المكان مباشرة
ما ينتقل إلى المكان الجديد
ما يرتبط به
ما هو موجود من الدولة
نوع الاسم
يتبعه
ينتقل معه كل ما يتبعه
معنى الأعمدة
الفرق بين الإصدارين
مُستبعد من هذا الإصدار
يُستخدم حين لا يذكره السطر
مصدره
من أعدّ الملف
ماذا يقول كل عمود
كتبه المتجر
باسم عربي
باسم إنجليزي
برمز بريدي
معروض للعملاء
اسم مكرر في المكان نفسه
بلا إحداثيات
محافظة
مركز
مركز أصغر
أصغر تقسيم
نطاق
مدينة أو قرية
اختياري
لا يُطلب
ترجمة
بحروف أخرى
كتابة أخرى
اسم قديم
الاسم الدارج
مستخدم
لم يعد مسكونًا
مدموج
أُضيف اسم
أوقف اسم
صُحح الاسم
نُقل تحت مكان آخر
تغيّر المستوى
تغيّرت الإحداثيات
دُمج في مكان آخر
ضمّ مكانًا آخر
قُسّم
راجعه شخص
حدّثه استيراد
لم يعد المصدر يذكره
استيراد العالم
تحديث دولة
استكمال المستويات الناقصة
ملف مرفوع
استعادة الإصدار السابق
يبدأ بعد قليل
تنزيل وترتيب
قيد الإدخال
مقروء وغير منشور
مستخدم
استُبدل
ستختفي أماكن كثيرة. راجع الأرقام قبل النشر.
لا يوجد في الملف أماكن لهذه الدولة، فلن يتغير شيء
لم تدخل هذه الدولة. وما كان قبلها باقٍ. استأنف العمل.
دول لم تدخل:
لم يكتمل العمل. وما كان قبله باقٍ. استأنفه.
لا توجد دولة تحتاج إلى استكمال الآن
بلا اسم
دولة غير معروفة
مستوى غير معروف
إحداثيات غير ممكنة
المكان الأعلى غير موجود
أكثر من مكان أعلى يطابق
لم يُذكر المكان الأعلى
رقمنا غير معروف
الدولة ليست في الدليل بعد
السجل نفسه موجود في دولة أخرى
نقله المصدر وهو مستخدم
المكان المرتبط به لم يعد موجودًا
ليس مكانًا
أماكن يتبع بعضها بعضًا
الاطلاع على دليل الأماكن
تعديل الأماكن وأسمائها
استيراد الدول واستعادتها
ينفذ عمليات الاستيراد المطلوبة في دليل الأماكن
يبحث كل شهر عن أماكن أحدث
دليل الأماكن
كل الدول حتى القرى والأحياء، على خادمك. لا يفتح سوقًا ولا شحنًا.
أماكن أحدث كل شهر
ينزّل أماكن العالم مرة كل شهر ويُدخل ما تغيّر. الدولة التي ستفقد أماكن كثيرة تنتظر قرارك.
الرقم في المصدر
رقم المكان الأعلى
الرقم في هذا الدليل
رقم الأعلى في هذا الدليل
المستوى
الاسم العربي
الاسم الإنجليزي
أسماء أخرى
خط العرض
خط الطول
عدد السكان
الرموز البريدية
دليل العالم
الاستيراد والتغطية
شركات الشحن
المطابقة
تحتاج قراري
طلبات متأثرة
محاكاة
سجل القرارات
ينطبق هذا على
حساب حقيقي
حساب تجريبي
لم تُضف أي شركة شحن هنا بعد
اختر شركة شحن مربوطة ودولة، ثم تُقرأ قائمة مدنها في الخلفية.
اختر شركة شحن
أماكن تحتاج قرارًا
طلبات متوقفة بسببها
لا يوجد طلب ولا عنوان محفوظ يحتاج مكانًا هنا بعد، فلا يوجد ما يُقاس.
حُسم تلقائيًا
الأماكن المطلوبة
القراءة الأخيرة للقائمة لم تكتمل.
لم يُربط شيء ولم يُحذف شيء بسببها، وما زالت آخر قائمة كاملة مستخدمة. ستُعاد القراءة تلقائيًا.
عرض القراءة
لا شيء يحتاج قرارك
كل مكان يحتاجه طلب أو عنوان محفوظ تم حسمه.
قائمة هذه الشركة لم تكتمل بعد
لا تظهر الأسئلة إلا بعد قراءة قائمة كاملة مرة واحدة.
اتخذ القرار
قد يُقصد أكثر من مكان
غير موجود في قائمة الشركة
لا يوجد في قائمة الشركة شيء بهذا الاسم. ابحث فيها عن كتابة أخرى، أو حدّد أنها لا تخدم هذا المكان.
يتعارض مع رابط قائم أو مع منطقته
أُوقف الرابط لأن شيئًا تغيّر
رقمه لديهم
رقمه لدينا
لا يوجد، يُستخدم الاسم
يتبع
يوصلون إليه
نعم
لم يُذكر
آخر ظهور في القائمة
الاسم نفسه
الاسم مشابه فقط
المنطقة نفسها
المنطقة غير مذكورة
المنطقة غير معروفة
منطقة أخرى
الشركة لا تسمح باختيار هذا المكان
مربوط بمكان آخر لدينا
رُفض سابقًا
لكل طلب إلى هذا المكان، الآن ولاحقًا.
أسماء أخرى
غير مربوط بعد
القرار لا يرسل أي شحنة. الطلبات المنتظرة تعود إلى مسارها المعتاد بموافقاته.
تراجع عن آخر قرار
هل تريد التراجع عن آخر قرار لهذا المكان؟ سيعود ما كان قبله.
لا يوصلون إليه
هل تؤكد أن هذه الشركة لا توصل إلى هذا المكان؟
اسم آخر تستخدمه هذه الشركة له
احفظ الاسم
أماكننا
أماكن
ابحث في قائمة الشركة
الاسم أو الرقم
القائمة كاملة
افتح ما يتبعه
عرض المزيد
لا يوجد طلب متوقف بسبب مكان
إذا توقف طلب لأن الشركة لا تعرف مدينته، فسيظهر هنا.
بعد القرار تكمل هذه الطلبات طريقها وحدها، بالفحوص والموافقات المعتادة نفسها. لا تُرسل أي شحنة من هذه الصفحة.
طلبات يحلها قرار واحد
لم نتعرف على المدينة
المكتوب لا يطابق أي مدينة لدينا، أو يطابق أكثر من مدينة. صحّحه في عنوان الطلب.
يوصل إليه
لا يوصل إليه
يحتاج قرارًا
التغطية غير معروفة
غير مستخدم
تأخذ الاسم كما هو، فلا حاجة إلى ربط
أماكن مختلفة قُرئت
العدد الذي تعلنه الشركة
رُبطت يدويًا
تحتاج قرارًا
روابط موقوفة
متعارضة
لا يوصل إليها
تغطيتها غير معروفة
طلبات منتظرة
اقرأ القائمة الآن
أوقف الاستخدام
هل تريد إيقاف استخدام هذه القائمة؟ تبقى روابطها محفوظة إلى أن تعيد تشغيلها.
هل تريد استخدام هذه القائمة مجددًا بروابطها السابقة؟
استخدمها
لا توجد شركة مربوطة تقدّم قائمة أماكن
اربط شركة شحن أولًا. الشركة التي تأخذ اسم المدينة لا تحتاج شيئًا هنا.
يمكن إضافتها
الإضافة تقرأ قائمة الأماكن فقط. لا تفتح دولة ولا ترسل شيئًا.
إلى دولة
حرفان، إن كان ذلك مهمًا
كما يكتبها العميل
يعرض ما سيُرسل إلى كل شركة. لا يُرسل شيء ولا تُسأل أي شركة.
حسب الجدول الرسمي
الوحيد بهذا الاسم والمنطقة
حسب اسم آخر معتمد
الخاصية متوقفة
هذه الشركة غير مستخدمة هنا
تأخذ الاسم، فلا حاجة إلى ربط
ليس من أماكن هذه الدولة في قائمتنا
الشركة تحتاج المدينة لا المنطقة فقط
غير مربوط بعد
ينتظر قرارًا
قررتم أنهم لا يوصلون إليه
الشركة تقول إنها لا توصل إليه
لا تذكر الشركة إن كانت توصل إليه
لم تعد الشركة تذكره في قائمتها
لم تعد الشركة تسمح باختياره
أعطته الشركة رقمًا آخر
الرقم صار لمكان آخر
نُقل إلى منطقة أخرى
استُبدل الحساب بحساب آخر
لم يُتخذ أي قرار بعد
شركة الشحن
أُضيف اسم آخر
تغيّر الحساب فأُوقفت روابطه
أُضيفت شركة
أُوقف استخدام شركة
رُبط تلقائيًا
أُوقف رابط
تم التراجع عن قرار
اعتُمد رابط
رُفض رابط
أُلغي استخدام رابط
حُدد أنه لا يوصل إليه
أُضيفت، وستُقرأ قائمتها في الخلفية.
أُوقف استخدامها، وروابطها محفوظة.
تُقرأ القائمة في الخلفية، عادةً خلال دقائق.
حُفظ قرارك
اتخذ شخص آخر قرارًا لهذا المكان بعد أن فتحت الصفحة. راجعه مجددًا قبل أن تقرر.
لا يوجد قرار للتراجع عنه
لا يوصل إليه
هذه الشركة لا توصل إلى هناك
توقفت في المنتصف
لا تذكر الشركة شيئًا
تُقرأ الآن
لم تتأكد نهاية القائمة
القائمة أطول من الحد المسموح لقراءتها
وصلت الصفحة نفسها مرتين
لم تنتهِ القراءة في الوقت المحدد
تغيّر العدد المعلن أثناء القراءة
وصلت أماكن أقل من العدد المعلن
رقم واحد لمكانين
القائمة أقصر بكثير من السابق
العناوين ومطابقة الشحن
تُربط مدن كل شركة شحن بمدننا تلقائيًا حيث يكون الأمر مؤكدًا، ولا تُسأل إلا عن الباقي، مرة واحدة لكل مكان
قراءة مدن شركات الشحن
الإمارة
المحافظة
البلدية
الولاية
المنطقة السكنية
المركز أو المدينة
المنطقة أو المدينة
تعذّر تحميل القائمة. تحقق من اتصالك.
لم نجد مكانًا بهذا الاسم.
قائمة هذا المكان ليست جاهزة بعد. اكتب الاسم بنفسك.
لا يوجد ما تختاره هنا بعد هذا.
عرض أماكن أخرى
اختر الخانة التي قبلها أولًا
لم يعد هذا المكان متاحًا. اختر مكانًا آخر.
اختر المدينة التي تتبعها منطقتك، واكتب اسم المنطقة في خانة الحي.
اكتب اسم مدينتك أو منطقتك في خانتها.
الرمز البريدي في هذا البلد له شكل آخر. تأكد منه.
ابحث عن مدينتك أو منطقتك
اكتب اسمها بالعربية أو الإنجليزية
منطقتي ليست في القائمة
اسم المنطقة الناقصة
أخبر المتجر أنها ناقصة
شكرًا لك. سجّلنا الاسم وسنراجعه.
اكتب اسم المكان فقط، بلا أرقام ولا شارع.
هذا المكان ليس في البلد المختار. اختره من جديد.
لا نستطيع تأكيد التوصيل إلى هذه المنطقة بعد. لم يُخصم منك أي مبلغ. اختر عنوانًا آخر أو تواصل معنا.
لا نعرف هل يوصّل الناقل إلى هذا العنوان. لم يُخصم منك أي مبلغ. راجع المدينة أو اختر عنوانًا آخر أو تواصل معنا.
هذا الطلب أثقل مما يقبله الناقل في شحنة واحدة. لم يُخصم منك أي مبلغ. اطلب عددًا أقل أو تواصل معنا.
بلدان ليس لنا فيها متجر
البلد الذي لا متجر لنا فيه يُسعَّر بعملة المتجر المرسِل
ما يستطيعه العنوان
لكل قدرة مفتاحها الخاص، وكلها تبدأ مغلقة.
المتجر الذي مفتاحه مغلق يعمل كما كان من قبل.
اطلب العنوان كما هو في بلده
يختار العميل البلد أولًا ثم مناطقه ومدنه، مع بحث سريع.
التوصيل إلى بلد ليس لنا فيه متجر
يتيح لك فتح مسار إلى بلد كهذا من صفحات الشحن. تشغيله وحده لا يفتح أي مسار.
اسمح للعملاء بذكر منطقة ناقصة
يُحفظ اسم المكان فقط، ولا يُحفظ من كتبه.
تأكد أن شركة الشحن تصل إلى العنوان قبل الدفع
لا يُخصم شيء إن تعذر تأكيد التوصيل إلى المكان، ويُعاد التأكد قبل إرسال الطرد.
ينتظر تشغيل وضع العنوان
ينتظر تشغيل نموذج عنوان البلد
حُفظت المفاتيح.
أماكن لم يجدها العملاء
انظر إلى الاسم ثم أضفه إلى القوائم أو ارفضه. وضع العلامة هنا لا يغيّر أي قائمة.
بانتظار النظر
أُضيف إلى القوائم
أعد النظر فيه
أضفته
حُفظ قرارك.
لا أسماء هنا
عندما لا يجد عميل منطقته ويذكرها، تظهر هنا.
يقع في
مرات ذكره
يجري تجديد الاتصال مع أوتو. حاول بعد دقيقة
لم يُحفظ رمز التجديد لحساب أوتو هذا بعد
لم تقبل أوتو رمز التجديد لهذا الحساب
تغيّر الحساب أثناء تسجيل الدخول. حاول مرة أخرى
باقة هذا الحساب في أوتو لا تشمل هذه الخدمة
طلبت أوتو تقليل عدد الطلبات. سنسألها مرة أخرى بعد قليل
هذه الخدمة مغلقة في حساب أوتو
أوتو لا ترد الآن
أوتو تعرف هذا الحساب وترد عليه
فعلي
قراءة بيانات الحساب
قراءة المستودعات والعلامات وشركات التوصيل والطلبات من أوتو
ربط المدن
قراءة مدن أوتو والأماكن التي توصل إليها شركاتها
طلب الأسعار
السؤال عن تكلفة كل شركة وموعد توصيلها
إرسال الطلبات
تسجيل طلب المتجر لدى أوتو
حجز الشحنات
طلب شركة توصيل لتستلم وتوصل. لهذا تكلفة
طباعة البوالص
جلب بوليصة شحنة محجوزة من قبل
متابعة الشحنات
السؤال عن مكان الشحنة وقراءة إشعارات أوتو
الإلغاء
طلب إلغاء شحنة أو طلب من أوتو
طلب استلام البضاعة من العميل
بضاعة محفوظة في مستودع تديره أوتو
كتابة المخزون
تغيير الكميات المسجلة لدى أوتو
قراءة المبالغ المحصلة
قراءة ما حُصّل وما خُصم وما حُوّل
ما زالت هناك شحنة قائمة لهذا الطلب في OTO، لذلك لم تُحجز شحنة ثانية
مدينة هذا العنوان غير مربوطة بمدينة في OTO. اخترها من القائمة
بلد صنع هذا المنتج غير مسجل
الشحنة إلى بلد آخر تحتاج إلى وصف البضاعة وقيمتها وعملة القيمة
لم يعطِ OTO سعرًا لهذه الشحنة
لا توجد شركة توصيل من الشركات المسموحة تستطيع أخذ هذه الشحنة
الدفع عند الاستلام غير ممكن لشحنة إلى بلد آخر
لا يوجد سعر متغير ينتظر موافقتك هنا
لا توجد قاعدة تسمح بشركة توصيل لهذه الشحنة بعد
لم يبق في هذه الشحنة ما يمكن إرجاعه
كل ما ترسله أنت من هذا الطلب موجود بالفعل في شحنة
لا يمكن إرجاع شحنة قبل تسليمها
لا يمكن استبدال شحنة إلا إذا سُلّمت أو عادت أو كانت تحتاج إلى متابعة
هذا الحساب في وضع التجربة فقط، لذلك لم يُرسل شيء إلى OTO
تغيّر الطلب في هذه الأثناء. راجعه مرة أخرى قبل الإرسال
هذا الطلب غير جاهز للإرسال: راجع حالته ودفعته
مكان الاستلام هذا غير مستخدم
ارتفع سعر شركة التوصيل قبل إرسال الشحنة. اقبل السعر الجديد أو اختر شركة أخرى. لا يدفع العميل شيئًا إضافيًا
هذا الطلب منتهٍ بالفعل
البيع من نقطة البيع لا يُشحن
هذا الطلب عند شركة توصيل أخرى بالفعل
هذا الطلب جاء من قناة بيع ويُشحن بالطريقة التي تطلبها القناة
يظهر الطلب في OTO ولا تظهر له شحنة بعد
عقدك الخاص يقدم الخدمة نفسها
لا تبقى هذه الكمية من هذا الصنف
قواعدك لا تسمح بشركة التوصيل هذه
لم يؤكد أحد أن شركة التوصيل هذه تقبل هذا النوع من البضائع
أنت تشحن مع هذه الشركة مباشرة وليس عبر OTO
شركة التوصيل هذه لا تحصّل هذا المبلغ نقدًا
قيمة هذه الشحنة أعلى مما تقبله شركة التوصيل
هذا الرقم يخص طلبًا آخر في OTO. ضع لهذا المتجر بادئة خاصة به
لم يعد هذا العرض متاحًا لهذه الشحنة. اختر من جديد
لا توجد خطة لهذه الشحنة في OTO
هذا السعر بعملة غير عملة الطلب
طُلب هذا من قبل ويجري التحقق منه
لم ترد شركة التوصيل بعد. ستُعاد محاولة الإلغاء تلقائيًا
وزن هذا المنتج غير مسجل. اكتبه في المنتج أو أدخل وزن الشحنة
منصة شحن، ترسل بضاعتك أنت مع شركات التوصيل المربوطة بها.
مدة صلاحية السعر
توقيع رسالة الطلب الجديد
ما يشمله توقيع رسالة خطأ الشحنة
شكل الرد الذي يعرض عدة مرتجعات
حُفظت الإعدادات
حسابات OTO
لا يوجد حساب OTO بعد
أضف حسابًا في الأسفل. يبقى مغلقًا حتى تفتحه بنفسك
إضافة حساب
إضافة الحساب لا تتصل بـ OTO ولا ترسل شيئًا
تجريبي أو فعلي
لا يمكن تغيير هذا لاحقًا. الحساب التجريبي لا يرسل طردًا حقيقيًا أبدًا
حرفان: البلد الذي فُتح فيه الحساب
الباقة غير معروفة بعد
الربط
شركات الشحن
المدن
البوالص والمرتجعات
الرسائل والأخطاء
لم يُفحص هذا الحساب بعد
ما دام مغلقًا لا يُطلب من OTO أي شيء لهذا الحساب
رمز التجديد
من صفحة الربط البرمجي في حساب OTO. يُحفظ مشفّرًا ولا يظهر مرة أخرى
مفتاح توقيع الرسائل
المفتاح نفسه الذي تعطيه لـ OTO. تُرفض كل رسالة بلا توقيعه
كلمة إضافية في ترويسة الرسالة
فقط إن وضعت واحدة في OTO
حذف هذا المفتاح
ما المسموح له
كل خيار مستقل، وكلها تبدأ مغلقة
طريقة الحجز
طريقة واحدة فقط حتى لا يُحجز الطرد مرتين
الطلب أولًا ثم الشحنة
الشحنة مع الطلب في خطوة واحدة
حروف قبل رقم الطلب
تميّز أرقام متجرين في حساب OTO واحد
عقود من
أسعار OTO نفسها، أو عقدك مع شركة الشحن
العقد
عقد OTO
عقدك الخاص
دقائق الاحتفاظ بالسعر
بعدها يُطلب السعر من جديد قبل إنشاء الطرد
معامل الحجم
الطول × العرض × الارتفاع بالسنتيمتر مقسومًا على هذا الرقم هو الوزن الحجمي
من يستخدم هذا الحساب
اترك السطر فارغًا إن لم يكن مهمًا
الشركات
رموز أماكن الاستلام
العلامات التجارية
الفروع
الخدمات
ضع فاصلة بين القيم
يحتاج إعدادًا
يحتاج باقة أعلى
لم يُجرَّب بعد
لا يُستخدم هنا
بدءًا من باقة
عناوين استقبال رسائل OTO
انسخ كل عنوان إلى حسابك في OTO
جلب المستودعات من OTO
عدد المستودعات التي جُلبت:
لا يوجد مستودع للإرسال منه بعد
اجلبها من OTO ثم اختر ما ترسل منه
افتح مستودعات الحساب وفعّل ما ترسل منه
لم يعد في قائمة OTO
الإرسال من هنا
مستودعنا
غير مربوط
كيف تخرج البضاعة
من مستودعنا
يرسله الفرع
يستلمه العميل من الفرع
من مستودع خارجي متعاقد معه
عبر نظام إدارة المستودع
ساعات العمل
شركات الشحن المسموحة
تُطبَّق أدق قاعدة تناسب الطرد. وبدون قاعدة لا تُعرض أي شركة
لا توجد قاعدة بعد
أضف قاعدة تحدد من يحمل طرودك
تنطبق على
كل الطرود
رقم المتجر
اتركه فارغًا لكل المتاجر
الإرسال من
الإرسال إلى
حرفا البلد، أو فارغ للكل
إضافة قاعدة
شركة الشحن
شركات الشحن
كما تكتبها OTO، بترتيب تفضيلك
ما عُرض حتى الآن
شركات تتعامل معها مباشرة
لا تُعرض مرة ثانية عبر OTO
أيها أولًا
الأرخص
الأسرع
ترتيبي الخاص
العطور
السوائل
البخاخات
مستحضرات التجميل
لا تُعطى هذه البضائع إلا لشركة تذكرها هنا
الفئات من هذا النوع
الشركات التي تنقلها
اسأل شركة الشحن أولًا. الفراغ يعني أن لا أحد ينقلها
وجود المدينة في القائمة لا يعني أن التوصيل إليها متاح
عدد المدن التي جُلبت:
لم تُجلب أي مدن بعد
البوالص
اختر حتى 25 طردًا. الطباعة لا تنشئ شحنة جديدة
تعمل هذه الروابط لوقت قصير. اطلبها من جديد إذا انتهت
لا توجد طرود محجوزة للطباعة
جلب البوالص
لا توجد مرتجعات بعد
طُلب ولم يصل رد بعد
حُجز الإرجاع
رُفض الإرجاع
تحققت في OTO: لم يُنشأ
رسائل OTO
لا توجد رسائل بعد
بانتظار المعالجة
حُفظت لصفحات الأموال
حُدّث الإرجاع
ليس من طلباتنا
الطلب غير موجود هنا
طلبنا نحن، لا جديد
ما زال الإرسال قيد التحقق
حالة غير معروفة هنا
حُدّثت الحالة
لم تؤكد OTO الرفض
رفضت شركة الشحن الطرد
طرود لم يتأكد إرسالها
طرود رفضتها شركة الشحن
طرود ارتفع سعرها
طرود تنتظر أن ترسلها
مرتجعات بلا رد
رسائل تعذرت معالجتها
حسابات فيها خطأ
تجهيز طرد عبر OTO
تجهيز طرد بديل
من أين
الإرسال من
ما الذي في الطرد
ما يبقى يكون لطرد آخر
المتبقي للإرسال
الوزن بالكيلوغرام
اتركه فارغًا لاستخدام أوزان المنتجات
المقاس بالسنتيمتر
الثلاثة معًا أو لا شيء
الطول
الارتفاع
عدد الصناديق
إلى أين
المدينة لدى OTO
اختر فقط إذا كانت المدينة المربوطة ناقصة أو خاطئة
المدينة المربوطة
للإرسال إلى بلد آخر فقط
تقرؤه الجمارك. اكتب الحقيقة
وصف المحتوى
عرض الأسعار
تحديث العرض
تظهر العروض هنا
عرضها لا يحجز شيئًا
هذا ما سيُرسل
السعر صالح حتى
هذا الحساب في وضع التجربة. لا يصل شيء إلى OTO
الموعد المتوقع
آخر وقت للاستلام
التكلفة
هذا ما تدفعه أنت لشركة الشحن. ما يدفعه العميل لا يتغير
إنشاء هذا الطرد
المستبعدة
الطرد جاهز. راجعه ثم أرسله من هذه الصفحة
ارتفع السعر أثناء المراجعة. اعرض الأسعار من جديد
عبر OTO
رقم الطلب في OTO
رقم الشحنة
بديل عن طرد آخر. افتحه
قبول هذا السعر
رفضت شركة الشحن هذا الطرد. اختر عرضًا آخر
الحجز بهذا العرض
إرجاع البضاعة
تستلمها شركة الشحن من العميل. لهذا تكلفة ولا يعيد المبلغ تلقائيًا
الإرجاع إلى
الوصول إلى OTO
قراءة بيانات الحساب
عرض الطلبات
البحث عن طلب
قراءة حالة الطرد
قراءة سجل الطرد
قراءة المستودعات
قراءة العلامات التجارية
قراءة شركات الشحن
قراءة فروع شركات الشحن
قراءة المدن
قراءة مدن التوصيل
قراءة مدن الاستلام
التحقق من عنوان محدد
أسعار عقود OTO
أسعار عقودك الخاصة
أسعار طلب موجود هناك
عرض خيارات التوصيل
أوقات توصيل للاختيار
إرسال طلب
تعديل طلب
حجز شحنة
إلغاء شحنة
طباعة بوليصة
طلب إرجاع
البحث عن إرجاع
قراءة حركات الرصيد
قراءة رسوم الشحنات
قراءة المبالغ المحصلة
شراء رصيد
سحب المبالغ المحصلة
تفعيل عقد شركة شحن
البحث بالعنوان الوطني المختصر
طرود لم تؤكدها شركة الشحن منذ ساعات
يوجد صندوق بهذا الاسم من قبل.
يحتاج الكرتون إلى باركود خاص به، غير باركود القطعة.
آخر تعديل لهذه الكمية لم يصل رده بعد. اقرأ المخزون أولًا.
يُبرم العقد مع الشركة الأخرى خارج هذه الصفحة، وهنا تُكتب بياناته فقط.
لا تكون الكمية أقل من صفر.
تظهر قائمة الأسعار للمقارنة فقط، ولا تُسجَّل تكلفة.
رقم قديم
يوجد منتج آخر بنفس رمز SKU.
حسب إعداد الحساب
لم يصل رد بعد
اسأل قائمة الأسعار
أخبر المستودع بقدومها
اعرض ما ينتظر
الطلب لا يعني الوصول. عدّ البضاعة عند وصولها.
التشغيلات المستلمة، الأقرب انتهاءً أولًا
صناديق الشحن
الفروع التي يتوفر فيها المنتج
مرتجع لم يُفحص
طُلب ولم يصل رد
غير مطابق
بحاجة إلى مراجعة
الكراتين والعبوات
نقد الدفع عند الاستلام
نقد تقول إنها حصّلته
نُقل إلى رصيدك لديها
تحويل إلى حسابك البنكي
خُصم
رمزه لدى شركة الشحن
قارن بإجمالي الحساب
مكتوب ولم يُثبت
مُثبت
رقم العقد
العقد مع المستودع
عدد شركة الشحن
عددنا نحن
تعديلات لم يصل ردها
(العملة غير مذكورة)
لمن البضاعة في المستودع المتعاقد معه
للدفاتر المحاسبية. يُحفظ اختيارك ويظهر، ولا يُسجَّل به أي مخزون.
شركتنا
شركة المستودع
الضريبة في رسوم المحفظة
تُكتب بجانب كل تكلفة تُسجَّل من الآن. ويبقى المبلغ كما خُصم.
شاملة الضريبة
غير شاملة الضريبة
لا ضريبة عليها
من يُدخل فواتير التخزين والتغليف الشهرية
لا تصل عبر الربط. تُدخل من التكاليف التشغيلية، ثم الفواتير.
المحاسب
موظف المستودع
لا توجد فواتير كهذه
عملة الحساب
تسجيل ما خُصم كتكلفة
إنشاء المنتجات والصناديق لديها
مطابقة المنتجات
الاستلام من الفرع
قراءة الرسوم والتحويلات
قراءة المخزون
إرسال بضاعة إلى مستودعها
تعديل المخزون لديها
كل شيء متوقف حتى تشغّله.
اليوم المتوقع
توقعها
ضع لهذا المنتج رمز SKU خاصًا به أولًا.
خارجة
لا تُرسل البضاعة إليه إلا بعد هذا.
الأماكن والمنتجات والمخزون والمال
الارتفاع (سم)
في الأماكن
موجود في القائمة من قبل. طابقه بدلًا من إنشائه.
تمت مطابقته أو طلبه من قبل.
جُمع
تنقل شحناتك فقط، ومخزونك يبقى كما هو.
تم التعديل لديها
لم يتم التعديل لديها
قائمة شحناتها تقول
لم تُقرأ قائمتها بعد
الأماكن
تُحجز قطعها مرة واحدة، وفقط إذا توفرت كلها.
محفوظة هنا ولا تُرسل إلى شركة الشحن.
الطول (سم)
سطر كشف البنك
إنشاء منتج لديها
أنشئه لديها
أضف هذا الصندوق لديها
طابق هذا المنتج بقائمة شركة الشحن أولًا.
المطابقة متوقفة لهذا الحساب.
اسمه لديها
لا يتوفر في أي من فروعك هناك.
لا توجد بيانات تحصيل بعد
لا توجد رسوم لهذه الأيام
لا يوجد مكان بعد
لا يوجد مكان في هذا الحساب يخزّن بضاعتك
لم يُطابَق أي منتج بعد
لا يوجد منتج واحد محدد في المتجر بهذا الرمز SKU.
غير صالح للبيع
رقم الشحنة
منها غير صالح
في الطريق إليه
منتج له وضع مختلف
سطر البنك للتحويلات البنكية فقط.
تتم المطابقة تلقائيًا عند تطابق SKU فقط، ولا يكفي تشابه الاسم أبدًا.
فقط ما لا يوجد في قائمتها
فقط حيث تخزّن شركة الشحن بضاعتك
طلبات تنتظر التغليف هناك
منتجاتنا مقابل قائمتها
مستودعنا
عدد القطع فيه
مستودع شركة أخرى بعقد
مستودعنا، للشحن فقط
فرع يستلم منه العميل
فرع يرسل الشحنات
مستودع على نظام شركة الشحن
أماكن خروج البضاعة
قائمة الأسعار
السعر المُرسل إليها
احجز قطعها
محجوز للطلبات
شحن رصيد محفظتها (ليس تكلفة)
اقرأ قائمتها وطابق
اقرأ مخزونها
اقرأ قائمتها أولًا، فقد يكون المنتج موجودًا.
اقرأ هذه الأيام
قراءة الرسوم متوقفة لهذا الحساب.
متاح للبيع
المرجع في البنك
أرسل شحنة من هنا
رمز SKU لديها
رمز SKU في متجرنا
ما زال لدى الشركة حسب أرقامها
تحصيل النقد من العميل لا يعني أنه حُوّل إليك.
الضريبة المُرسلة إليها
عدّلها لديها
البنك يقول
لم يصل رد صالح من شركة الشحن
لا تخزّن بضاعتك هنا
لا تُبلَّغ شركة الشحن بالتشغيلة التي تُرسل أولًا.
بلا مكان محدد حسب أرقامها
الشركة تقول
الشركة تقول إنه غير متوفر
الشركة تقول إنه متوفر
غير معروف بعد. اقرأ مخزونًا لتعرف.
لم تؤكد شركة الشحن أن هذا الحساب لديه نظام مستودعات.
عقد هذا المكان لا يشمل اليوم.
عقد هذا المكان مكتوب ولم يُثبت بعد.
عدد شركة الشحن هو المعتمد هنا، لذلك لا يُرسل عددنا.
العدد في هذا المكان
غير موجود في القائمة.
القائمة أطول من أن تُقرأ دفعة واحدة. اختر أيامًا أقل.
لا يوجد هذا الرمز SKU في قائمتها.
المنتجات في قائمتها
السطور المقروءة
الشركة الأخرى
المنتجات المقروءة
القطع غير الصالحة جزء مما وصل، فلا يمكن أن تزيد عليه.
أُخرجت القطع غير الصالحة
حُجزت قطع هذه الشحنة هنا.
إجمالي الحساب مقابل الأماكن
لا يوجد فرق لإغلاقه.
ليسا المنتج نفسه
لا تُرسل مرة أخرى تلقائيًا. اقرأ المخزون أو اكتب ما حدث.
الرقمان متطابقان.
شركة الشحن هذه لا تعرض رسومها هنا.
شركة الشحن هذه لا تخزّن بضاعة.
شركة الشحن هذه غير معرّفة هنا.
تمت تسوية هذا من قبل.
هذا متوقف لهذا الحساب.
احفظ العدد
سطر البنك هذا مرتبط بتحويل آخر.
هذا الطلب لا ينتظر التغليف هنا.
هذا النوع من الأماكن لا عقد له.
لا يتوفر في هذا المكان ما يكفي من كل المنتجات، لذلك لم يُحجز شيء.
هذا المكان لا يخزّن بضاعتك.
لا يمكن تخزين هذا المنتج لدى شركة شحن.
هذا الرمز SKU مطابق لمنتج آخر.
القطع التي وصلت
نظام المستودعات لهذا الحساب
رقم البوليصة
الوزن (كجم)
تكلفة كل شحنة
نوع كل مكان، وعدد مَن هو المعتمد فيه
ما الذي يثبت سبب الفرق
فيمَ يُستخدم هذا الحساب
نوع المكان
أين يُحفظ العقد الموقّع
الحساب كله
عدد مَن هو المعتمد
العرض (سم)
لا توجد شحنة مطابقة لدينا
بدونها تظهر الرسوم التي لا عملة لها ولا تُسجَّل.
أضف مكانًا
اكتب منتجًا واحدًا على الأقل وعدد قطعه.
اكتب إثباته
اكتب الرموز التي أعطتها شركة الشحن لأماكنك.
اكتب ما عُدّ من كل منتج.
اكتب مع مَن عقد هذا المستودع ورقمه.
لا يوجد هذا الحساب في المتجر.
الدفع عند الاستلام غير متاح لهذه المنتجات. اختر طريقة دفع أخرى.
سعر الشحن إلى هذا العنوان مختلف. راجع المجموع الجديد ثم ادفع.
سطور لا توضّح الشركة معناها
قراءة قائمة منتجاتها
إنشاء منتج لديها
إضافة مقاس صندوق لديها
قراءة مخزون مستودع
قراءة إجمالي المخزون
تعديل المخزون لديها
إبلاغ المستودع ببضاعة قادمة
عرض الطلبات المطلوب تغليفها
الإبلاغ عن تغليف طلب
البحث عن فروع يتوفر فيها منتج
قراءة السعر المتوقع لشحنة
الناقص
آخر استيراد
الأسماء بلغات أخرى
كل الدول الأخرى
لا تُنفّذ المعادلات الموجودة في الملف
جدول أماكن لدليل العالم
العميل يختار شركة التوصيل
عرض ثلاث طرق مسموحة على الأكثر عند الدفع. ما يدفعه العميل لا يتغير. يحتاج أيضا إلى حساب فعلي وقاعدة ترتيبها اختيار العميل
العميل يحدد وقتا مناسبا
عرض الأوقات التي تذكرها OTO. الوقت رغبة وليس وعدا، ويرسل مع الطلب
العميل يستلم من فرع شركة التوصيل
عرض الخدمات التي تنتهي في فرع أو خزانة استلام، مع أماكنها في المدينة. شركة التوصيل هي التي تحدد المكان
اختيار العميل
ما اختاره العميل غير متاح الآن. اختر شركة التوصيل بنفسك
اختار العميل
طريقة التوصيل هذه لم تعد متاحة. اختر من جديد
كيف تحب أن يصلك طلبك؟
سعر التوصيل لا يتغير
المتجر يختار لي
نختار الأنسب لطلبك
من :from إلى :to أيام عمل
تستلمه من فرع شركة التوصيل
عند الدفع الآن فقط
فروع شركة التوصيل في مدينتك
شركة التوصيل تخبرك بالفرع الذي تستلم منه
الوقت الذي يناسبك
ننقله إلى شركة التوصيل. هو رغبة وليس وعدا
قُرئت قوائم الأموال
رسائل عن الأموال بانتظار قراءة قوائمها
إدارة حسابات شركات الشحن
رؤية المفاتيح المحفوظة محجوبةً وكتابة مفاتيح جديدة
كتابة قواعد «من يشحن لمن»
اعتماد قواعد الشحن والرجوع إلى نسخة أقدم
حجز طرد لدى شركة شحن
إلغاء طرد محجوز
طلب إرجاع بضاعة
تسوية النقد الذي حصّلته شركات الشحن
هذه الخطوة مع شركات الشحن غير ممنوحة لدورك. اطلبها ممن يدير الأدوار
صلاحيات الشحن منفصلة
تغيير حساب شركة الشحن والحجز والإلغاء والإرجاع وتسوية النقد: كل واحد منها يحتاج إذنًا باسمه في الدور. ما دام مغلقًا يبقى باب الربط كافيًا كما هو اليوم
طرود هذا الطلب
بانتظار تأكيد الحجز
تأكّد الحجز
يرى البائع طرود طلباته
يرى البائع في لوحته وفي تطبيقه حال كل طرد ترسله المنصة من بضاعته، وما يوقفه، ورقم تتبّعه. لا يرى الكلفة ولا حساب الشركة ولا اسم المخزن ولا طرود غيره.
من يشحن لمن
شركاتك وحساباتها، وما الذي أُسند إلى كل حساب
افتح حسابًا
حسابات تعمل الآن
الشركات مرتبة بالاسم، وليس هذا ترتيب استخدامها.
غير مسندة
تعمل كما كانت
متوقفة عن الحجز
خارج مدة العقد
لا حساب لك عند هذه الشركة بعد.
غير مرتبط بمتجر واحد
يعمل بإعداداته السابقة
لم يُسند إليه أي عمل
إلى أين يشحن
يبدأ الحساب الجديد مطفأً بلا عمل ولا طرق، ولا يُنشأ شيء عند الشركة.
الشركة وفرعها
ليس لهذه الشركة فرع بهذا الاسم.
اسم الحساب
اسم تعرفه أنت، مثل: بوسطة القاهرة.
المتجر الذي يخدمه
لا يمكن اختيار هذا
لم يُبنَ الربط مع هذه الشركة بعد.
الخدمة
الحساب كله
لا ينقصه شيء
الخطوة التالية
آخر فحص
حفظ المفاتيح
إثبات العقد
فحص الحساب بنجاح
إسناد عمل إليه
فتح طريق
افحص الحساب الآن
يقرأ فقط ولا ينشئ شيئًا عند الشركة.
استأنف الحجز
أوقف الحجوزات الجديدة فورًا
لا يخرج حجز جديد من هذه اللحظة. الطرود التي في الطريق يستمر تتبّعها ويمكن إلغاؤها.
لمن هذا الحساب
شركتك صاحبة العقد
غير مسجل
رقمك لدى الشركة
إذا غيّرت رقم العقد أو إصداره يُطلب إثباته من جديد.
إصدار العقد
الباقة
العملات
قد تكون أربع عملات مختلفة. اتركها فارغة إلى أن تقرأها في العقد.
عملة أسعار البضاعة
عملة الطرد
عملة التحصيل
عملة التسوية
احذف هذا المفتاح
احفظ المفاتيح
لم تُمنح صلاحية المفاتيح.
إثبات العقد
مكان الإثبات
مثل: ملف العقد، الصفحة 4. لا تكتب مفتاحًا ولا كلمة سر.
تاريخ الاطلاع
اطّلعتُ على العقد
لم يُثبت بعد.
عند الشركة
الوثيقة
المطلوب من الشركة
المستودعات ونقاط الاستلام
آخر ما قُرئ من الشركة
الحساب يعمل.
الحساب مطفأ.
التشغيل وحده لا يفتح طريقًا ولا عملية.
ماذا يعمل هذا الحساب لمتجرك؟
يمكن اختيار ما تقدمه الشركة فقط، وما عداه مكتوب سببه.
مثبت في العقد
موجود في وثائق الشركة، ولم يُثبت لهذا الحساب.
احفظ عمله
سجّل ما في العقد
التسجيل لا يسند عملًا. الاختيار لك بعده.
هل يشمله العقد؟
إلى أين تصل كل عملية
كل مجموعة تُفتح وتُغلق وحدها، ولا يُرسل شيء بمجرد الحفظ.
المفتوح منها
أغلقها كلها
القراءة
أسئلة للشركة لا تغيّر شيئًا عندها.
الإرسال والحجز
ما ينشئ طلبًا أو طردًا عند الشركة وقد يكلّفك.
الإلغاء
اتركه مفتوحًا عند إيقاف الإرسال لتتمكن من إلغاء الطرود القديمة.
قراءة كشوف الشركة لمطابقة النقد والرسوم.
مغلقة
بعد موافقة
اختره
البضاعة تخرج من
الطرد يذهب إلى
ما تقوله الشروط العامة
ما ثبت على الحساب
النقد عند الباب في الشروط العامة
النقد عند الباب على الحساب
إصدار الوثيقة
أعلى مبلغ للطرد
يُفتح الطريق إذا كانت الإجابات الثلاث: نعم.
الطرق المفتوحة
سجّل طريقًا
لا طرق بعد
سجّل من أين تخرج البضاعة وإلى أين تذهب، وما تقوله الشركة عن هذا الطريق.
الطرق
النقد عند الباب
طريق مفتوح لا يعني أن الشركة تحصّل النقد عليه. لكل طريق قراره.
من وإلى
سجّل ما تعرفه
التسجيل لا يفتح الطريق. الفتح قرارك بعده.
الشركات وحساباتها وما يعمله كل حساب
نقل هذه البضائع مع هذه الشركة على هذا الطريق لم يُثبت بعد
تغيّر العنوان بعد اختيار الشركة. يلزم قرار جديد لهذه الشحنة
عطور
سوائل
بخاخات
مستحضرات تجميل
هذه الشركة لا تنقل بضائع المتجر من هنا
بيع نقطة البيع لا يُشحن
هذا الطلب منتهٍ فلا يُرسل له شيء آخر
هذا الطلب من قناة بيع لها طريقتها في الشحن
الطلب لدى مندوب آخر بالفعل
هذا الطلب غير جاهز للإرسال بعد
هذه القطع في شحنة أخرى أو ليست من بضائع المتجر
لم يبقَ من هذا الطلب ما يُرسل
قد تكون هذه الشحنة محجوزة، لذلك تبقى شركتها وحسابها وخدمتها وسعرها كما هي
لا يُستبدل إلا ما انتهت رحلته من الشحنات
جرد هذا المكان أقدم من أن يُحجز منه. حدّث المخزون أولًا
استلام من المستودع
تغيير موعد الاستلام
تحصيل مبلغ باقٍ
غيّر العميل رأيه
وصل تالفًا
منتج غير المطلوب
المقاس غير مناسب
اللون أو الشكل غير مناسب
وصل متأخرًا
الجودة ضعيفة
أجزاء ناقصة
سبب آخر
مضى يوم هذه الزيارة والطرد ما زال هنا
أُلغيت هذه الزيارة
إثبات التسليم
محاولة تسليم لم تنجح
مغلق وصالح للبيع
منتهي الصلاحية
هذه الشركة تستقبل هذه الخطوة على صفحتها. رتّبها هناك ثم اكتب رقمها هنا
هذا تبلغ به الشركة من نفسها
أُرسل الطلب نفسه ولم يُعرف جوابه بعد. راجع صفحة الشركة وسجّل ما حدث
لا يُرجع إلا ما تم تسليمه
الاستلام لشحنة محجوزة لم تغادر بعد
موعد الاستلام محدد بالفعل. يمكن تغييره فقط
لا يوجد موعد استلام لتغييره
هذه القطع ليست لدى العميل أو في طريق العودة
لم يبقَ من هذه الشحنة ما يُرجع
حدّد حالة كل قطعة عادت
الشركة ترد والمفاتيح صحيحة
تغيّر الحساب أثناء تسجيل الدخول. حاول مرة أخرى.
هذا الحساب لدولة غير دولة الطلب
العنوان قصير ولا يكفي المندوب للوصول إلى الباب
العميل لا يدين بهذا المبلغ
المبلغ المطلوب تحصيله أكبر مما تقبله الشركة للشحنة الواحدة
الشركة لا ترد الآن
الشركة لا تعرف هذا الرقم لهذه الشحنة
لم تعطِ الشركة بوليصة لهذه الشحنة
هذه الشركة لا تقدم هذه الخدمة من هنا
الشركة تطبع البوليصة بنفسها في مستودعها
رفضت الشركة
تعذر الدخول إلى الشركة. راجع المفاتيح.
طُلب مندوب لهذا المكان في ذلك اليوم من قبل
العملة ليست عملة هذا الحساب
اختر اليوم أو يومًا بعده
ابحث عن هذا الطلب في لوحة الشركة ثم اكتب رقمه هنا
لا يُدفع ولا يُستلم مال عند الباب في هذه العملية
لم يُرسل شيء إلى الشركة
لا يمكن قراءة هذا الملف. استخدم ملف CSV بترميز UTF-8 حتى 5 ميجابايت.
ينقص الملف عمود
سطر في الملف ناقص أو غير صحيح
الحساب يسجّل الدخول الآن. حاول بعد لحظات.
مفاتيح هذا الحساب غير مكتملة
لا توجد بضاعة للمتجر لدى هذه الخدمة
لا توجد بوليصة لشحنة انتهت
لا يوجد هذا المنتج أو هذا النوع منه
لا توجد شحنة محجوزة تنتظر في هذا المكان
هذا الرقم ناقص أو تتم متابعته من قبل
لم تُجهَّز هذه الشحنة لهذه الشركة
اختر المكان الذي يأتي إليه المندوب
لم يُحدَّد بعد أي مكان لدى الشركة يطابق هذا العنوان
لم يصل رد واضح. اقرأ قائمة منتجات الشركة قبل المحاولة مرة أخرى.
اختر السبب
العنوان بدون اسم مستلم
طلبت الشركة الانتظار. لم يُرسل شيء، حاول بعد دقيقة.
الشركة لا تعرف هذا الحجم
هذا الرمز لمنتج آخر أو تمت مطابقته من قبل
المخزون الذي أبلغت به الشركة قديم أو لا يكفي
بانتظار تأكيد الشركة. لا يُطلب مرة ثانية.
تحتاج بوسطة إلى تكلفة أكبر من صفر وأقل من السعر
لا تسمح بوسطة بفتح الشحنة إلا مع صور للمنتجات، ولا يمكن إرسالها من هنا بعد
اكتب أولًا رمز فليكستوك لهذا الطلب. تجده في بوابة فليكستوك ويبدأ بـ FTT.
حدّد أولًا من يوصل حسب العقد مع فليكستوك: فليكستوك أو المتجر
فليكستوك توصل هذا بنفسها، فلا يُذكر ناقل آخر
لم تُقرأ بعد قائمة المدن والمناطق من فليكستوك
اكتب رمز الناقل ورقم بوليصة المتجر، أحرف إنجليزية وأرقام فقط
تحتاج فليكستوك إلى رمز من 3 إلى 100 حرف واسم من 3 إلى 200 حرف وصورة
ما أرسله المتجر مع ناقله يسترجعه المتجر بنفسه
التخزين والتجهيز
تتبع الطلب
رصيد المحفظة
استجابة التتبع
استجابة المحفظة
هذا العنوان لفرع آخر من M5AZN. لم يُرسل شيء: مفاتيح هذا الحساب لا تذهب إلا إلى فرعه.
لا يوجد بعد طلب لهذا الحساب برقم من M5AZN، فلا تتبع يُقرأ.
أرامكس لا تتيح إلغاء الشحنة بطلب من هنا. تواصل معهم لإلغائها
لا يمكن سؤال أرامكس عن الشحنة بدون رقمها، فابحث عنها عندهم
أرامكس لم تعطِ رقمًا للشحنة
الحساب يعمل ويرد
تغيرت بيانات الحساب بعد تجهيز الشحنة، فجهّزها من جديد
بيانات الحساب ناقصة
شركة الشحن لا ترد الآن
شركة الشحن لا تصل إلى هذا العنوان
شركة الشحن لم تعطِ سعرًا لهذه الشحنة
رفضت شركة الشحن الطلب
الدفع عند الاستلام مغلق في هذا الحساب
مدينة العنوان غير مربوطة بمدينة عند شركة الشحن
اكتب قيمة البضاعة للجمارك
تعذرت قراءة الملف
الملف غير موجود أو كبير جدًا
أعمدة ناقصة في الملف
تم اعتماد هذا الملف من قبل
لا يوجد دفع عند الاستلام في الشحن الدولي
تغير الطلب أثناء التجهيز، فأعد المحاولة
ارتفع سعر الشحن، فوافق عليه قبل الإرسال
القواعد تعطي هذا الإرجاع لشركة :company ولم تكن هي من سلّم الشحنة. رتّبه عندها، وهو ينتظر هنا.
لا توجد هذه الخدمة في هذا الحساب
لم يُطلب حضور المندوب
اكتب عند المكان متى تكون الطرود جاهزة ومتى يغلق
الطرد في ملف لدى شخص يحجزه عند الشركة، وهو ينتظر رقم البوليصة.
هذا الطلب منتهٍ ولا يُرسل
هذا بيع من الكاشير ولا يُشحن
الطلب مع مندوب أو شركة أخرى
هذا الطلب من منصة بيع وهي التي تشحنه
أوقات الاستلام غير صحيحة
هذه الشحنات لا يمكن طلب مندوب لها معًا
هذه الخدمة مغلقة في الحساب
هذا الرقم لشحنة أخرى
لم يتم تجهيز هذه الشحنة لشركة الشحن
مكان الاستلام هذا غير مستخدم
هذا المكان يصدر بوليصته بنفسه ولا يقبل بوليصتنا
الشحن بين هذين البلدين مغلق في الحساب
لا يمكن إلغاء زيارة المندوب هذه
تم إرسال هذا الطلب من قبل وننتظر الرد
بانتظار التأكد من حجز الشحنة، ولن تُرسل مرة أخرى
وزن المنتج غير معروف
مايلرز غير مربوطة، والعمل معها يدوي بالملفات
الإرجاع مع مايلرز ينتظر الاتفاق معهم
عقد للتاجر في مصر والخدمات المتفق عليها
عنوان بيئة تجريبية وحساب تجريبي
مستند الربط وعنوان كل طلب
طريقة الدخول ومدة صلاحيتها
بيانات الشحنة المطلوبة وحدودها
البحث عن الشحنة برقمنا ومنع التكرار
قائمة الأخطاء ومعنى كل خطأ
قائمة حالات الشحنة ومعنى كل حالة
كيف تصل إشعاراتهم وكيف نتأكد أنها منهم
قائمة المحافظات والمدن والمناطق بأرقامها
أنواع الخدمة ورمز كل خدمة
شكل البوليصة وطريقة طباعتها
طلب المندوب ومواعيده وإلغاؤه
إلغاء الشحنة وحتى أي مرحلة
الإرجاع والاستبدال والتسليم الجزئي
الأسعار والضريبة والوزن الحجمي
عدد الطلبات المسموح في الدقيقة
كشف التحصيل: أعمدته ومواعيده ورسومه
نموذج الملف المعتمد عندهم لرفع الشحنات
أرقام البوالص
حالات الشحنات
كشف التحصيل
شحنة غير معروفة
يتعارض مع بيانات الشحنة
بيانات غير واضحة
المبلغ مختلف عن المطلوب تحصيله
قراءة المدن
أسعار الشحن
إصدار البوالص
طباعة البوالص
طلب المندوب للاستلام
متابعة الشحنات
إرجاع الشحنات
إلغاء الشحنة
الإشعارات التلقائية
كشف التحصيل
لا يوجد طلب لإلغاء الشحنة
لا يمكن البحث عن الشحنة برقمنا
لا توجد إشعارات تلقائية
لا يوجد طلب لقراءة كشف التحصيل
معاني رموز المتابعة غير مذكورة
عنوان البيئة التجريبية غير مذكور
لا توجد طريقة ربط منشورة للتجار
شحن وتجهيز. توصل طرودك، وتخزن بضاعتك وتجهزها إذا نص عقدها على ذلك.
مركز تجهيز، يخزن بضاعتك ويجهز طلباتك.
شركة شحن، توصل طرودك داخل البلد أو خارجه.
توريد البضاعة
تخزين البضاعة
استلام البضاعة في المستودع
جرد المخزون
حجز البضاعة للطلب
التجهيز والتغليف
التوصيل داخل البلد
التوصيل إلى بلد آخر
استلام الطرود منك
تتبع الطرد
طباعة البوليصة
إرجاع الطرود
استبدال طرد بآخر
تحصيل النقد عند الباب
قراءة كشوف الحساب
فحص الحساب
قراءة قائمة المنتجات
قراءة المخزون
قراءة الأماكن
قراءة الأسعار
تتبع الطرد
جلب بوليصة طرد محجوز
قراءة الكشوف
استقبال رسائل الشركة
إرسال بيانات البضاعة
الإبلاغ عن بضاعة في الطريق إلى المستودع
طلب تجهيز البضاعة
حجز طرد
تعديل طرد محجوز
إلغاء طرد
طلب استلام
إلغاء الاستلام
حجز إرجاع
حجز استبدال
تجربة: لا يُرسل شيء
بعد موافقة شخص
موجود في وثائق الشركة
ينتظر وثائق الشركة
لا تقدمه الشركة
حساب تجريبي
حساب حقيقي
توصيل إلى العميل
إرجاع من العميل
استبدال عند العميل
كما كان: لا توجد قاعدة لهذا الطرد
تم اختيار الشركة
لا توجد شركة يمكنها حمله
لم يُحسم: أكثر من شركة متساوية
محجوز من قبل، أو يجري التأكد من حجزه
يُحجز تلقائيًا
يُحجز بعد موافقة شخص
تجربة: لا يُحجز شيء
حسب الترتيب الذي وضعته
الأرخص أولًا
الأسرع أولًا
مدفوع جزئيًا
مدفوع عبر شركة تقسيط
الدفع عند الباب
اطلب من الشركة عقدًا يشمل هذا الدور.
اطلب من الشركة وثائقها.
اختر حسابًا آخر.
اختر شركة أخرى لهذا الدور.
اختر وضعًا آخر.
أكمل العنوان.
أعط الحساب هذا الدور.
:account: طريقة عمل «:role» غير موجودة في الوثائق التي لدينا.
غير معروف من أي بلد تخرج البضاعة.
غير معروف إلى أي بلد يذهب الطرد.
أعد تشغيل الحساب.
الحجوزات الجديدة في :account متوقفة.
لا توجد وثيقة من الشركة تصف «:operation».
:account: لا توجد وثيقة من الشركة تذكر الطريق :road.
افتح التحصيل النقدي على هذا الطريق، أو اعرض طريقة دفع أخرى.
افتح العملية للحساب.
افتح الطريق للحساب.
سجل ما يثبت أن الحساب لديه هذا الطريق.
شغّل الحساب.
عقد :account لا يشمل اليوم.
عقد :account لا يشمل «:role».
:account: أيام الاتفاق على الطريق :road انتهت أو لم تبدأ.
:account: أغلقتَ الطريق :road.
لم يُعطَ :account دور «:role».
:account: الطريق :road لم يُفتح.
:account: شروط الشركة لا تشمل الطريق :road.
:account لا يحصّل نقدًا على الطريق :road.
:account لا يخدم الطريق :road.
الحساب :account لم يعد موجودًا.
:account متوقف.
:account: الشركة لا تقدم «:role».
لا يمكن ضبط «:operation» على هذا الوضع.
«:operation» مغلقة في :account.
«:operation» تجربة فقط في :account؛ لا يُرسل شيء.
«:operation» في :account تنتظر موافقة شخص.
:account: لا يوجد إثبات بعد أن الحساب لديه الطريق :road.
:account: الطريق :road مرفوض في هذا الحساب.
سجل الوثيقة التي تذكر الطريق.
سجل العقد الجديد.
سجل أيام الطريق الجديدة.
سجل مكان وجود البضاعة.
لم يتم بعد
لا توفر هذه الشركة قائمة تُقرأ تلقائيًا. ارفع الملف الذي أرسلته لك.
قائمة الشركة
قائمة أحدث
عدد المدن الذي تذكره الشركة
اتركه فارغًا إن لم تذكره الشركة. وإن اختلف عدد المدن في الملف عنه فلن يُربط منه شيء.
هذه قائمة الشركة الكاملة لهذه الدولة
لا تُربط الأماكن إلا من قائمة كاملة. والمكان الذي لم يعد فيها يتوقف استخدامه.
تُقرأ القائمة الآن. حاول مرة أخرى بعد دقيقة.
لا يوجد في الملف مكان من هذه الدولة
توجد دولة في الملف غير مكتوبة برمزها من حرفين مثل SA
في عمود المستوى كلمة غير معروفة. اترك هذا العمود أو صححه.
قائمة أماكن من شركة شحن
رُفع ملف شركة
توجد صفوف بلا اسم مكان
شركة تختارها بيدك
المسودة لا تشحن شيئًا ولا تغيّر شيئًا حتى تضعها موضع العمل.
توجد مسودة تنتظر
أضف شركة أخرى
بعد التغيير
نسخة سابقة
يُنظر في الممنوع أولًا، ثم في ترتيبك.
بحسب القاعدة
صافي النقد بعد الشركة
تعديل قاعدة
عدّل شيئًا
الشركة وحسابها وخدمتها
كل طرد يمضي كما كان يمضي دائمًا.
ما عدا
من يبيع ولمن
من أين وإلى أين
ما في الطرد
كيف ومتى
اكتب ما تعرفه عن الطرد
ابحث بالاسم
من يحمل أحد هذه الأدوار يستطيع أن يتجاوز المنع لطرد واحد بيده.
من :from إلى :to
الطرود الجديدة تتبع هذه القواعد من الآن. ما حُجز من قبل يبقى مع شركته.
ارجع إلى هذه النسخة
البضاعة موجودة عند
مليمتر
طرود متخيَّلة لا تخص أي عميل، ولا تُسأل عنها أي شركة.
أقصى عدد في اليوم
اسم القاعدة
لا توجد مسودة تنتظر.
لا يقل عن
لم تُنشأ أدوار للموظفين بعد.
لا توجد قواعد موضع العمل بعد
لم تُكتب أي قاعدة بعد
اكتب قاعدة تقول لمن تشحن كل شركة، أو من لا تشحن له. اقرأها وجرّبها قبل أن تعمل.
بلا اسم
لا أختار، القواعد تختار
إن لم تختر أحدًا فالمنع يشمل كل الشركات.
يبقى كما هو
لأي طرود
أولوية القاعدة
ضعها موضع العمل
احفظها في المسودة
اقرأها قبل الحفظ
أدوار يُسمح لها بالتجاوز
قواعد الشحن
من يشحن لمن، بكلماتك وبترتيبك.
انظر ماذا سيتغيّر
سريع
عادي
في موعد محدد
سرعة التوصيل
احذفها
رجوع إلى النسخة :number
تكلفة الشركة
ما يدفعه العميل للتوصيل
يرى العميل اسمها
تُسأل الشركات بترتيبها، وتؤخذ أول شركة يُسمح لها بهذا الطرد.
القاعدة ناقصة:
القاعدة تعمل
القواعد محفوظة لكنها مطفأة
قواعدك تختار الشركة
من عنده البضاعة
الرقم الأصغر يُسأل أولًا.
طلب متخيَّل: لا يُحجز شيء، ولا تُسأل أي شركة.
اكتب ثم اضغط إدخال
قيمة البضاعة
وزن القطعة بالغرام
ما تتركه فارغًا يبقى غير معروف، ونقول لك إن منع ذلك الجواب.
الممنوع أولًا
ما يعمل الآن
ماذا تفعل بالطرد
ماذا ستغيّر
ماذا ستغيّر المسودة
إن صلح أكثر من شركة
من يستطيع، بترتيبهم
من لا يشحنها
من يجهّز البضاعة
من يشحن، بترتيبك
من يشحنها
كيف يُحجز
من استُبعد ولماذا
من سيشحنه؟
لماذا تغيّرها؟
اكتب قاعدة
أنت تنظر إليها فقط، ولا تعمل الآن.
الرسوم المدفوعة عبر منصة تُحسب هناك ولا تُحسب هنا مرة ثانية
يُعرض الملف أولًا ولا يُحتسب إلا بموافقتك
كشف لاحق يكرر سطورًا من هذا الكشف. تراجع عن اللاحق أولًا
المكان الذي لا قاعدة له يعمل كما كان
اختر مكانًا يُجرد بنفسه، لا صورة أخرى
صورة المكان تُعرض ولا تُضاف إلى المجموع
الجرد القديم يوقف البيع
كل سطر يحتاج رقم طلب أو بوليصة ومبلغًا واحدًا على الأقل
إضافة كشف حساب
الأعمدة التي تُقرأ
الشركة التي توصل
ملف CSV أو Excel، سطر لكل شحنة
كل قطعة تُحسب في مكان واحد وحالة واحدة
اتركه فارغًا إذا كانت البضاعة للمتجر
رسوم تشملها الباقة أصلًا
تُدفع الرسوم
ملف الشركة
كشوف حساب الشركة
نقد كل شحنة
ساعات الثقة بالجرد
مدى الثقة بجرد كل مكان
طريقة كتابة التاريخ في الملف
الرف نفسه في مكان آخر
هل تطابق؟
عادت: افحصها
شحنة بديلة عن هذه
صحيح، احتسبه
تحوّل النقد كاملًا وتطالب برسومها منفصلة
تخصم رسومها من النقد قبل تحويله
تم هناك
لم يتم هناك
جرد قديم
تُلغى مبالغه ونقده وتكاليفه من الحساب
الرقم، إن رتبته هناك بالفعل
الرقم لدى الشركة
كشوف الحساب
لا الملف ولا الحساب يذكر العملة
لا يوجد جرد لهذا المنتج في أي مكان
لا توجد كشوف حساب بعد
التسليم والتحصيل والاستلام والمطابقة يُفحص كل منها وحده
مرجع الحجز
لا يعود للبيع إلا المغلق
الطلب أو البوليصة
السعر المتوقع
سجّل ما حدث
حدّد هل يأتي اليوم أم الشهر أولًا في هذا الملف
سطور مستبعدة
أقل صلاحية للبيع بالأيام
مباشرة لهذه الشركة
وصل إلى البنك
حصّلته الشركة
اليوم أولًا
الشهر أولًا
واضح من الملف
اختر المكان إذا كان هذا هو الرف نفسه في نظام آخر
تم احتساب الكشف
تم التراجع عن الكشف
لا يمكن قراءة هذا بشكل مؤكد
لا توجد مبالغ في هذا الملف
يحتاج الملف عمودًا للطلب أو البوليصة وعمودًا لمبلغ
احتُسب هذا الملف من قبل
القطع بلا تاريخ صلاحية لا تُوقف
في انتظار الفحص
التاريخ المطلوب
هل سُلّمت؟
ماذا راجعت؟
ماذا تُظهر صفحة الشركة؟
قرار الشحن
أين توجد البضاعة
مالك البضاعة
سبب التراجع
مع الرقم لا يُرسل الطلب إلى الشركة
إرسال بضاعتنا مع هذه الشركة
طلب الاستلام والإرجاع والاستبدال
قراءة كشوف حسابها من ملف
محتسب
متراجَع عنه
لم يُحتسب منه شيء بعد
محتسب في المبالغ والنقد والتكاليف
لم يعد محتسبًا
النقد المحصّل
رسوم
مسترد
الصافي
احتُسب من قبل
بلا رقم طلب
التحصيل
استلام البضاعة
رسوم أخرى
مرتجع تحت الفحص
توصيل داخل الدولة
توصيل إلى دولة أخرى
بضاعة يرسلها المورد
الطرود :parcels، والطلبات :orders
تقرير الشركات
ماذا كلّفت كل شركة وماذا أوصلت، في السوق نفسه والأيام نفسها.
طرد حُجز في هذه الأيام
نوع الخدمة
لا توجد طرود في هذه الأيام
اختر أيامًا أخرى أو نوع خدمة آخر.
ما زال في الطريق
عاد بعد التسليم
عاد دون تسليم
متوسط تكلفة الطلب
بعضها تقدير لم يؤكده كشف بعد
متوسط الوقت حتى الباب
:number ساعة
:number يوم
تأخر عن موعده
لم يوعد بيوم
:number من :all
نقد لم تسلّمه بعد
لم تخبر الشركة بعد عن :number من الطرود التي سلّمتها
فروق لم تُفسَّر
عدد الطرود: :number
رسوم لا تخص طردًا
لم تُعرف بعد تكلفة :number من هذه الطرود، فهي خارج المتوسط.
الشركات بترتيب أسمائها. هذا التقرير لا يغيّر قاعدة ولا يفضّل شركة: القرار لك.
من غيّر ماذا
تشغيل الحساب
فُتح الحساب
تغيّر الحساب
أُثبت العقد
أُوقفت الحجوزات الجديدة
عادت الحجوزات الجديدة
أُسند إليه عمل
سُحب منه عمل
سُجّل ما يقوله العقد عن عمله
تغيّر وضع عملية
سُجّل ما يُعرف عن طريق
فُتح طريق
أُغلق طريق
فُتح الدفع عند الباب على طريق
أُغلق الدفع عند الباب على طريق
شغّل القواعد
أطفئ القواعد
من الآن تختار قواعدك شركة كل طرد جديد. ما حُجز من قبل يبقى مع شركته.
كل طرد جديد يمضي كما كان يمضي قبل القواعد. القواعد تبقى محفوظة، وما حُجز من قبل يبقى مع شركته.
القواعد مطفأة الآن. تُحفظ هذه النسخة ولا تغيّر شيئًا حتى تشغّلها.
خذ هذه الدفعات أولًا
بضائع تقبلها هذه الشركة
العطور والبخاخات والسوائل ومستحضرات التجميل تنتظر حتى يُكتب هنا أن الشركة تقبلها
أين قالت الشركة ذلك
فارغ يعني الكل
حرفا الدولة، مثل SA
لم تختر شيئا في «:fact». اختر قيمة أو احذف الشرط.
«:fact» يحتاج رقما، والأصغر أولا.
مكان تابع للمتجر
القاعدة تسأل عن «:fact» وهو غير معروف هنا.
القاعدة «:rule» لا تذكر أي شركة.
حدد لماذا القاعدة «:rule»: توصيل أو إرجاع أو استبدال.
قد تخص القاعدة «:rule» هذا الطرد، لكن هذا غير معروف: :facts.
القاعدة «:rule» تذكر حسابا أو خدمة غير موجودة: :account.
القاعدة تذكر حسابا غير موجود.
القاعدة «:rule» تذكر الشركة نفسها مرتين.
سم القاعدة باسم لا يزيد على 120 حرفا.
«:fact» مبلغ مالي. حدد عملته.
هذه بضاعة مورد وهو من يرسلها. لا يمكن لـ :account حملها.
غير المنع أو اختر شركة أخرى.
اختر خدمة من خدمات هذه الشركة.
اختر شركة أخرى لهذا المكان.
اترك الطرد لمورده.
اختر الحساب الذي توجد البضاعة عنده.
من يأتي أولا: :how. أولوية القاعدة: :priority.
صحح القاعدة ثم احفظها.
أدخل الأسعار، أو رتب الشركات بترتيبك.
أدخل أسعار هذا الحساب.
أكمل الناقص في المنتج أو الطلب.
أعط إحدى هذه القواعد أولوية مختلفة.
قدم إحداها على الأخرى.
لا يعرف هل حجز هذا الطرد أم لا.
لا يعرف أي مورد لديه هذه البضاعة.
اربط هذا المكان بقائمة الشركة.
تحقق من الحجز عند الشركة أولا.
لا يسمح لأي شركة بحملها.
لا توجد قاعدة تسند هذا الطرد إلى شركة.
لا يعرف هل يصل :account إلى هذا المكان.
لا يسمح لأحد بتجاوز هذا المنع يدويا.
لا يمكن لأي شركة حددتها أن تحمل هذا الطرد.
:number طرد في اليوم كحد أقصى.
لا توجد وثيقة تقول إن البضاعة تخرج من مخزن :account مع شركة أخرى.
اعرض طريقة دفع أخرى أو شركة أخرى.
افتح القواعد من جديد وأعد تعديلك.
:place. :company، الحجز: :booking.
ارفع الحد الأقصى لليوم أو انتظر إلى الغد.
اقرأ قائمة الأماكن لهذا الحساب.
عالج أحد الأسباب أدناه أو حدد شركة أخرى.
الأدوار التي حددتها تستطيع تجاوز هذا المنع يدويا، لطرد واحد في كل مرة.
منطقة الخدمة
فرع المتجر
المبلغ عند الاستلام
عملة المبلغ عند الاستلام
المركز
قناة البيع
عملة الطلب
فئة العملاء
سياسة التوصيل
بلد خروج البضاعة
نوع البضاعة
المحافظة أو المنطقة
من يخزن البضاعة
متجر المؤثر
شحن إلى خارج البلد
السلة تخرج في أكثر من طرد
الكيان القانوني البائع
أطول ضلع
حالة الدفع
الرمز البريدي
رمز الصنف
سرعة التوصيل
نوع المخزون
بلد التوريد
المورد
الوقت من اليوم
بلد التوصيل
قيمة البضاعة
القرية
الوزن
من أين إلى أين
كيف ومتى
ماذا يرسل
من يبيع
تسند الطرود إلى شركة
تمنع شركات
قواعد بالأولوية نفسها تحدد شركات مختلفة: :rules.
حدد في القاعدة من يجهز البضاعة.
هذه الشركات متساوية في القاعدة «:rule»: :accounts.
:number غرام
:number مم
حفظ شخص آخر القواعد في هذه الأثناء. لم يحفظ تعديلك.
المبلغ عند الاستلام وسعر الشركة بعملتين مختلفتين، لذلك لا يظهر الصافي.
المبلغ أكبر مما يحصله :account عند الباب.
مدينة العنوان غير معروفة، لذلك لا يمكن التحقق من :account.
لا يرى العميل اسم الشركة.
يرى العميل اسم الشركة.
القاعدة «:rule» تريد الأسرع، ولا يعرف كم يوما يستغرق: :account.
:fact: :min أو أكثر
:fact: حتى :max
:fact: الكل ما عدا :exceptions
:fact: :choices ما عدا :exceptions
:fact: من :min إلى :max
يجهز البضاعة :company.
البضاعة ليست عند :account.
البضاعة عند شركة أخرى ولم يحدد من يجهزها لـ :account.
سعر :account لهذا الطرد غير معروف.
القاعدة «:rule» تريد الأرخص، والأسعار بعملات مختلفة.
لكل الطرود (:jobs).
للطرود (:jobs) إذا كان: :conditions.
لا يسمح لهذه الشركات بحملها: :companies.
يحصل :account عملة أخرى عند الباب في هذا المسار.
لا يصل :account إلى هذا المكان.
وصل :account إلى أقصى عدد طرود سمحت به اليوم.
لا توجد هذه الخدمة عند :account.
لم يربط هذا المكان بقائمة :account بعد.
هذه النسخة من القواعد غير موجودة.
حساب تجريبي
لا يعرف ما يدفعه العميل للتوصيل.
اكتب قاعدة له أو اختر شركة يدويا.
اكتب ما يدفعه العميل للتوصيل.
قد يخص المنع «:rule» هذا الطرد، لكن هذا غير معروف: :facts.
المنع «:rule» يشمل هذا الطرد.
لا توجد شركة تستطيع توصيل هذا الطلب إلى هذا العنوان الآن. اختر عنوانا آخر أو تواصل مع المتجر.
من يشحن لمن
قواعدك تختار شركة الشحن لكل طرد، ولا يدفع العميل لطلب لا تستطيع أي شركة توصيله.
اكتب قواعدك وجربها على بعض الطلبات أولا.
بانتظار القرار: لم يتحدد من يشحن هذا الطرد، أو اختيرت له شركة أخرى.
اختيرت «:account» لهذا الطرد، لا هذه الشركة.
«:account» في وضع التجربة لهذا الطرد، فلا يتم حجز حقيقي.
«من يشحن لمن» غير مفعل.
فعله أولا.
هذا الطرد ليس في الطلب.
افتح الطلب من جديد.
هذا الطرد محجوز ويبقى مع شركته.
ألغ الحجز أولا وانتظر حتى تؤكده الشركة.
بضاعة هذه الشحنة في أماكن مختلفة.
أنشئ شحنة لكل مكان.
بضاعة المتجر
بضاعة بائع
بضاعة في مستودع شركة
بضاعة مورد
أسعارها وعملتها وتقريبها ومدة صلاحيتها غير موجودة في وثائقها
طريقة قراءة الكشوف غير موجودة في وثائقها. تُقرأ من ملف.
لا تذكر بيئة تجربة
طريقة حساب الحجم كوزن غير موجودة في وثائقها. اكتبها من العقد.
لا تصف رسائل تنبيه، لذلك نسأل عن الحالة
ردها عند البحث عن رقم غير موجود ليس في وثائقها
إبلاغها بأن البضاعة في الطريق لم يُبنَ بعد
طريقة طلب الاستبدال غير موجودة في وثائقها
طريقة طلب حضور المندوب غير موجودة في وثائقها
لا تذكر البضاعة المحجوزة أو قيد الفحص
وثائقها لا تذكر كل الحالات التي ترد بها
وثائقها تذكر أمرين مختلفين عن حق المفتاح في طلب الاستلام
قائمة المدن والمناطق تأتي من مدير الحساب لديهم وتُقرأ من ملف
أكواد شركات التوصيل تأتي من مدير الحساب لديهم
لا ترسل رقمها الخاص للطلب. ينسخه شخص من لوحتها.
قراءة الملفات غير مفتوحة لهذا الحساب
لهذا الحساب خدمتان. حدد لأي منهما هذه القائمة.
السعودية (m5azn.com)
الإمارات (m5azn.ae)
عُمان (m5azn.om)
بضاعة من مخزون الفرع
بضاعة تأتي من الخارج مثل الصين
ذكر المالك هذه الاتفاقية. لم يستطع نظامنا قراءتها، فيجب أن يراجعها شخص.
مثال على رد الطلب الجديد وقائمة الطلبات والتتبع والمحفظة
ماذا يحدث إذا أُرسل رقم الطلب مرتين، وكم أقصى طول له
عملة التكلفة والنقد والمحفظة
متى يُحوَّل النقد المحصَّل، وكشف به
أي قوائم المنتجات تأتي من الصين
بيئة للتجربة
الدول التي يوصل إليها هذا الفرع، وهل يوصل داخل عُمان، وهل يحصّل نقدًا
كيف يُلغى الطلب أو يُرجَع، ومن يدفع
هل يمكنه إرسال رسائل لنا عن الطلب
لا يمكن جمع بضاعة من الخارج وبضاعة من مخزون الفرع في شحنة واحدة. لم يُرسل شيء.
لا يحصّل M5AZN نقدًا عند الباب لهذه البضاعة.
يحصّل هذا الحساب النقد بعملة غير عملة الطلب، أو لم تُكتب عملته.
نقد هذه الشحنة أكثر مما يحصّله هذا الحساب على هذا الطريق.
هذا الحساب لمتجر آخر
عقد شحن لمصر، فيه رقم الحساب ورمز الكيان
عنوان نظام التجربة وحساب للتجربة
الخدمات المتاحة في حسابنا ورمز كل منها، وطريقة كتابة الدفع
الدول التي يشحن منها وإليها حسابنا
عدد الطلبات المسموح بها في الدقيقة وحدود كل خانة
ما تطلبه الجمارك للشحنة الدولية
رموز أنواع الطرود والوحدات في طلب الاستلام
قائمة رموز التتبع ومعنى كل رمز
رقم نموذج بوليصتنا
رمز الدفع عند الاستلام وحدوده ورسومه
رمز شحنة الإرجاع ومن يدفع ثمنها
كشف التحصيل: كيف يصل وأعمدته ومواعيده
هل يمكن الاستبدال في زيارة واحدة، وكيف يُطلب
عقد منفصل للتخزين والتجهيز مع وثيقته
الأرقام المستخدمة عند السؤال هل العنوان مخدوم
مدة صلاحية السعر
كيف يُحسب الوزن من حجم الطرد
كيف تُلغى الشحنة أو تُعدّل، وحتى أي مرحلة
هل يرسلون إشعارات، وكيف نتأكد أنها منهم
لا يوجد ما يبين البضاعة التي في هذه الشحنة.
ألغها وأنشئها من جديد.
لا يُعرف أي شركة أوصلت هذا الطرد.
بدون قاعدة ترجع البضاعة مع الشركة التي أوصلتها. وإن كان حسابها لا يسمح بذلك ينتظر المرتجع موظفًا ويظهر السبب.
لا يُطلب من :account إلا بعد موافقة موظف.
وافق على المرتجع.
اختر البضاعة التي سترجع.
طُلب هذا المرتجع من قبل ويبقى مع شركته.
ألغِ المرتجع أولًا.
من يشحن هذا الطلب
طرد لكل مكان توجد فيه البضاعة.
اسأل القواعد من جديد
اسأل القواعد
لم تُسأل القواعد عن هذا الطلب بعد
جاء الطلب قبل تشغيل القواعد، أو ليس فيه ما يُشحن.
محجوز، ويبقى مع شركته.
اختارها بيده: :name
من يشحن هذا الطرد؟
ما قبل ذلك
زنديت
أمازون باي
إيزيكو
هايبر باي
فلوسي
سي سي أفينيو
بي فيت
مون كاش
ثواني
تاب للمدفوعات
فيفا واليت
هابتل
ماكسي كاش
إي سيوا
سويش
إم تي إن مومو
باي فاست
وورلد باي
سيكس كاش
فون بي
كاش فري
إنستاموجو
ميركادو باغو بيكس
سينت باي
تمارا
مستخدم الواجهة البرمجية
مفتاح الاشتراك
رمز الوصول
عبارة المرور
معرّف التاجر
رقم التاجر
معرّف الوحدة التنظيمية
جهة إصدار JWT
مفتاح MAC
رمز التاجر
كلمة مرور XML
المفتاح المؤمَّن
كلمة مرور التاجر
معرّف الواجهة البرمجية
رمز مصدر صفحة الدفع
رقم هاتف التاجر للدفع بالجوال
رمز التاجر للدفع بالجوال
رمز التفعيل
عملة نقطة البيع
يُعاد المال من موقع مزود الدفع، وليس من هنا.
لا يستطيع المتجر أن يسأله عن مصير الدفعة، ولا يُعرف ذلك إلا من رده الموقَّع. ويُعاد المال من موقع مزود الدفع.
لا يعمل إلا بإضافة غير مثبتة في هذا المتجر.
لا يوجد منه هنا إلا الاسم، ولا توجد صفحة تبدأ الدفع به.
يؤكد شخص تنفيذ الاسترداد من موقع مزود الدفع.
بوابة أو حساب
السوق الذي لا تختار له شيئًا يتبع سطر «كل الأسواق».
الحساب الجديد يبدأ متوقفًا ولا يخدم أي سوق.
الدفع يعمل من دونها، وتُسجَّل التسويات بعد تفعيلها.
أضف إلى المسودة
عنوان الإشعارات
عنوان التوصيل
عنوان العودة بعد الدفع
افتح حسابًا أولًا، ثم اختر أسواقه.
حساب محفوظ بمفاتيحه
الحد الذي تتركه فارغًا لا يُطبَّق.
كما في كل الأسواق
كما هو الآن
كما سيصبح
بدأت من النسخة
غيّرتما هذا معًا، وبقيت القيمة المنشورة.
انقل تغييراتي
انقل تغييراتك إلى النسخة الجديدة وراجعها من جديد.
حسب أي إعدادات
غيّر الاسم أو المفاتيح
تغييرات في مسودتك لم تُطبَّق بعد
افحص الاتصال
اختر أسواق الحساب أولًا.
مختارة مسبقًا
الشركة صاحبة الحساب
الشركة البائعة
انسخ إلى سوق آخر
يمكن أن يخدمه
اسحب الطريقة إلى مكانها أو اكتب رقمها. الرقم الأصغر يظهر أولًا.
كل العملات
الرسوم (تقدير)
لأي قناة
لأي عملة
من سوق
إلغاء دفعة
تحصيل مبلغ محجوز
فحص الحساب دون تغيير شيء
الإبلاغ عن الاعتراضات
إيجاد الدفعة برقمنا
إرسال الإشعارات
إعادة جزء من المبلغ
معرفة حالة الاسترداد
معرفة حالة الدفعة
إعادة المال
التسوية بعملة أخرى
العمل بعدة حسابات
استلام دفعة
تقديم كشف حساب
طرق الدفع والقنوات
العملات والحدود
الاختبار والسجل
التشغيل والأسماء
يدوية
غير مربوطة
على إعداداتها القديمة
أخفاها
أعرف أن لا بوابة تستقبل الدفع هناك حتى يتغير هذا.
داخل السوق نفسه
ينتهي قبل أن يبدأ.
يُحفظ في مسودتك ويُطبَّق عند النشر.
محفوظ. اتركه فارغًا ليبقى كما هو.
تم الإيقاف.
تحل محل مسودتك وتُطبَّق عند النشر.
تخدم سوقًا
يتوقف فورًا عن استقبال دفعات جديدة.
تغيير مفاتيحه أو إيقافه يؤثر فيها كلها.
لا يغيّر مفاتيحه إلا من يكون مسؤولًا عن كل الأسواق التي يخدمها.
إعداداتها القديمة
مكانها مأخوذ من
مكانها هنا
مكانها في كل سوق
احفظ في المسودة
حُفظ في مسودتك، ولم يُطبَّق شيء بعد.
آخر فحص
آخر إشعار
آخر دفعة تجريبية
الحد الأدنى
ما لم يظهر، ولماذا
تغيّر شيء هنا. راجع الصفحة قبل الإيقاف.
الأسواق التي تشترك في هذا الحساب
اعتماد تسويات البوابات
فتح حسابات التاجر وتغيير مفاتيحها
تنزيل الدفعات والتسويات
إعادة المال عبر البوابة
ترتيب البوابات وتشغيلها وإيقافها
رؤية حسابات التاجر
ربط الحساب بسوق أو شركة أو بنك
الاسم بالعربية
الاسم بالإنجليزية
الصافي للمتجر (تقدير)
لم يُفحص بعد
لا يخدم أي حساب سوقًا بعد
لا حساب لها هناك، فلن تظهر بعد
بلا شركة
لا توجد شركة تبيع في هذا السوق بعد.
لا توجد بوابة مطابقة
لا يوجد حساب تاجر بعد
لا يُتصل بأي مزود ولا يُدفع شيء.
لا قاعدة هنا
لا توجد طريقة دفع في هذا السوق بعد
لم يتغير شيء في أسواقك.
لا شيء مختار مسبقًا
لا فرق عمّا هو مطبَّق الآن.
لم يُستبعد شيء.
لا شيء يمنعها
لم يُنشر شيء عنها بعد.
لم يُنشر شيء بعد
حساب سوق آخر
أقدم تسوية غير مطابقة
عملة إضافية في سوق
فُحصت الحقول فقط
فُحص شكل المفاتيح فقط
تظهر هنا فقط الطرق التي تنفذها هذه البوابة فعلًا.
افتح حسابًا بالمفاتيح التي أعطاك إياها المزود.
دفعات لم تُحسم بعد
ترتيب طرق الدفع
تطبيق أندرويد
تطبيق آيفون
رابط الدفع
آبل باي
تحويل بنكي
نقدًا عند الاستلام
جوجل باي
صفحة المزود
تحويل يدوي
محفظة الهاتف
ادفع لاحقًا
محفظة المتجر
الدفعات التي بدأت تكتمل، والاسترداد يستمر.
معاينة الدفع
انشر هذه التغييرات
المنطقة عند المزود
احفظ الآن
غير محدد
راجع الفرق وانشر
يخدمه
الوضع
مختارة مسبقًا
الطرق
الحد الأدنى
الاسم بالعربية
الاسم بالإنجليزية
الأولوية
حتى يوم
عملة التسوية
أظهر كيف سيصبح
أصغر خطوة
بعض الأسطر لا يمكن نشرها كما هي
نشر شخص آخر بعد أن بدأت
إيقاف حساب
أوقفه في هذا السوق
أوقفه الآن
أوقف هذا الحساب في كل الأسواق
متوقف هنا
شغّله في المسودة
أوقف هذه الصفحات
شغّل هذه الصفحات
غيّر البحث أو أزل أحد الشروط.
إذا أزلت سوقًا تزول معه حدوده وقنواته وطرقه.
حُفظ الحساب وهو متوقف. اختر أسواقه الآن.
الربط جاهز في النظام
لا توجد طريقة يدفع بها العميل.
تغيّرت المسودة بعد أن راجعتها. راجعها من جديد.
الحد الأعلى أقل من الحد الأدنى.
صفحات البوابات الجديدة متوقفة
صفحات البوابات الجديدة تعمل
النسخة القديمة في مسودتك. راجعها وانشرها.
الخاصة بالسوق
الحساب الوحيد المناسب
يُنسخ الترتيب والأسماء وما هو مخفي، ولا يُنسخ أي حساب أو شركة أو مفتاح.
الترتيب كاملًا
أسواق أخرى لهذا الحساب تستمر
التسويات غير مفعّلة بعد
الجزء الذي يختار الحساب غير مركّب بعد، فلا يوجد ما تعمل عليه هذه الصفحات.
المزود يعرف هذا الحساب
المزود لا يذكر قائمة عملات
سُئل المزود
سُئل المزود ويعرف الحساب
لم يُسأل المزود
لا توجد مسودة
يمكنك إيقاف هذه الصفحات، ويبقى ما نُشر.
هذا الحساب يعمل بالطريقة القديمة ويُعدَّل من صفحته القديمة.
لا توجد في هذه العملة قطعة بهذا الصغر.
لا يمكن فتح حساب لهذه البوابة هنا.
هذا السوق ليس من أسواقك.
هذه القاعدة أدق، وهي التي تُطبَّق
هذا يزيل آخر بوابة دفع
اختر هذا السوق لأحد الحسابات أولًا.
إلى سوق
النسخة المطبَّقة
الطرق التي تقبلها
ما يحدث في الخلفية
المطبَّق الآن
المطبَّق الآن يبقى كما هو.
ما أصبح جاهزًا
ما يراه العميل
ما تستطيع هذه البوابة فعله
ما غيّرته هذه النسخة
ما الذي سيتغير
ما تغيّره ينتظر هنا حتى تنشره.
حيث يخدم أحد الحسابات
إذا ناسب حسابان، يُستخدم صاحب الرقم الأصغر.
ما دامت متوقفة يعمل الدفع بإعداداته الحالية ولا يتغير شيء.
أي حساب يستلم المال، وفي أي سوق، وبأي ترتيب.
السبب في كلمات قليلة
الحساب لم يُتحقق منه بعد
الحساب متوقف
المبلغ أعلى من حدها
المبلغ أقل من حدها
لا تستطيع استلام هذا المبلغ بدقته
الحساب لشركة أخرى
الحساب لا يخدم هذه القناة
الدفع متوقف في هذه القناة
الحساب لا يقبل هذه العملة
وضع الاختبار والوضع المباشر غير متطابقين
البوابة متوقفة
هناك قاعدة تخفيها
الدفع متوقف في هذا السوق
لا تقبل طريقة الدفع هذه
هناك مفاتيح ناقصة
لا حساب يخدم هذا السوق بهذه العملة
الربط غير جاهز بعد
الشركة البائعة غير معروفة
متوقفة هنا أو خارج أيامها
حساب آخر للبوابة نفسها له الأولوية
منطقة الحساب غير معروفة
أُوقفت للحماية
حسابان مناسبان بالدرجة نفسها
لماذا هذا الحساب
اكتب مبلغًا لترى أثر الحدود والرسوم.
لا يحق لك تغيير هذا في كل سوق يتأثر به
مسودتك
زينة تحتفظ بعنوان واحد فقط للإشعارات، والعنوان الجديد يحل محل القديم.
يدوية وبلا حساب
يمكنك الاطلاع هنا دون تغيير شيء.
ما زلنا نتأكد من دفعتك الأولى. لا تدفع مرة أخرى.
تغيّر المبلغ أو المتجر. راجع طلبك ثم اختر طريقة الدفع.
دفعة سابقة ما زالت قيد التأكيد
لا تدفعها مرة أخرى.
تابع حالتها
لم تصلنا نتيجة الدفع بعد. لا تدفع مرة أخرى، وستظهر النتيجة هنا فور وصولها.
تحقق الآن
لكل متجر أسعاره وسلته. ما وضعته في هذا المتجر يبقى فيه.
تم دفع هذا المبلغ من قبل. لا تدفع مرة أخرى.
ما زلنا نتحقق من دفعتك الأخيرة. انتظر قليلًا ولا تدفع مرة أخرى.
دُفع ثمن السلة نفسها أو الطلب نفسه من قبل. تحقق هل يجب رد إحدى الدفعتين.
أُلغي الطلب قبل وصول المبلغ. لا يُشحن شيء تلقائيًا.
انتهى حجز المنتجات قبل وصول المبلغ. راجع المخزون قبل شحن أي شيء.
تنقص هذا الحساب مفاتيح يحتاجها الدفع.
تاريخ النهاية قبل تاريخ البداية.
لا يمكن بدء أي دفعة بهذه البوابة.
اكتب سبب الإيقاف.
اكتب اسم المستند الذي يُبنى عليه هذا.
لم يؤكد مزود الدفع أن هذه المفاتيح تخص هذا التاجر.
اكتب أين وافق مزود الدفع على ذلك قبل الاعتماد.
إعدادات الدفع غير جاهزة بعد. شغّل تحديث قاعدة البيانات أولًا.
هذا الحساب يخص دولة واحدة فقط. عدّله من صفحته.
استلم هذا الحساب دفعات في منطقته. أضف حسابًا جديدًا لمنطقة أخرى.
لا توجد هذه المنطقة لدى بوابة الدفع.
لهذا التاجر حساب مسجل. استخدمه للسوق الآخر أيضًا.
توجد شركة أخرى تبيع في هذا السوق في بعض هذه الأيام.
رمز الوصول
أنشئه في ziina.com/business/connect من خيار "Other builder or custom". تعرضه Ziina مرة واحدة، وهو يفتح الحساب كله، فاحفظه هنا فقط.
سر الإشعارات
نص طويل عشوائي تختاره أنت وتعطيه لـ Ziina مع عنوان الإشعارات. وما دام فارغًا فلن يُقبل أي إشعار.
رقم الحساب لدى Ziina
يمكن تركه فارغًا. وعند كتابته، تُوقَف للمراجعة أي دفعة تذكر Ziina أنها لحساب آخر.
أقل دفعة بالدرهم هي 2. الدنانير والريال العُماني تُقبل بمضاعفات 0.010. يمكن رد المبلغ خلال 60 يومًا. تحوّل Ziina المستحقات بالدرهم. والدفعة التي ضاع ردّها يُبحث عنها في تطبيق Ziina.
رمز الوصول ناقص أو فيه مسافة. انسخه من جديد.
لم تردّ Ziina. حاول بعد قليل.
الحقول مكتملة، لكن Ziina لم تؤكد الرمز. فهي لا تجيب عن هذا السؤال إلا لبعض الرموز، والتأكد يكون بدفعة تجريبية صغيرة.
هذا الرمز لحساب آخر في Ziina غير المكتوب هنا.
هذا الحساب ليس حساب أعمال لدى Ziina.
تقول Ziina إن هذا الحساب غير مفعّل.
ردّت Ziina والحساب مفعّل.
تُضبط هذه البوابة من حساب دفع خاص بشركة، وليس من هذه الصفحة.
عنوان الإشعارات
تخبر Ziina هذا العنوان بما آلت إليه الدفعة، وتحتفظ بعنوان واحد لكل حساب.
العنوان المطلوب نسخه
الحفظ والاختبار هنا لا يرسلان هذا العنوان إلى Ziina أبدًا، فأنت من يسجّله.
تسجيل عنوان جديد يلغي العنوان الموجود في الحساب، وما كان يعتمد على القديم لن تصله أخبار الدفعات.
لا تتيح Ziina معرفة العنوان المسجّل حاليًا. إن كان موقع أو نظام آخر يستخدم هذا الحساب، فاسأل صاحبه أولًا.
سجّله مع سر الإشعارات نفسه المحفوظ هنا.
المبالغ التي تُرسل إلى Paymera
التوصيل ورسوم أخرى
كل المبالغ، بعد تقريبها إلى رقم صحيح
المبالغ الصحيحة فقط
عند اختيار «المبالغ الصحيحة فقط» لا يُرسل مبلغ فيه كسور، ويختار العميل طريقة دفع أخرى
طريقة الدفع هذه تقبل المبالغ الصحيحة فقط. اختر طريقة أخرى.
رقم الطرفية
الرقم التسلسلي للطرفية
عنوان خدمة MTN
المفتاح الخاص للطرفية
عدد أصغر الأجزاء في الليرة الواحدة
تعطيك إياه MTN مع العقد
تعطيك MTN عنوانًا للتجربة وعنوانًا آخر للدفع الحقيقي
المفتاح الذي جرى به تفعيل الطرفية
تذكره MTN باسم Currency.Fractional في ردها على التفعيل
يكتب العميل رمزًا يصله برسالة. وتُعاد الأموال يدويًا.
ردّت MTN. ولا يثبت أن الطرفية تستلم الأموال إلا دفعة تجريبية أولى.
لم يصل من MTN رد يمكن قراءته
رقم الطرفية أو مفتاحها الخاص غير مكتوب
عنوان خدمة MTN غير مكتوب أو لا يبدأ بـ https
اكتب عدد أصغر الأجزاء في الليرة كما ذكرته MTN
MTN Cash غير متاح الآن. اختر طريقة دفع أخرى.
لم ترد MTN. انتظر قليلًا ثم حاول مرة أخرى.
الرمز غير صحيح. حاول مرة أخرى.
انتهت مدة الرمز. اطلب رمزًا جديدًا.
كُتب الرمز خطأ مرات كثيرة. ابدأ الدفع من جديد.
لم يتم الدفع. ولم يُخصم أي مبلغ.
انتهى وقت هذه الدفعة. ابدأ الدفع من جديد.
هذا الرقم ليس له محفظة MTN Cash
هذه المحفظة موقوفة مؤقتًا. اسأل MTN.
نتحقق من دفعتك. لا تدفع مرة أخرى.
اكتب رقم MTN يبدأ بـ 09
رقم الطرفية
الرمز المميز
اسم المستخدم
اسم المنصة
الوحدة التي تعد بها الطرفية
ما الذي أثبت الوحدة
تعطيك إياه Paymera مع العقد
مطلوب إذا لم تعطك Paymera مفتاحًا سريًا
فقط إذا أعطتك Paymera واحدًا
تذكره Paymera مع المفتاح السري
يجب أن تكون SYP قبل بدء أي دفع
اكتب whole بعد أن تُظهر دفعة تجريبية أن 1500 تعني 1500 ليرة
رقم تلك الدفعة التجريبية لدى Paymera
تقبل الليرات السورية الصحيحة فقط. وتُعاد الأموال يدويًا.
الحقول مكتملة. ولم تُسأل Paymera لأن سؤالها لا يكون إلا بإنشاء دفعة.
رقم الطرفية أو الرمز المميز غير مكتوب، أو لا يوجد اسم مستخدم ولا مفتاح سري
عملة الطرفية غير مكتوبة على أنها SYP
لم تثبت وحدة الطرفية بدفعة تجريبية بعد
سر HMAC
رقم التكامل للبطاقات
رقم التكامل للمحافظ الإلكترونية
رقم التكامل لـ Apple Pay
رقم التكامل لـ Google Pay
في لوحة Paymob: Settings ثم Developers ثم API Keys. ولكل من التجربة والتشغيل الحقيقي مفاتيحه.
من الصفحة نفسها. وهو لازم لسؤال Paymob عن مصير الدفعة.
من لوحة Paymob. وهو يثبت أن الإشعار من Paymob فعلًا.
في لوحة Paymob: Settings ثم Payment Integrations. ويجب أن يكون الرقم للعملة والبيئة نفسيهما.
تحتاج Paymob إلى اسم العميل وبريده وهاتفه. وإن نقص أحدها فلا نخترع بديلًا.
هذه المفاتيح لحساب تاجر آخر
لم تقبل Paymob مفتاح API في هذه المنطقة
لم يصل من Paymob رد يمكن قراءته
قبلت Paymob مفتاح API. أما أرقام التكامل فتثبتها أول دفعة.
اختر منطقة حساب Paymob هذا
أحد المفاتيح الأربعة غير مكتوب
المفاتيح من منطقة غير التي اخترتها
اختلطت مفاتيح التجربة بمفاتيح التشغيل الحقيقي
اكتب رقم تكامل واحدًا على الأقل
فوري باي
كود التاجر
المفتاح السري للتوقيع
مدة صلاحية رقم الدفع بالدقائق
تعطيه فوري عند إعداد الحساب
يوقّع كل طلب وكل إشعار بين المتجر وفوري
لا يبقى الرقم صالحًا بعد انتهاء حجز البضاعة. إذا تُرك فارغًا ولا حجز للبضاعة، فالمدة هي التي حددتها فوري للتاجر.
صفحة البطاقات عند فوري لا يمكن حصرها ببنك واحد أو شبكة بطاقات واحدة
كود التاجر أو المفتاح السري غير مكتوب
كود التاجر يخص حسابًا آخر غير هذا الحساب
قبلت فوري كود التاجر والمفتاح. طرق الدفع تثبت بأول دفعة لكل منها.
لم تقبل فوري كود التاجر أو المفتاح السري
لم تصل من فوري إجابة يمكن قراءتها
غيّر شخص آخر إعدادات الدفع في هذه الأثناء. راجع التغييرات ثم احفظ مرة أخرى.
اختر حسابًا يمكنه خدمة أكثر من متجر.
هذا الحساب تابع لبوابة دفع أخرى.
اختر المتجر والعملة.
أقل مبلغ وأعلى مبلغ غير صحيحين.
اختر أين تظهر: الموقع أم التطبيقات.
اختر طريقة دفع توفرها هذه البوابة.
هذه البوابة لا تقبل هذه العملة.
لا يشترك متجران مستقلان في حساب واحد إلا إذا كانت البوابة تبيّن لمن كل دفعة.
اختر تجريبي أو حقيقي.
السطر نفسه مكتوب مرتين.
حسابان سيستقبلان الدفعة نفسها. غيّر أولوية أحدهما أو مبلغه أو مكان ظهوره.
يمكن الرجوع فقط إلى نسخة سبق نشرها.
هذه المسودة نُشرت أو حُذفت من قبل.
هذه البوابة لا تستطيع خدمة أكثر من متجر بعد.
حدد أولًا الشركة التي تبيع في هذا المتجر.
ليس لهذا المتجر عملة واحدة. أضف حساباته يدويًا.
لم تُنقل هذه البوابة في هذا المتجر.
هذا الحساب يخدم متاجر أخرى الآن. أرجع تلك المتاجر أولًا.
حلّ حساب آخر محل هذا الحساب.
هذا الحساب لشركة أخرى، ولم يوافق أحد على أن تحصّل المال عن البائع.
حدد الشركة صاحبة حساب التاجر هذا.
حدد منطقة هذا الحساب.
الإعدادات المشتركة لا تحتوي على كل المفاتيح التي يحتاجها الدفع.
تغيّرت المفاتيح المشتركة بعد إنشاء حساب منها.
من الإعدادات المشتركة
أُعيد إلى الإعدادات السابقة
نُقل من الإعدادات السابقة
هذه البوابة ترد المال من موقعها فقط. نفّذ الرد هناك ثم سجّله هنا.
نتيجة هذا الرد معروفة من قبل.
طُلب هذا الرد من قبل بمبلغ آخر.
لا يُرد إلا المال الذي تم تحصيله.
اكتب مبلغًا أكبر من صفر.
هذا أكبر من المبلغ المتبقي للرد.
هذه البوابة ترد الدفعة كاملة فقط.
اكتب المرجع الذي يثبت أن المال رُدّ.
رمز التاجر
المفتاح السري لهذا الحساب. لدى Tabby منصتان منفصلتان للسعودية والإمارات، ولا يعمل المفتاح إلا في منصته. تبدأ مفاتيح التجربة بـ sk_test.
الرمز الذي أعطته Tabby لهذا المتجر في هذا البلد، وهو ليس المفتاح.
هذا المفتاح يمكن أن يراه العملاء. وما دام فارغًا فلن تظهر خطة المزود تحت الأسعار.
سر الإشعارات
ما دام فارغًا فلن يُقبل أي إشعار لهذا الحساب، ويسأل المتجر المزود بنفسه.
يتعهد المزود بكامل المبلغ، ويُحصَّل عند الشحن أو التسليم. وتُعاد الأموال من صفحة الطلب.
رمز الاتصال (API)
رمز الإشعارات
رمز هذا الحساب. تعطي Tamara بيئة التجربة والبيئة الفعلية رمزين مختلفين، ولا يعمل كل منهما إلا في بيئته.
اختر منطقة هذا الحساب أولًا. لم يُسأل المزود عن شيء.
مفاتيح هذا الحساب ناقصة. لم يُسأل المزود عن شيء.
مفتاح تجربة محفوظ في حساب فعلي، أو مفتاح فعلي في حساب تجربة. لم يُسأل المزود عن شيء.
لم يرد المزود. حاول مرة أخرى لاحقًا.
لا يقبل المزود هذه المفاتيح.
يقبل المزود هذه المفاتيح. أما أنها للمتجر الصحيح فتثبته أول عملية دفع.
انسخه من بوابة التجار لدى ديمة. والمفتاح نفسه يثبت أن الإشعار من ديمة.
اسم ترويسة التوقيع
الاسم الذي كتبته في خانة «Secret Header Key» ضمن إعدادات الإشعارات في بوابة ديمة. وما دام فارغًا فلن يُقبل أي إشعار، ويسأل المتجر ديمة بنفسه.
بالدينار الكويتي فقط. ولا تصبح العملية الموافق عليها طلبًا إلا حين تقول ديمة إن المبلغ حُصِّل.
رمز التطبيق
رقم المنصة (PlatformTypeId)
قيمة التفويض (Authorization)
اسم مستخدم التاجر
كلمة مرور التاجر
ترسل مدفوع هذه القيم عند قبول المتجر: مجموعة للتجربة وأخرى للدفع الفعلي.
تقول مدفوع إن الطلب دُفع من دون ذكر المبلغ، لذلك تنتظر كل عملية مراجعة شخص. وتُعاد الأموال من بوابة مدفوع.
اسم العميل التقني (client)
سر العميل التقني (client)
اسم مستخدم التاجر
كلمة مرور التاجر
عدد الدفعات
3 أو 4 كما في عقدك مع تالي. وما دام فارغًا فلن تظهر خطة تحت الأسعار.
ترسل تالي هذه القيم بالبريد الإلكتروني عند قبول المتجر.
ترسل تالي هذا المفتاح بالبريد الإلكتروني. ولا يُعد الطلب مدفوعًا إلا بإشعار من تالي موقَّع به.
بالدينار الكويتي فقط، وفي بيئة التجربة وحدها حاليًا: فوثائق تالي لا تذكر خادمها الفعلي.
لا تذكر وثائق المزود خادمه الفعلي، لذلك لا يمكن استخدام حساب فعلي بعد. ولم يُسأل عن شيء.
رد بوابة الدفع لا يطابق هذه الدفعة، ولا يُعرف هل أُخذ المبلغ. راجع الدفعة في موقع البوابة نفسها.
وصل المبلغ بعد أن أنهى أحد الموظفين هذه الدفعة يدويًا. تأكد هل دفع العميل بطريقة أخرى، ثم أعد المبلغ أو أنشئ الطلب.
لا يمكن إنهاء دفعة يدويًا إلا إذا لم ترد البوابة عليها ردًا واضحًا.
انتظر نصف ساعة من بدء الدفعة، فقد يكون العميل ما زال يدفع.
اكتب ما رأيته في موقع بوابة الدفع.
جاهز لاستقبال المدفوعات
جاهز للاختبار
بانتظار اعتماد الشركة
عملة غير مشمولة بالعقد
السوق غير مصرح به في العقد
منطقة المزوّد غير محددة
تعارض حسابين
يتطلب تحديث الموصل
مفاتيح هذا الحساب ناقصة
العقد غير سارٍ اليوم
لا يوجد إثبات أن المزوّد يخدم هذا البلد
لا يوجد ما يسمح به العقد وإعدادات هذا المتجر معًا
هذا الحساب غير مرتبط بأي متجر بعد
اكتب رمز كل بلد بحرفين، مثل AE
المنطقة اسم قصير وليست عنوان موقع
راجع العملات وأقل مبلغ وأعلى مبلغ لكل منها
اكتب إصدار واجهة المزوّد الذي ينطبق عليه هذا
اكتب المصدر الذي ذكر فيه المزوّد ذلك
تاريخ الإثبات غير صحيح
غيّر شخص آخر بيانات هذا البلد الآن. راجعها ثم احفظ.
اكتب من أكد هذه العملة وفي أي يوم
حل محله حساب تاجر آخر، ويكمل فقط المدفوعات التي استقبلها.
لا تمر أي دفعة عبر هذا الحساب اليوم
سيختلف الاختيار عما هو عليه اليوم، لذلك لم يتغير شيء
سيجد العميل نفس ما يجده اليوم.
يوافق شخص آخر على ما كتبته.
الموافقة على هذه الورقة
اختر سوقًا.
شركة الحساب
أكّده بنفسك
افعل هذا فقط بعد أن ترى هذا التاجر في صفحة مزود الدفع.
يتغير على العميل
تبيع في هذا السوق شركة أخرى. لا يحصّل هذا الحساب لها إلا بورقة تسمح بذلك.
عاد يعمل بإعداداته القديمة.
يعمل بإعداداته القديمة في هذا السوق
يعمل بالإعدادات الجديدة
أصبح يعمل بالإعدادات الجديدة في هذا السوق.
لا يستقبل أي دفعة حتى يؤكد المزود أو شخص أن هذه المفاتيح تخص هذا التاجر.
حساباته وترتيبه تُختار من هذه الصفحات
مكانه في الترتيب
المفاتيح التي يأخذها معه
اتركه فارغًا إذا كان المزود يخبرنا به بنفسه.
اطّلع على نقله
مسموح له بالتحصيل
انقله في هذا السوق
النقل إلى الإعدادات الجديدة
الإعدادات الجديدة
لا توجد ورقة بعد
رقم التاجر عند المزود
رقم المستند أو اسمه
الإعدادات القديمة والجديدة
يُنشأ حساب من المفاتيح التي يستخدمها الآن
مثل رقم رسالته التي تسمح بذلك.
أعده إلى إعداداته القديمة
إذا أعدته عمل كما كان من قبل، وتبقى كل دفعة استقبلها على حسابها.
الحساب الذي يستقبل المال
تمت الموافقة على الورقة.
سُحبت الورقة. لم يعد الحساب يحصّل لتلك الشركة.
كُتبت الورقة، وتنتظر موافقة شخص آخر.
هذه المفاتيح تخص هذا التاجر
يستقبل هذا الحساب أيضًا دفعات متجر أو برنامج آخر
يمكن لهذا الحساب استقبال الدفعات حيث هو مفعّل.
لا يمكن سؤال هذه البوابة من هنا.
سبق البتّ في هذه الورقة.
ما يحمله الحساب
ينتظر الفحص
تنتظر شخصًا آخر
ما قاله المزود
لا يسري عليه ما تكتبه في هذه الصفحات إلا بعد نقله.
ظهوره للعميل
الحساب الوحيد المناسب
اختير لهذه القناة تحديدًا
اختير لطريقة الدفع هذه تحديدًا
حدوده أقرب إلى هذا المبلغ
يأتي أولًا بين ما يساويه
يعمل بإعداداته القديمة
اكتب بيانات الورقة
لا يُعرض على العملاء هناك اليوم، فلا يوجد حساب يُنقل معه.
هذه ما زالت تعمل بإعداداتها القديمة. لن يرى العملاء شيئًا من هذا حتى تُنقل.
إعداداتها القديمة تحدد مكانها هنا.
اسحب هذه الورقة
لا تظهر هنا أي بوابة دفع. الدفع عند الاستلام والتحويل البنكي والمحفظة تتبع إعداداتها الخاصة.
لا يوجد عنوان إشعارات لهذا الحساب بعد.
رسم بلا رقم:
الفترة المقفلة لا تُفتح من هنا.
فرق حتى هذا الحد هو تقريب
تظهر الدفعة هنا بعد أن يدفع العميل عبر بوابة دفع.
حساب تجريبي
الحسابات وقواعدها
بعد الحفظ يظهر مكان لرسمين آخرين.
وافق عليه شخص أو انتهى
هناك رسم آخر لبعض البطاقات أو طرق الدفع، ولم يذكر مزود الدفع نوع هذه الدفعة.
يجب أن يوافق عليه شخص آخر.
تم الحفظ. سيراجعه الآن شخص آخر.
توجد قواعد أخرى للشيء نفسه تبدأ في اليوم نفسه.
قبل الرسوم
الدفاتر مقفلة حتى
بطاقات أجنبية
بطاقات محلية
تغييرها من يوم لاحق
الرسم على
تحويل العملة
اعتراض على دفعة
تحويل إلى البنك
مبلغ ثابت
نسبة ومبلغ ثابت
شرائح بحسب المبلغ
مركز التكلفة
عملة الدفاتر
عملة التسوية
العملة التي يدفع بها العميل
أيام التأخير
أيام إضافية قبل التنبيه
أيام حتى الوصول
هل يعود هذا الرسم عند الاسترداد؟
تُقارن كل دفعة بكشف المزود والتحويل والبنك. لا يتحرك أي مال ولا ينتظر أي عميل بسببها.
اتركه فارغًا لكل العملات.
تسوية بوابة الدفع
المتوقع بعد الرسوم
غير مربوط
ليس بعد
جزئيًا
نعم
رسم مزود الدفع
من مبلغ
رصيد مرحّل
رسم تحويل العملة
اعتراض
رسم الاعتراض
اعتراض كسبه المتجر
ضريبة الرسم
رسم الاسترداد
أُفرج عنه
تحويل إلى البنك
رسم التحويل
سطر لم يُحدد نوعه بعد
محجوز لدى مزود الدفع
لكل ما ليست له قواعد خاصة
في الدفاتر
بعملة التسوية.
يمكن أن تنتهي اليوم أو بعده، وليس قبل أول يوم لها.
الفترة المقفلة لا تُفتح مرة أخرى.
ليس هذا هو السبب
رقمه في قائمة مصادر الكشوف.
نوع المال
آخر يوم لسريانها
اترك المجهول فارغًا. لا نعدّه صفرًا أبدًا.
الباقي للمتجر
يتابعه
إعادتها إلى مسودة
حساب التاجر
لم يعتمد أحد رسوم هذه البوابة بعد
لا يوجد رسم
لا يوجد حساب تاجر بعد
لن تُطبق هذه القواعد على أي دفعة بعد ذلك اليوم.
لا توجد دفعات هنا
لم تكن هناك قواعد لهذه الدفعة، لذلك لا يوجد مبلغ متوقع لها بعد.
لا توجد قواعد سارية بعد
لم يذكرها أي كشف بعد.
لم يُقرأ أي كشف لهذا الحساب بعد
لم يُعلن عن أي تحويل لها بعد.
رقم المحاولة
رقم العقد
رقمها لدى مزود الدفع
مسجلة في Odoo
من الأسبوع بدءًا من 0 للأحد، أو من الشهر.
شخص يكتب السبب وآخر يوافق. لا يُسجل أي قيد لموازنة الفرق.
يمكن تغيير المسودة فقط.
هذه البطاقات فقط
طريقة الدفع هذه فقط
مستحق ولم يصل إلى البنك
تطبيق أندرويد
تطبيق آيفون
رابط دفع
صندوق البيع
اعتراض
دفعات تجريبية
اقتراح هذه القواعد
سعر الصرف
الفعلي
وصل إلى البنك
القواعد سارية
قواعد تنتظر موافقة شخص ثانٍ
احفظ ما غيّرته قبل الاقتراح.
كتابة السبب
دفتر يومية البنك
الحساب الوسيط
الاعتراضات
فرق العملة
الرسوم
ضريبة الرسوم
المال المحجوز
المقبوضات
المبالغ المستردة
محفظة مزود الدفع
كل يوم
مرتين في الشهر
عند طلب المتجر
تمت الموافقة
انتهى بوصول الدليل
ينتظر الموافقة
ينتظر الدليل
ضمن التقريب
تعديل غير متوقع
مبلغ الدفعة
الرسم
ضريبة الرسم
لم يصل الكشف في موعده
ذكر المزود دفعة غير معروفة هنا
سطر لا يخص أي دفعة
سعر الصرف
التحويل أقل من الكشف
الدفعة نفسها ذُكرت مرتين
لم يصل التحويل في موعده
وصل إلى البنك أقل مما حُوّل
وصل إلى البنك أكثر مما حُوّل
تنتظر الموافقة
خصم البنك رسمًا
طالبنا به مزود الدفع
لم يُرد الرسم عند الاسترداد
سبب آخر
خطأ من المتجر
استخدم المزود سعر صرف آخر
غيّر المزود رسومه
هما حركتان مختلفتان
وصلت إلى البنك
فيها فرق
في الكشف ولم تصل إلى البنك
تنتظر الكشف
تسويات بوابات الدفع
يجب أن يصل إلى البنك
سبقك شخص آخر. راجعه مرة أخرى.
بحسب كشف المزود
شرائح بحسب المبلغ
ما زال مال المتجر وليس رسمًا
ضريبة الرسم
نسبة ضريبة الرسم
يحددها المحاسب. لا يُسجل أي قيد من هنا.
أُقفلت دفاتر هذه الأيام.
ينتهي اليوم عند
تمت الموافقة على الفرق وما زال ظاهرًا.
الفرق مفتوح من جديد.
الدليل ومكانه.
رسم الدفعة يُؤخذ من تسويتها
رقم دفعة أو كشف أو تحويل.
رقم طلب أو دفعة أو كشف أو تحويل.
الدفعة الأصلية
المستحق على مزود الدفع
حوّل مزود الدفع
عادت القواعد مسودة.
حُفظت القواعد كمسودة.
تسري القواعد من أول يوم لها.
القواعد التي طُبقت عليها
عندها تأخذ تكاليف التشغيل الرسم الفعلي للبوابة بدل الرسم المقدّر.
حصة هذه الدفعة
مصدر كشوفه
كشف المزود
التحويل والبنك
وصل التحويل ناقصًا، ولا يُعرف من أي دفعة نقص.
هذه تجربة. لم يتحرك أي مال.
المنطقة الزمنية لمزود الدفع
إلى مبلغ
ذُكر مرة ثانية
هناك رسمان للشيء نفسه.
تقسيط بطاقات البنوك
تحويل بنكي
صفحة مزود الدفع
إنستا باي
تحويل يدوي
محفظة الهاتف
كود دفع نقدي
الدفع لاحقًا
تطبيق مزود الدفع
محفظة المتجر
الفروقات
متابعة المستحق على كل بوابة، دفعة بدفعة
المبلغ المتوقع من كل دفعة وما وصل منه فعلًا.
ما يأخذه مزود الدفع
مجموع الكشوف
على ماذا تسري
المتوقع
متى يصل المال
موعد وصول مال كل حساب وما يأخذه مزود الدفع.
أين يُسجل
مكان الدفع
كتابة قواعد جديدة
سعر مزود الدفع
أين وصل المال
قواعد هذا الحساب
موعد التحويل
في أي يوم
أقل رسم
أعلى رسم
ضمن تحويلات وصلت ناقصة، ولم يُحسب هنا في ما وصل
ينتظر من يراجعه
كشف مزود الدفع
في Odoo
رقم التكامل للدفع نقدًا في المنافذ (Kiosk)
رقم التكامل لتقسيط بطاقات البنوك
رقم التكامل لتقسيط valU
رقم التكامل لتقسيط Souhoola
رقم التكامل لتقسيط Forsa
رقم التكامل لتقسيط Aman
رقم التكامل لتقسيط Contact
رقم التكامل لتقسيط MOGO (MID Takseet)
رقم التكامل لتقسيط TRU
رقم التكامل لتقسيط Sympl
رقم التكامل لتقسيط Seven
رقم التكامل لتقسيط KLIVVR
رقم التكامل لتقسيط Halan
رقم التكامل لتقسيط Premium
رقم التكامل لتقسيط Mylo
لحساب في مصر فقط. في لوحة Paymob: Settings ثم Payment Integrations. اترك ما لا تعرضه فارغًا. إذا اختلف الرقم بين عملة وأخرى فاكتب: EGP 123, USD 456
أحد أرقام التكامل غير مفهوم. اكتب الرقم وحده، أو: EGP 123, USD 456
أُلغي الطلب، لكن العميل ما زال يستطيع الدفع له، لأن إنهاء الدفعة لدى بوابة الدفع لم ينجح. أنهِ الدفعة في موقع البوابة
لم تُنهِ بوابة الدفع هذه الدفعة، وما زال العميل يستطيع دفعها هناك. أنهِها هنا فقط إن أردت أن يدفع العميل بطريقة أخرى رغم ذلك
اكتب عدد ساعات حجز البضاعة رقمًا صحيحًا من 1 إلى 720، أو اتركه فارغًا
ساعات حجز البضاعة لرمز الدفع
لا يستطيع أحد غير العميل شراء هذه البضاعة إلى أن يدفع، وقد يبدو المنتج نافدًا إن كثرت الرموز غير المدفوعة. لا تُحجز البضاعة أطول من مدة صلاحية الرمز. اتركه فارغًا لتُحجز بالدقائق المحددة للمتجر كله
لا تُحجز البضاعة بالساعات إلا لطريقة يمكن للعميل أن يدفع بها لاحقًا، مثل رمز الدفع
يستطيع إنهاء دفعة لم ترد البوابة عليها بوضوح
انتهت هذه الدفعة ويستطيع العميل الدفع من جديد
دفعات بلا رد
لا يمكن دفع السلة نفسها مرة أخرى حتى ترد البوابة أو تنهي أنت الدفعة
ماذا قالت البوابة
رد يحتاج أن يقرأه شخص
الرقم لدى البوابة
رقم هذه الدفعة
أنهِ هذه الدفعة
ابحث عن هذه الدفعة في صفحة البوابة أولًا. إذا وصل مالها لاحقًا نسجله ولا ننشئ طلبًا.
كل دفعة لها رد
تظهر هنا كل دفعة لا ترد عليها البوابة
ردّت البوابة الآن ولم نحتج إلى إنهاء شيء
لم يُكتب طلب بعد
دفعة|دفعات|دفعة
الدفع لاحقًا
كيف يعمل؟
قارن بين الخطط
تقرر الشركة بشأن طلبك عند الدفع. ما تراه هنا لا يبدأ شيئًا.
تدفع اليوم
عدد الدفعات
مجموع ما تدفعه
رسوم الشركة
اقرأ الشروط
لم تذكره الشركة
تعرض هذه الشركة خطتها بنفسها.
لم تذكر الشركة شيئًا عن الرسوم.
بلا رسوم
المجموع يشمل رسومًا قدرها :amount
المجموع أعلى من السعر بمقدار :amount
كل يوم
:payments، كل دفعة :amount
تدفع اليوم :amount
تدفع اليوم :first، ثم :payments، كل دفعة :amount
تدفع اليوم :first، ثم :payments
اكتب 0 فقط إذا ذكرت الورقة أنه لا رسوم. الفارغ يعني أنها لم تذكر.
كل البضائع
بلا ترتيب محدد
يوم أو أسبوع أو شهر
اتركه فارغًا إذا كانت الدفعات متساوية.
الدفعة الأولى بالنسبة المئوية
من مبلغ
حتى مبلغ
البضائع المخفضة
المخفضة فقط
غير المخفضة فقط
إخفاء الخطة لا يغيّر الدفع بهذه الشركة.
تحت سعر المنتج
يلزم عقدها بعرض أداتها، ولم يقرر أحد بعد.
يلزم عقدها بعرض أداتها هنا، فلا يمكن إخفاؤها ما دامت الشركة تستقبل الدفع.
يلزم عقدها بعرض أداتها مع كل سعر هنا، فلا يجوز أي شرط يضيّقها.
احفظ الشعار
احفظ الورقة
اتركها مخفية
رابط الشروط
اسم الخطة
هذه الأقسام فقط
هذه المنتجات فقط
هؤلاء البائعون فقط
ما عدا هذه الأقسام
ما عدا هذه المنتجات
ما عدا هؤلاء البائعين
لا توجد في هذا المتجر شركة للدفع لاحقًا.
لم يقرر أحد بعد
لا يُدفع شيء ولا يبدأ أي طلب.
رقم المنتج
على الحاسوب
على خلفية داكنة
على خلفية فاتحة
فقط الملف الذي تعطيه الشركة لتجارها. إلى أن يُرفع يظهر اسمها نصًا.
ترتيب الشركات
الخطة تحت السعر
الخطط تحت السعر
خطط مؤكدة كتابيًا
معاينة
جرّب سعرًا مخفضًا للقطعة
اضبطها
اعرضها
هل تعرض خطتها تحت سعر المنتج؟
شغّل الدفع أو أوقفه
لا تستقبل الدفع هنا، فلا يظهر شيء
تستقبل الدفع هنا
يلزم عقد هذه الشركة بعرض أداتها.
الدفعة الأولى
الدفعة الأخيرة
حُفظ الشعار.
شعار الشركة
أرقامها وبينها فاصلة
أرقامهم وبينها فاصلة، و0 هو المتجر نفسه
هذه الشروط تضيّق ما يسمح به العقد ولا توسّعه أبدًا.
هذه الأرقام غير موجودة:
ليس لهذا الاختيار سعر.
تعرض هذه الشركة خطتها بنفسها. تُستعمل الورقة فقط حيث لا تذكر خطة.
لا تعرض هذه الشركة خطة بنفسها. لا يظهر شيء بلا ورقة معتمدة.
تستقبل هذه الشركة الدفع هنا ولم يقرر أحد بعد. إخفاء الخطة يُبقي الدفع كما هو.
لا يُباع هذا المنتج في هذا السوق.
ما يمكن للعميل دفعه لاحقًا يظهر تحت السعر. رؤيته لا تبدأ أي طلب.
ما تسمح به الشركة عند استعماله
متى تظهر
أين كُتب ذلك
مصدر الملف
أي دفعة تحمل باقي القسمة
بدونه لا تظهر خطة لمبلغ لا يقبل القسمة بالتساوي.
يُكتب المفتاح مرة واحدة ولا يُعرض بعدها.
إثبات البلد وحده لا يفتح شيئًا. يلزم معه عقد وسوق وتشغيل.
إضافة بلد للمزود
معلن ولم يثبت بعد
يستقبل هذه الدفعة حساب آخر
اكتب ما ينص عليه العقد. توسيع الحد هنا لا يوسّع العقد.
كما في العقد
حسابات الشركة المحاسبية
الفرع عند المزود
بأسمائها عند المزود، وبينها مسافة.
أقسام لا يقبلها
أغلق هذا البلد الآن
يبدأ العقد في
ينتهي العقد في
عقود هذه البوابة الموجودة من قبل
البلدان التي يُشحن إليها الطلب
بلدان المزود
بلد العقد
بلد عمل التاجر عند المزود
عملة عرض السعر
ألغه
خطط التقسيط في العقد
حالته في كل متجر
قرأت المصدر وأوافق
معرّفات التطبيقات
يسري فورًا على المدفوعات الجديدة، وما بدأ من قبل يكمل كما كان.
لا يسري إلا بعد موافقة شخص آخر.
كُتب وينتظر موافقة شخص آخر.
أُلغي ولم يتغير شيء.
تخدم عقوده عندئذ البلد الذي وُقّعت فيه.
صفحته، أو رقم رسالته.
اتركه فارغًا إذا لم يكن للعقد نهاية.
اتركه فارغًا إذا لم يعطك المزود رقمًا.
المتبقي للدفع قبل التوصيل والضريبة
العملات والحدود في العقد
مطلوب متى اخترت عملة.
لا يوجد بلد مسجل لهذا المزود
الرقم والمفاتيح
تاريخ قراءة المصدر
تعطل حساب لا يغلق غيره.
العقد الذي يشمل عدة متاجر يُربط بكل منها. لا تكتب مفاتيحه مرتين.
فقط إذا نص العقد على أكثر من ذلك
تقسيط ببطاقة البنك
إنستاباي
رمز يُدفع في منفذ
تطبيق المزود
السعر بعد الخصم
المنتج (رقمه أو رمزه)
مثبت
يُسجل في حسابات
سجّل الشركة أولًا ثم عد إلى هنا.
احفظ وانتقل إلى الاختبار
احفظ العقد
خادم المنطقة
أقسام لا يقبلها
بلدان الطلبات
خطط التقسيط
المتاجر التي يسمح بها العقد
اختبر التوافق
اختر المنطقة. عنوانها معروف ولا يُكتب.
الاتصال بالمزود
العقد واختباره
يخصم الكوبون
تتغير المفاتيح من صفحة الحسابات.
اعتماد التاجر
البلدان مقترحة حسب المتجر. راجعها قبل الحفظ.
يعمل هذا الحساب على إعداداته القديمة
دفع هذه السلة
أصبح هذا البلد مثبتًا.
أُغلق هذا البلد.
هذا الكوبون للتوصيل لا للمنتجات.
لا يباع في هذا السوق منتج بهذا الرقم أو الرمز.
اتُّخذ القرار في هذا من قبل.
ثلاثة أحرف لكل عملة، مثل AED SAR.
اربطه بالأسواق
حرفان لكل بلد، مثل AE SA.
إصدار واجهة المزود
المواقع
ما يسمح به العقد
ما تتركه فارغًا لا يقيّد شيئًا.
مصدر الإثبات عند المزود
الطلبات التي يقبلها
الشركة والبلد
من أكد هذه العملات
الشركة التي تقبض
يلزم تحديث الموصل لهذا البلد
العقد غير سارٍ اليوم
العملة غير مشمولة بالعقد
لا يقبل منتجًا في هذه السلة
السوق غير مصرح به في العقد
لا يوجد إثبات أن المزود يخدم هذا البلد
لا يقبل الطلبات المرسلة إلى هذا البلد
خطة التقسيط غير مفتوحة هنا
العقد لا يذكر هذا الموقع أو التطبيق
اختير لبلد هذا الطلب تحديدًا
يمكن بدء الدفع بهذه الصورة.
لا يمكن بدء الدفع بهذه الصورة.
لا يوجد سوق مناسب لهذا الحساب. لم يُنشأ شيء.
قد تعرض صفحة المزوّد طريقة أخفيتها هنا. أغلقها عنده أيضًا.
لكل حساب قواعده للرسوم والتسوية.
عرض تسوياته
نراسلك بخصوص هذه الدفعة على
نرسل إليه الإيصال وأي جديد عن الدفعة.
اطّلعت على هذه الطريقة بجانب السعر
انتهت مهلة الدفع، ونتحقق الآن إن كنت قد دفعت
انتهت صلاحية هذا الرقم
انتهت مهلة الدفع
رُفضت الدفعة
أُلغيت الدفعة
نراجع دفعتك
امسح الرمز للدفع
ادفع بهذا الرقم
أرسلنا إليك طلب دفع
إن كنت قد دفعت فستظهر النتيجة هنا وحدها. لا تدفع مرة أخرى قبل ذلك.
لم يُخصم أي مبلغ. ما اخترته ما زال محفوظًا، ويمكنك الدفع من جديد.
لم تتم الدفعة ولم يُخصم المبلغ. اختر طريقة أخرى أو حاول من جديد.
نحتاج إلى مراجعتها بأنفسنا. لا تدفع مرة أخرى، وسنتواصل معك.
افتح تطبيق الدفع على هاتفك
امسح هذا الرمز وتأكد من المبلغ
وافق من تطبيقك، ثم عد إلى هنا
توجّه إلى أقرب منفذ أو افتح تطبيقه
أعطهم هذا الرقم وادفع المبلغ كاملًا
احتفظ بالإيصال، وسيكتمل الأمر وحده بعد الدفع
افتح تطبيق البنك أو تطبيق الدفع
تأكد من الاسم والمبلغ، ثم وافق
عد إلى هنا، وستظهر النتيجة وحدها
لديك جهاز آخر؟ امسح الرمز منه
افتح صفحة الدفع
ادفع قبل
بتوقيت
ادفع من هاتفك بطلب دفع
عنوان الدفع الخاص بك
أوافق على إرسال طلب دفع بهذا المبلغ إلى هذا العنوان
أرسل الطلب
تتم الموافقة من تطبيقك وحده. لا نطلب رقمك السري ولا أي رمز وصلك.
لم يصلك الطلب؟
ألغِ الطلب واعرض رمزًا للمسح
لم تصلنا الدفعة بعد. يمكنك إغلاق الصفحة، وستجد الرقم نفسه عند عودتك.
ننتظر تأكيد الدفع. يمكنك إغلاق الصفحة والعودة إليها من سلتك.
دفعت، تحقق الآن
اختر طريقة الدفع
لم نتمكن من التغيير. ما تراه هنا ما زال ساريًا.
اكتب العنوان كاملًا مثل name@instapay، فرقم الهاتف وحده لا يكفي.
وافق أولًا على إرسال الطلب.
لديك دفعة لم تكتمل
المحافظ الإلكترونية
اختر محفظتك
إنستا باي
فوري
بساطة
أمان ومصاري
الوقت المتبقي:
تحصل على رقم وتدفع به في أقرب منفذ أو من التطبيق
تمسح رمزًا أو توافق على طلب دفع من تطبيقك
توافق على الدفع من محفظتك
تدفع على أقساط بعد موافقة الشركة
ادفع من تطبيقك
رقم محفظتك
اكتب رقم محفظتك كاملًا
أُرسل الطلب إلى
كي كارد
اسم المستخدم
رقم الجهاز (Terminal ID)
المفتاح العام من كي كارد
عنوان الدفع الحقيقي
تعطيك إياه كي كارد مع العقد. للتجربة واحد وللدفع الحقيقي آخر
اطلبه من كي كارد. يثبت أن الإشعار منها فعلًا. ومن دونه يسأل المتجر كي كارد بنفسه كل بضع دقائق
تجده في عقدك مع كي كارد، وينتهي بـ qi.iq. اتركه فارغًا لحساب التجربة
بالدينار العراقي فقط ومن دون كسور. كي كارد هي من تحدد الطرق الظاهرة في صفحتها، فاطلب منها إبقاء التقسيط (أقساطي) مغلقًا
اكتب اسم المستخدم وكلمة المرور ورقم الجهاز
الحساب الحقيقي يحتاج إلى العنوان المذكور في عقدك. ينتهي بـ qi.iq وليس عنوان التجربة
كي كارد تعرف هذا الجهاز. لم تُجرَ أي عملية دفع
رفضت كي كارد اسم المستخدم أو كلمة المرور أو رقم الجهاز
لم يصل رد واضح من كي كارد. حاول مجددًا بعد دقائق
زين كاش
رقم العميل (Client ID)
الرمز السري (Client Secret)
مفتاح API
عنوان الدفع الحقيقي
تعطيك إياه زين كاش مع العقد. للتجربة واحد وللدفع الحقيقي آخر
يثبت أن الإشعار من زين كاش فعلًا، وهي ترسل الإشعارات للدفع الحقيقي فقط. أعطِ زين كاش عنوان الإشعارات لهذا الحساب كي تسجّله
تعطيك إياه زين كاش عند فتح الحساب الحقيقي، وينتهي بـ zaincash.iq. اتركه فارغًا لحساب التجربة
بالدينار العراقي فقط ومن دون كسور. صفحة الدفع التي لم تُدفع تُغلق وحدها ولا يمكن إلغاؤها من هنا
اكتب رقم العميل والرمز السري
الحساب الحقيقي يحتاج إلى العنوان الذي أعطتك إياه زين كاش. ينتهي بـ zaincash.iq وليس عنوان التجربة
تعرف زين كاش هذه المفاتيح لكنها لا تسمح لها باستلام المدفوعات وقراءتها وردّها معًا. اطلب من زين كاش السماح بالثلاثة
قبلت زين كاش هذه المفاتيح. لم تُجرَ أي عملية دفع
رفضت زين كاش رقم العميل أو الرمز السري
لم يصل رد واضح من زين كاش. حاول مجددًا بعد دقائق
رقم التاجر (MID)
تجده تحت اسم المستخدم في لوحة Kashier ويبدأ بـ MID
أنشئه من Developers ثم Integrations ثم Secret Keys، مع هذه الصلاحيات: كتابة Payment sessions، وقراءة وكتابة Transactions
مفتاح الدفع (Payment API Key)
يثبت أن الإشعار من Kashier فعلًا. تجده في لوحتها ضمن Integrations
مدة صلاحية طلب InstaPay
اكتب القيمة المذكورة في عقدك مع Kashier، مثل 30. لا تنشر Kashier إن كانت بالدقائق. ومن دونها لا يظهر InstaPay لأحد
حقل رمز QR في InstaPay
اسأل Kashier في أي حقل من ردّها يأتي رمز QR واكتب مساره هنا. ومن دونه لا يُطلب رمز QR، وتعمل الطلبات المرسلة إلى عنوان InstaPay فقط
أسماء شركات التقسيط في صفحة الدفع
كما يسمّيها عقدك، مثل: forsa=forsa, mogo=mogo. اسم valU معروف مسبقًا. والشركة التي لا اسم لها هنا لا تظهر
يعمل InstaPay ومحافظ الهاتف وبساطة والتقسيط بالجنيه المصري فقط. ويجب أن تكون كل طريقة مفعّلة في عقدك مع Kashier.
اكتب رقم التاجر
أحد المفتاحين ناقص أو فيه مسافة. انسخه من جديد
رقم التاجر يختلف عن الرقم الذي فُتح به هذا الحساب
هذا المفتاح السري للبيئة الأخرى. للتجربة مفاتيح وللدفع الفعلي مفاتيح غيرها
قبلت Kashier المفتاح السري. أما رقم التاجر ومفتاح الدفع فتثبتهما أول دفعة.
رفضت Kashier المفتاح السري. تأكد أنه مفعّل، وأن له صلاحية قراءة العمليات، وأن عنوان هذا الخادم مسموح
لم تردّ Kashier. حاول بعد قليل
الدفع عبر AsiaPay
رمز التاجر
رقم التطبيق (App ID)
مفتاح التطبيق (App Key)
سر التطبيق (App Secret)
المفتاح الخاص (Private Key)
يوقّع كل طلب إلى AsiaPay ويتأكد من كل إشعار يصل منها
عنوان الدفع الفعلي
تعطيه AsiaPay مع العقد. يبدأ بـ https وينتهي بـ asiapay.iq. حساب التجربة لا يحتاجه
بالدينار العراقي فقط. ترد AsiaPay المبلغ كاملًا ولا ترد جزءًا منه. وما دامت صفحتها تقبل الدفع فلا تفتح طريقة دفع أخرى للطلب نفسه.
واحدة من القيم الخمس التي أعطتها لك AsiaPay ناقصة
رمز التاجر غير الرمز الذي فُتح به هذا الحساب
اكتب عنوان الدفع الفعلي الذي أعطته لك AsiaPay. عنوان التجربة لا يُقبل هنا
قبلت AsiaPay مفتاح التطبيق وسره. أول دفعة تثبت رمز التاجر ورقم التطبيق والمفتاح الخاص.
رفضت AsiaPay مفتاح التطبيق أو سره
لم ترد AsiaPay. أعد المحاولة بعد قليل
الدفع عبر ويل
مفتاح الربط (API)
تنشئه من لوحة ويل ويُرسل مع كل طلب
سر الإشعارات
أنت تختاره: من 10 إلى 255 حرفًا لا يمكن تخمينها. توقّع به ويل كل إشعار
بالدينار العراقي فقط، دون كسور، وأقل مبلغ 1,000. ويل هي التي تختار طرق الدفع الظاهرة في صفحتها، ولا يستطيع المتجر إخفاء أي منها. إذا كانت إحداها ممنوعة في هذا المتجر فاترك ويل مغلقة.
يعيد المتجر هذا المبلغ إلى العميل عن دفعة تمت عبر ويل، بعد أن وافق المتجر على الاسترداد. رقم هذا الاسترداد هو
مفتاح الربط ناقص
اكتب سرًا للإشعارات من 10 إلى 255 حرفًا
قبلت ويل مفتاح الربط. لكنها لا تذكر هل المفتاح للتجربة أم للدفع الفعلي، وأول دفعة تثبت ذلك.
رفضت ويل مفتاح الربط
لم ترد ويل. أعد المحاولة بعد قليل
لا يوجد في حساب Paymob رقم تكامل لطريقة الدفع هذه بهذه العملة. اكتبه في الحساب أولًا.
الرقم المكتوب هنا لطريقة الدفع هذه يختلف عن الرقم الموجود في حساب Paymob.
لا تقدّم Paymob طريقة الدفع هذه في منطقة هذا الحساب.
ستعرض صفحة Paymob طريقة دفع أغلقها هذا المتجر. افتح طرق الدفع واحدة واحدة بدلًا من الصفحة.
ڤاليو
سهولة
فرصة
تقسيط أمان
كونتكت
موجو (ميد تقسيط)
سيمبل
سيفن
كليفر
حالا
بريميوم
مايلو
أوكتو
ماي فوري تقسيط
إرادة للتمويل
قبل تشغيل المتجر تتأكد تابي من أن سطرها ظاهر تحت كل سعر، في صفحة المنتج وفي السلة، مهما كان المبلغ.
اختر طريقة الدفع، واكتب اسم البرنامج بحروف إنجليزية صغيرة وبدون مسافات
طريقة الدفع هذه لا تتبع أي حساب في هذا المتجر
افتح طريقة الدفع هذه للحساب أولًا
صفحة بوابة الدفع هذه تعرض أيضًا طريقة دفع أغلقها هذا المتجر. اطلب من مزود الخدمة رقم ربط لا يتضمنها
المبلغ المدفوع بهذه الطريقة لا يرجع عن طريق بوابة الدفع. افتح مطالبة ليتابعها موظف
إرجاع المبالغ متوقف لطريقة الدفع هذه
طريقة الدفع هذه متوقفة لهذا الحساب
هذا البرنامج متوقف لهذا الحساب
خطة التقسيط هذه غير متاحة من هذا الحساب لهذا المبلغ
عنوان طلب الدفع أو موافقة العميل غير موجودة
خطة
البنوك وشركات التقسيط
مدفوعات جديدة
الظهور في المنتج والسلة
رقم هذه الطريقة عند المزوّد
طرق الدفع والشركات في هذا السوق
رقم السطر هو مكان الطريقة أمام العميل. ورقم الحساب يحدد من يأخذ الدفعة أولًا: الأصغر قبل الأكبر.
بلا رقم تظهر في مكان بوابتها
لكل سطر ثلاثة مفاتيح مستقلة. إذا أوقفت المدفوعات الجديدة، نستمر في متابعة ما بدأ منها حتى ينتهي.
لم تُضف بنوك أو شركات لهذا الحساب. يفتح الطرق المختارة في «طرق الدفع والقنوات».
الحدود والرقم عند المزوّد
فقط إذا أعطى المزوّد هذه الطريقة رقمًا خاصًا بها
إضافة بنك أو شركة أو خطة
البنك أو الشركة
بحروف إنجليزية صغيرة مثل valu. اكتب البنك برمزه عند المزوّد.
فقط للتحكم في خطة واحدة وحدها
أضفه إلى المسودة متوقفًا
بعد أول سطر هنا لا يفتح الحساب إلا السطور المشغّلة. نضيف سطرًا لكل طريقة مفتوحة الآن حتى لا تُغلق طريقة دون علمك. وإذا حذفت كل السطور، يفتح كل طرقه المختارة من جديد.
لا تظهر في صفحة المنتج ولا في السلة
محفظة بنكية
منفذ Paymob
أمان
بساطة
كونتكت
إي آند موني
إرادة
فوري
فرصة
حالًا
كليفر
تقسيط ماي فوري
مايلو
أوكتو
أورنج كاش
بريميوم
سڤن
سهولة
سمبل
ڤاليو
فودافون كاش
وي باي
الشركة تقرر بعد الطلب.
تدفع اليوم :first، ثم :payments، كل دفعة :amount، والأخيرة :last
تعرف على الخطط عند الدفع
هذه الخطة تختلف عن التي اخترتها قبل ذلك. راجعها قبل أن تدفع.
اطلعت على الخطة الجديدة
ببطاقة بنك. يظهر بعد شركات التقسيط.
الأولى اليوم
حصة المتجر من تكلفة التقسيط
حصة المتجر من تكلفة التقسيط
حصة المتجر من تكلفة التقسيط
دفع العميل مرتين
وصل الدفع بعد إلغاء الطلب
وصل الدفع بعد انتهاء حجز المنتجات
رفضت بوابة الدفع رد المبلغ
مبلغ مستحق للعميل
يجب أن يكون المبلغ أكبر من صفر ولا يزيد على الدفعة.
يوجد مبلغ مستحق مسجل على هذه الدفعة.
أنت تتابع هذا الأمر الآن.
سأتابع هذا الأمر
تم التسجيل، ولم ينتقل أي مبلغ.
بوابة الدفع لا تستطيع رد هذا المبلغ
سجل المبلغ المستحق للعميل. يبقى مفتوحا حتى يتفق شخصان، ولا ينتقل أي مبلغ من هنا.
سجل المبلغ
البنك أو شركة التقسيط
هذا البنك أو شركة التقسيط فقط
الاسم المختصر بحروف إنجليزية، مثل valu
منها حصة المتجر من التقسيط
تقرير بوابات الدفع
ما دفعه العملاء وما رد إليهم وما أخذته البوابات وما وصل فعلا
عرض حسب
حسب المتجر
حسب الشركة
حسب حساب التاجر
حسب بوابة الدفع
حسب طريقة الدفع
حسب البنك أو شركة التقسيط
حسب الشهر
المحاولات
المدفوعة
الرسوم وضريبتها
غير متطابقة
دفعات لم تعرف رسومها أو مبلغها بعد
الرسوم هي رقم بوابة الدفع إن ورد في كشفها، وإلا فالرقم المتوقع.
المحصل
التقرير
رد للعملاء
لم يصل بعد
رقم المتجر (Store ID)
يعطيك إياه FastPay مع كلمة مرور المتجر
كلمة مرور المتجر
تبقى على الخادم، ولا تصل إلى التطبيق أو المتصفح أبدًا
عنوان الخدمة
اكتب العنوان المذكور في عقدك مع FastPay. عنوان التجربة غير عنوان الدفع الحقيقي
المفتاح السري لإعادة المال
تجده في Store Details في لوحة التاجر لدى FastPay. من دونه لا يُعاد أي مبلغ من هنا
بالدينار العراقي فقط، ومن دون كسور. يُعاد مال الدفعة من هنا مرة واحدة، كله أو جزء منه، وما بعد ذلك يتم من لوحة FastPay.
رقم المتجر أو كلمة مروره غير مكتوب
رقم المتجر يختلف عن الرقم الذي فُتح به هذا الحساب
هذا ليس عنوان https تابعًا لـ FastPay
هذا العنوان للبيئة الأخرى: للتجربة عنوان وللدفع الحقيقي عنوان آخر
قبل FastPay رقم المتجر وكلمة مروره. وأول دفعة تثبت الباقي.
رفض FastPay رقم المتجر أو كلمة مروره. انسخهما من جديد
لم يرد FastPay. حاول مرة أخرى بعد قليل
المصرف العراقي الأول (FIB)
المصرف العراقي الأول (FIB)
معرّف العميل (Client ID)
يعطيك إياه المصرف مع المفتاح السري
المفتاح السري (Client secret)
يبقى على الخادم، ولا يصل إلى التطبيق أو المتصفح أبدًا
عنوان الخدمة
يلزم للدفع الحقيقي فقط: اكتب العنوان المذكور في عقدك مع المصرف. وللتجربة اتركه فارغًا
المدة التي يمكن فيها إعادة الدفعة
كما في عقدك: P7D تعني سبعة أيام، وPT48H تعني 48 ساعة. يُبلَّغ المصرف بها عند إنشاء الدفعة، فالدفعة التي أُنشئت من دونها لا يمكن إعادتها من هنا
بالدينار العراقي فقط، ومن دون كسور. تُعاد الدفعة كاملة، وفقط إذا كان عقدك مع المصرف يسمح بذلك.
معرّف العميل أو المفتاح السري غير مكتوب
معرّف العميل يختلف عن الذي فُتح به هذا الحساب
اكتب عنوان الخدمة للدفع الحقيقي
هذا ليس عنوان https تابعًا للمصرف العراقي الأول
هذا العنوان للبيئة الأخرى: للتجربة عنوان وللدفع الحقيقي عنوان آخر
مدة إعادة الدفعة مكتوبة بشكل خاطئ. اكتبها مثل P7D أو PT48H
قبل المصرف المفاتيح. وأول دفعة تثبت الباقي.
رفض المصرف معرّف العميل أو المفتاح السري. انسخهما من جديد
لم يرد المصرف. حاول مرة أخرى بعد قليل
كي كارد
زين كاش
فاست باي
المصرف العراقي الأول
آسيا باي
افتح تطبيق FIB
افتح تطبيق FIB للأعمال
افتح تطبيق FIB للشركات
أو اكتب هذا الرمز في التطبيق
لا يمكن إلغاء هذا الرقم. إذا اخترته، فلن تستطيع الدفع بطريقة أخرى حتى تنتهي مدته
لا أحد يستطيع إلغاء هذا الرقم لدى بوابة الدفع. إذا سمحت للعميل بالدفع بطريقة أخرى، فقد يدفع مرتين. اكتب السبب
مبالغ تُرد يدويًا
لا يُرسل شيء من هنا. أعد المال أولًا، ثم سجّل ذلك.
سبب الانتظار
البوابة لا تستطيع رد هذا المبلغ
لم تخبرنا البوابة هل ردّت المبلغ
سجّل ما حدث
هل استلم العميل هذا المبلغ؟
نعم، وصل المبلغ إلى العميل
لا، وأغلق هذا الطلب
اختر هل استلم العميل المبلغ.
ما يثبت ذلك، مثل رقم التحويل
لا توجد مبالغ تنتظر الرد
يظهر هنا كل مبلغ لا تستطيع البوابة إتمام رده.
أُغلق هذا الطلب وسُجّل.
ردّت البوابة الآن، فلم نحتج إلى تسجيل شيء.
ينتظر الموافقة
سُجّلت الورقة وهي تنتظر الموافقة.
المزوّد هو من يختار طرق الدفع داخل صفحته.
إن أراد العميل طريقة أخرى
ينتظر حتى تنتهي صلاحية هذا الرقم، لأن لا أحد يستطيع إلغاءه
بلا رد من البوابة
أرقام لم يدفعها العملاء بعد
ينتظر العميل
يمكن دفعه حتى
اسمح للعميل بالدفع بطريقة أخرى
لا يوجد رقم دفع لم يُدفع بعد
يظهر هنا كل رمز أو طلب دفع ما زال العميل يستطيع دفعه
كلمة مرور الواجهة البرمجية
عنوان عقد المزوّد ناقص
عنوان MTN من العقد ناقص. يُضاف إلى قائمة المتجر قبل فحص الحساب.
هذا ليس عنوانًا لـ MTN يعرفه المتجر
اختر خطة السداد
نسأل الشركة عن خططها
الخطة التي اخترتها لم تعد متاحة. راجع الخطط واختر من جديد.
اطّلعت على هذه الخطة بجانب السعر
الخطة التي اطّلعت عليها بجانب السعر غير متاحة لهذا المبلغ. اختر واحدة من هذه الخطط.
أعادت بوابة الدفع هذا المبلغ
لا تستطيع بوابة الدفع إعادة هذا المبلغ بنفسها، فصار مهمة لموظف في قائمة المبالغ التي تُعاد يدويًا. لم يُرسل شيء بعد
رفضت بوابة الدفع إعادة هذا المبلغ، ولم يُرسل شيء. يمكن المحاولة مرة أخرى
استلمت بوابة الدفع طلب إعادة المبلغ ولم تنهه بعد. اضغط لاحقًا لمعرفة النتيجة، ولن يُرسل مرتين
لا يُعرف بعد هل أعادت بوابة الدفع هذا المبلغ، ولن يُرسل مرتين. إن لم يصل جوابها، يؤكد موظف ما حدث من قائمة المبالغ التي تُعاد يدويًا
تعذر تحديد ما يقابل هذا المبلغ من الدفعة الأصلية، فلم يُرسل شيء
أُعيد هذا المبلغ من قبل
هذا المبلغ في طريقه إلى العميل عبر بوابة الدفع، فلا يمكن اختيار طريقة أخرى أو رفض الطلب
دُفع هذا الطلب عبر المنصة، لذلك تعيد المنصة وحدها مبلغه
إذا اخترت الإعادة بطريقة الدفع نفسها، تُرسل بوابة الدفع المبلغ إلى العميل عند الضغط على الزر
إذا اخترت الدفع الرقمي، تُرسل البوابة التي استلمت المبلغ المال إلى العميل عند الضغط على الزر
حسابات الموردين
ما علينا لكل مورد، وما لنا عنده، وما نطالبه به. لا يُخصم أحدها من الآخر.
أضف فاتورة
احفظها كما كتبها المورد. لا تُحسب في التكاليف حتى تُعتمد.
أضف إشعارهم الدائن
اعتُمدت الاتفاقية
حُفظت الاتفاقية مسودةً
أُلغيت الاتفاقية
الاتفاقيات مع الموردين
هل يشتري المتجر البضاعة ويبيعها، أم يكون وسيطًا بعمولة فقط.
كل ما بقي
المبلغ غير معروف
الاعتماد يُدخل السطور الموزعة في التكاليف، ولا يدفع شيئًا.
طالِب به
الفاتورة التي يرسلها المورد
الفاتورة التي يصححها
للإشعار الدائن فقط: رقم تلك الفاتورة في هذه اللوحة.
رسوم
وُزّع السطر
فاتورة المورد
النوع يجب أن يكون goods أو shipping أو fee
يجب أن يحمل الصف الأول أسماء الأعمدة، ومنها amount أو unit_price
لا مبلغ فيه ولا سعر
رقم غير مكتوب بصيغة بسيطة مثل 1234.50
الملف غير محفوظ بترميز UTF-8
نص أطول من اللازم
السطور أكثر من 500
الضريبة تكلفة علينا
الضريبة ليست تكلفة علينا
لم يُقرَّر بعد
اعتُمدت الفاتورة
حُفظت الفاتورة
فواتير الموردين
فواتير الموردين الذين يرسلون البضاعة إلى العملاء مباشرة، وإشعاراتهم الدائنة.
أُقفلت الدفاتر حتى هذا اليوم
ألغِ الطلب
بعد إرسال الطلب إلى المورد، لا تُلغى القطع إلا بموافقته.
مطالبة على المورد
حُسب ثم أُلغي
سعر خاطئ
أرجعه العميل
وصل أقل مما حُسب
تنازلنا عنها
سُدّد بعضها
سُوّيت
تنازلنا عن المطالبة
فُتحت المطالبة
مطالبات بلا مبلغ
أقفل الدفاتر
الدفاتر المقفلة
تكاليف الأيام المقفلة لا تتغير. والفاتورة التي تصل بعدها تُسجل في الأيام المفتوحة.
مقفلة حتى
قناة البيع
المورد
ما حُصّل من العميل
منفصل عما علينا للمورد.
أُخذ من العميل
سُلّم إلينا
حُفظ التحصيل
تكلفة القطعة
حُفظت التكلفة
بلد المتجر
عمولة صانع المحتوى
سُلّم إلى العميل
رجع إلى المورد
أرسله المورد
حُفظ. لم يتغير مخزوننا.
قبله المورد
لم يُرسل بعد
أُرسل إلى المورد
في الطريق إلى العميل
ينتظر أن يرسله Odoo
حسابات الموردين
سجّل ما دُفع للموردين، وما استُعمل منه، وما عليهم لنا. لا يدفع لأحد.
فواتير الموردين
فاتورة المورد بعد اعتمادها تصير تكلفة السطور التي تخصها.
قراءة شحنات خدمات الموردين
الشحنة التي تستلمها خدمة المورد تكتب الطلب ورقمه ورقم تتبعه بنفسها.
يجوز أن يرسل Odoo الطلب
يمكن عندها أن تنص الاتفاقية على أن Odoo هو من يطلب من المورد لا المتجر. الطلب من جهة واحدة فقط.
بضاعة يرسلها الموردون
حدد لكل سطر من البيع مصدر بضاعته، مع طلب واحد لكل مورد. المفاتيح الأخرى تحتاج هذا المفتاح.
وزّع
حدد الطلب الذي يخصه كل سطر. لا يمكن أن تزيد الأجزاء على السطر.
وزّع بحسب تكلفة البضاعة
فاتورة المورد الذي أرسل البضاعة
تكلفة تقديرية بانتظار فاتورة المورد
كل القنوات
كل الشركات
كل الحالات
كل الموردين
في كل مكان
ملف الفاتورة
يُحفظ بشكل خاص مع الفاتورة. وتُقرأ السطور من ملف CSV.
الصف الأول يحمل أسماء الأعمدة
من وإلى
تنازل عنها
بضاعة يرسلها الموردون
البضاعة التي تذهب من المورد إلى العميل مباشرة لا تدخل مخزوننا أبدًا.
بضاعتنا في مستودع القناة
بضاعتنا، تجهزها وترسلها شركة أخرى
بضاعتنا في مخزن شركة أخرى
مستودعنا
من المورد مباشرة
لم يُحدَّد بعد
بائع في السوق
يرسل Odoo هذا الطلب، أو تنطبق اتفاقيتان معًا
ضمن التكاليف
إشعار دائن من مورد يرسل إلى العملاء
فاتورة مورد يرسل إلى العملاء
احفظ الفاتورة
نوع البيع
سطر من طلب
مصدر بضاعة كل سطر، وما يبقى منه ربحًا.
سطور رُبطت برقمها:
انظر وقرر
أبطلها
الهامش، ما زال تقديريًا
الهامش غير معروف بعد
سجّله مرسلًا
لا يوجد سعر صرف معروف لذلك اليوم
لم يُطلب من المورد بعد
ما دُفع لهم
اكتب ما دُفع فعلًا. هذه الصفحة لا تدفع شيئًا. تعبئة المحفظة ليست تكلفة، واستعمالها لفاتورة هو السداد.
استُعمل للفاتورة
اتفاقية جديدة
تبقى مسودة حتى يعتمدها شخص آخر، ولا تُعدَّل بعد ذلك.
لا حركة في حسابات الموردين بعد
يظهر الحساب مع أول فاتورة معتمدة أو دفعة أو مطالبة.
لا اتفاقيات بعد
لا يأتي سطر من المورد مباشرة إلا بعد اعتماد اتفاقية معه.
لا فواتير موردين هنا
حتى تصل الفاتورة تبقى تكلفة البضاعة تقديرية.
لا طلبات للموردين هنا
افتح بيعًا، وحدد السطور التي يرسلها المورد، ثم جهّز الطلبات.
لا يوجد بيع بهذا الرقم
بلا مورد
لم يوزَّع بعد
لم يُستخدم بعد
لم يُرسل شيء بعد
الرقم عند المورد
رقم المستند
فقط حين يكون المتجر وسيطًا
افتح بيعًا
افتح حساب مورد
افتح البيع
طلب من قناة بيع
طلب من المتجر
عمولتنا
رقمنا أو رقمهم أو رقم التتبع
يُدفع قبل
جهّز الطلبات
سجّل مبلغًا مدفوعًا
يرسل Odoo الطلب
يرسل المتجر الطلب
حُفظ قبول المورد
سُجّل الطلب مرسلًا
طلبات الموردين
طلب واحد لكل مورد في البيع، من الطلب حتى التسليم.
الطلبات جاهزة
احفظها مسودة
خدمة الشحن التي ترسل عنهم
حُفظ مصدر البضاعة
فاتورة مورد
إشعار دائن من مورد
دفعة مقدمة
تعبئة محفظة عندهم
موردون لم يُطلب منهم بعد
اترك التكلفة فارغة إن لم تُعرف: تبقى غير معروفة ولا تُحسب صفرًا.
أُلغيت هذه الاتفاقية. اكتب اتفاقية جديدة.
توجد اتفاقية معتمدة أخرى تنص على غير ذلك للمكان والأيام نفسها.
هذا الطلب مرتبط بشحنة أخرى.
يجب أن يعتمد شخص آخر ما كتبته.
مجموع السطور لا يساوي إجمالي الفاتورة.
تحتاج الفاتورة إلى سطر واحد على الأقل.
هذه الفاتورة مبطلة.
السعر والكمية والخصم لا تعطي مبلغ السطر.
السطر بضاعة أو شحن أو رسوم.
سطر بلا مبلغ ولا سعر.
فواتير الموردين متوقفة.
الدفاتر مقفلة أصلًا حتى يوم أبعد.
هذه المطالبة مغلقة.
الوساطة تحتاج عمولة بين 0 و100 بالمئة.
لا توجد لهذا المورد فاتورة كهذه لتصحيحها.
اذكر ما حدث وعدد القطع ورقم المستند.
تنتهي الاتفاقية قبل أن تبدأ.
لا يمكن أن يكون الرقم هنا أقل من صفر.
المتجر وسيط في هذه البضاعة فقط، ففاتورتها ليست علينا.
اذكر عدد قطع البضاعة في هذا الجزء.
ذلك السطر يخص شركة أخرى من شركاتنا.
ذلك السطر طُلب من مورد آخر.
هذا السطر لم يعد موجودًا.
اذكر سبب المبلغ، وقيمة أكبر من صفر، ورقم المستند.
هذا المبلغ وهذه الفاتورة من حسابين مختلفين.
سيُحسب عدد قطع أكبر مما طُلب.
سيُرد أكثر مما حُسب.
هذا أكثر مما بقي.
هذا أكثر مما بقي للسداد.
ستزيد الأجزاء على سطر الفاتورة.
ما لنا عند المورد أقل من ذلك.
سيُسلَّم أكثر مما حُصّل.
لا توجد قطع بهذا العدد في هذا السطر.
لا توجد اتفاقية معتمدة مع هذا المورد تشمل هذا البيع.
الطلب ليس في هذه المرحلة.
لا يجوز أن يرسل Odoo الطلبات ومفتاحه متوقف.
يرسل Odoo هذا الطلب، فلا يرسله المتجر أيضًا.
هذا الجزء ضمن التكاليف أصلًا. يُصحَّح بإشعار دائن.
اذكر السبب.
رقم المستند هذا محفوظ بمبلغ آخر.
هذه الحوالة محفوظة لهذا المورّد بنوع آخر. الحوالة الواحدة تُحسب مرة واحدة.
حدد هل يشتري المتجر ويبيع، أم هو وسيط فقط.
أُلغي هذا البيع.
طُلب من المورد بالفعل. لا تُلغِ إلا بعد موافقته.
اكتب الرقم الذي أعطاه المورد.
اختر أحد موردينا.
طُلب هذا السطر من المورد بالفعل.
حدد ما تعنيه ضريبة هذه الفاتورة لنا.
تنطبق اتفاقيتان على هذا البيع بالتساوي. ألغِ إحداهما.
المتجر يشتري ويبيع
المتجر وسيط فقط
هذا متوقف
حُفظت المفاتيح
حُفظ قرار الضريبة
وصلت الفاتورة
قبِل المورد
وافق المورد
هذه التكلفة من المورد
طُلب من المورد
اضغط بعد أن ترسل الطلب. هذه الصفحة لا ترسل رسالة.
ضريبة هذه الفاتورة
حتى يقرر شخص هل الضريبة تكلفة علينا، تبقى التكلفة تقديرية.
لنا عندهم
لا شيء عليهم لنا
هذا السطر غير مرتبط بطلب بعد
كما كُتب في الفاتورة. يجب أن يساويه مجموع السطور.
حرفان، أو اتركه فارغًا لكل البلدان
استعمله لفاتورة
نطالبهم به
علينا لهم
سبب المبلغ
دور المتجر
ما عليهم لنا
تبقى مفتوحة حتى يصل إشعارهم الدائن، وليست مالًا قبل ذلك.
أين تسري
مصدر البضاعة
من يرسل الطلب
من أخذ المال
سبب المطالبة
أودو يحسب مخزون هذا المنتج. غيّره هناك.
بيع مؤكد في أودو أُلغي هنا
بيع مؤكد في أودو تغيّر هنا
يُعمل بالرقم لمدة
يؤكده موظف في أودو
يقرر موظف
بيع لم تُسجل ضريبته
الأسواق تعطي مبلغ الضريبة ولا تذكر نوعها. اسأل المحاسب.
متاجر أخرى تبيع هذه القطع أيضًا. اجعل أودو يحجز القطع لمن يدفع، واختر نوع التسليم ومكان العملاء.
مبالغ البيع
يجب أن يساوي المجموع في أودو ما يدفعه العميل هنا. البيع المختلف لا يُؤكد.
أُنشئ طلب من هذا البيع.
رف آخر يبيع من هذا المكان في أودو. يجب أن يسأل كلاهما أودو قبل أن يدفع العميل.
فور تقديم الطلب
في متاجر أخرى أيضًا
في هذا المتجر فقط
يُلغى في أودو ويُكتب من جديد
يُلغى في أودو أيضًا
أعد الحساب إلى المتجر أولًا، ثم غيّر الرف.
الربط مع أودو
جهة اتصال للضيوف
رقم جهة الاتصال في أودو التي تُكتب عليها الطلبات بلا حساب.
جهة اتصال للأسواق
تالف أو لم يُفحص
الأيام الباقية قبل انتهاء الصلاحية
لا تُباع دفعة بقي لها أقل من ذلك.
التسليمات في أودو
ما قاله أودو عن البضاعة الخارجة والراجعة. حالة الطلب لا تتغير بذلك.
الحقل الذي فيه العلامة
الاسم التقني لحقل في بيع أودو يقول من أي متجر هو.
أرقام قديمة
متاح للبيع
إعادة الحساب إلى المتجر
تعود لهذا الرف أرقام ما قبل الفتح. عُدّ البضاعة بعد ذلك.
بضاعة رجعت
بضاعة خارجة
وصل الرقم في
الفرق المقبول بين المجموعين
للتقريب فقط، مثل 0.005. الفارغ يعني لا فرق.
كيف يُبلَّغ أودو بالمبيعات
ما لا يُقرَّر هنا يبقى بيد الموظف. الحفظ لا يشغّل شيئًا.
في أودو
تُرك كما هو.
محجوز لعملاء يدفعون الآن
نوع التسليم في أودو
نوع الاستلام في أودو
اجعل أودو يحسب هذا الرف
من الآن لا يكتب أحد مخزون هذه المنتجات هنا. تأكد أولًا أن أرقام أودو صحيحة.
مخزون المنتجات المربوطة بأودو يأتي منه. والباقي يبقى كما هو.
أطول عمر للرقم
لا يُباع من رقم أقدم من ذلك.
صار طلبًا
أنشئ طلبًا منه
إنشاء الطلبات من المبيعات المعلَّمة تلقائيًا
عند الإيقاف ينتظر كل بيع في «الموضوع جانبًا» حتى يقرر موظف.
علامة هذا المتجر
حدد أولًا من يقوم بكل خطوة.
لا يوجد ربط مع أودو بعد
اربط أودو واختر شركته أولًا.
لم يصل خبر أي تسليم
تظهر التسليمات هنا عندما يبلغنا أودو بها.
لا يوجد منتج في هذا الرف مربوط بأودو بعد.
لا يوجد رف للمتجر بعد
رفوف شركات الشحن والأسواق تحسبها هي ولا تظهر هنا.
لم يُقرَّر
لم يصل بعد
لا يُباع
لم يصل خبر عن هذا الرف بعد
تُقرأ أرقام أودو كل عشر دقائق.
لا يوجد شيء موضوع جانبًا
ما لا يتفق بين المتجر وأودو يظهر هنا مع سببه.
الرقم في أودو
رقم طلب أو تسليم أو شحنة
رقم الضريبة في أودو
أودو
أودو يحسب من الآن
أودو يحسب هذا الرف
أودو يحسب هذا الرف الآن.
ملغى
ينتظر البضاعة
لم يجب أودو كما يلزم. لم يتغير شيء.
لا توجد في أودو جهة اتصال بهذا الرقم في هذه الشركة.
البيع بدأ في أودو وينتظر قرارًا
أُلغي هنا بعد خروج البضاعة
ملغى هنا وما زال مؤكدًا في أودو
ملغى في أودو وما زال مفتوحًا هنا
تغيّر هنا بعد خروج البضاعة
تغيّر هنا بعد إصدار الفاتورة
تغيّر هنا بعد تأكيده في أودو
العملة مختلفة
العميل غير مربوط بأودو
تم البت في هذا من قبل
خرجت البضاعة هنا، وفي أودو كمية أقل
خرجت البضاعة في أودو، والطلب ملغى هنا
سطر بلا منتج
لم تُختر خدمة الخصومات
البيع بلا بضاعة
لم يُختر نوع الاستلام لهذا الرف
لم يُختر مكان العملاء لهذا الرف
الربط لا يذكر أي بلد
لم تُختر جهة الاتصال لهذا النوع من البيع
لم يُختر مكان البضاعة التالفة
لم تُختر خدمة التوصيل
لم يستطع أودو حجز كل القطع
لم يعد البيع مؤكدًا بعلامة هذا المتجر
منتج ليس على رف يحسبه أودو
كمية ليست بقطع كاملة
لا يعرف أودو تسليمًا يمكن أن ترجع منه هذه البضاعة
البيع يحمل رقمنا وغير مربوط بطلب
منتج غير مربوط بأودو
استُلم في أودو مع أن المتجر هو من يستلم المرتجعات
تعذر استلام المرتجع هنا
رجعت البضاعة إلى مكان ليس من رفوفنا
رجعت بضاعة في أودو ولا يوجد مرتجع مفتوح هنا
أُرسل هنا وفي أودو معًا
لم تُسجل ضريبة البيع
الضريبة غير مربوطة بأودو
المجموعان مختلفان
أوقفه الربط
بعد الدفع
مسؤول واحد لكل خطوة
ما يفعله طرف يسمع به الآخر فقط. لا يُحسب شيء ولا يُرسل مرتين.
فُتح في
مكان العملاء في أودو
مكان البضاعة التالفة في أودو
البضاعة هناك لا تُباع أبدًا، حتى لو كان المكان داخل الرف.
مكان البضاعة في أودو
مُجهَّز وغير مفتوح
قائمة الأسعار في أودو
اقرأ الأسماء من أودو
قراءة المخزون من أودو غير مشغّلة.
مبيعات الصندوق
لا يوجد هذا الحقل في مبيعات أودو.
مبيعات البائعين
مبيعات الأسواق الإلكترونية
فريق المبيعات في أودو
مبيعات تبدأ في أودو
لا يُنظر إلا في بيع عليه علامة هذا المتجر. وبلا علامة لا يُنظر في أي بيع.
حدد أولًا أطول عمر للرقم.
حدد أولًا أن أودو هو من يحسب قطع هذا الرف.
نبيع ونترك بعض القطع
خدمة التوصيل
خدمة الخصومات
خدمة في أودو يُكتب الخصم في سطرها، فيبقى سعر البضاعة كما كان.
موضوع جانبًا
ما لا يتفق عليه المتجر وأودو. لا يحدث له شيء حتى يقرر موظف.
غيّر شخص آخر هذا في الأثناء. راجعه ثم احفظ.
بقي أن يُقرَّر
المخزون والطلبات مع أودو
من يحسب كل رف، ومن يقوم بكل خطوة من بيعه.
يُكتب بضريبة من أودو
يُكتب بلا ضريبة
هذا الربط مع أودو غير معروف.
لا يدفع العميل حتى يجيب
مراحل البيع
التأكيد يحجز البضاعة في أودو.
قُرئت الأسماء من أودو.
الباقي يُرسل لاحقًا
حُفظت إعدادات المبيعات.
الرف في أودو
اضغط «اقرأ الأسماء من أودو» لتختار بالاسم.
يُحسب الرف كما كان من قبل.
حُفظ الرف.
المتجر يحسب من جديد
المتجر يحسب هذا الرف
تُباع هذه القطع
هذا القسم غير مثبت بعد
جداوله غير موجودة. اطلب ممن يدير الخادم تشغيل التحديثات.
شركة شحن أو سوق يحسب هذا الرف بالفعل.
هذا الرف يتبع بلدًا غير بلد الربط.
قديم، لا يُباع
القطع التي تُترك
ينتظر قرارًا
المستودع في أودو
ما على الرف
متى يُؤكد البيع في أودو
قبل التأكيد تستطيع المتاجر الأخرى بيع القطع نفسها.
عندما لا يجيب أودو
يخص القطع التي تبيعها متاجر أخرى أيضًا فقط.
أين يُكتب البيع
أي مبيعات أخرى يُبلَّغ بها
طلبات المتجر نفسه يُبلَّغ بها دائمًا بعد تشغيل المبيعات.
من يحسب القطع
من يبيع هذه القطع أيضًا
إذا باعتها متاجر أخرى أيضًا، يُطلب من أودو حجزها قبل أن يدفع العميل.
من يحجز القطع لعميل يدفع
من يستلم البضاعة الراجعة
من يرسل البضاعة
طلبات هذا البلد لا تُسجَّل هنا بعد
سطور جديدة
سطور موجودة من قبل
سطور صار لها اسم
اعتُمد هذا الكشف
لا توجد دفعة بهذا المرجع
اكتب العملة بحروفها الثلاثة
هذه السطور نفسها أُخذت من قبل من ملف باسم
هذا الحساب البنكي لشركة أو دولة أخرى
أُلغيت هذه الدفعة أو فشلت
لم يبقَ في هذا السطر هذا المبلغ
في العملة الواحدة، المسدَّد هو ما وصل مع ما أخذه البنك
هذا أكثر مما بقي مفتوحًا من الدفعة
لا يوجد سعر صرف بين العملتين. اكتبه.
لا يوجد ما يُقرَّر في هذا السطر
هذان السطران لا يلغي أحدهما الآخر
لا يوجد في الملف سطر بأسماء الأعمدة المطلوبة. اكتب أسماءها كما يسميها المصدر.
هذه السطور ليست بعملة هذا الحساب
لم يعد هذا الملف محفوظًا. اختره من جديد.
تحتاج الدفعة إلى مرجعها ومبلغ أكبر من الصفر
هذه الدفعة مسجلة من قبل
هذه الدفعة لا تخص ذلك الكشف
لم يبقَ في الدفعة هذا المبلغ
المستحق في الكشف أقل من هذا المبلغ
وصل إلى البنك مال من هذه الدفعة
هذا النوع من الكشوف لا يصدر عن ذلك الحساب
هذا المصدر موجود من قبل
كل سطور هذا الملف أُخذت من قبل
يوجد كشف بهذا الرقم. تراجع عنه أولًا.
هذا الكشف معتمد ويبقى كما هو
سمِّ أولًا ما وُضع جانبًا، وراجع الفرق مع الورقة
وصل إلى البنك مال من هذا الكشف
لا يُظهر الملف هل تُكتب الرسوم بإشارة سالبة أم بدونها. حدّد ذلك في إعدادات هذا المصدر.
ليس واضحًا أي يوم تقصده هذه السطور
لا يذكر الملف رقم الكشف. اكتب رقمه.
من القناة نفسها
فقط إذا لم يذكره الملف
الإجمالي في الورقة
تُقارن السطور به
مرجع الدفعة
أسماء الأعمدة عند هذا المصدر
كل مبلغ يُستخدم مرة واحدة
سطور البنك
أحضر ملف البنك
ملف البنك
الأيام التي يغطيها الملف، حتى التي بلا سطور
خذ السطور
لم يُقرأ منه أي سطر بعد
ما كتبه البنك
سدّد
قد يكون مكررًا
استرده البنك
رسوم البنك
فرق الصرف
ماذا سدّد هذا السطر؟
وصل اليوم والمبلغ نفسهما من طريق آخر أيضًا. هل هو سطر واحد أم اثنان؟
هو نفسه مكرر
لا توجد دفعة مفتوحة توافق نصه أو مبلغه
السطر يذكرها
المبلغ وحده متطابق. راجعها أولًا.
ما أخذه البنك
فقط ما يذكره البنك نفسه
المسدَّد من الدفعة بعملتها
تركه فارغًا يعني كل المتبقي
سعر الصرف
تركه فارغًا يأخذ سعر المتجر اليوم ويثبّته
يوم السعر
سدّد هذه
رسم يخص أي كشف؟
الرسم
كان هذا الرسم
أو أنه يلغي سطرًا سابقًا
أحدهما يلغي الآخر
الملفات المأخوذة
هي وحدها تثبت وصول المال
ما على القنوات
أضف حسابًا بنكيًا
آخر أربع خانات منه
لا تكتب الرقم كاملًا هنا
أضف الحساب
مقروء حتى
لا يوجد حساب بنكي بعد
من كل كشف إلى سطره في البنك
أضف مصدرًا
نوع الكشف
حساب القناة
يأتي معه بدولته وشركته
يدفع إلى حساب
لم يُحدد بعد
أيام وصول الدفعة
كيف يكتب ما يخصمه
يظهر من الملف
بإشارة سالبة
بدون إشارة سالبة
أضف المصدر
لا يوجد كشف بعد، فلا يُعرف شيء
مستحق ولم يظهر في البنك
محتجز
الكشوف حتى
كشوف تنتظر قرارًا
لا يوجد مصدر للكشوف بعد
أضف سوقًا أو بوابة دفع أو شركة شحن، وأحضر أول ملف لها
لم يُسجَّل شيء بعد
خذ هذا الكشف
جانبًا حتى يُسمّى
المستحق في الكشف
بنود لم تُسمَّ بعد
بعد أخذ الملف تحدد معناها، ويُحفظ جوابك للملفات القادمة.
أي عمود أُخذ لأي شيء
أعمدة لم يُقرأ منها شيء
صحّح ثم اقرأ الملف من جديد
ملف الكشف
ترى ما فيه قبل تسجيل أي شيء
عاينه أولًا
لم تُقارن أعمدة هذا القالب بملف حقيقي بعد. راجعها في المعاينة.
تسويات أرسلتها القناة بنفسها
أنشئ كشفها
دفعات أعلن عنها
لم تُسجَّل أي دفعة بعد
الرصيد في البداية
اعتمد هذا الكشف
الدفعة لعدة كشوف ووصل بعضها فقط، فلا يُعرف نصيب هذا الكشف
اعتُمد في
من البيع إلى البنك
الورقة تذكر إجماليًا آخر
ما هذه البنود؟
لا تدخل تحت أي بند حتى تسمّيها، ويُحفظ جوابك لهذا المصدر.
هل هذه هي نفسها في كشف آخر؟
كل رسم ومن يذكره
قد يذكر الرسم الواحد أكثر من جهة، ويُحسب مرة واحدة.
يُحسب مرة
عن الفترة
بينها فرق
دفعات هذا الكشف
سجّل دفعة
منه لهذا الكشف
تركه فارغًا يعني كله
يوم الإعلان عنها
الدفعة مسجلة من قبل: اجعل هذا المبلغ منها هنا
المستندات في Odoo
العمل مع Odoo غير مفعّل للتسويات
لا يوجد مستند مرتبط به
سطور الكشف
من يشحن
لم يُذكر من يتحمله
ضريبة البيع
شحن دفعه العميل
نقد محصَّل عند الباب
مبالغ مردودة للعملاء
رسوم تحصيل
رسوم تقسيط
رسوم شحن
تجهيز وشحن من القناة
رسوم تغليف
رسوم تخزين
سحب المخزون أو إتلافه
رسوم المرتجعات
اشتراك
إعلانات
غرامة
ضريبة الرسوم
ضريبة مستقطعة
تعويض
دفعة متنازع عليها
رصيد سابق
مبلغ محتجز
إفراج عن محتجز
حوالة إلى المتجر
الرسوم
ضرائب الكشف
تصحيحات
بوابات الدفع
شركات الشحن
تقرير تسوية أمازون
كشف حساب ترينديول
تقرير تفاصيل كشف نون
كشف بوابة دفع
كشف شركة شحن
كشف سوق آخر
بيان السطر
بيان السطر، عمود ثانٍ
بيان السطر، عمود ثالث
صافي السطر
أول يوم في الفترة
آخر يوم في الفترة
يوم الدفعة
إجمالي الكشف
مرجع الدفعة
يوم السطر
رقم الشحنة أو التتبع
رقم الصنف أو العملية
من يشحنه
من يتحمل الخصم
دائن
ضريبة داخل المبلغ
خصم تتحمله القناة
يوم القيد
تاريخ الاستحقاق
بيان البنك
رسوم أخذها البنك
عملة الإرسال
المبلغ المرسل
حالة السطر
وصل كله
السطور متوافقة والبنك يُظهر المبلغ كله.
وصل بفرق أقل من أصغر وحدة
الفرق أصغر من أصغر وحدة في العملة.
وصل بعضه
يبقى الباقي مفتوحًا حتى يظهر في البنك.
بانتظار الحوالة
المبلغ مستحق ولم يصل بعد.
غير موجود هنا
موجود عند الطرف الآخر وليس في المتجر.
غير موجود في Odoo
موجود في المتجر وليس في Odoo.
سجلان لشيء واحد.
يحتاج إلى قرار
يوجد سطر بلا اسم أو قد يكون مكررًا، أو يختلف الإجمالي عن الورقة.
لا دليل على وصوله
لم تُقرأ سطور البنك لهذه الأيام، فلا يمكن القول إنه وصل أو لم يصل.
لا شيء للمقارنة
لا تتحرك أموال هنا.
متصل
أجابت القناة، ونجحت آخر قراءة لأموالها.
جاهز للتجربة
الطريق جاهز، لكن لم تنجح قراءة هذا الحساب بعد.
بالملفات
تأتي كشوفه ملفاتٍ يحضرها موظف.
القناة نفسها
فاتورة الرسوم
تتحمله القناة
يتحمله المتجر
القناة
أُعلن دفعه
وصل إلى البنك
باقٍ عند القناة
كشف سوق أو بوابة دفع أو شركة شحن
سطور يعطيها البنك لحساب واحد
حفظ كشوف الأسواق وبوابات الدفع وشركات الشحن
صفحة بجانب المحاسبة تأخذ ملفاتها وتعرض المستحق والمحتجز والمدفوع. لا تحرّك أي مال.
مقارنة سطور البنك بالدفعات
سطر البنك وحده يثبت وصول الدفعة. يعمل مع المفتاح السابق.
احتساب رسوم الكشف المعتمد ضمن التكاليف
فقط عندما لا ترسل القناة رسومها بنفسها، حتى لا يُحسب رسم مرتين
سمِّه
حصة شركة أخرى تنتظر فاتورة بين الشركتين بعد الموافقة، ولا ينتقل شيء قبلها.
صورة أو ملف PDF
إضافة عقد
إضافة ورقة
إضافة حصة
إضافة مصروف
اكتب ما تقوله الورقة، ثم حدد من يتحمل المبلغ.
كل المصروفات
محسوب من قبل في تكلفة المبيعات
دفعه موظف من ماله ويُرد إليه
ملف فارغ للتعبئة
شركة أخرى
أي شخص له حق الموافقة
بجانب المجموع
مبالغ معروفة لكنها لا تدخل في المجموع، أو تحتاج إلى نظرة.
فاتورة المصروف أو إيصاله
الميزانيات
مبلغ لكل نوع في شهر أو في سنة. إذا تجاوزه مصروف ظهر ذلك قبل الموافقة.
إلغاء هذا المصروف
تعديل المصروف
تاريخ الورقة
مهلة الدفع بالأيام
تاريخ الاستحقاق
إذا تُرك فارغًا فهي عملة الشركة
ترحيل إلى الدفاتر
مرحّل في الدفاتر
كل الأنواع
الجهة نفسها مذكورة مرتين في التوزيع.
كل حصة يجب أن تكون أكبر من صفر.
اكتب من يتحمل كل حصة.
اكتب مصدر سعر الصرف مع السعر.
اكتب السبب.
الموافقة على المصروفات
تسجيل المصروفات
تنزيل المصروفات في ملف
تسجيل الدفعات
الترحيل إلى الدفاتر
رؤية كل المصروفات
الإرسال إلى Odoo والأوراق بين الشركات
القواعد والميزانيات والصلاحيات
هذا المصروف محسوب بنفسه وعليه موافقة أو دفعة.
لا يكون المبلغ أقل من صفر. استخدم الإشعار الدائن للتخفيض.
أحد المبالغ ليس رقمًا.
حُفظت الميزانية
لا يمكن ضم هذه الورقة إلى ذلك المصروف.
نوع المصروف
الإعلانات
رسوم البنوك
التخليص الجمركي
الرسوم الجمركية
البضاعة التالفة
مطالبات الموظفين
بضاعة ومواد
المصروفات النثرية
الإيجار
الخدمات
البرامج
الاشتراكات
الاتصالات
تغيّر المصروف بعد أن فتحته. راجعه من جديد.
حُفظ العقد
حُفظ القرار
اكتب لكل حصة نسبة أو مبلغًا، لا الاثنين.
وزّع كل الحصص بالنسب أو كلها بالمبالغ.
خصم من البنك
فاتورة مورد
إيصال بطاقة
مطالبة
إشعار دائن
كشف من منصة
إيصال
هذا المصروف لا ينتظر موافقة.
كل ثلاثة أشهر
كل سنة
الحملة
قناة البيع
مركز التكلفة
رقم فاتورة التكاليف
إذا كانت هذه الفاتورة مسجلة في فواتير التكاليف فاكتب رقمها هناك، حتى لا تُحسب مرتين.
دفتر اليومية
نهاية الفترة
بداية الفترة
المشروع
تاريخ الخدمة
رقم التسوية
رقم الشحنة
الملف طويل. قسّمه إلى ملفات أصغر.
أعمدة ناقصة في الملف: :columns
نوع المصروف أو نوع الورقة غير معروف.
تاريخ غير صحيح. اكتبه هكذا: 2027-01-31
هذا المصروف مغلق ولا يتغير.
هذا المصروف ليس مسودة.
هذا المصروف غير موجود.
تُسجل الدفعة بعد الموافقة.
يُرحّل بعد أن يصل إلى Odoo.
يُرسل بعد الموافقة.
أنت كتبت هذا المصروف أو عدّلته أو ستسترد مبلغه، فيوافق عليه شخص آخر.
الجهة نفسها والمبلغ نفسه في أيام متقاربة:
العقد نفسه والفترة نفسها:
الملف نفسه مرفق بمصروف آخر:
الجهة نفسها ورقم الورقة نفسه في السنة نفسها:
رقم التسوية نفسه:
يوجد فرق
لم يُطابق بعد
قد يكون هذا المصروف مكررًا مع :expense. افتحه وحدد أولًا.
سقطت الموافقة بسبب تعديل
تمت الموافقة
موافقة أولى، وتبقى أخرى
طُلب ترحيله
طُلب إرساله إلى Odoo
ضُمت إليه ورقة أخرى
انتقلت حصة إلى شركة أخرى
توقف قبل Odoo
حُفظ كورقة لمصروف آخر
دُفع في Odoo
أُضيفت ورقة
ورقة لم نجد ملفها فلم تُرسل
قُرئ من Odoo
رُد المبلغ إلى الموظف
أُعيد للتصحيح
تأكد أنه ليس مكررًا
وصل إلى Odoo
قُدم للموافقة
رُبط بمستند في Odoo
المدفوع أكبر من هذا المبلغ.
اكتب لمن هذا المصروف.
حدد الموظف الذي دفع.
سلفة
تأمين مسترد
مدفوع مقدمًا
مصروف تشغيل
تحويل بين حسابات
المبلغ أكبر من المتبقي.
المورد غير موجود.
لم يجب أودو الآن. حاول بعد قليل.
المبلغ في Odoo مختلف. راجع الفرق أولًا.
لا يوجد اتصال مع Odoo. المصروفات تعمل من دونه.
لا يوجد حساب محدد في Odoo لـ :kind.
لا يوجد مركز في Odoo لـ :part.
العملة :currency غير مفعلة في Odoo.
الموظف غير مربوط بموظف في Odoo.
وحدة مصروفات الموظفين غير مثبتة في Odoo.
لا يوجد دفتر يومية محدد في Odoo.
المورد غير مربوط بمورد في Odoo.
هذه الشركة غير مربوطة بشركة في Odoo، أو الإرسال مغلق لها.
لا يوجد منتج محدد في Odoo لمصروفات الموظفين.
لا توجد ضريبة مشتريات محددة في Odoo.
ضريبة هذا المصروف لم تُحسم بعد: :why
لم تُحسم ضريبة هذا المصروف. شغّل حسم الضرائب للشركة أولًا.
الضريبة على الورقة تختلف عما تنتهي إليه قواعد الشركة. راجع الفرق أولًا.
ضريبة هذا المصروف غير مربوطة بعد بضريبة واحدة في Odoo. راجع ملف ضرائب الشركة.
للبنود ضرائب مختلفة، ومصروف الموظف في Odoo يحمل واحدة. اكتب مصروفًا لكل منها.
اختر فئة تبيّن هل اشتُريت بضاعة أم خدمة، فالضريبة تتوقف على ذلك.
ضريبة الإشعار الدائن تتبع فاتورته الأصلية. أنشئه في Odoo من تلك الفاتورة ثم اربطه هنا.
الدفاتر في Odoo مغلقة ليوم :day، وسيقيّد Odoo الفاتورة في شهر لاحق. راجع المحاسب.
الضريبة المختارة في أودو تُسجَّل ضمن التكلفة ولا تُسترد. اختر ضريبة لها حساب خاص.
هذا مستند آخر: النوع أو الشركة أو العملة أو المبلغ مختلف، أو هو مربوط من قبل.
في Odoo فاتورة لهذا المورد بالرقم :number. اربط المصروف بها، فلا تُنشأ فاتورة ثانية.
تكاليف هذه الفاتورة مسجّلة في Odoo كقيود بالفعل، وإضافة فاتورة إلى جانبها تحسبها مرتين.
هذا يُربط بحركة البنك الموجودة في Odoo، ولا يُنشأ له مستند جديد.
تُكتب الورقة بين الشركتين مرة واحدة وبعد الموافقة.
الورقة صورة أو ملف PDF حتى 10 ميجابايت.
ورقة أخرى
إيصال
إثبات تحويل
مبلغ الورقة لا يساوي الحصة.
أُضيفت الورقة
مدفوع جزئيًا
غير مدفوع
سُجلت الدفعة
أُلغي في الدفاتر
غير مرحّل
مرحّل
ينتظر الترحيل
بعض المصروفات قد تكون محسوبة من قبل في تكلفة المبيعات، فلم تُخصم هنا.
بعض المصروفات لم توزع على أحد.
بعض المصروفات تنتظر الموافقة.
سعر الصرف غير معروف لبعض المبالغ.
بعض المبيعات تنقصها فواتير التكلفة.
المبيعات في هذه الأيام كثيرة ولم تُقرأ كلها. اختر أيامًا أقل.
رقم التحويل هذا مسجل بمبلغ آخر.
تقرير المصروفات
حُذفت القاعدة
حُفظت القاعدة
بدأ في Odoo
لم يُرسل
لا يُعرف هل وصل
ينتظر الإرسال
حُفظت الإعدادات
قناة بيع
عقد متكرر
كُتب باليد
هذا المصروف موجود في Odoo أو قد يكون هناك. صححه بإشعار دائن.
تمت الموافقة
ملغى
أُعيد للتصحيح
ينتظر الموافقة
العقود المتكررة
تُكتب مسودة واحدة لكل فترة، ويراجعها شخص.
صفحة المصروفات
إذا أُغلقت اختفت الصفحة وكل ما تحتها.
قراءة المصروفات من Odoo
يظهر هنا ما سُجل هناك في الدفاتر المحددة لهذه الشركة.
تطبيق الإدارة على الهاتف
تصوير الفاتورة والموافقة من التطبيق بالصلاحيات نفسها.
أثر المصروفات على الربح
يظهر في التقرير لمن يرى كل الشركات فقط.
الإرسال إلى Odoo
تصل كمسودة بعد الموافقة، والترحيل خطوة مستقلة.
ضريبة لا تُسترد
تبقى جزءًا من تكلفة المصروف.
ضريبة تُسترد
تستردها الشركة من الجهة الضريبية، فلا تدخل في التكلفة.
مجموع البنود :lines ولا يساوي الصافي.
مجموع الحصص أكبر من المبلغ.
يجب أن يكون الإجمالي أكبر من صفر.
عملة :currency لها :decimals منازل عشرية على الأكثر.
قد يكون مكررًا
مستحق الدفع
فوق الميزانية
من عقد
غير مطابق مع Odoo
ينتظر الموافقة
بلا ورقة
الموافقة المطلوبة الآن من دور آخر.
ينتظر الترحيل
ينتظر الإرسال إلى Odoo
أُلغي المصروف
حُفظ التعديل
قُدم المصروف للموافقة
بقي مسودة
تم الربط
سُجل المصروف
سبق أن قررت في هذا المصروف.
ليست لديك صلاحية لهذا.
مصروفات الشهر
العقود المتكررة
الإيجار والاشتراكات وما يشبهها: مسودة لكل فترة تنتظر الفاتورة.
كانت موجودة من قبل
مصروفات بلا سعر صرف معروف
مصروفات كُتبت من الملف
أول يوم
ابتداءً من مبلغ
أوراق أخرى للمصروف نفسه
تقديم للموافقة
انتقل إلى شركات أخرى
عدد الأشخاص
كم المبلغ على الورقة؟
رقم معرّف الفاتورة في Odoo
بعملة الشركة
مصدر التسجيل
لا يُحسب بنفسه.
موجود هناك من قبل
اكتب معرّف الفاتورة. لا يتم الربط إلا إذا تطابقت الشركة والعملة والمبلغ.
الاسم أو الرقم
حفظ الميزانية
محفوظ كورقة أخرى للمصروف
نوع الورقة
آخر يوم
المتبقي حتى الآن
بنود الورقة
المطابقة مع Odoo
قد يكون مكررًا
قد يكون محسوبًا في تكلفة المبيعات
الشهر أو السنة
مالي الخاص ويُرد إليّ
الصافي قبل الضريبة
أضف الإيجار أو الاشتراك مرة واحدة، فتُكتب مسودته في كل فترة وتنتظر الفاتورة.
لا توجد مصروفات بعد
صوّر فاتورة من هاتفك أو اكتب المصروف هنا.
هذا تسجيل فقط، ولا يُحوّل أي مبلغ من هنا.
لا توجد أدوار أخرى بعد
بلا ورقة
أضف صورة الفاتورة أو الإيصال.
لا يوجد سعر صرف بعد
غير موزع
لا يوجد موعد قادم
ليس في القائمة
لم يوزع شيء بعد
رقم التحويل أو الإيصال
رقم الورقة
في Odoo
منه تكلفة
تُكتب مسودة واحدة لكل فترة مهما تكرر التشغيل.
أو مبلغ
أو اختر صورة أو ملف PDF
أو اكتب ما يحتاج إلى تصحيح
دُفع من
البنك أو البطاقة أو الصندوق
مدفوع جزئيًا والباقي
الورقة بين الشركتين
اكتب الفاتورة التي صدرت بين الشركتين. المبلغ بعملة الشركة التي تتحمل الحصة.
الأوراق محفوظة في المتجر ولا تُرسل إلى أي خدمة خارجية لقراءتها.
إذا لم يكن المورد في القائمة
جهة أو رقم أو كلمة
الموافقة على مصروف أو رفضه
تصوير فاتورة وتسجيل مصروف
تسجيل دفعة لمصروف
قراءة المصروفات وأوراقها
تصوير فاتورة
صورة ومبلغ ونوع، والباقي عند المراجعة.
ربح المبيعات
إذا تُرك فارغًا أُخذ سعر المتجر إن وُجد
سعر المتجر
سعر الصرف إلى عملة الشركة
قراءة من ملف
كل سطر يصبح مسودة. إذا قُرئ الملف مرة أخرى لا يتكرر شيء.
المراجع والفترة والحسابات
رد المبلغ
القواعد والميزانيات
ما هو مفعّل، ومن يفعل ماذا، ومتى تُطلب الموافقة.
مصروفات كل الشركات
تكلفة تشغيل المتجر في
حفظ وتقديم للموافقة
إعادة للتصحيح
إرسال إلى Odoo كمسودة
الإرسال إلى Odoo
ملف المصروفات المراد إدخالها
تكاليف تشغيل المتجر، من الورقة إلى الدفع.
كشف حساب هذه الجهة
لم يُدفع بعد
صوّر الورقة
حصص من شركات أخرى
إضافة التسجيل
موجود في ملفك
من يحصّل الضريبة من العميل
السلع والأسعار مع أودو
ما ينتظر قرارك. لا يُربط شيء ولا يُغيّر قبل أن تجيب.
الأسئلة
لا يوجد ربط مفتوح
بعد فتح ربط للسلع أو الأسعار أو العملاء مع أودو يظهر هنا ما يحتاج إلى قرار.
لا شيء ينتظرك
كل ما وصل من أودو أو ذهب إليه واضح.
هل هما واحد؟
قيمتان مختلفتان
يحتاج إلى إصلاح
في أودو
اعتمد هذه
اعتمد الاختيار
اربطهما
يُكتب الربط وحده. وما يختلف بينهما يُسأل عنه بعد ذلك.
أيّها هو؟
رقمه في المتجر
أضفه إلى المتجر مخفيًا
أنشئه جديدًا في أودو
أضفه موردًا
أكواد الأنواع لا تتطابق. اختر لكل نوع في أودو ما يقابله في المتجر.
لا شيء منها
اربط المتطابق بالأكواد
تم ربط
تم حفظ قرارك
حدد ما يقابل كل وحدة في المتجر بين وحدات أودو. لا يُرسل منتج قبل ربط وحدته.
اقرأ الوحدات من أودو
تمت قراءة الوحدات
مربوطة
غير مربوطة
لم نتمكن من القراءة من أودو. حاول بعد قليل.
مربوط بأودو
غير مربوط بأودو
ينتظر قرارًا
رقمه في أودو
آخر تطابق
الوزن بالكيلو
الرمز الجمركي
الكود
يبدأ العرض
ينتهي العرض
الرمز البريدي
الجوال
الرقم الضريبي
يوجد قسم في المتجر بالاسم نفسه.
لا يوجد قسم في المتجر بهذا الاسم.
يوجد مورد يشبهه في المتجر.
لا يوجد مورد يشبهه في المتجر.
منتج واحد في المتجر يحمل الأكواد نفسها.
أكثر من منتج قد يكون هو، أو بعض الأنواع لا يتطابق.
لا يوجد منتج في المتجر بهذا الكود.
كود المنتج موجود في أودو على صنف آخر.
المنتج مربوط، وهذا النوع غير موجود فيه.
تغيّر في المكانين. اختر الصحيح لكل سطر.
عليه خصم في المتجر، فلم يُؤخذ السعر القادم.
السعر القادم صفر.
سعر يُحسب في أودو بنسبة أو معادلة، ولا يُنقل.
قاعدة سعر لأصناف كثيرة، ولا تُنقل.
خدمة وليست سلعة.
أنواع المنتج غير واضحة. راجع الألوان والخيارات.
منتج آخر في المتجر يحمل هذا الكود.
السعر فيه كسور أدق من عملة السوق.
لا يوجد منه نوع مستخدم في أودو.
عرض مركب من عدة أصناف في أودو.
طقم من عدة قطع في أودو.
لم يعد موجودًا في أودو.
يُباع في أودو بوحدة أخرى.
قسمه في أودو غير مربوط بقسم في المتجر.
الكود مستخدم أكثر من مرة.
الاسم فارغ أو أطول من المسموح.
وحدته غير مربوطة. اربطها من صفحة الوحدات.
لم يُحدد هل الأسعار شاملة الضريبة.
أودو يقرّب السعر لأنه يحفظ منازل عشرية أقل.
للعنوان عنوان وطني، ولا يُغيّر من أودو.
العنوان القادم ناقص.
سطر السعر حُذف من أودو.
لا توجد عملة محددة لهذا السوق.
مقدار الوحدة غير واضح في أودو.
انتهى العرض ولا يوجد سعر أصلي في أودو.
العبوة ليست عددًا صحيحًا من القطع.
السعر بعملة غير عملة السوق.
لم يُحدد السوق لهذا الربط.
سبب آخر
هذا الجواب لا يناسب السؤال.
اختر قيمة لكل سطر.
لم نجد ما اخترته في هذا السوق.
لا يمكن ربط نوعين بنوع واحد. اختر لكل نوع مقابلًا مختلفًا.
تغيّر السؤال أو أجاب عنه غيرك. راجعه من جديد.
أحدهما مربوط بشيء آخر.
يطبق أسعار أودو التي حان يومها
يراجع ما لم يصل إلى أودو من السلع والأسعار والعملاء
كل قنوات البيع
كل الأسواق
اتجاه
نوع من البيانات
اكتب اسم الحقل فقط إذا كانت له قاعدة خاصة به. ولا يمكنه أن يفعل أكثر مما يسمح به الإعداد أعلاه.
نظرة أولى
هذه النظرة تقرأ فقط، ولا تغيّر شيئًا في Odoo.
الربط الخاص بقناة واحدة يتقدّم على الربط الذي يشمل كل القنوات.
ربط جديد
يستطيع Odoo أن ينبّهنا على عنوان خاص. لا نأخذ بما يرسله، بل نقرأ السجل من جديد في وقت أقرب.
يقرّر شخص
أوقف أحدهم كل شيء. ما ينتظر محفوظ، ويكمل عند رفع الإيقاف.
الربط
كل ربط يصل جزءًا من المتجر بشركة واحدة في Odoo، ويبدأ مغلقًا.
ما زال هناك ربط يستعمل هذا الاتصال، فلم يُحذف.
الربط يحفظ فقط أن الاثنين شيء واحد، ولا يغيّر أيًّا منهما.
أعمال تحتاج إلى إذن خاص بها
أضف الربط
العنوان والمفتاح
اسمح بالكتابة
الموافقة لهذه القيم وحدها. إذا تغيّرت طُلبت من جديد.
يردّ هذا العنوان الآن من قاعدة بيانات أخرى. أوقفنا كل ما يمرّ به حتى لا يُكتب شيء في المكان الخطأ.
آخر ردّ
كتابات تنتظر الموافقة
كما في الإعداد أعلاه
كانت القيمة عند الاثنين
في الاتجاهين
أغلق العنوان
الشركات والمستودعات
الشركة والسوق
اربط نظام Odoo
انسخ هذا العنوان الآن، فلن يظهر مرة أخرى.
العمولات
الشحن من المورّد
التكاليف والمصاريف
التجهيز والتسليم
العملاء والمورّدون
المدفوعات
المشتريات
المرتجعات والمبالغ المعادة
الضرائب
لكل اتصال مفتاحه الخاص. وإذا تعطّل واحد أكملت البقية عملها.
هذا وحده لا يكتب شيئًا. كل نوع من البيانات يُفتح في صفحة الربط الخاص به.
أمور لم تصل إلى Odoo
يُكتب هنا كل تغيير في هذه الإعدادات مع يومه وصاحبه وسببه.
اختر الشركة
يمكن أن تشترك كل الأسواق في شركة واحدة في Odoo، أو أن يكون لكل سوق شركته.
كل عمليات الربط
كل شيء متوقف
كل القراءة من Odoo
كل الكتابة إلى Odoo
حقول لها قاعدة خاصة
أولًا، أين نظام Odoo لديك؟
من Odoo إلى المتجر
من المتجر إلى Odoo
من أي يوم
اطّلعت عليها، ابدأ
محدَّث
غير مثبّت هناك
ردّ Odoo
تم الاطلاع والقبول. تبدأ القراءة في الدورة القادمة.
مكانه هنا
لم يتم الأمر
عاد إلى العمل
تم الاتصال
نعم، المقصود قاعدة أخرى
تم الإيقاف
هو المتجر نفسه
هذا هو
يمكن إرساله مرة أخرى
الكتابة مسموحة
كتابة أعمال المتاجر في أودو
يسمح للمتاجر بالكتابة في أودو عبر هذا الاتصال. وهذا وحده لا يكتب شيئًا: لكل نوع من البيانات مفتاحه الخاص.
يقرأ فقط. الكتابة إلى Odoo مغلقة على هذا الخادم.
تغيّر الأمر في هذه الأثناء. راجعه من جديد.
دعه يكمل
دع Odoo ينبّهنا عند أي تغيير
انظر مرة أخرى
تغيّرت الإعدادات بعد المعاينة. اطّلع على معاينة جديدة أولًا.
ألقِ نظرة
ضاع الردّ في الطريق. انظر في Odoo وأخبرنا بما وجدت، حتى لا يُكتب شيء مرتين.
وقت النظر
أنشئ عنوانًا جديدًا
أنشئ عنوانًا
اسم الحقل
مطلوب حتى الإصدار 18.
مطلوب حتى الإصدار 18، أو إذا كان للعنوان أكثر من قاعدة بيانات.
لم يردّ بعد
لا يوجد اتصال مع Odoo بعد
تحتاج إلى عنوان Odoo ومفتاح لمستخدم مخصّص للمتجر.
لا يوجد ما يُربط بعد
لا يقدّم أي قسم من المتجر سجلات لربطها.
لا يعمل أي قسم من المتجر بهذا بعد.
لا يناسبه أي ربط
لا يوجد ربط بعد
اربط نظام Odoo وحدّد أي شركة تتبع أي سوق.
لم يغيّر أحد شيئًا بعد
لم يُنظر فيه بعد
لم يُنظر فيه بعد
لم يُربط
لم نجد ما يناسبه
لم يبقَ هنا ما يُربط
لا يدخل شيء إلى المتجر قبل أن يرى أحدكم ما الذي سيتغيّر.
لم يُربط شيء بعد.
لا شيء يتحرك الآن بين المتاجر وOdoo
لا شيء ينتظرك
لا شيء ينتظر هنا
يظهر هنا ما لا يجوز للنظام أن يقرّره وحده.
لم يُحدَّد شيء له رقم.
الآن ألقِ نظرة عليه
الآن حدّد ما ينتقل وفي أي اتجاه
الآن حدّد أي شركة تتبع أي سوق
الرقم في Odoo
القرار لنظام Odoo
في Odoo
لا يُقرأ شيء ولا يُكتب ولا يُحفظ لوقت لاحق حتى يُشغَّل من جديد.
هذا لا يفتح أي ربط وحده. كل ربط يُفتح من صفحته.
اقرأ فقط من الآن
لا ينتقل إلا ما فُتح في الأسفل.
الاسم وحده متطابق
افتح الربط
أو جزءًا فقط
افتح أي ربط لترى ما ينقله.
اقتراحات مؤكدة
القراءة كل
اقرأه مرة أخرى
آخر قراءة
القراءة تعمل
عدد السجلات في المرة
السجلات التي قُرئت
سجلات من Odoo لم تجد مكانها
احذف الاتصال
أصلح السبب أولًا ثم أرسلها من جديد.
احفظ العنوان والمفتاح أولًا، ثم ألقِ نظرة على ما هناك.
جهّزه في الأسفل أولًا، وافتحه في النهاية.
أكثر من واحد يناسبه
أرني
أغلق الربط
تم الدخول ولم يُجرَّب
قناة البيع
غيّره شخص آخر في هذه الأثناء. هذا وضعه الآن.
أوقف كل شيء الآن
أوقفه
أوقفه الآن
عمليات الربط عليه
أوقف التشغيل
ليست هذه كلها بعد.
لم يُنظر فيه لأن هذا الإصدار من أودو لا يحتويه
الدفاتر المحاسبية
تم إيقاف التشغيل
تم التشغيل
التشغيل متوقف. لا يُقرأ شيء ولا يُكتب.
حُذف الاتصال
هو مغلق على هذا الخادم. يمكنك تجهيز كل شيء هنا في هذه الأثناء.
الاتصالات
الرمز نفسه
المرجع نفسه
الرقم الضريبي نفسه
القرار للمتجر
المتاجر وOdoo
الربط مفتوح
الربط مغلق
أُلغي الربط بينهما
لا يملك المستخدم كل الصلاحيات عليه
هذه لم تُربط بعد
هذه هي الصحيحة
هذا الاتصال يخدم المحاسبة أيضًا، لذلك يُعدَّل من صفحتها.
تغيّر عنوان هذا المتجر. لن يُكتب شيء حتى يؤكد أحدكم أنه المتجر نفسه وليس نسخة منه.
اربطها بشيء في المتجر، أو اطلب قراءتها من جديد.
اربط المحدَّد
تم الربط
إلى صفحة المحاسبة
آخر إبلاغ
قبِل قاعدة بيانات أخرى
وافق على كتابة
رفض كتابة
اختار بين قيمتين
أضاف اتصالًا
عدّل اتصالًا
ألقى نظرة على اتصال
سحب إذن الكتابة
سمح بالكتابة
حذف اتصالًا
أوقف التشغيل كله
شغّل النظام كله
أعاد إرسال خبر
ترك خبرًا دون إرسال
وضع خبرًا في ربط
طلب قراءة سجل من جديد
أغلق عنوان التنبيهات
أنشأ عنوانًا للتنبيهات
غيّر ما ينتقل واتجاهه
وافق على القراءة الأولى
أضاف ربطًا
أغلق ربطًا
فتح ربطًا
أكد أنه المتجر نفسه
رفع الإيقاف
ربط سجلات
حدّد كيف انتهت كتابة
ألغى ربط سجلين
ألغِ الربط
استعمل مستخدمًا في Odoo مخصّصًا للمتجر، وبالصلاحيات اللازمة فقط.
قيم تغيّرت في الجهتين
ينتظر اطلاعك
ينتظر الموافقة
ماذا ستفعل القراءة الأولى
ما ينتقل واتجاهه
ما ينقص هناك
ما تمت تجربته
المتوقف الآن
ما تم ربطه
مطابقة السجلات
قبل وبعد
هذه تحتاج إلى قرارك
ما ينتقل بين المتاجر وOdoo
ما ينتظر محفوظ، ويكمل عند رفع الإيقاف.
ما حدث قبل هذا اليوم لا يُمسّ.
ما وجدناه هناك
إذا تغيّر في الجهتين
أين بحثت
حدّد أيهما الصحيح، فتُعدَّل الجهة الأخرى لتطابقه.
الاتجاه
من غيّر ماذا
لماذا يمكن أن يكمل
لماذا يجب إيقافه
لماذا لا يلزم إبلاغ Odoo
ستتغيّر
فيها تعارض
تتبع ربطًا آخر
تحتاج إلى مطابقة أولًا
كتابات ضاع ردّها
الكتابة تعمل
تردّ قاعدة بيانات أخرى على هذا العنوان.
يُرسل الآن.
يطرح Odoo سؤالًا أولًا. أجب عنه داخل Odoo.
السجل يتبع شركة أخرى.
تغيّر بعد الموافقة، فيحتاج إلى موافقة جديدة.
لا يوجد المطلوب في هذا النظام. قد ينقصه تطبيق.
تعذّر الوصول إلى Odoo.
رفض Odoo القيم المرسلة.
ينتظر الموافقة.
لم يُجرَّب بعد.
لم يوجد في Odoo.
يلزم إلقاء نظرة على الاتصال أولًا.
يناسبه أكثر من واحد، ويلزم أن يختار شخص.
مستنداته أُرسلت عبر ربط آخر، ويلزم أن يقرر شخص ما يُفعل به.
الضريبة التي حمّلتها القناة على رسومها لا تساوي ما تحسبه الضريبة المختارة في Odoo.
فُتح هذا الربط قبل أن تكون للمتجر عدة شركات. حدّد الشركة التي يخصها، وحتى ذلك الحين لا يمر عبره شيء يخص أي شركة.
حُدّدت شركة الربط
أحدهما مربوط من قبل.
أوقفه أحدهم.
هناك شيء آخر في Odoo يحمل هذا المرجع.
ضاع الردّ في الطريق.
رفضه أحدهم.
الكتابة غير مسموحة على هذا الاتصال.
الاتصال في وضع التجربة، ولا يُرسل شيء.
يحتاج هذا الإصدار إلى اسم قاعدة البيانات واسم الدخول.
الموظف الذي طلبه لم يعد يملك الصلاحية.
الكتابة إلى Odoo مغلقة على هذا الخادم.
رفض Odoo المفتاح.
إعدادات هذا الربط لا تسمح بذلك.
لم يستطع المتجر إكماله. أخبر المطوّر بالاسم الذي يظهر عند الوقوف على هذا السطر.
تعثّر Odoo عدة مرات، فننتظر قليلًا قبل المحاولة من جديد.
تغيّر عنوان هذا المتجر.
هو متوقف من جهتنا.
الربط مغلق.
يوجد ربط كهذا من قبل.
لا يملك المستخدم في Odoo صلاحية لهذا.
نظرة عامة
غير مفعَّل
موجود في Odoo
غير موجود في Odoo
الضرائب وأودو
ملف الضرائب
المصادر
تقرير الضرائب
تم الحفظ.
لا شيء هنا يغيّر ما يدفعه العميل. هذه الصفحة تحدد ضريبة كل سطر وتحفظها للدفاتر فقط.
لا توجد شركة مسجلة بعد
ملف الضرائب يخص شركة واحدة في دولة واحدة. أضف الشركة أولًا.
جداول الضرائب غير مثبتة بعد
المتجر يعمل كما كان. تفتح هذه الصفحة بعد تثبيت تحديثها.
ينتظر قرار شخص
ما هو مفعّل
كل شيء متوقف حتى تشغّله لهذه الشركة.
تحديد ضريبة كل سطر
يحفظ القرار مع قاعدته ومصدره. لا يتغير أي سعر.
إيقاف المستندات التي لم تتحدد ضريبتها
ينتظر هذا المستند وحده قبل إرساله إلى أودو، ويستمر غيره.
المقارنة مع الضرائب في أودو
يقرأ الطرفين ويعرض الفروق. لا يغيّر شيئًا.
تجربة الإرسال إلى الهيئة
يعرض ما ينقص فقط. لا يُرسل أي شيء.
هذه الخاصية متوقفة لهذه الشركة.
ما لا تجيب عنه إلا الشركة
اسأل محاسبك. إلى أن تختار يُحسب يوم الطلب.
لا توجد إجابة
في أي يوم تُستحق ضريبة البيع
هذا اليوم يحدد القاعدة والنسبة.
من يحسب الضريبة
الطرف الآخر للمقارنة فقط.
جلب الاقتراحات
المحصّل
المحصّل والمحدد
ما حصّلته المستندات بجانب ما تقوله القواعد. الفرق يراجعه شخص. لا يتغير شيء.
راجعها
اسم محاسب مؤهل.
منصة البيع
متى تنطبق
اترك الحقل فارغًا إذا لم يكن مهمًا. افصل بين القيم بفواصل. في الأماكن يمكن كتابة home للداخل وabroad للخارج أو رمز الدولة.
عدد الأيام المسموح فيها بالتصحيح
المطروح بالتصحيحات
يوم التسليم
يوم الطلب
أول يوم وآخر يوم
قابل للاسترداد
الجزء القابل للاسترداد بالمئة
للمشتريات والاستيراد. ما دام فارغًا يبقى السطر غير محدد.
مؤرشفة في أودو
شركة أخرى
لم تعد في أودو
طريقة الحساب
هل تُحسب الضريبة التالية فوقها
هل يُقرّب كل سطر أم المستند كله
للبيع أو الشراء
المشتريات
عملة المستند
لغة المستند
مستندات تنتظر
تُحسب الضريبة التالية فوقها
كل النسخ
أين كُتب هذا
المنازل العشرية
الضريبة داخل السعر
الضريبة المحسوبة يدويًا
أمثلة محسوبة يدويًا
احسب الضريبة بنفسك واكتبها هنا. لا تُعتمد القاعدة إلا إذا أعطت الأرقام نفسها.
أين يُباع
العقد
نوع العميل
صنف البضاعة
من يستورد
هل الطرف الآخر مسجل
لمن البضاعة
ما الذي يُباع
إلى دولة
أول يوم
ضريبة الأرباح وإقفال الفترة يبقيان لدى محاسبك في أودو.
القاعدة بعملة أخرى
لم تذكر المنصة كم حصّلت
لم يُحدد من يحصّل الضريبة
لا يُعرف كم يمكن استرداده
هناك معلومة ناقصة عن البيع
المبلغ المرتجع أكبر من البيع
الشركة صاحبة البيع غير معروفة
الدولة غير معروفة
العملة غير معروفة
لا توجد قاعدة تشمله
يوم الضريبة غير معروف
ضريبة البيع الأصلي لم تتحدد
ضريبة أخرى للسطر لم تتحدد
لا يُعرف هل السعر شامل للضريبة
عدد القطع غير معروف
لا يُعرف هل كانت الشركة مسجلة في ذلك اليوم
القاعدة مقترحة فقط أو متوقفة
قاعدتان تشملانه بالتساوي
صنف البضاعة
أصناف البضائع
لبعض البضائع قاعدة خاصة، مثل الأدوية المدرجة. حدّد الصنف لمنتج أو لفئة كاملة.
ما مدى التأكد من هذه المصادر؟
الضريبة في أودو
اختر الضريبة الموجودة هناك. لا يُنشأ ولا يُغيّر شيء في أودو. إذا اختلف الطرفان تنتظر المستندات.
هل ضريبة كل سطر معروفة؟
ضريبة البيع والشراء
الرسوم الجمركية
الضريبة الانتقائية
ضريبة الاستقطاع
آخر مراجعة في
آخر يوم
السطور التي حددتها
سطور لا تذكر ما حُصّل
طريقة الحساب
مبلغ لكل قطعة
بلا مبلغ
ما ينقص قبل الاعتماد
يوم المراجعة واسم من راجعها.
القاعدة لا تخص شركة بعد.
آخر يوم يسبق أول يوم.
أول يوم للقاعدة.
القاعدة التي لا تنطبق تُكتب خارج نطاق الضريبة.
اسم شخص. لا يمكن لبرنامج أن يضمن قاعدة ضريبية.
النسبة.
يجب أن يفتح شخص الصفحة الرسمية ويقرأها.
سبب عدم انطباقها.
عنوان المصدر الرسمي ورقم المادة.
حدّد هل هي موثّقة أم لا تنطبق.
فقط إذا كانت الشركة مسجلة
بدون الضريبة
لم تُحسب ضريبته بعد
لا توجد دفاتر مفتوحة للضرائب في أودو بعد.
لا توجد اقتراحات لهذه الدولة
اجلبها بالزر أعلاه. قد لا تكون لدولة ما أي اقتراحات.
لا توجد قواعد لهذه الشركة بعد
خذ اقتراحًا من المصادر وراجعه مع محاسبك ثم اعتمده.
غير قابل للاسترداد
لم توجد هذه الضريبة أو هذا الوضع في أودو.
لم تتحدد وليست ضمن المجاميع
لم يتحدد شيء في هذه الفترة
رقم الضريبة في أودو
ضريبة مدفوعة يمكن استردادها
ربع سنة
سنة
رقم الوضع الضريبي في أودو
أول يوم وآخر يوم غير صحيحين.
أحد الأمثلة يعطي رقمًا مختلفًا عن القاعدة.
مثالان محسوبان على الأقل: واحد والضريبة داخل السعر وآخر بدونها.
القواعد المقترحة
عملة المبلغ الثابت
اكتبها بنقطة عشرية. اتركها فارغة إذا لم تكن للقاعدة نسبة.
مصدر غير رسمي
تعذّر فتح الصفحة
ظهر في البحث فقط
السبب والشكوك
تحت المراجعة
غير مسجلة
يُحفظ مشفّرًا ولا يُعرض مرة أخرى.
تنزيل كجدول
بيانات لمحاسبك. ليست إقرارًا ضريبيًا ولا تقدّم شيئًا. تُطرح التصحيحات في الفترة التي تمت فيها.
تقدّم الشركة إقرارها كل
التقريب على
المستند كله
كل سطر
معتمدة ومتوقفة
حددت القاعدة سطورًا بعد هذا اليوم، أو أن اليوم يسبق أول يوم لها.
معتمدة ومفعّلة
اعتمد القاعدة أولًا.
هذه القاعدة معتمدة فلا تُعدّل. اكتب نسختها التالية.
اسم القاعدة
القواعد عبر السنوات
إرسال المستندات إلى الهيئة
من سيرسل
لا أحد بعد
أودو
يبدأ الإلزام في
لا يمكن إرسال أي شيء من هنا. تكتب ما هو معروف، والتجربة تعرض ما ينقص.
عنوان الشركة
يوم بدء الإلزام
لغة المستند وعملته
الاسم القانوني للشركة
تسجيل مؤكد مع رقمه
من يرسل المستندات
ترقيم فواتيرها
المصدر الرسمي للإلزام
لا ينقص شيء. لم يُرسل أي شيء.
لم يُرسل أي شيء. آخر تجربة:
هناك ما ينقص. القائمة في الصفحة.
ترتيب الحساب
الرقم الأصغر أولًا.
أودو
المصدر
عنوان الصفحة الرسمية
المادة
اسم المصدر
فتح شخص الصفحة الرسمية وقرأها
كل ما هنا وُجد بالبحث. لم يقرأ أحد الصفحات الرسمية بعد، لذلك لا يحدد شيء هنا أي ضريبة. يراجع محاسبك كل قاعدة قبل أن تعتمدها.
موثّقة
لا تنطبق
مقترحة وتحت المراجعة
اعتمدها شخص
مفعّلة وتحدد الضريبة
اكتمل مصدرها وأمثلتها
مجاميع الفترة
أخذ اقتراح
أخذ الاقتراح
ما الذي أخذناه من الضريبة وما الذي دفعناه؟
ضريبة المبيعات
الطرفان متطابقان
التصحيحات والمرتجعات
الرسوم الجمركية
البيع لعملاء في دول أخرى
الضريبة الانتقائية
المعفى
ضريبة الاستيراد
لغة الفاتورة وعملتها
الطرود الصغيرة من الخارج
المنصات التي تحصّل الضريبة
الشركات الأجنبية
ضريبة الأرباح، للمحاسب
النسب المخفضة
متى يجب أن تسجّل الشركة
دورية الإقرار
الخدمات المشتراة من الخارج
التقريب
الفواتير المرسلة إلى الهيئة
النسبة الأساسية
هل توجد هذه الضريبة
الاستقطاع من المدفوعات للخارج
البضائع المرسلة إلى الخارج
الأدوية بنسبة صفر
المعاملة
حصّلته منصة البيع
معفى
لم تتحدد
الشركة غير مسجلة
بنسبة محددة
خارج نطاق الضريبة
يحتسبها المشتري
بنسبة صفر
قاعدة ستبدأ قريبًا
قاعدة لم تُراجع منذ مدة طويلة
قاعدة تنتهي ولا شيء بعدها
ما عُثر عليه عن هذه الدولة
لم يُحدَّد له دفتر يومية
لم يُحدَّد من يُصدر الفاتورة
هذه العملة غير موجودة في Odoo
الطلب لا يذكر عملته
العميل غير مرتبط بـ Odoo
أحد المنتجات غير مرتبط بـ Odoo
أحد أسطر أمر البيع غير مرتبط بـ Odoo
لم يُحدَّد منتج الشحن في Odoo
لم تُحسم ضريبته
الضريبة ليست ما دفعه العميل
مجموع البنود لا يساوي الإجمالي
لم يُحدَّد من يُصدر فاتورة بضاعة البائع
في Odoo أكثر من مستند له
ما في Odoo يختلف عمّا في المتجر
تاريخه قبل أول يوم للربط
فاتورته لم تُرحَّل بعد
المبلغ أكبر من المتبقي في المستند
عُدِّل الطلب بعد إصدار فاتورته
المبلغ محجوز ولم يُحصَّل بعد
ينتظر كشف حساب البنك
لا يوجد سجل للدفعة في المتجر
دُفع بعملة أخرى
الدفعة في Odoo تغطي مبلغًا آخر
لا يوجد في Odoo رصيد مفتوح يُسوَّى معه
لم يُرَدّ المبلغ بعد
طريقة انتقال المبلغ غير معروفة
يخص شركة أخرى
الشركة التي يخصها غير معروفة
البائع غير مرتبط بـ Odoo
صانع المحتوى غير مرتبط بـ Odoo
لم يُحدَّد منتج الخدمة في Odoo
أُلغي في المتجر بعد إرساله
إشعار دائن
مبلغ مُعاد
محفظة أو بطاقة
يوم صناديق البيع
فاتورة صندوق البيع
مستحقات بائع
مستحقات صانع محتوى
صرف مستحقات
مسودة في Odoo
مُرحَّل في Odoo
غير مطابق
ملغى في Odoo
المستندات في Odoo
الفواتير والإشعارات الدائنة والدفعات والمستحقات، وحالة كل منها
من المتجر إلى الدفاتر
ما الذي يؤخر المستندات
لا يُستكمل أي مستند بالتخمين. عالج السبب، فيُكمل المستند تلقائيًا خلال يوم، أو فورًا عند طلب المحاولة مرة أخرى.
لا توجد مستندات هنا
تظهر المستندات هنا بعد ربط الشركة بـ Odoo وتشغيل الفواتير أو الدفعات لها.
الربط مع Odoo متوقف. لا يُرسل شيء ولا تُعاد أي محاولة.
أعد المحاولة
ستُعاد المحاولة خلال دقائق
لا يمكن إعادة المحاولة لهذا المستند الآن
نسخة الفاتورة
لم يُصدر Odoo نسخة مطبوعة من هذه الفاتورة بعد
لم يستجب Odoo. حاول مرة أخرى بعد دقائق.
في Odoo
المتبقي
كتابة النسخة التالية
كما هي على الورقة. الإجمالي يُحسب بجانب النموذج.
إذا غيّرت المبلغ أو الجهة أو الشركة أو التوزيع سقطت الموافقة ويُقدم من جديد.
تدفعه الشركة
مال الشركة
الورقة
المصروف نفسه، ضُم الورقة إليه
تُفصل الضريبة عند المراجعة.
هما مصروفان مختلفان
هذا الرقم ليس نهائيًا
بهذا المصروف يتجاوز هذا النوع ميزانيته
يُرد إليه المبلغ
إجمالي الورقة
ينتظر الموافقة ولم يُحسب
تنتظر الورقة بين الشركتين
ينتظر شخصًا آخر
كان مستحقًا في
ما يبقى من الربح
ما هو مفعّل
كل قدرة وحدها، وكلها مغلقة حتى تفعّلها.
إلى ماذا يعود
اكتب ما تعرفه فقط. هذه الحقول تساعد في التقارير.
طبيعته المحاسبية
مصروف التشغيل وحده يدخل في مجموع التكاليف. الأصل والتأمين والسلفة والتحويل تظهر بجانبه.
تكلفة تشغيل المتجر
ما يحتاج إلى عمل
ما نوع المصروف؟
ما سيُسجل
مصدر السعر
من يتحمله
بالنسب أو بالمبالغ. ما لا يوزع يظهر واضحًا.
المدير الرئيسي يفعل كل شيء. لغيره اختر الأدوار لكل عمل. من كتب المصروف لا يوافق عليه.
من دفع
من تُطلب موافقته
تُطلب كل قاعدة تنطبق على المصروف. إذا لم تنطبق قاعدة كفت موافقة شخص آخر.
من مال من دُفع؟
تسجيل الورقة
الصفر يلغي الميزانية
رسوم ردّ المبلغ
رسوم النزاع
رسوم التحويل
رسوم تحويل العملة
شركة هذا المصدر هي شركة حسابه أو دولته
العملة التي دفع بها العميل
المبلغ الذي دفعه العميل
سعر الصرف لدى مزود الدفع
ما يحتاجه الملف
ملف كمثال
أرسل هذه الصفحة وملف المثال إلى دعم القناة عندما يختلف شكل تقريرها.
من دون هذه الأعمدة يُرفض الملف
أعمدة مفيدة إن وُجدت في الملف
كيف يُكتب الملف
ملف CSV أو Excel، وأسماء الأعمدة فوق السطور
سطر لكل حركة، وليس مجموعًا واحدًا للفترة
كل السطور بعملة واحدة
رقم الكشف داخل الملف، أو تكتبه عند الرفع
التواريخ بترتيب سنة-شهر-يوم
الرسوم والخصومات بعلامة ناقص
هذا ليس التقرير الذي يمكننا قراءته. العمود الناقص
المستندات والمطابقة
المطابقة مطفأة لهذه الشركة
تجري مطابقة هذه الشركة الآن. أعد المحاولة بعد دقائق
حد التقريب أكبر من الصفر، ولا تزيد كسوره على كسور العملة، ولا يتجاوز
لا يُجمَّد الشهر إلا بعد انتهاء آخر يوم فيه
لا يُعتمد شهر فيه فروقات مفتوحة
لا يُربط سجل غير نهائي بعد
أُرسل الطلب إلى شخص ثانٍ، ولن يتغير شيء قبل موافقته
لأن القراءة لم تكتمل، أو لا يوجد ما يُطابق
المصروفات التي تدخل
تقسيمه على البضاعة
كل ما تمت مطابقته متفق
رؤية الرواتب وتسجيلها
بسعر التكلفة
يُقسم بحسب الكمية
يكتبها المحاسبون وحدهم
يُقسم بحسب قيمة البضاعة
تبقى خارج المصروفات
مبلغ واحد في الشهر
يبقى مصروفًا
بالتكلفة مع هامش
الرواتب
حُفظ الجواب
لا يُقسم على البضاعة إلا مصروف معتمد.
لا قيمة لبضاعة هذا الأمر فلا يمكن التقسيم بها.
اختر أمر شراء استُلمت كل بضاعته وأسطره منتجات معروفة.
جزء من هذا المصروف أو من بضاعة الأمر يخص شركة أخرى.
قُسم على البضاعة
حُسب مبلغ الورقة بين الشركتين
أُلغي التقسيم على البضاعة
اختر المصروفات التي تدخل في تكلفة البضاعة.
لم يُجب أحد بعد، فهو مغلق
هذا مغلق لهذه الشركة في هذا اليوم. يفتحه المالك من القواعد والميزانيات.
حُسب المبلغ
الرواتب لا تُرسل إلى Odoo من هنا.
الرواتب مبلغ واحد للشركة، بلا مورد ولا موظف يُسدد له.
الأوراق بين الشركات
عند توزيع مصروف على شركة أخرى يحسب المتجر المبلغ الواجب كتابته على الورقة. المحاسبون هم من يصدرونها ويضيفون ضريبتها، ولا يُكتب شيء في Odoo.
دخول المصروف في تكلفة البضاعة
يُحفظ سجل بما يتحمله كل سطر من أمر شراء مستلم. لا يتغير به سعر ولا تكلفة منتج، ولا يُكتب شيء في Odoo.
الرواتب بين المصروفات
مبلغ واحد للشركة في الشهر بلا أسماء موظفين. لا يرى أوراقه إلا من سُمّي دوره لذلك، أما المجموع فيظهر في تقارير من يقرأ كل المصروفات. لا يُرسل إلى Odoo.
حدد اليوم الذي يبدأ منه.
اكتب هامشًا أكبر من صفر ولا يزيد على 100.
هذا الجواب لا يخص هذا السؤال.
هذا المصروف ليس مما اختير دخوله في تكلفة البضاعة.
قُسم المصروف على البضاعة
أُلغي التقسيم على البضاعة
يسري من يوم
لأوراق هذا اليوم وما بعده. لا يلزم إن كان الجواب لا يفتح شيئًا.
المبلغ الواجب على الورقة
حفظ الجواب
الهامش بالمئة
لا توجد شركة مربوطة مع أودو بعد
لم يظهر فرق، لكن القراءة لم تكتمل
لم يُجمَّد أي شهر بعد
لا نسبة
لا يوجد أمر شراء مستلم.
لا تقريب مسموحًا بعد: كل فرق يظهر
لم تتم أي مطابقة بعد
لا رقم
تعذرت قراءة أحد التفسيرات، فقد يكون الباقي أكبر من حقيقته
مجموع الفروقات كلها، زيادةً ونقصًا
تساوي المبلغ وحده ليس دليلًا. اذكر الرقم المرجعي أو المستند
بالانتظار
تمت الموافقة
سقط: تغيرت الأرقام
تمت الموافقة، وينفذ يدويًا
اعتماد تقرير المتجر
اطلب موافقة شخص ثانٍ
اعتماد الشهر
تصحيح المستند
السماح بتقريب
ربط سجل
بحد أقصى
تصحيحات لم تظهر بعد
فروقات بلا جواب
عمليات بلا دليل
تحويلات متأخرة
لم تتم مطابقة أي شيء
أطراف لم تُقرأ كاملة
مستندات أُرسلت إلى أودو ولا يُعرف هل وصلت
مقفلة لهذا الشهر
ما زالت مفتوحة لهذا الشهر
غير مربوطة، فحالتها غير معروفة
تعذرت قراءتها، فحالتها غير معروفة
تُرك كما هو بموافقة شخصين
التصحيح جارٍ
ينتظر جوابًا
انتهى: السجلات متفقة
لم يحن موعده
طريقة التوزيع
التقدير
وقت الإثبات
التوقيت
المطابقة تقرأ وتقارن فقط، ولا تغيّر شيئًا في أودو ولا في دفاترنا.
المبلغ عندنا
المبلغ عند الطرف الآخر
عملة الشركة
الفرق بعملة الشركة
تاريخ الاستحقاق
العملية
طابِق وجمِّد
طابِق الآن
تُقرأ سجلات الطرفين من جديد وتُطابق. لا يُكتب شيء في أودو
تصحيح المستند
بعد الموافقة يذهب إلى القسم صاحب المستند ثم يُطابق من جديد
راجعها وقرّر
الفروقات
فروقات تنتظر جوابًا
الربح المقدّر في تقرير المتجر
العملية التي يخصها
نوعها ورقمها كما في الملف، مثل order:1024
عمليات وصلت أو تغيرت بعد الاعتماد. يبقى التقرير المعتمد كما كان
المسلَّم
الرسوم
ضريبة الرسوم
الصافي
ابحث عن سجل
من مستند في أودو أو سجل عندنا إلى كل ما طوبق معه
ابدأ بـ
يُقرأ الشهر كله ويُطابق مرة أخرى ثم يُحفظ كما هو. قد يستغرق ذلك دقائق
من ربح المتجر إلى ربح الدفاتر
قد يختلف الرقمان لأسباب صحيحة. كل سبب في سطر، والباقي لا يُخفى
جُمِّد بكل ما كان معروفًا حتى
بعملة الشركة
يخص عملية أخرى
ربما لم يُطابق بعد
ما الذي يُطابق
تسويات شركات الشحن
تسويات قنوات البيع
تسويات بوابات الدفع
المدفوعات
فواتير الموردين
الضرائب
آخر مطابقة
يبقى الفرق ظاهرًا، وإذا تغيّر رقم فُتح من جديد
التقريب المسموح
لكل نوع وعملة، بموافقة شخص ثانٍ. ولا يغطي أبدًا خطأ في الشركة أو الطرف أو المنتج أو الضريبة، ولا تكرارًا
تكاليف جاءت بغير ما قُدِّر
مقفلة للجميع حتى
مقفلة نهائيًا حتى
مقفلة لغير المستشارين حتى
المشتريات مقفلة حتى
المبيعات مقفلة حتى
الضريبة مقفلة حتى
بانتظار شخص ثانٍ
مجمَّد ولم يُعتمد بعد
حلت محله نسخة أحدث
إقفال الأشهر
يُجمَّد هنا تقرير المتجر عن الشهر ويعتمده شخص ثانٍ. أما دفاتر أودو فتُقفل في أودو
التقريران بعملتين مختلفتين، فلا يُقابل أحدهما بالآخر
عدد المبيعات أكبر مما يقرؤه تقرير المتجر دفعة واحدة
تعذرت قراءة تقرير المتجر
إيراد بعض المبيعات غير معروف
غير نهائي بعد
لا شيء في هذه القائمة
لا شيء مما طوبق يخص هذا السجل
لا شيء يمنع الاعتماد
لا شيء بالانتظار
من العمليات متفقة
ما أتابعه أنا فقط
مفتوح منذ
افتح صفحته
افتحه في أودو
مفتوح منذ
أكبر مبلغ
الأشد أثرًا
ربح الدفاتر في أودو
اقرأه من جديد
غير مربوط
لم يُقرأ
انقطعت القراءة
قُرئ حتى يوم محدد
قُرئ كاملًا
الطرفان متفقان
المبلغان مختلفان
مسجل في شركة أخرى
نوع المستند مختلف
باسم طرف آخر
لمنتج آخر
فئة ضريبية أخرى
بوحدة قياس أخرى
المجموع متفق والتفصيل مختلف
الفرق من سعر الصرف
موجود عندنا وغير موجود في أودو
وصل أقل من المتوقع
وصل مال لا يخص أي عملية بعد
وصل أكثر من المتوقع
لا يُنتظر مستند
سعر الصرف غير موثق
لا يُنتظر تحويل
لا أحد يذكر كمية
لا أحد يذكر ضريبة
لا تسوية لهذا
غير نهائي عندنا بعد
لم يُقرأ الطرف الآخر حتى هذا اليوم
كان موجودًا ولم يعد يظهر
لم تتم تسويته بعد
لم يصل المال بعد
لا شيء نهائي بعد
لم يبق منه شيء مفتوح
لا يوجد ما يُطابق معه
لا يوجد ما يُحوَّل
السجل الواحد يقول شيئين مختلفين
في أودو مسودة فقط
طرف واحد فقط يذكر التفصيل
طرف واحد فقط يذكر الكمية
طرف واحد فقط يذكر الضريبة
طرف واحد فقط يذكر تسويته
تأخر وصول المال
الكمية مختلفة
القراءة لم تكتمل
سُوّي هناك وغير معروف عندنا
طرف مطلوب غير مربوط
طرف مطلوب لم يُقرأ
الضريبة مختلفة
موجود هناك وغير موجود عندنا
سجلان لشيء واحد
رُبط بعملية أخرى
استُخدم السجل بأكثر من مبلغه
الفرق ضمن التقريب المعتمد
السجلات
ما يقوله كل طرف عنها، كما قُرئ آخر مرة
القواعد والموافقات
بعد طرح بعضها من بعض
متطابقة
تُركت كما هي
تحتاج جوابًا
بلا دليل
لم يحن موعدها
شركة الشحن
قناة البيع
مزود الدفع
أودو
المورد
بانتظار التحويل
متطابق
متطابق ضمن التقريب المسموح
ناقص عندنا
ناقص في أودو
لا دليل
جزئي
وافق شخص ثانٍ
تغيرت الأرقام فلم يُنفذ شيء
رفض شخص ثانٍ
تمت الموافقة، ولا قسم ينفذها هنا بعد
طُلب تركه كما هو
طُلب اعتماد الشهر
طُلب تصحيح المستند
طُلب السماح بتقريب
طُلب ربط سجل
عملية وصلت أو تغيرت متأخرة
تعذرت رؤيته هذه المرة
تغيّر المتابع أو السبب أو الموعد
وافق شخصان على تركه
جُمِّد الشهر
سُلِّم التصحيح
تغيرت السجلات
ظهر الفرق
فُتح من جديد
اتفقت السجلات
تغيّر أحد المفاتيح
مطابقة السجلات
المفتاحان الآخران يحتاجان إليه
مطابقة يومية
في الصباح الباكر بتوقيت الشركة، والشهر السابق كاملًا في أول أيام الشهر
الظهور في صفحات السجلات
قسم «المستندات والمطابقة» في صفحة الطلب والشراء والتسوية
مطفأ، لم يُطابَق
ما تفعله المطابقة لهذه الشركة
كل شيء مطفأ حتى يُشغَّل من هنا
كل عمليات هذه الأيام بطرفيها والفرق بينهما. ليوم واحد اختره مرتين
الدفاتر في أودو
تقرير المتجر
اعتماد التقرير لا يقفل الدفاتر، وإقفال الدفاتر لا يعتمد التقرير
عند الطرف الآخر
أودو: سطر كشف بنكي
أودو: قيد أو فاتورة
أودو: دفعة
تسوية قناة بيع
تحويل مستحقات
أمر شراء
فاتورة مورد
تسوية بائع
بانتظار شخص ثانٍ
ما الذي حدث
ما لم يفسره أحد
ما المطلوب
ما الدليل على ذلك
ما يمنع الاعتماد
ما تمت مطابقته
ما تمت قراءته
من يتابعه
سعر الصرف
خلل في الربط
رسوم أو ضريبة
لم يُسجل
سبب آخر
سُجل مرتين
فرق توقيت
مبلغ خاطئ
سجل خاطئ
أنت من طلب هذا، فالجواب لشخص آخر
لا يُربط من السجل إلا المتبقي منه
يلزم عند اختيار التكلفة مع هامش فقط
أمر الشراء المستلم
حساب المبلغ
إلغاء التقسيم
سُجل الجواب
تغيّر رقم في هذه النتيجة بعد تجميدها. جمّد الشهر من جديد
تمت مطابقة الشهر وتجميده
تمت مطابقة السجلات من جديد
العملتان مختلفتان
لا توجد عملية بهذا الرقم في هذه القائمة
يمكن تصحيح هذا، ولا يمكن تركه كما هو
سبق البت في هذا الفرق
هذا الموظف لا يملك صلاحية صفحات المطابقة
لم يعد هذا السجل موجودًا
لا يُقرأ هذا السجل إلا مع مطابقة الفترة كاملة
سبق أن ربط شخصان هذا السجل
سبق البت في هذه النتيجة
سبق إرسال هذا الطلب وهو ينتظر الجواب
ما يقرره المالك وحده
كل سؤال مغلق لكل شركة حتى يُجاب عنه. تبقى الأجوبة السابقة محفوظة بيومها وسببها.
ما تتحمله البضاعة منه
سجل فقط: لا يغير سعرًا ولا تكلفة منتج ولا مجموع المصروفات.
لا يُصحَّح ما لم يُقرأ
أيام نقاط البيع
البيع والتسليم والمرتجعات
فواتير الطلبات ودفعاتها
سطور البيع في أودو لا تُعرف أيها لأي سطر هنا. اكتب مرجع السطر في وصفه هناك
من يبيع ومن يدفع الضريبة
الشركة البائعة، ومن يدفع في كل قناة، وبضاعة البائعين.
فتح الإجابات
من يدفع الضريبة هنا؟
إجابات لم تُحسم بعد
أنت تختار، وتستطيع التغيير لاحقًا. يسري التغيير من يومه ولا يمس المستندات التي حُسمت.
القناة نفسها
شركتنا
مقسومة حسب نوع البيع
حسب تسجيل البائع
لم يُحسم
مثل البقية
تنتظر المستندات حتى تختار.
تأخذ القناة الضريبة من المشتري وتدفعها للدولة.
تدفع شركتنا ضريبة هذه المبيعات للدولة.
يدفع الضريبة البائع صاحب البضاعة.
لكل نوع بيع إجابته، وتختارها في الأسفل.
تنتظر مستندات هذه القناة حتى تختار.
تدفع شركتنا ضريبة ما يبيعه البائعون في متجرنا.
يدفع كل بائع ضريبة بضاعته.
البائع المسجل يدفع، وغير المسجل تدفع عنه شركتنا. وإن لم يُعرف تسجيله ينتظر المستند.
تنتظر مستندات بضاعة البائعين حتى تختار.
لم تعد لهذا البائع إجابة خاصة به.
بضاعتنا
بضاعة بائع
بيع إلى بلد آخر
رسوم القناة
موقعنا
تطبيقنا
أمازون
ترنديول
الشركة التي تبيع
اكتب كل شركة تفكر فيها ثم اختر واحدة منها. لا نكتب أي شركة نيابةً عنك.
مسجلة في الدفاتر.
ليست في الدفاتر بعد، لذلك تنتظر مستنداتها.
الشركة نفسها في الدفاتر
لا يُحسم المستند إلا إذا رُبطت الشركة بشركة في الدفاتر.
لا شيء منها
إضافة شركة
مسجلة في
مسجلة لضريبة
حرفان، مثل SA أو AE.
من يدفع في كل قناة
ما وجدناه معروض مع مصدره. هو اقتراح فقط، ولا يُطبَّق شيء حتى تحفظ.
إذا كانت مقسومة: من يدفع في كل نوع
قناة أخرى
اسم القناة
بأحرف لاتينية صغيرة، كما يسميها المتجر.
بضاعة البائعين عندنا
من يدفع الضريبة حين يبيع بائع في متجرنا، مع التوصيل.
كل المتاجر في هذا البلد
رقم البائع
إجابة مختلفة لبائع واحد
بائعون لا يُعرف تسجيلهم
تنتظر مستنداتهم حتى تكتب هل هم مسجلون ومن أي يوم.
تسجيل بائع
يحسب المتجر الضريبة ويراجعها أودو، وأي فرق يوقف المستند.
يحسب أودو الضريبة، والمتجر يراجعها فقط.
الإجابات عبر الزمن
كل إجابة ويوم بدايتها. لا تُمحى أي إجابة.
الشركة التي تبيع
من يدفع
بضاعة البائعين
أي طرف يحسبها
معروض ولم يُحفظ بعد
وُجد في القانون
إذا كانت شركتنا مسجلة في الضريبة هناك
إذا لم تكن شركتنا مسجلة هناك
لم نجد مصدرًا عن هذا بعد.
ما قاله البحث، ولم تُفتح الصفحة
هذه الإجابة قائمة بالفعل.
يدفعها البائع
لم تُختر الشركة التي تبيع في المتجر
الشركة المختارة ليست هي التي في الدفاتر
لا يُعرف هل البائع مسجل
للموقع والتطبيق إجابتان مختلفتان، والطلب لا يذكر من أيهما جاء
لا يُعرف في أي بلد المشتري
بلد المورّد غير مكتوب. اكتبه في صفحة المورّد أو البائع
بلد المورّد
بلد البائع
حرفان، مثل SA أو AE. به يُعرف هل يُستقطع من المدفوع له ضريبة.
لهذا النوع نسبة، فلا بد له من ضريبة في أودو
بلا بند ضريبة في أودو
إذا لم تكن في هذه الدفاتر في أودو ضريبة 0% لهذا النوع فقل ذلك مرة واحدة. يسري على كل قواعد هذا النوع، فتُرسل المستندات بلا بند ضريبة. اسأل المحاسب إن كان الإقرار الضريبي يحتاج إليه.
لا بند ضريبة له
اطلب ضريبته من جديد
عند ربط شركة تظهر مطابقة سجلاتها هنا
قبل الضريبة التي يضيفها المحاسبون
بضاعة بائع
لم تختر بعد كيف يُسجَّل
لم يُحدَّد له حساب
الدولة التي يخصها غير معروفة
بيع في الصندوق لبائع يبيع عن طريقنا، ولا يدخل في فاتورة اليوم
أعادت بوابة الدفع مبلغًا ولا يُعرف لأي استرداد
اختياراتك للدفاتر
اسأل محاسبك ثم اختر هنا. ما لم تختره ينتظر ولا يُرسل عنه شيء.
حُفظت اختياراتك
قُرئت الأسماء من Odoo
بضاعة البائعين
إذا كانت شركتنا هي التي تبيع، يحصل العميل على فاتورتنا. وإذا كان البائع هو الذي يبيع، فنحن نستلم المبلغ ونسلّمه له، ودخلنا هو العمولة.
من يبيع بضاعة البائعين
لم يُحفظ شيء بعد. مبيعات البائعين تنتظر حتى تحفظ.
شركتنا هي التي تبيع
البائع هو الذي يبيع عن طريقنا
قاعدة أخرى لبائع واحد
اكتب رقم البائع ثم اختر. هذه القاعدة تسبق القاعدة العامة.
رقم البائع
النقاط والهدايا والمناديب وتكلفة البضاعة
يُجاب عن كل سؤال مرة واحدة لهذه الشركة ويمكن تغييره لاحقًا. ما أُرسل من قبل يبقى كما هو.
نقاط العملاء
النقاط وعد للعميل. يُسجَّل عند استخدامها أو عند كسبها.
عند تحويلها إلى رصيد
عند كسبها
قيمة النقطة الواحدة
بعملة هذه الدولة.
مكافأة شحن المحفظة ودعوة صديق
مبلغ يضعه المتجر في محفظة العميل هدية.
مصروف تسويق
خصم على المبيعات
ما يكسبه مناديبنا
إذا كان راتبًا فيُسجَّل مع الرواتب ولا يُرسل من هنا شيء.
خدمة ندفع عنها لكل توصيلة
راتب
من يسجّل تكلفة البضاعة المباعة
واحد منهما فقط، وإلا حُسبت التكلفة مرتين. وما دمت لم تختر، تُرسل تكاليف المتجر كما هي اليوم.
مخزون Odoo
تكاليف المتجر
مستندات البائعين في Odoo
مع كل تسوية معتمدة تُسجَّل للبائع فاتورة بقيمة بضاعته. وتبقى للعمولة فاتورتها.
خدمة للمبالغ المستلمة عن بائع
خدمة للمبالغ المسلَّمة إلى بائع
دفتر المبالغ المسلَّمة إلى بائع
خدمة للبضاعة التي تشتريها شركتنا من بائع
دفتر البضاعة التي تشتريها شركتنا من بائع
ضريبة البضاعة التي تشتريها شركتنا من بائع
اختر ضريبة مشمولة في السعر، وإلا اختلفت الفاتورة عن التسوية.
بلا ضريبة
هذه الضريبة في Odoo
الحسابات في Odoo
تنتقل المبالغ بين هذه الحسابات. حدّد فقط ما تحتاجه اختياراتك.
دفتر هذه القيود
صندوق النقد
النقد الذي مع المناديب
تكلفة التوصيل بمناديبنا
مستحق للمناديب
البنك أو الصندوق الذي يُدفع منه للمناديب
أرصدة محافظ العملاء
مصروف التسويق
خصومات ممنوحة
مستحق للعملاء عن النقاط
فواتير العملاء
من يُصدر الفاتورة، وأين تُحفظ في Odoo.
من يُصدر الفاتورة الرسمية
جهة واحدة فقط تُصدرها. اسأل محاسبك.
المتجر، ويحفظ Odoo رقمها
منصة أخرى، ولا تُنشأ فاتورة في Odoo
دفتر المبيعات
دفتر الإشعارات الدائنة
اتركه فارغًا ليُستخدم دفتر المبيعات.
خدمة رسوم التوصيل
جهة الاتصال للضيوف
تُكتب عليها فواتير من يشتري بلا حساب. لتختارها بالاسم ابحث عنها في الأعلى.
جهة اتصال الضيوف بالاسم
مبيعات الكاشير
لكل عملية بيع فاتورتها
فاتورة واحدة لليوم
فتح نسخة الفاتورة من صفحة المستندات
يستطيع عندها فتحها الموظفون المسموح لهم بتلك الصفحة، ويُسجَّل كل فتح.
غير مسموح
طرق الدفع
لكل طريقة دفتر بنك أو صندوق في Odoo. حدّد فقط الطرق التي تستخدمها.
يدخل إلى
المبالغ المعادة تخرج من
الدفتر نفسه
دفتر:
نقدًا عند الكاشير
بطاقة عند الكاشير
محفظة العميل
إعادة المبلغ بتحويل بنكي
المدفوع للبائعين
المدفوع لصنّاع المحتوى
العمولات
فاتورة عمولتنا على البائع، وفاتورة صانع المحتوى علينا.
دفتر فواتير العمولة
خدمة عمولتنا
دفتر فواتير صنّاع المحتوى
خدمة عمل صنّاع المحتوى
الضريبة على عمولتنا
يجب أن تكون الضريبة المكتوبة في فاتورة العمولة في المتجر.
الضريبة على عمل صنّاع المحتوى
اسأل محاسبك هل صنّاع المحتوى مسجّلون في الضريبة.
ما لم يُحدَّد بعد
حدّد هذه قبل تشغيل أي شيء. إلى ذلك الحين تنتظر المستندات ولا تُرسل.
لا ينقص شيء في هذه الصفحة
الفواتير والإشعارات الدائنة
المدفوعات والمبالغ المعادة
عمولتنا
فواتير صنّاع المحتوى
بضاعة البائعين
المدفوع للبائعين وصنّاع المحتوى
النقاط والهدايا والمناديب
ما الذي تطلبه
للطلب
الأيام التي يكفيها الطلب
أقل كمية للطلب
المتجر يقترح ما تطلبه من المورّدين
يكتب المسودات التي تطلبها فقط، ولا يرسل أي طلب من نفسه.
البائعون يرون ما يطلبونه لمنتجاتهم
فقط ما دام المتجر نفسه يقترح الطلبات.
كم يومًا يجب أن يكفي الطلب من المورّد
كم يومًا يحتاج المورّد للتوصيل
للمورّد الذي لم تكتب أيام توصيله.
كم يومًا من المبيعات يبقى احتياطيًا
كم قطعة يجب أن تُباع قبل اقتراح عدد
كم يومًا يجب أن يتوفر المنتج قبل اقتراح عدد
حتى ذلك الحين يظهر عند المنتج الجديد «المعلومات لا تكفي».
يُباع منه :rate في اليوم، محسوبًا على :days كان فيها متوفرًا.
ما بقي يكفي :days، والتوصيل يحتاج :delivery.
تنتهي صلاحيته قبل أن يُباع ولم نحسبه: :pieces.
وصل إلى الحد المكتوب على المنتج: :pieces.
المطلوب لمدة :cover مع احتياطي :reserve: :wanted. المتوفر والقادم: :have.
المباع خلال :days من توفره: :pieces. هذا لا يكفي لاقتراح عدد.
أقل كمية يرسلها المورّد: :pieces.
يأتي في كراتين، في كل كرتون :pieces.
أكثر ما يُباع قبل أن تنتهي صلاحية الدفعة الجديدة: :pieces.
هذا أقل مما يرسله المورّد، لذلك لا نقترح شيئًا.
كم يومًا حتى يصل الطلب
منتجات تحتاج طلبًا من المورّدين
حدّد أولًا ما تريد طلبه
اختر مورّدًا لكل سطر حدّدته
اكتب عدد القطع في كل سطر حدّدته
تركناها لأن أحدًا طلبها قبلك
كُتبت المسودات
محجوز لطلبات مفتوحة
المباع يوميًا (30 يومًا)
المباع يوميًا (90 يومًا)
العدد المقترح
لماذا هذا العدد
لماذا لا يوجد عدد
في المسودات
آخر تكلفة
المعلومات لا تكفي
تنتهي صلاحيته قبل أن يُباع
ينفد اليوم
يكفي
التوصيل يحتاج
اختر المورّد
الكرتون وأقل كمية
خلال أسبوع
خلال أسبوعين
ما الذي سينفد، وكم تطلب منه وممن
ما الذي سينفد، وكم تطلب منه
المسودات
للطلب الآن
ما لديك لا يكفي مدة التوصيل والاحتياطي.
الطلب يكفي
الاحتياطي
غيّر القاعدة
أي المنتجات
بلا عدد مقترح
بلا مورّد
الاسم أو الرمز
هذه المنتجات موجودة في هذا المستودع. العدد المقترح لكل المستودعات معًا.
لا يوجد شيء بهذا الوصف
لا شيء يحتاج إلى طلب اليوم
كل المنتجات لها عدد مقترح
ما لديك وما في الطريق يكفي حتى يصل طلب جديد.
ما لديك يكفي حتى يصل طلب جديد.
تظهر هنا المنتجات قليلة البيع أو قريبة الانتهاء.
حدّد كل ما في هذه الصفحة
المحدّد
مسودة لكل مورّد، ولا يُرسل شيء.
اكتب المسودات
كيف يرسله المورّد
القطع في الكرتون
يُطلب عادةً من هذا المورّد
لا يظهر هنا ما هو في الطريق إليك من المورّد. اطرحه من العدد بنفسك.
نحسب سرعة بيع المنتجات كل ليلة. قبل أول حساب لا تكون هذه القائمة كاملة.
احسبها الآن
تم الحساب
يحسب سرعة بيع المنتجات
سعر الجملة الخاص بك
أقل طلب بأسعار الجملة الخاصة بك هو :amount
مجموعة جديدة
الصيدلية أو الصالون أو المحل الصغير يشتري هنا بأسعار خاصة به.
الصيدلية أو الصالون يشتري بأسعار خاصة به.
كلمة إلى العميل
وكم تبلغ البضاعة نفسها بسعر الجميع.
اطلب أسعار الجملة
بسعر الجميع
أقل من تكلفته
اشترته المجموعات هذا الشهر
ارفع الجدول
يطلب العملاء ذلك من حساباتهم، ويمكنك أن تضيف أي عميل إلى مجموعة بنفسك.
احذف المجموعة
مجموعات الجهات التي تشتري بأسعار خاصة، وأعضاؤها وطلباتها وأسعارها
كل الأنواع
يدفع الجميع
الجميع يدفع هذا أو أقل
لبضاعة المتجر نفسه فقط. وإذا كان للمنتج سعر خاص أقل، يُحسب السعر الأقل.
لك ولزملائك
ابتداءً من كم قطعة
أعطِ المجموعة سعرًا خاصًا لبضاعتك. لا يراه أحد غيرها.
تظهر هنا البضاعة التي بيعت بسعر مجموعة.
إلى أي مجموعة
يشتري أعضاؤها بأسعارها
النوع، إن كان واحدًا فقط
اتركه فارغًا إن لم يكن هناك حد
أقل مما يدفعه الجميع
تم القبول
أسطر لم تُقبل
تأكد من الرقم قبل أن تقبل الجهة.
أنشئ مجموعة أولًا، ثم اقبل الطلب.
أنشئ المجموعة
أسعار كثيرة دفعة واحدة
اسم الجهة
اسم المجموعة
لم تشترِ أي مجموعة شيئًا في هذه المدة
لا يوجد سعر لهذا المنتج
لا توجد أسعار خاصة بعد
لا توجد طلبات هنا
لا أحد في هذه المجموعة بعد
خصم على كل الأسعار
خصم على كل الأسعار، بالنسبة المئوية
لا يقرؤه إلا أنت والمتاجر التي تبيع هنا.
الطلبات السابقة تبقى بأسعارها التي بيعت بها.
لا تُحسب الطلبات الملغاة أو المرتجعة كلها.
ما دفعته المجموعات
سعر القطعة
أسعار للجهات والمحلات
أسعار خاصة
أسعار أُزيلت
أسعار سُجلت
أضف إلى المجموعة
رقم السجل التجاري أو الرقم الضريبي
نزّل الجدول وعدّله ثم ارفعه. السعر الذي تتركه فارغًا يُزال.
أزل هذا السعر
هل تزيل هذا السعر؟
عرّفنا بنشاطك
تُحذف المجموعة وأسعارها، وتبقى الطلبات بأسعارها. هل تحذفها؟
تشتري المجموعة في بلد واحد وتدفع بعملته.
حُذفت المجموعة
أُنشئت المجموعة. أعطها أسعارها الآن.
يُحسب أقل سعر ينطبق، ولا يُجمع سعران أبدًا.
أُزيل السعر
سُجل السعر
سُجل السعر، لكنه لا يغيّر شيئًا لأن الجميع يدفع هذا أو أقل.
سُجل السعر. انتبه: هو أقل من تكلفة البضاعة.
إدارة المتجر تنشئ المجموعات، وأنت تعطيها أسعارك.
لا توجد مجموعات بعد
يقرؤها العميل في حسابه
سيدفع هذا العميل سعر الجميع. هل تخرجه من المجموعة؟
لم نتمكن من قبول طلبك هذه المرة
نراجع بيانات نشاطك ونجيبك هنا.
ماذا تشتري، وكم تقريبًا؟
إعدادات المجموعة
مشتريات المجموعات
ما كتبوه
طلبات الانضمام
مجموعات الجملة
أسعار الجملة
أسعار الجملة متوقفة. يمكنك تجهيز كل شيء، ولا يشتري بها أحد بعد. زر التشغيل هنا:
اكتب اسمًا أو هاتفًا أو رقمًا
اكتب سعرًا في الأعلى، أو ارفع أسعارًا كثيرة في جدول.
سجّل السعر
أنت تشتري بأسعار الجملة
يمكنك أن تطلب مرة أخرى ببيانات أخرى.
ترى سعرك عند كل منتج له سعر خاص.
نشاطك
أسعارك
وصلنا طلبك
أُرسل طلبك. ستقرأ الجواب هنا.
يجب أن يكون السعر أكبر من صفر.
اختر بلد المجموعة.
لا يوجد عميل بهذه البيانات.
حُفظ. ولا يتغير أي طلب سابق.
سبق أن أجاب أحد عن هذا الطلب.
في هذه المجموعة أعضاء. انقلهم أولًا أو أوقف المجموعة.
يقرأ العميل الجواب في حسابه.
لا يوجد سعر في السطر، ولا سعر سابق ليُزال.
عدد القطع غير صحيح.
الجدول فارغ.
يشتري هذا العميل الآن بأسعار المجموعة.
هذا العميل في مجموعة بلد آخر، ولا يمكنك تغييرها.
عاد هذا العميل يدفع سعر الجميع.
لا يمكن قراءة هذا الملف كجدول.
هذه المجموعة تشتري في بلد غير بلد المنتج.
أسعار الجملة غير متاحة الآن.
أنت تشتري بأسعار الجملة بالفعل.
طلبك ينتظر الجواب.
أسعار الجملة
الصيدلية أو الصالون أو المحل الصغير يشتري بأسعار خاصة. تضع العملاء في مجموعات، ولا يرى هذه الأسعار أحد غيرهم.
سيدفع أعضاء المجموعات سعر الجميع حتى تعيد تشغيلها.
الكوبونات على بضاعة الجملة
يعمل الكوبون أيضًا على البضاعة التي تباع بسعر مجموعة.
أسعار جملة للبائعين
يمكن للبائعين أن يعطوا المجموعات سعرًا خاصًا لبضاعتهم.
جدول أسعار مجموعة الجملة
مفصولان
غير معروض للبيع
منتج واحد لعدة بائعين
حين يبيع عدة بائعين المنتج نفسه يراه العميل مرة واحدة ويختار البائع. ويبقى لكل بائع منتجه وسعره ومخزونه.
منتج واحد لعدة بائعين
يبيعه :sellers
من يبيع هذا المنتج
متوسط تقييمات المنتج عند كل هؤلاء البائعين
السعر مع التوصيل
من :amount
هذا العرض أمامك الآن
اختر هذا البائع
يظهر أولًا ما يمكن شراؤه الآن.
ثم يُحسب
أقل سعر مع التوصيل
أعلى تقييم للبائع
العرض الأقدم
السعر بعد الخصم، ومعه أقل تكلفة توصيل
متوسط ما كتبه العملاء عن منتجات البائع
المنتج الذي أُضيف إلى المتجر أولًا
لا يستطيع أي بائع أن يدفع مقابل ترتيبه.
أي عرض يظهر أولًا؟
يمكن شراؤه الآن
متوفر، ومتجر البائع مفتوح، ويباع في بلد العميل
قدّمه خطوة
يرى العملاء المنتج مرة واحدة ويختارون البائع
ابحث عن الباركود المتطابق الآن
ادمج منتجين
الميزة مطفأة: يرى العملاء كل عرض منتجًا مستقلًا
يمكنك دمج المنتجات الآن وتشغيل الميزة لاحقًا.
الاسم أو الباركود
بانتظار قرارك
غير مدموجة
لا شيء ينتظر قرارك
لا منتجات مدموجة بعد
لم يُرفض أي دمج
تصل إلى هنا تلقائيًا المنتجات التي لها الباركود نفسه والعلامة نفسها. ولا يُدمج شيء دون موافقتك.
تراهما جنبًا إلى جنب قبل الدمج
المنتج الأول
المنتج نفسه عند بائع آخر
قارن بينهما
راجعهما من جديد
اختر منتجين مختلفين
المنتجان الآن بانتظار القرار
لم نجد شيئًا جديدًا
منتجات جديدة للمراجعة: :pairs
دُمج المنتجان، ويراهما العميل منتجًا واحدًا
يبقى المنتجان منفصلين
عاد المنتج مستقلًا كما كان
رُتّبت العروض بالترتيب الجديد
الباركود مختلف
العلامة التجارية مختلفة
القسم مختلف
بطلب من بائع
من البحث أو من الإدارة
مطابقة الخيارات
لأحد المنتجين خيارات وليس للآخر أي خيار. تأكد من أنهما المنتج نفسه.
غير موجود عند هذا البائع
المنتج نفسه، ادمجهما
لا تدمجهما
سيقرأ البائع هذا السبب
يُحفظ السبب في سجل العمليات
باركود مختلف
افصله
فصل المنتج
يبقى المنتج وطلباته وتقييماته كما هي
منتجات يبيعها غيرك أيضًا
حين يتوفر المنتج عند عدة بائعين يراه العميل مرة واحدة ويختار البائع
أبيع هذا المنتج أيضًا
عروضك بجانب عروض غيرك
الترتيب :place من :sellers
عرضك يظهر أولًا
منتجك غير معروض للبيع الآن
نفدت كميتك، وعند غيرك كمية
متجرك مغلق الآن
عند غيرك سعر أقل مع التوصيل
بائع آخر تقييمه أعلى
كل شيء متساوٍ، والعرض الآخر أقدم
افصل منتجي
يرى العملاء منتجك مستقلًا من جديد، ولا يضيع منه شيء
لا منتج لك مدموج مع غيره بعد
أخبرنا أي منتجاتك يبيعها غيرك أيضًا
بانتظار القرار
دُمج
سحبتَ الطلب
فُصل
سحبت طلبك
أي هذه المنتجات هو نفسه؟
اختر منتجك أولًا
منتجك
لا باركود له، فابحث بالاسم
بلا باركود
هو نفسه
لا أحد غيرك يبيع منتجًا بهذا الباركود
ابحث بكلمة أخرى من الاسم
سنراجع طلبك، وتجد الرد هنا
فُصل هذا المنتج من قبل
سبق أن اتُّخذ قرار في هذا الطلب
أحد المنتجين لم يعد موجودًا
المنتجان مدموجان من قبل
كل منهما مدموج مع منتجات أخرى. افصل أحدهما أولًا.
المنتجان يباعان في بلدين مختلفين
المنتجان لبائع واحد
لهذا البائع عرض آخر للمنتج نفسه
منتجك مدموج مع غيره. افصله أولًا.
هذان المنتجان بانتظار القرار من قبل
مدموجة
مجاني
المدفوعات عبر البوابات
الأعمال الجارية والأخيرة
هذا الحساب متوقف
ما لديها لنا
ملفاتها
ما أبلغتنا به الشركة
لا يُطلب من الشركة شيء إلا عندما تضغط زرًا.
لم تعد في قائمتها
يرسله مدير حسابك لدى الشركة بصيغة CSV
اقرأها من الشركة
منتجات تمت مطابقتها
مطابقات للمراجعة
منتجات عدّتها الشركة
اقرأ المخزون
مطابقة منتج يدويًا
عندما يختلف رمز المنتج لديها عن رمزه لدينا
يُنشأ المنتج لديها دون أي كمية
أماكن تمت قراءتها
منتجات في قائمتها
مطابقات جديدة لمراجعتك
زيارة المندوب
مرة واحدة لكل مكان في اليوم
مكان الاستلام
شحنات تنتظر
لا يأتي مندوب بوسطة يوم الجمعة
من يسلّم الشحنات
اطلب المندوب
اقرأ أسماء أماكن الاستلام
تم طلب المندوب
اسأل عن حالتها
بانتظار تأكيد الشركة
مؤكدة
كشوف الشركة ورسومها
أنت تنقل الملفات بنفسك
لا يوجد ربط مع هذه الشركة. نزّل الشحنات المنتظرة، أدخلها لدى الشركة، ثم ارفع هنا ما تعطيك إياه.
نزّل الشحنات المنتظرة
شحنات بلا بوليصة
لتنزيل الملف، اجعل حجز الشحنات «محاكاة» في صفحة ما تفعله الشركة.
نزّل ملف Excel
في الملف أسماء العملاء وهواتفهم وعناوينهم. لا نحتفظ بنسخة منه، فاحذفه بعد استخدامه.
ارفع أرقام البوالص
رقم بوليصة الشركة أمام رقم كل شحنة.
ارفع حالات الشحنات
أين وصلت كل شحنة ومتى.
راجع الملف أولًا
نموذج فارغ
كلمات الحالة المقبولة
الملفات التي رفعتها
لم يُرفع أي ملف بعد
أسطر اعتُمدت
لم يُعتمد بعد
اعتُمد هذا الملف.
لم يتغير شيء بعد. راجع الأسطر ثم اعتمدها.
اعتمد الأسطر الجديدة
رقم الشحنة لدينا
نتيجة السطر
أرقام بوالص أو حالات شحنات تنقلها بنفسك
بانتظار مراجعتك
أُنشئ المنتج لدى الشركة
محتواه
عدد الشحنات
بضاعتها
البضاعة التي توردها
في قائمتها
دخلت المتجر
بانتظار الإدخال
تحتاج مراجعتك
اقرأ قائمتها
العودة إلى بضاعتها
كيف تدخل المتجر
تدخل متجر
لم يُحدَّد للحساب متجر يبيع فيه، لذلك لا يدخل منه شيء.
قراءة القائمة متوقفة
لم يُراجَع رد الشركة بعد
إدخال البضاعة إلى المتجر متوقف
متابعة المخزون متوقفة
القاعدة «:rule» تسأل عن «:fact»، والمتجر لا يسجل ذلك بعد.
المتجر لا يسجل هذا بعد.
لا يوجد ما يثبت أن :account تقبل هذه البضاعة: :kinds.
سجّل ما وافقت الشركة على نقله.
مندوبها
شحنات محجوزة تنتظر المندوب
إلغاء الزيارة لا يلغي أي شحنة.
طلب المندوب مغلق في هذا الحساب. افتحه من
لا توجد شحنات تنتظر. تظهر الشحنة هنا بعد حجزها.
تكون الشحنات جاهزة الساعة
يصل المندوب قبل الساعة
يغلق المكان الساعة
شحنات ارتفع سعرها قبل الإرسال
تنتظر هذه الشحنات موافقتك. لا يدفع العميل أي زيادة.
وافق على السعر الجديد
تغيّر السعر مرة أخرى. راجعه ثم وافق.
تمت الموافقة على السعر. افتح الشحنة وأرسلها.
لم تُطلب أي زيارة بعد
طُلب الإلغاء ولم تؤكده الشركة بعد
لم أجد الزيارة لدى الشركة
اضغط بعد أن تتأكد من حسابك لدى الشركة. إن كانت الزيارة قائمة فقد يأتي المندوب مرتين.
أعد الشحنات إلى الانتظار
تنتظر الشحنات زيارة جديدة
الشركة التي أوصلتها
ترجع البضاعة معها إن لم توجد قاعدة
غير محدد
الأقرب إلى العميل
الذي توجد فيه كل البضاعة
حسب الترتيب الذي أكتبه
هذا السوق غير موجود.
حدد مستودعًا واحدًا على الأقل.
أحد هذه المستودعات غير موجود.
لا يوجد مستودع فيه كل الكمية المطلوبة.
زوّد أحد المستودعات، أو أرسلها على دفعات.
:warehouse هو الوحيد الذي فيه كل الكمية المطلوبة.
لا يُعرف موقع العنوان.
لا يُعرف موقع :warehouse.
اكتب مدينة المستودع.
:warehouse هو الأقرب إلى العميل، على بعد نحو :kilometres كم.
عدة مستودعات على المسافة نفسها.
اكتب ترتيبًا للمستودعات.
كل البضاعة موجودة في :warehouse.
لا يوجد مستودع فيه كل البضاعة.
كل البضاعة موجودة في أكثر من مستودع.
ترتيب المستودعات لا يتضمن مستودعًا توجد فيه هذه البضاعة.
:warehouse هو الأول في ترتيبك الذي توجد فيه هذه البضاعة.
من أي مستودع تخرج البضاعة؟
لا يختار النظام مستودعًا.
يحتاج مدينة المستودع وعنوان العميل. إذا تساوت المسافة لا يختار النظام.
يخرج الطلب من مستودع واحد. إذا كانت البضاعة كلها في أكثر من مستودع لا يختار النظام.
يُؤخذ أول مستودع في ترتيبك فيه الكمية المطلوبة.
لا يوجد مستودع بعد.
اكتب رقم كل مستودع. الرقم 1 هو الأول. اترك الفراغ لما لا تريده.
يخص التغيير الطلبات الجديدة. الطلب السابق يبقى مع مستودعه.
لا يوجد عقد مكتوب مع هذه الشركة.
اكتب العقد وأسعاره.
لا يمكن حساب سعر في العقد: :part (:why).
لا يوجد في العقد سعر لـ: :part.
أسعار العقد مكتوبة بأكثر من عملة.
أكمل العقد أو بيانات البضاعة والعنوان.
لا يذكر العقد إن كانت الضريبة تُضاف إلى السعر.
اكتب ضريبة العقد، أو صفرًا إن لم توجد.
تكلفة تجهيز البضاعة غير معروفة.
تجهيز البضاعة
تقريب العقد
عدد السنتيمترات المكعبة المحسوبة كيلوغرامًا
اكتبه فقط إذا كانت الشركة تحسب الحجم إلى جانب الوزن.
يُقرَّب الوزن إلى الأعلى لأقرب (كغ)
يُقرَّب المبلغ إلى الأعلى لأقرب
الضريبة المضافة إلى الأسعار (%)
الفارغ يعني غير معروف. اكتب صفرًا إذا كانت الأسعار شاملة أو لا توجد ضريبة.
الأيام التي تعد بها الشركة
اتركه فارغًا إذا لم يذكره العقد.
يجب أن يكون هذا الرقم أكبر من صفر.
الضريبة فوق السعر
الوزن المحسوب
السعر صالح حتى
العقد، النسخة :number
التكلفة حسب العقد
ما طلبته الشركة فعلًا
لا شيء بعد
ينقص جزء من التكلفة.
كيف حُسب سعر العقد
أسعار الحساب
هذه أسعار الشركة كلها، وليست لهذا الحساب وحده.
اكتب أسعار هذا الحساب
أكثر من العقد، الفرق
أقل من العقد، الفرق
لا توجد شحنة يمكن وضعها في ملف الآن. سبب الانتظار مكتوب في صفحة كل شحنة.
شحنات في ملف تنتظر رقم البوليصة
ضاع الملف، أعطني إياه مرة أخرى
غير محدد
حسب قيمة البضاعة
حسب الوزن
بالتساوي بين الطرود
كله على الطرد الأول
مبالغ موقوفة
راجع صفحة البوابة واكتب ما يظهر فيها، ثم يوافق عليه شخص آخر.
المبلغ يخص هذا الطلب
المبلغ لا يخص هذا الطلب
ما يثبت ذلك
بانتظار شخص آخر
انسخ الرقم والمبلغ والعملة من صفحة البوابة. يجب أن تطابق الطلب.
يمكن بعدها دفع الطلب مرة أخرى. لا يُعاد أي مبلغ من هنا.
إرسال للموافقة
لا توجد مبالغ موقوفة
تظهر هنا المبالغ التي لا تطابق دفعتها
تم التسجيل. لا يتغير شيء قبل الموافقة.
يمكن دفع الطلب مرة أخرى
تم تأكيد الدفعة وأصبح الطلب مدفوعًا
تم تأكيد الدفعة، لكن لم يكتمل بها طلب. ستجدها في قائمة المدفوعات التي تحتاج مراجعة.
لم تعد هذه الدفعة موقوفة
مبلغ الدفع التجريبي لا يسدد أي طلب
وصل من البوابة جديد بعد الكتابة. راجعها مرة أخرى.
سبق أن كتب أحدهم عن هذه الدفعة، وهي بانتظار الموافقة
هذا الرقم يخص دفعة أخرى
العملة لا تطابق عملة الطلب
المبلغ لا يطابق مبلغ الطلب
اكتب رقم الدفعة لدى البوابة
أعطت البوابة هذه الدفعة رقمًا آخر
أكد شخصان أن المبلغ لا يخص هذه الدفعة
لم تذكر البوابة المبلغ أو العملة التي استلمتها
ذكرت البوابة مبلغًا آخر
ذكرت البوابة عملة أخرى
أحدهما تجريبي: المبلغ أو الدفعة
وصل المبلغ إلى حساب تاجر آخر
ذكرت البوابة دفعة أخرى
عملة هذا الجهاز ووحدته غير مسجلتين كما يتطلب المزوّد
هذه البوابة لا تذكر العملة أبدًا. تنتظر كل دفعة تأكيد شخصين، إلا إذا اخترت أدناه أن المقصود هو عملة هذا العقد الوحيدة.
اعتبار عملة هذا العقد هي المقصودة لدى البوابة
يمكن اختيار ذلك فقط عندما يقبل العقد عملة واحدة، ولهذه العملة
راجعت البوابة وأوافق
حساب العميل
البنك يظهر هذا التحويل بعملة أخرى.
حركات البنك محفوظة في صفحة البنك. حدد هناك أي حركة هي هذا التحويل.
نقد سلّمته شركة الشحن
كشوف هذه الشركة تُرفع في صفحة حسابها، ونقدها يُتابع هناك.
كشوف هذا الحساب تُقرأ في صفحة شركة الشحن نفسها، لذلك لا تُستلم هنا.
طلب من أكثر من مكان
أي مستودع يرسل، وكيف يُوزَّع سعر التوصيل
كيف يُوزَّع سعر التوصيل على الطرود؟
يدفع العميل سعرًا واحدًا، ولا يتغير ما يدفعه. التوزيع لحساباتك فقط. الطلبات السابقة تبقى كما هي.
يبقى سعر كل طرد غير معروف.
الطرد الأغلى يحمل جزءًا أكبر.
الطرد الأثقل يحمل جزءًا أكبر. يحتاج وزن كل منتج.
لكل طرد الجزء نفسه.
الطرود الأخرى بلا سعر توصيل.
حتى لو بقي متجر بلا طريقة دفع
التخزين الذي لا يخص شحنة بعينها
يغيّر ما يعرضه التقرير فقط، ولا يُسجَّل به شيء في الحسابات.
لا يُوزَّع، ويظهر مبلغًا واحدًا
بالتساوي على شحنات الشهر
على البضاعة، بعدد القطع وأيام بقائها في المخزن
لم يُقرَّر بعد كيف يُوزَّع التخزين
لم تخرج أي شحنة في ذلك الشهر
لم تُقرأ كميات البضاعة في ذلك الشهر
نصيب هذه الشحنات من التخزين
اسم المكان
الشخص المسؤول
اسم الشركة على البوليصة
تكملة العنوان
المحافظة أو المنطقة
الرمز البريدي
الطرود جاهزة من الساعة
آخر وقت لوصول المندوب
يغلق المكان الساعة
تخرج منه الطرود الآن
جهة أخرى تغلّف الطرود فيه
ويقبل بوليصتنا
ما تحتاجه منا
كل ما تحتاجه مكتوب
هذا ما ينقص
لا تبدأ الشركة بالشحن حتى تختار عملها والدول التي تشحن إليها.
رموز العقد
اكتبها كما أعطتك الشركة، حرفًا بحرف. اترك الفراغ لما لا تعرفه.
مكان تخرج منه الطرود
من أين تخرج طرودها
يُكتب هذا العنوان على البوليصة، ويأتي المندوب في هذه الساعات.
يُعرف بهذا المكان من أي دولة يخرج الطرد. اتفق مع الشركة على الاستلام بنفسك.
يأتي المندوب بين
مستودعنا فيه
لم يُربط بمستودع من مستودعاتك.
اربطه برمزه
أضف مكانًا
الخدمة والدفع
البوليصة
رقم الحساب
رمز الفرع (Entity)
عنوان نظام التجربة
بداية أرقامنا عندها
مجموعة الخدمة
نوع الخدمة
نوع خدمة الإرجاع
طريقة دفع الشحن
خيارات الدفع
رمز الدفع عند الاستلام
نوع جهة الاتصال
رقم نمط الخدمة
وحدة الوزن
وحدة الطول
وحدة الحجم
القاسم في الوزن الحجمي
نوع الطرود في طلب المندوب
رقم نموذج البوليصة
نوع ملف البوليصة
معنى رموز التتبع عندها
الرمز غير المكتوب هنا لا يغيّر حالة أي طرد. لحذف رمز أفرغ خانته.
رمز الشركة
معناه
ليس هذا عنوان تجربة من أرامكس
لا يمكن طلب المندوب من هنا قبل كتابة ساعات المكان.
الناقص
هذا المبلغ موجود في محفظة العميل، لذلك لا يُرسل مرة أخرى. اسحبه من المحفظة أولًا إن كان يجب أن يعود بطريقة أخرى.
لم يُرسل شيء. سيتجاوز المجموع ما دُفع، لأن جزءًا منه مسجل أنه أُعيد بطريقة أخرى. افتح النموذج مرة أخرى وعلّم على ما لم يُسلَّم.
علّم على المبلغ الذي لم يُسلَّم
مسجل أنه سُلِّم يدويًا
كيف عرفت أنه لم يُسلَّم
يُحفظ اسمك وهذا النص، ويُعلَّم السجل بأنه لم يُسلَّم
لم يثبت بعد أن هذا الحساب يسلّم ما يحصّله من نقد.
أثبت عمل «النقد عند الباب» لهذا الحساب ثم أعطه إياه.
يجيب عنه إثبات «النقد عند الباب» في صفحة عمل الحساب. لا يُكتب هنا.
مندوبنا، برمزه عند الشركة
العقد يقول إن المتجر يرسل شركة التوصيل بنفسه.
رقم بوليصتنا
حجم الطرد
لم يُذكر
متوسط
ضخم وخفيف
ضخم وثقيل
هل يفتحه العميل قبل الاستلام؟
ملاحظة للمندوب
يقرؤها من يوصل الطرد. لا تكتب فيها ما لا يجب أن يعرفه.
أخبر الشركة عن هذا الطرد
يذهب مع الحجز. لا تُسأل أي شركة الآن.
اصنع شحنته وأخبر الشركة عنها
تنتظر الشحنة حتى تطلقها أنت. لا يخرج شيء الآن.
اصنع الشحنة
صُنعت الشحنة وهي تنتظر الإطلاق
لهذا الطرد شحنة بالفعل، أو لا تُصنع شحنته هنا.
رسم التخزين ومن يحمله
لم تحاسب الشركة على تخزين هذا الشهر ولا الماضي.
حُسبت عن الشهر
حُسبت حتى اليوم
أيام العدّ: :count
يظهر مبلغًا واحدًا، والسبب
اختر كيف يُقسم التخزين
ومن يحمله غيرها
حُجز عندها
تابع طردًا حجزته في لوحة الشركة
نسأل الشركة عن الرقم أولًا، ولا نحجز طردًا ثانيًا.
اعرض بضاعته
لا يوجد طلب بهذا الرقم في متجر هذا الحساب.
كل ما في هذا الطلب له طرد.
اكتب كم قطعة في الطرد.
نتابع الطرد من الآن.
طلبات ينقصها رمز الشركة
تجد الرمز في لوحة فلكستوك. لا تُطبع بوليصة ولا يُطلب إرجاع من دونه.
رمزه عند الشركة
تحقق منه واحفظه
الشركة تعرف هذا الرمز، وقد حُفظ.
اختر بيدك من يعيد البضاعة
اختيارك يسبق القواعد. لا نطلب شيئًا من أي شركة الآن.
من يعيد البضاعة؟
مطلوب عندما تختار شركة
إرجاع أم استبدال؟
```

`resources/lang/ks/messages.php`

```php
من فعل ماذا، لأي سجلّ، ومتى، إضافة فقط
```

`resources/lang/ks/new-messages.php`

```php
العناوين، الرمز البريدي اختياري
شبكة غير متماثلة، بلاطة كبيرة بجانب أخرى أصغر
حدّ أدنى فوق مدة إرجاع القسم، القيمة صفر تترك مدة الإرجاع كما هي
صف من المنتجات، اختر المصدر (الجديد، الأكثر مبيعًا، قسم)
مهملة، الذاكرة المؤقتة ممتلئة
كل ما هنا مُنقّح قبل عرضه، أثر الاستدعاء مكان شائع لتسرّب المفاتيح
كل تغيير يحمل الرصيد الناتج عنه، يُقرأ السجل دون إعادة تشغيله.
عرض شرائح بعرض الشاشة، أضف شريحة لكل حملة
مخفي، الصفحة الرئيسية المركّبة استبدلت موضعه
حجم ما تفحصه المنصة في المرور الواحد، ارفعها مع نمو السوق
صورة في جهة ونص في الأخرى، مظهر تحريري
تغيّر السعر من :from إلى :to، بنسبة :percent%، عبر :source.
المراقبة: تعديل الإعدادات
المراقبة: قراءة السجلات
المراقبة: عرض اللوحات
المراقبة: عرض الأخطاء والتتبّعات
المراقبة: عرض البنية التحتية
المراقبة: عرض الأمان
عدم تحديد شيء يعني كل الواجهات، استخدم هذا فقط لإخفاء قسم عن تطبيق واحد
لا شيء لفعله، قد تكون الحادثة في تلك الحالة أصلًا.
لم تُسوَّ بعد، هذا ما ستكون عليه.
لم تختر قسم منتجات بعد، اختر واحدًا ليظهر هذا الجزء.
لا يوجد بانر مرتبط، استخدم الصورة بالأسفل
لم تختر بائعًا بعد، اختر واحدًا ليظهر هذا القسم.
عرض فلاش واحد فقط يمكن تفعيله، اختر عرضًا هنا لإظهار عرض مختلف
في وضع العملة الواحدة لا تُطبَّق أسعار الصرف في أي مكان، حتى حيث تكون مخزّنة
اختياري، تظهر في شريط التصنيفات الفرعية على المتجر
«اطلب خلال كذا ليُشحن اليوم»، عد تنازلي حتى وقت الإغلاق
اختر منتجين على الأقل، تُضاف إلى السلة معًا
البحث غير متاح، أعد المحاولة
أُلغي التحديد، تغيّرت الفلاتر
بعض النقاط لا تُرسَل مهما كانت الإعدادات: المال والهوية والحذف. هذه القائمة غير قابلة للضبط عمدًا
وضع الاختبار، لا ينتقل أي مال
لم تعد هذه المهمة في قائمة الفاشلة، ربما عالجها شخص آخر.
لم تستجب خدمة العمليات. شاشات الطلبات والمخزون غير متأثرة، هذه الصفحة تجمّعها فقط.
حجز المنصة ضد استيلاء الحسابات، مدّته ما يعيد فريق المخاطر ضبطه بعد أي حادثة
محرر الثيم قد يُنشئ بانرات خاصة به، تعامل مع banner_type كقائمة مفتوحة وتجاهل القيم غير المعروفة.
سيطابق هذا :matched منتجًا، وهو أكثر من :cap المسموح بها في التشغيلة، لن يُطبَّق أي شيء.
غير منشور، لن يظهر
شهادة TLS، لا يجري قياسه
عنوان الواجهة البرمجية
الرقم التسلسلي
القيمة الدقيقة التي تتوقعها واجهة التنفيذ للدفع عند الاستلام. غير موثّقة، انسخها من LogesTechs. تبقى طلبات الدفع عند الاستلام معلّقة ما دام الحقل فارغًا.
لا توجد مخططات للاستجابات، يجب التحقق من ربط الحقول مقابل استجابات حقيقية
مورّد دروب شيبينغ، تشحنه M5AZN إلى عميلك.
مستودع تورود بوينت، يحتفظ بمخزونك ويجهّز المنتج ويشحنه.
بانتظار تأكيد الحجز
متوقف، لا يوجد أي اتصال خارجي
قراءة فقط، أي تسجيل دخول وقراءات؛ لا يُكتب أي شيء لدى المزوّد
مباشر، الكتابة لدى المزوّدين مسموحة (تحكمها مفاتيح المزوّد)
مورّد دروب شيبينغ، يشحن إلى عميلك من مخزونه.
مستودع تنفيذ، يحتفظ بمخزونك ويجهّز الطلبات ويشحنها.
للعرض فقط، لا يُعلّم الطلب كمُسلَّم أبدًا
تم إنشاء سرّ ويب هوك، انسخ الروابط الآن
لم يُمكن الوصول إلى الكتالوج، فلا شيء معروف في الاتجاهين. لا يعني هذا أنه فارغ
ماي فاتورة: السعودية
غير مربوط، فلا يُرحَّل عنه شيء، والرفض يسمّيه.
محفوظ، اتركه فارغًا للإبقاء عليه
ماذا يعمل
أطفئه
العملة الجديدة أم القديمة
العملة الجديدة تحمل رمز القديمة نفسه. حدّد بأيهما كُتبت الأسعار، وبأيهما تحسب كل شركة دفع وشحن. لا يُحوَّل أي مبلغ.
الجميع يحسب بالعملة نفسها
لا يبدأ البيع هنا حتى يحسب الجميع بالعملة نفسها
الأسعار وتكاليف الشحن والحدود
حُفظ الاختيار، ولم يتغير أي مبلغ.
مطلوب دائمًا
فقط إذا احتاجته وسيلة الدفع
غير مطلوب
يُتحقق منه قبل إرسال الطلب أو بدء الدفع. ولا يُسأل عنه من حُفظ بريده من قبل.
هل هو مطلوب؟
لم يُحدَّد: كما كان من قبل
حُفظت قاعدة البريد الإلكتروني
اكتب بريدك الإلكتروني للمتابعة
البريد الإلكتروني غير صحيح. راجعه وحاول مرة أخرى.
لسوق آخر المسار نفسه
محامٍ في ذلك البلد
مستشار ضريبي في ذلك البلد
من له صلاحية اعتماد النصوص القانونية
المدير المالي
مدير العمليات
مدير المتجر
المدير التقني
يختلف عن المسودة ويبقى كما كُتب
مسودات أسواق جديدة
كل مبلغ بعملة هذا السوق، ولا يُحوَّل من عملة أخرى.
كل ما في المسودات موجود، ولا شيء يُضاف.
محافظات / مدن ستُضاف
جهّزه شخص أو فتحه أو أوقفه، فلا تغيّر المسودة فيه شيئًا.
أُخرج هذا السوق من الخدمة، والمسودة لا تعيده.
يمكن اختيار محافظاته ومدنه من قائمة
أضف المسودات
شحن مجاني ابتداءً من
أكبر شحن للمحفظة
أصغر شحن للمحفظة
أقل طلب
أماكن العنوان
كسور العملة
اللغة الأولى
الأسماء بكل لغة
أرقام الهاتف
الرمز البريدي
المنطقة الزمنية
لا شركة ولا ضريبة ولا سعر ولا سعر صرف ولا تكلفة شحن ولا حساب دفع. يُدخل كلًّا منها صاحب القرار فيه من صفحة إعداد السوق.
لم يُحدَّد بعد، فلا يوجد
راجع ما سيُضاف وما سيبقى قبل الحفظ. لا يُفتح أي سوق من هنا.
رموز الدخول تُرسل من حساب رسائل خاص به
أقل طلب والشحن المجاني والحدود
يبقى كما هو
عنوان استلام المرتجعات متفق عليه
مبلغ الشحن المجاني محدد
حُفظت مبالغ السوق
إعدادات الخادم تعرّفه مسبقًا
شركة الشحن حددت المدن التي تصلها وعدد الأيام
أُضيفت المسودات، ولم يُفتح أي سوق.
سجل الأسواق متوقف. فعّل البيع في عدة دول أولًا.
أقل طلب بعملته محدد
لا يستطيع النظام التحقق منه، فاسأل عنه
ما لا تتضمنه المسودة
سيُملأ الناقص
سيُضاف كمسودة
صاحب القرار
قرارات أخرى مطلوبة
يمكن فتح السوق بدونها، لكن يلزم من يقررها.
سيُملأ
جلب ما تغيّر في Odoo
إبلاغ Odoo بما حدث في المتجر
تحرير القطع التي حجزها Odoo لعمليات دفع انتهت
البحث عن مبيعات لم يُبلَّغ بها Odoo
قراءة الرفوف التي يعدّها Odoo
يُسأل Paymob عن الدفعة بهذا المفتاح. لا يُعرض المفتاح المحفوظ أبدًا، وترك الحقل فارغًا يبقيه كما هو
مفتاح API
مقارنة المتجر مع Odoo لكل شركة
البحث عن مبالغ لم تصل إلى Odoo
تحديد ضريبة ما بيع
كتابة مسودات المصروفات المتكررة
العناوين ومطابقة الشحن
ماذا تسمّي كل شركة شحن مدننا، والحالات القليلة التي تحتاج قرارك
دولة بهذا الحجم تُقارن بالأمر geography:compare
الدولة تبقى دولة
يمكن للعميل اختيار مكان من هذا المستوى
إذا لم يذكر المصدر العالمي أماكن مستوى ما، فملف منك يكمله
رفع ملف
تحدد معنى كل عمود وترى النتيجة قبل أن يتغير أي شيء
الاسم يحتاج إلى حروف، 200 على الأكثر
اكتب اسمًا أو رقم المكان
لا يمكن أن يتبع المكان نفسه
حدد هل المكان مشكوك فيه أم لم يعد مسكونًا
المكان يتبع مكانًا من مستوى أكبر
وجود المكان في الدليل لا يفتح سوقًا ولا شحنًا
أضف مكانًا هنا
أضف منطقة
أضف ترجمة أو اسمًا آخر
أضف الاسم
أضف المكان
رابط المصدر
كل الدول
حسب مستويات الدولة
العودة إلى البداية
العودة إلى المستويات الأصلية
ستُلغى المستويات التي كتبتها لهذه الدولة وتعود الأصلية. هل تتابع؟
استورد الأماكن
أعد المكان
سيعود المكان إلى الاستخدام والعرض. هل تتابع؟
استيراد العالم
ستُنزّل ملفات العالم كله وتدخل كل دولة وحدها. الدولة التي ستفقد أماكن كثيرة تنتظر قرارك. وما عدّلته بيدك يبقى. هل تتابع؟
تحديث الدولة
حسب المستوى
رمز الاتصال
قارن بينهما
استكمال المستويات الناقصة
يجلب الدول التي لم تُستورد، والقديمة التي ينقصها مستوى
تصحيح الاسم
الدول المستوردة
الدول المنتهية
دول ينقصها مستوى
الدول المجهزة
الدول التي تبيع فيها
هذه الأرقام تعني ما يذكره المصدر، لا أن كل أحياء الدولة موجودة
دليل الأماكن
كل دولة حتى قراها وأحيائها
يحتفظ المكان برقمه وعناوينه. وما تحدده ينتقل إلى الجديد.
قسّمه إلى مكانين
نزّل جدولًا فارغًا
الفارغ يعني اليوم
أول أسطر الملف
شكل الرمز البريدي
من أي يوم
استعادة الإصدار السابق
ستعود الدولة إلى الإصدار السابق. أرقام الأماكن تبقى، وما عدّلته بيدك يبقى. هل تتابع؟
راجعته وهو صحيح
الاستيراد والتغطية
ما في الدليل من كل دولة، وكيف يزيد
في العنوان
مشكوك فيه
هو نفسه مكان آخر
الترخيص يسمح لمتاجر أخرى باستخدامه
عناوينه تذهب إلى
احفظ المستوى
احفظ المستويات
ستتغير فورًا الأماكن التي يختارها العملاء في هذه الدولة. هل تتابع؟
احفظ الاسم
احفظ الموقع
انقله هناك
انقله تحت مكان آخر
المستوى والموقع على الخريطة
المستوى
مستويات العنوان
ماذا يسمّي الناس كل مستوى، وأيها يُطلب في العنوان
تغيّر شيء هنا في هذه الأثناء. راجع ما يرتبط بالمكان ثم أعد المحاولة.
راجعه شخص
أنشئ المكان الجديد
هل يختاره العميل
اختر مكانًا آخر مستخدمًا في الدولة نفسها
يبقى هذا الرقم للطلبات القديمة ويقود إلى المكان الباقي
لن يُعرض هذا المكان بعد الآن، وستقود عناوينه إلى الآخر. يمكنك إعادته. هل تتابع؟
ادمج المكانين
اسم المكان الجديد
لا يستخدمه أي عنوان محفوظ ولا شركة شحن بعد
كما يُكتب محليًا
لم يعد المصدر يذكره
لا يوجد مكان بهذا الاسم
جرّب كتابة أخرى، أو ابحث في الدولة كلها
لم يُقرأ أي سطر في الملف كمكان
لم يغيّره أحد بعد
لم يعد أحد يسكنه
لا مصدر موثوق يذكر كم عددها
لم تُستورد بعد
ليس في الملف
لا يُعرض للعملاء
غير مستخدم
يُقرأ الملف أولًا. لا يتغير شيء حتى تنشره.
لا شيء تحت هذا المكان بعد
أضف مكانًا هنا أو ارفع ملفًا بالأماكن
عن الملف كله
أقدم من نصف سنة
بأي شروط تستخدمه، مثل CC BY 4.0
حدد العمود الذي فيه الاسم
العمود الواحد له معنى واحد
يُقسّم المكان المستخدم فقط
افتح المكان
عدد السكان
المكان الذي يتبعه
الأماكن
مكان في الدليل
لم يعد مذكورًا
مُستبعد
أماكن تحته
الرموز البريدية
انشر
ستدخل الأماكن المعروضة هنا إلى الدليل. يمكنك استعادة الإصدار السابق. هل تتابع؟
أوقف المكان
لن يُعرض بعد الآن. العناوين والطلبات القديمة تحتفظ به، ويمكنك إعادته.
لن يستطيع العملاء اختيار هذا المكان. هل تتابع؟
اقرأ الملف
الإصدارات
ابحث عن دولة
ابحث بأي اسم
ابحث في
اعرض التالي
ملف JSON بهذا الحجم يحتاج كائنًا واحدًا في كل سطر
يتوقف العمل بعد الدولة الحالية. يمكنك استئنافه. هل تتابع؟
أوقف استخدام هذا الاسم
تعذّرت قراءة الملف المضغوط
يجب أن يحتوي الملف المضغوط على جدول واحد فقط
الملف المضغوط يحتوي على ملفات كثيرة جدًا
لا يمكن أن يكون يوم الدمج في المستقبل
الدليل ما زال فارغًا
استورد العالم مرة واحدة لتظهر الدول هنا
تعذّر حفظ الملف. حاول مرة أخرى.
يجب أن يكون ملف JSON قائمة كائنات
الملف فارغ
الملف كبير جدًا
الملف كبير جدًا بعد فك الضغط
هذه أولها
يجب أن يسمّي السطر الأول الأعمدة
احفظ الملف بترميز UTF-8 ثم ارفعه مرة أخرى
حُفظت مستويات الدولة
الاسم الذي يستخدمه أهله
يجب أن يكون المكان الأعلى مستخدمًا وفي الدولة نفسها
المكان الذي يبقى
أُضيف المكان
تغيّر المكان
استخدم الاسم نفسه في المرة القادمة لتُحدَّث الأماكن نفسها
تعذّرت قراءة الجدول
المصدر لا يذكر أيًا منها
في الجدول أعمدة كثيرة جدًا
في الجدول أسطر كثيرة جدًا. قسّم الملف.
يبدأ العمل خلال دقيقة
تُستورد هذه الدولة الآن. حاول بعد دقائق.
لم يعد هذا الملف هنا. ارفعه مرة أخرى.
اكتب اللغة بحرفين، مثل ar
هذا النوع من الملفات لا يُقرأ هنا
لن يُعثر على المكان بهذا الاسم، حتى بعد الاستيراد القادم. هل تتابع؟
لم يعد هذا الاسم موجودًا
لا يمكن دمج هذا المكان مع ذاك
لا يمكن إيقاف هذا المكان
هذا المكان ليس في الدليل
هذه الإحداثيات غير ممكنة
ملف هذا الإصدار لم يعد على الخادم
تقدّم هذا العمل في هذه الأثناء. راجعه مرة أخرى.
حرفان، مثل ar أو en
ارفع الملف
شاهد أماكنها
ينتقل فقط ما يتبع هذا المكان مباشرة
ما ينتقل إلى المكان الجديد
ما يرتبط به
ما هو موجود من الدولة
نوع الاسم
يتبعه
ينتقل معه كل ما يتبعه
معنى الأعمدة
الفرق بين الإصدارين
مُستبعد من هذا الإصدار
يُستخدم حين لا يذكره السطر
مصدره
من أعدّ الملف
ماذا يقول كل عمود
كتبه المتجر
باسم عربي
باسم إنجليزي
برمز بريدي
معروض للعملاء
اسم مكرر في المكان نفسه
بلا إحداثيات
محافظة
مركز
مركز أصغر
أصغر تقسيم
نطاق
مدينة أو قرية
اختياري
لا يُطلب
ترجمة
بحروف أخرى
كتابة أخرى
اسم قديم
الاسم الدارج
مستخدم
لم يعد مسكونًا
مدموج
أُضيف اسم
أوقف اسم
صُحح الاسم
نُقل تحت مكان آخر
تغيّر المستوى
تغيّرت الإحداثيات
دُمج في مكان آخر
ضمّ مكانًا آخر
قُسّم
راجعه شخص
حدّثه استيراد
لم يعد المصدر يذكره
استيراد العالم
تحديث دولة
استكمال المستويات الناقصة
ملف مرفوع
استعادة الإصدار السابق
يبدأ بعد قليل
تنزيل وترتيب
قيد الإدخال
مقروء وغير منشور
مستخدم
استُبدل
ستختفي أماكن كثيرة. راجع الأرقام قبل النشر.
لا يوجد في الملف أماكن لهذه الدولة، فلن يتغير شيء
لم تدخل هذه الدولة. وما كان قبلها باقٍ. استأنف العمل.
دول لم تدخل:
لم يكتمل العمل. وما كان قبله باقٍ. استأنفه.
لا توجد دولة تحتاج إلى استكمال الآن
بلا اسم
دولة غير معروفة
مستوى غير معروف
إحداثيات غير ممكنة
المكان الأعلى غير موجود
أكثر من مكان أعلى يطابق
لم يُذكر المكان الأعلى
رقمنا غير معروف
الدولة ليست في الدليل بعد
السجل نفسه موجود في دولة أخرى
نقله المصدر وهو مستخدم
المكان المرتبط به لم يعد موجودًا
ليس مكانًا
أماكن يتبع بعضها بعضًا
الاطلاع على دليل الأماكن
تعديل الأماكن وأسمائها
استيراد الدول واستعادتها
ينفذ عمليات الاستيراد المطلوبة في دليل الأماكن
يبحث كل شهر عن أماكن أحدث
دليل الأماكن
كل الدول حتى القرى والأحياء، على خادمك. لا يفتح سوقًا ولا شحنًا.
أماكن أحدث كل شهر
ينزّل أماكن العالم مرة كل شهر ويُدخل ما تغيّر. الدولة التي ستفقد أماكن كثيرة تنتظر قرارك.
الرقم في المصدر
رقم المكان الأعلى
الرقم في هذا الدليل
رقم الأعلى في هذا الدليل
المستوى
الاسم العربي
الاسم الإنجليزي
أسماء أخرى
خط العرض
خط الطول
عدد السكان
الرموز البريدية
دليل العالم
الاستيراد والتغطية
شركات الشحن
المطابقة
تحتاج قراري
طلبات متأثرة
محاكاة
سجل القرارات
ينطبق هذا على
حساب حقيقي
حساب تجريبي
لم تُضف أي شركة شحن هنا بعد
اختر شركة شحن مربوطة ودولة، ثم تُقرأ قائمة مدنها في الخلفية.
اختر شركة شحن
أماكن تحتاج قرارًا
طلبات متوقفة بسببها
لا يوجد طلب ولا عنوان محفوظ يحتاج مكانًا هنا بعد، فلا يوجد ما يُقاس.
حُسم تلقائيًا
الأماكن المطلوبة
القراءة الأخيرة للقائمة لم تكتمل.
لم يُربط شيء ولم يُحذف شيء بسببها، وما زالت آخر قائمة كاملة مستخدمة. ستُعاد القراءة تلقائيًا.
عرض القراءة
لا شيء يحتاج قرارك
كل مكان يحتاجه طلب أو عنوان محفوظ تم حسمه.
قائمة هذه الشركة لم تكتمل بعد
لا تظهر الأسئلة إلا بعد قراءة قائمة كاملة مرة واحدة.
اتخذ القرار
قد يُقصد أكثر من مكان
غير موجود في قائمة الشركة
لا يوجد في قائمة الشركة شيء بهذا الاسم. ابحث فيها عن كتابة أخرى، أو حدّد أنها لا تخدم هذا المكان.
يتعارض مع رابط قائم أو مع منطقته
أُوقف الرابط لأن شيئًا تغيّر
رقمه لديهم
رقمه لدينا
لا يوجد، يُستخدم الاسم
يتبع
يوصلون إليه
نعم
لم يُذكر
آخر ظهور في القائمة
الاسم نفسه
الاسم مشابه فقط
المنطقة نفسها
المنطقة غير مذكورة
المنطقة غير معروفة
منطقة أخرى
الشركة لا تسمح باختيار هذا المكان
مربوط بمكان آخر لدينا
رُفض سابقًا
لكل طلب إلى هذا المكان، الآن ولاحقًا.
أسماء أخرى
غير مربوط بعد
القرار لا يرسل أي شحنة. الطلبات المنتظرة تعود إلى مسارها المعتاد بموافقاته.
تراجع عن آخر قرار
هل تريد التراجع عن آخر قرار لهذا المكان؟ سيعود ما كان قبله.
لا يوصلون إليه
هل تؤكد أن هذه الشركة لا توصل إلى هذا المكان؟
اسم آخر تستخدمه هذه الشركة له
احفظ الاسم
أماكننا
أماكن
ابحث في قائمة الشركة
الاسم أو الرقم
القائمة كاملة
افتح ما يتبعه
عرض المزيد
لا يوجد طلب متوقف بسبب مكان
إذا توقف طلب لأن الشركة لا تعرف مدينته، فسيظهر هنا.
بعد القرار تكمل هذه الطلبات طريقها وحدها، بالفحوص والموافقات المعتادة نفسها. لا تُرسل أي شحنة من هذه الصفحة.
طلبات يحلها قرار واحد
لم نتعرف على المدينة
المكتوب لا يطابق أي مدينة لدينا، أو يطابق أكثر من مدينة. صحّحه في عنوان الطلب.
يوصل إليه
لا يوصل إليه
يحتاج قرارًا
التغطية غير معروفة
غير مستخدم
تأخذ الاسم كما هو، فلا حاجة إلى ربط
أماكن مختلفة قُرئت
العدد الذي تعلنه الشركة
رُبطت يدويًا
تحتاج قرارًا
روابط موقوفة
متعارضة
لا يوصل إليها
تغطيتها غير معروفة
طلبات منتظرة
اقرأ القائمة الآن
أوقف الاستخدام
هل تريد إيقاف استخدام هذه القائمة؟ تبقى روابطها محفوظة إلى أن تعيد تشغيلها.
هل تريد استخدام هذه القائمة مجددًا بروابطها السابقة؟
استخدمها
لا توجد شركة مربوطة تقدّم قائمة أماكن
اربط شركة شحن أولًا. الشركة التي تأخذ اسم المدينة لا تحتاج شيئًا هنا.
يمكن إضافتها
الإضافة تقرأ قائمة الأماكن فقط. لا تفتح دولة ولا ترسل شيئًا.
إلى دولة
حرفان، إن كان ذلك مهمًا
كما يكتبها العميل
يعرض ما سيُرسل إلى كل شركة. لا يُرسل شيء ولا تُسأل أي شركة.
حسب الجدول الرسمي
الوحيد بهذا الاسم والمنطقة
حسب اسم آخر معتمد
الخاصية متوقفة
هذه الشركة غير مستخدمة هنا
تأخذ الاسم، فلا حاجة إلى ربط
ليس من أماكن هذه الدولة في قائمتنا
الشركة تحتاج المدينة لا المنطقة فقط
غير مربوط بعد
ينتظر قرارًا
قررتم أنهم لا يوصلون إليه
الشركة تقول إنها لا توصل إليه
لا تذكر الشركة إن كانت توصل إليه
لم تعد الشركة تذكره في قائمتها
لم تعد الشركة تسمح باختياره
أعطته الشركة رقمًا آخر
الرقم صار لمكان آخر
نُقل إلى منطقة أخرى
استُبدل الحساب بحساب آخر
لم يُتخذ أي قرار بعد
شركة الشحن
أُضيف اسم آخر
تغيّر الحساب فأُوقفت روابطه
أُضيفت شركة
أُوقف استخدام شركة
رُبط تلقائيًا
أُوقف رابط
تم التراجع عن قرار
اعتُمد رابط
رُفض رابط
أُلغي استخدام رابط
حُدد أنه لا يوصل إليه
أُضيفت، وستُقرأ قائمتها في الخلفية.
أُوقف استخدامها، وروابطها محفوظة.
تُقرأ القائمة في الخلفية، عادةً خلال دقائق.
حُفظ قرارك
اتخذ شخص آخر قرارًا لهذا المكان بعد أن فتحت الصفحة. راجعه مجددًا قبل أن تقرر.
لا يوجد قرار للتراجع عنه
لا يوصل إليه
هذه الشركة لا توصل إلى هناك
توقفت في المنتصف
لا تذكر الشركة شيئًا
تُقرأ الآن
لم تتأكد نهاية القائمة
القائمة أطول من الحد المسموح لقراءتها
وصلت الصفحة نفسها مرتين
لم تنتهِ القراءة في الوقت المحدد
تغيّر العدد المعلن أثناء القراءة
وصلت أماكن أقل من العدد المعلن
رقم واحد لمكانين
القائمة أقصر بكثير من السابق
العناوين ومطابقة الشحن
تُربط مدن كل شركة شحن بمدننا تلقائيًا حيث يكون الأمر مؤكدًا، ولا تُسأل إلا عن الباقي، مرة واحدة لكل مكان
قراءة مدن شركات الشحن
الإمارة
المحافظة
البلدية
الولاية
المنطقة السكنية
المركز أو المدينة
المنطقة أو المدينة
تعذّر تحميل القائمة. تحقق من اتصالك.
لم نجد مكانًا بهذا الاسم.
قائمة هذا المكان ليست جاهزة بعد. اكتب الاسم بنفسك.
لا يوجد ما تختاره هنا بعد هذا.
عرض أماكن أخرى
اختر الخانة التي قبلها أولًا
لم يعد هذا المكان متاحًا. اختر مكانًا آخر.
اختر المدينة التي تتبعها منطقتك، واكتب اسم المنطقة في خانة الحي.
اكتب اسم مدينتك أو منطقتك في خانتها.
الرمز البريدي في هذا البلد له شكل آخر. تأكد منه.
ابحث عن مدينتك أو منطقتك
اكتب اسمها بالعربية أو الإنجليزية
منطقتي ليست في القائمة
اسم المنطقة الناقصة
أخبر المتجر أنها ناقصة
شكرًا لك. سجّلنا الاسم وسنراجعه.
اكتب اسم المكان فقط، بلا أرقام ولا شارع.
هذا المكان ليس في البلد المختار. اختره من جديد.
لا نستطيع تأكيد التوصيل إلى هذه المنطقة بعد. لم يُخصم منك أي مبلغ. اختر عنوانًا آخر أو تواصل معنا.
لا نعرف هل يوصّل الناقل إلى هذا العنوان. لم يُخصم منك أي مبلغ. راجع المدينة أو اختر عنوانًا آخر أو تواصل معنا.
هذا الطلب أثقل مما يقبله الناقل في شحنة واحدة. لم يُخصم منك أي مبلغ. اطلب عددًا أقل أو تواصل معنا.
بلدان ليس لنا فيها متجر
البلد الذي لا متجر لنا فيه يُسعَّر بعملة المتجر المرسِل
ما يستطيعه العنوان
لكل قدرة مفتاحها الخاص، وكلها تبدأ مغلقة.
المتجر الذي مفتاحه مغلق يعمل كما كان من قبل.
اطلب العنوان كما هو في بلده
يختار العميل البلد أولًا ثم مناطقه ومدنه، مع بحث سريع.
التوصيل إلى بلد ليس لنا فيه متجر
يتيح لك فتح مسار إلى بلد كهذا من صفحات الشحن. تشغيله وحده لا يفتح أي مسار.
اسمح للعملاء بذكر منطقة ناقصة
يُحفظ اسم المكان فقط، ولا يُحفظ من كتبه.
تأكد أن شركة الشحن تصل إلى العنوان قبل الدفع
لا يُخصم شيء إن تعذر تأكيد التوصيل إلى المكان، ويُعاد التأكد قبل إرسال الطرد.
ينتظر تشغيل وضع العنوان
ينتظر تشغيل نموذج عنوان البلد
حُفظت المفاتيح.
أماكن لم يجدها العملاء
انظر إلى الاسم ثم أضفه إلى القوائم أو ارفضه. وضع العلامة هنا لا يغيّر أي قائمة.
بانتظار النظر
أُضيف إلى القوائم
أعد النظر فيه
أضفته
حُفظ قرارك.
لا أسماء هنا
عندما لا يجد عميل منطقته ويذكرها، تظهر هنا.
يقع في
مرات ذكره
يجري تجديد الاتصال مع أوتو. حاول بعد دقيقة
لم يُحفظ رمز التجديد لحساب أوتو هذا بعد
لم تقبل أوتو رمز التجديد لهذا الحساب
تغيّر الحساب أثناء تسجيل الدخول. حاول مرة أخرى
باقة هذا الحساب في أوتو لا تشمل هذه الخدمة
طلبت أوتو تقليل عدد الطلبات. سنسألها مرة أخرى بعد قليل
هذه الخدمة مغلقة في حساب أوتو
أوتو لا ترد الآن
أوتو تعرف هذا الحساب وترد عليه
فعلي
قراءة بيانات الحساب
قراءة المستودعات والعلامات وشركات التوصيل والطلبات من أوتو
ربط المدن
قراءة مدن أوتو والأماكن التي توصل إليها شركاتها
طلب الأسعار
السؤال عن تكلفة كل شركة وموعد توصيلها
إرسال الطلبات
تسجيل طلب المتجر لدى أوتو
حجز الشحنات
طلب شركة توصيل لتستلم وتوصل. لهذا تكلفة
طباعة البوالص
جلب بوليصة شحنة محجوزة من قبل
متابعة الشحنات
السؤال عن مكان الشحنة وقراءة إشعارات أوتو
الإلغاء
طلب إلغاء شحنة أو طلب من أوتو
طلب استلام البضاعة من العميل
بضاعة محفوظة في مستودع تديره أوتو
كتابة المخزون
تغيير الكميات المسجلة لدى أوتو
قراءة المبالغ المحصلة
قراءة ما حُصّل وما خُصم وما حُوّل
ما زالت هناك شحنة قائمة لهذا الطلب في OTO، لذلك لم تُحجز شحنة ثانية
مدينة هذا العنوان غير مربوطة بمدينة في OTO. اخترها من القائمة
بلد صنع هذا المنتج غير مسجل
الشحنة إلى بلد آخر تحتاج إلى وصف البضاعة وقيمتها وعملة القيمة
لم يعطِ OTO سعرًا لهذه الشحنة
لا توجد شركة توصيل من الشركات المسموحة تستطيع أخذ هذه الشحنة
الدفع عند الاستلام غير ممكن لشحنة إلى بلد آخر
لا يوجد سعر متغير ينتظر موافقتك هنا
لا توجد قاعدة تسمح بشركة توصيل لهذه الشحنة بعد
لم يبق في هذه الشحنة ما يمكن إرجاعه
كل ما ترسله أنت من هذا الطلب موجود بالفعل في شحنة
لا يمكن إرجاع شحنة قبل تسليمها
لا يمكن استبدال شحنة إلا إذا سُلّمت أو عادت أو كانت تحتاج إلى متابعة
هذا الحساب في وضع التجربة فقط، لذلك لم يُرسل شيء إلى OTO
تغيّر الطلب في هذه الأثناء. راجعه مرة أخرى قبل الإرسال
هذا الطلب غير جاهز للإرسال: راجع حالته ودفعته
مكان الاستلام هذا غير مستخدم
ارتفع سعر شركة التوصيل قبل إرسال الشحنة. اقبل السعر الجديد أو اختر شركة أخرى. لا يدفع العميل شيئًا إضافيًا
هذا الطلب منتهٍ بالفعل
البيع من نقطة البيع لا يُشحن
هذا الطلب عند شركة توصيل أخرى بالفعل
هذا الطلب جاء من قناة بيع ويُشحن بالطريقة التي تطلبها القناة
يظهر الطلب في OTO ولا تظهر له شحنة بعد
عقدك الخاص يقدم الخدمة نفسها
لا تبقى هذه الكمية من هذا الصنف
قواعدك لا تسمح بشركة التوصيل هذه
لم يؤكد أحد أن شركة التوصيل هذه تقبل هذا النوع من البضائع
أنت تشحن مع هذه الشركة مباشرة وليس عبر OTO
شركة التوصيل هذه لا تحصّل هذا المبلغ نقدًا
قيمة هذه الشحنة أعلى مما تقبله شركة التوصيل
هذا الرقم يخص طلبًا آخر في OTO. ضع لهذا المتجر بادئة خاصة به
لم يعد هذا العرض متاحًا لهذه الشحنة. اختر من جديد
لا توجد خطة لهذه الشحنة في OTO
هذا السعر بعملة غير عملة الطلب
طُلب هذا من قبل ويجري التحقق منه
لم ترد شركة التوصيل بعد. ستُعاد محاولة الإلغاء تلقائيًا
وزن هذا المنتج غير مسجل. اكتبه في المنتج أو أدخل وزن الشحنة
منصة شحن، ترسل بضاعتك أنت مع شركات التوصيل المربوطة بها.
مدة صلاحية السعر
توقيع رسالة الطلب الجديد
ما يشمله توقيع رسالة خطأ الشحنة
شكل الرد الذي يعرض عدة مرتجعات
حُفظت الإعدادات
حسابات OTO
لا يوجد حساب OTO بعد
أضف حسابًا في الأسفل. يبقى مغلقًا حتى تفتحه بنفسك
إضافة حساب
إضافة الحساب لا تتصل بـ OTO ولا ترسل شيئًا
تجريبي أو فعلي
لا يمكن تغيير هذا لاحقًا. الحساب التجريبي لا يرسل طردًا حقيقيًا أبدًا
حرفان: البلد الذي فُتح فيه الحساب
الباقة غير معروفة بعد
الربط
شركات الشحن
المدن
البوالص والمرتجعات
الرسائل والأخطاء
لم يُفحص هذا الحساب بعد
ما دام مغلقًا لا يُطلب من OTO أي شيء لهذا الحساب
رمز التجديد
من صفحة الربط البرمجي في حساب OTO. يُحفظ مشفّرًا ولا يظهر مرة أخرى
مفتاح توقيع الرسائل
المفتاح نفسه الذي تعطيه لـ OTO. تُرفض كل رسالة بلا توقيعه
كلمة إضافية في ترويسة الرسالة
فقط إن وضعت واحدة في OTO
حذف هذا المفتاح
ما المسموح له
كل خيار مستقل، وكلها تبدأ مغلقة
طريقة الحجز
طريقة واحدة فقط حتى لا يُحجز الطرد مرتين
الطلب أولًا ثم الشحنة
الشحنة مع الطلب في خطوة واحدة
حروف قبل رقم الطلب
تميّز أرقام متجرين في حساب OTO واحد
عقود من
أسعار OTO نفسها، أو عقدك مع شركة الشحن
العقد
عقد OTO
عقدك الخاص
دقائق الاحتفاظ بالسعر
بعدها يُطلب السعر من جديد قبل إنشاء الطرد
معامل الحجم
الطول × العرض × الارتفاع بالسنتيمتر مقسومًا على هذا الرقم هو الوزن الحجمي
من يستخدم هذا الحساب
اترك السطر فارغًا إن لم يكن مهمًا
الشركات
رموز أماكن الاستلام
العلامات التجارية
الفروع
الخدمات
ضع فاصلة بين القيم
يحتاج إعدادًا
يحتاج باقة أعلى
لم يُجرَّب بعد
لا يُستخدم هنا
بدءًا من باقة
عناوين استقبال رسائل OTO
انسخ كل عنوان إلى حسابك في OTO
جلب المستودعات من OTO
عدد المستودعات التي جُلبت:
لا يوجد مستودع للإرسال منه بعد
اجلبها من OTO ثم اختر ما ترسل منه
افتح مستودعات الحساب وفعّل ما ترسل منه
لم يعد في قائمة OTO
الإرسال من هنا
مستودعنا
غير مربوط
كيف تخرج البضاعة
من مستودعنا
يرسله الفرع
يستلمه العميل من الفرع
من مستودع خارجي متعاقد معه
عبر نظام إدارة المستودع
ساعات العمل
شركات الشحن المسموحة
تُطبَّق أدق قاعدة تناسب الطرد. وبدون قاعدة لا تُعرض أي شركة
لا توجد قاعدة بعد
أضف قاعدة تحدد من يحمل طرودك
تنطبق على
كل الطرود
رقم المتجر
اتركه فارغًا لكل المتاجر
الإرسال من
الإرسال إلى
حرفا البلد، أو فارغ للكل
إضافة قاعدة
شركة الشحن
شركات الشحن
كما تكتبها OTO، بترتيب تفضيلك
ما عُرض حتى الآن
شركات تتعامل معها مباشرة
لا تُعرض مرة ثانية عبر OTO
أيها أولًا
الأرخص
الأسرع
ترتيبي الخاص
العطور
السوائل
البخاخات
مستحضرات التجميل
لا تُعطى هذه البضائع إلا لشركة تذكرها هنا
الفئات من هذا النوع
الشركات التي تنقلها
اسأل شركة الشحن أولًا. الفراغ يعني أن لا أحد ينقلها
وجود المدينة في القائمة لا يعني أن التوصيل إليها متاح
عدد المدن التي جُلبت:
لم تُجلب أي مدن بعد
البوالص
اختر حتى 25 طردًا. الطباعة لا تنشئ شحنة جديدة
تعمل هذه الروابط لوقت قصير. اطلبها من جديد إذا انتهت
لا توجد طرود محجوزة للطباعة
جلب البوالص
لا توجد مرتجعات بعد
طُلب ولم يصل رد بعد
حُجز الإرجاع
رُفض الإرجاع
تحققت في OTO: لم يُنشأ
رسائل OTO
لا توجد رسائل بعد
بانتظار المعالجة
حُفظت لصفحات الأموال
حُدّث الإرجاع
ليس من طلباتنا
الطلب غير موجود هنا
طلبنا نحن، لا جديد
ما زال الإرسال قيد التحقق
حالة غير معروفة هنا
حُدّثت الحالة
لم تؤكد OTO الرفض
رفضت شركة الشحن الطرد
طرود لم يتأكد إرسالها
طرود رفضتها شركة الشحن
طرود ارتفع سعرها
طرود تنتظر أن ترسلها
مرتجعات بلا رد
رسائل تعذرت معالجتها
حسابات فيها خطأ
تجهيز طرد عبر OTO
تجهيز طرد بديل
من أين
الإرسال من
ما الذي في الطرد
ما يبقى يكون لطرد آخر
المتبقي للإرسال
الوزن بالكيلوغرام
اتركه فارغًا لاستخدام أوزان المنتجات
المقاس بالسنتيمتر
الثلاثة معًا أو لا شيء
الطول
الارتفاع
عدد الصناديق
إلى أين
المدينة لدى OTO
اختر فقط إذا كانت المدينة المربوطة ناقصة أو خاطئة
المدينة المربوطة
للإرسال إلى بلد آخر فقط
تقرؤه الجمارك. اكتب الحقيقة
وصف المحتوى
عرض الأسعار
تحديث العرض
تظهر العروض هنا
عرضها لا يحجز شيئًا
هذا ما سيُرسل
السعر صالح حتى
هذا الحساب في وضع التجربة. لا يصل شيء إلى OTO
الموعد المتوقع
آخر وقت للاستلام
التكلفة
هذا ما تدفعه أنت لشركة الشحن. ما يدفعه العميل لا يتغير
إنشاء هذا الطرد
المستبعدة
الطرد جاهز. راجعه ثم أرسله من هذه الصفحة
ارتفع السعر أثناء المراجعة. اعرض الأسعار من جديد
عبر OTO
رقم الطلب في OTO
رقم الشحنة
بديل عن طرد آخر. افتحه
قبول هذا السعر
رفضت شركة الشحن هذا الطرد. اختر عرضًا آخر
الحجز بهذا العرض
إرجاع البضاعة
تستلمها شركة الشحن من العميل. لهذا تكلفة ولا يعيد المبلغ تلقائيًا
الإرجاع إلى
الوصول إلى OTO
قراءة بيانات الحساب
عرض الطلبات
البحث عن طلب
قراءة حالة الطرد
قراءة سجل الطرد
قراءة المستودعات
قراءة العلامات التجارية
قراءة شركات الشحن
قراءة فروع شركات الشحن
قراءة المدن
قراءة مدن التوصيل
قراءة مدن الاستلام
التحقق من عنوان محدد
أسعار عقود OTO
أسعار عقودك الخاصة
أسعار طلب موجود هناك
عرض خيارات التوصيل
أوقات توصيل للاختيار
إرسال طلب
تعديل طلب
حجز شحنة
إلغاء شحنة
طباعة بوليصة
طلب إرجاع
البحث عن إرجاع
قراءة حركات الرصيد
قراءة رسوم الشحنات
قراءة المبالغ المحصلة
شراء رصيد
سحب المبالغ المحصلة
تفعيل عقد شركة شحن
البحث بالعنوان الوطني المختصر
طرود لم تؤكدها شركة الشحن منذ ساعات
يوجد صندوق بهذا الاسم من قبل.
يحتاج الكرتون إلى باركود خاص به، غير باركود القطعة.
آخر تعديل لهذه الكمية لم يصل رده بعد. اقرأ المخزون أولًا.
يُبرم العقد مع الشركة الأخرى خارج هذه الصفحة، وهنا تُكتب بياناته فقط.
لا تكون الكمية أقل من صفر.
تظهر قائمة الأسعار للمقارنة فقط، ولا تُسجَّل تكلفة.
رقم قديم
يوجد منتج آخر بنفس رمز SKU.
حسب إعداد الحساب
لم يصل رد بعد
اسأل قائمة الأسعار
أخبر المستودع بقدومها
اعرض ما ينتظر
الطلب لا يعني الوصول. عدّ البضاعة عند وصولها.
التشغيلات المستلمة، الأقرب انتهاءً أولًا
صناديق الشحن
الفروع التي يتوفر فيها المنتج
مرتجع لم يُفحص
طُلب ولم يصل رد
غير مطابق
بحاجة إلى مراجعة
الكراتين والعبوات
نقد الدفع عند الاستلام
نقد تقول إنها حصّلته
نُقل إلى رصيدك لديها
تحويل إلى حسابك البنكي
خُصم
رمزه لدى شركة الشحن
قارن بإجمالي الحساب
مكتوب ولم يُثبت
مُثبت
رقم العقد
العقد مع المستودع
عدد شركة الشحن
عددنا نحن
تعديلات لم يصل ردها
(العملة غير مذكورة)
لمن البضاعة في المستودع المتعاقد معه
للدفاتر المحاسبية. يُحفظ اختيارك ويظهر، ولا يُسجَّل به أي مخزون.
شركتنا
شركة المستودع
الضريبة في رسوم المحفظة
تُكتب بجانب كل تكلفة تُسجَّل من الآن. ويبقى المبلغ كما خُصم.
شاملة الضريبة
غير شاملة الضريبة
لا ضريبة عليها
من يُدخل فواتير التخزين والتغليف الشهرية
لا تصل عبر الربط. تُدخل من التكاليف التشغيلية، ثم الفواتير.
المحاسب
موظف المستودع
لا توجد فواتير كهذه
عملة الحساب
تسجيل ما خُصم كتكلفة
إنشاء المنتجات والصناديق لديها
مطابقة المنتجات
الاستلام من الفرع
قراءة الرسوم والتحويلات
قراءة المخزون
إرسال بضاعة إلى مستودعها
تعديل المخزون لديها
كل شيء متوقف حتى تشغّله.
اليوم المتوقع
توقعها
ضع لهذا المنتج رمز SKU خاصًا به أولًا.
خارجة
لا تُرسل البضاعة إليه إلا بعد هذا.
الأماكن والمنتجات والمخزون والمال
الارتفاع (سم)
في الأماكن
موجود في القائمة من قبل. طابقه بدلًا من إنشائه.
تمت مطابقته أو طلبه من قبل.
جُمع
تنقل شحناتك فقط، ومخزونك يبقى كما هو.
تم التعديل لديها
لم يتم التعديل لديها
قائمة شحناتها تقول
لم تُقرأ قائمتها بعد
الأماكن
تُحجز قطعها مرة واحدة، وفقط إذا توفرت كلها.
محفوظة هنا ولا تُرسل إلى شركة الشحن.
الطول (سم)
سطر كشف البنك
إنشاء منتج لديها
أنشئه لديها
أضف هذا الصندوق لديها
طابق هذا المنتج بقائمة شركة الشحن أولًا.
المطابقة متوقفة لهذا الحساب.
اسمه لديها
لا يتوفر في أي من فروعك هناك.
لا توجد بيانات تحصيل بعد
لا توجد رسوم لهذه الأيام
لا يوجد مكان بعد
لا يوجد مكان في هذا الحساب يخزّن بضاعتك
لم يُطابَق أي منتج بعد
لا يوجد منتج واحد محدد في المتجر بهذا الرمز SKU.
غير صالح للبيع
رقم الشحنة
منها غير صالح
في الطريق إليه
منتج له وضع مختلف
سطر البنك للتحويلات البنكية فقط.
تتم المطابقة تلقائيًا عند تطابق SKU فقط، ولا يكفي تشابه الاسم أبدًا.
فقط ما لا يوجد في قائمتها
فقط حيث تخزّن شركة الشحن بضاعتك
طلبات تنتظر التغليف هناك
منتجاتنا مقابل قائمتها
مستودعنا
عدد القطع فيه
مستودع شركة أخرى بعقد
مستودعنا، للشحن فقط
فرع يستلم منه العميل
فرع يرسل الشحنات
مستودع على نظام شركة الشحن
أماكن خروج البضاعة
قائمة الأسعار
السعر المُرسل إليها
احجز قطعها
محجوز للطلبات
شحن رصيد محفظتها (ليس تكلفة)
اقرأ قائمتها وطابق
اقرأ مخزونها
اقرأ قائمتها أولًا، فقد يكون المنتج موجودًا.
اقرأ هذه الأيام
قراءة الرسوم متوقفة لهذا الحساب.
متاح للبيع
المرجع في البنك
أرسل شحنة من هنا
رمز SKU لديها
رمز SKU في متجرنا
ما زال لدى الشركة حسب أرقامها
تحصيل النقد من العميل لا يعني أنه حُوّل إليك.
الضريبة المُرسلة إليها
عدّلها لديها
البنك يقول
لم يصل رد صالح من شركة الشحن
لا تخزّن بضاعتك هنا
لا تُبلَّغ شركة الشحن بالتشغيلة التي تُرسل أولًا.
بلا مكان محدد حسب أرقامها
الشركة تقول
الشركة تقول إنه غير متوفر
الشركة تقول إنه متوفر
غير معروف بعد. اقرأ مخزونًا لتعرف.
لم تؤكد شركة الشحن أن هذا الحساب لديه نظام مستودعات.
عقد هذا المكان لا يشمل اليوم.
عقد هذا المكان مكتوب ولم يُثبت بعد.
عدد شركة الشحن هو المعتمد هنا، لذلك لا يُرسل عددنا.
العدد في هذا المكان
غير موجود في القائمة.
القائمة أطول من أن تُقرأ دفعة واحدة. اختر أيامًا أقل.
لا يوجد هذا الرمز SKU في قائمتها.
المنتجات في قائمتها
السطور المقروءة
الشركة الأخرى
المنتجات المقروءة
القطع غير الصالحة جزء مما وصل، فلا يمكن أن تزيد عليه.
أُخرجت القطع غير الصالحة
حُجزت قطع هذه الشحنة هنا.
إجمالي الحساب مقابل الأماكن
لا يوجد فرق لإغلاقه.
ليسا المنتج نفسه
لا تُرسل مرة أخرى تلقائيًا. اقرأ المخزون أو اكتب ما حدث.
الرقمان متطابقان.
شركة الشحن هذه لا تعرض رسومها هنا.
شركة الشحن هذه لا تخزّن بضاعة.
شركة الشحن هذه غير معرّفة هنا.
تمت تسوية هذا من قبل.
هذا متوقف لهذا الحساب.
احفظ العدد
سطر البنك هذا مرتبط بتحويل آخر.
هذا الطلب لا ينتظر التغليف هنا.
هذا النوع من الأماكن لا عقد له.
لا يتوفر في هذا المكان ما يكفي من كل المنتجات، لذلك لم يُحجز شيء.
هذا المكان لا يخزّن بضاعتك.
لا يمكن تخزين هذا المنتج لدى شركة شحن.
هذا الرمز SKU مطابق لمنتج آخر.
القطع التي وصلت
نظام المستودعات لهذا الحساب
رقم البوليصة
الوزن (كجم)
تكلفة كل شحنة
نوع كل مكان، وعدد مَن هو المعتمد فيه
ما الذي يثبت سبب الفرق
فيمَ يُستخدم هذا الحساب
نوع المكان
أين يُحفظ العقد الموقّع
الحساب كله
عدد مَن هو المعتمد
العرض (سم)
لا توجد شحنة مطابقة لدينا
بدونها تظهر الرسوم التي لا عملة لها ولا تُسجَّل.
أضف مكانًا
اكتب منتجًا واحدًا على الأقل وعدد قطعه.
اكتب إثباته
اكتب الرموز التي أعطتها شركة الشحن لأماكنك.
اكتب ما عُدّ من كل منتج.
اكتب مع مَن عقد هذا المستودع ورقمه.
لا يوجد هذا الحساب في المتجر.
الدفع عند الاستلام غير متاح لهذه المنتجات. اختر طريقة دفع أخرى.
سعر الشحن إلى هذا العنوان مختلف. راجع المجموع الجديد ثم ادفع.
سطور لا توضّح الشركة معناها
قراءة قائمة منتجاتها
إنشاء منتج لديها
إضافة مقاس صندوق لديها
قراءة مخزون مستودع
قراءة إجمالي المخزون
تعديل المخزون لديها
إبلاغ المستودع ببضاعة قادمة
عرض الطلبات المطلوب تغليفها
الإبلاغ عن تغليف طلب
البحث عن فروع يتوفر فيها منتج
قراءة السعر المتوقع لشحنة
الناقص
آخر استيراد
الأسماء بلغات أخرى
كل الدول الأخرى
لا تُنفّذ المعادلات الموجودة في الملف
جدول أماكن لدليل العالم
العميل يختار شركة التوصيل
عرض ثلاث طرق مسموحة على الأكثر عند الدفع. ما يدفعه العميل لا يتغير. يحتاج أيضا إلى حساب فعلي وقاعدة ترتيبها اختيار العميل
العميل يحدد وقتا مناسبا
عرض الأوقات التي تذكرها OTO. الوقت رغبة وليس وعدا، ويرسل مع الطلب
العميل يستلم من فرع شركة التوصيل
عرض الخدمات التي تنتهي في فرع أو خزانة استلام، مع أماكنها في المدينة. شركة التوصيل هي التي تحدد المكان
اختيار العميل
ما اختاره العميل غير متاح الآن. اختر شركة التوصيل بنفسك
اختار العميل
طريقة التوصيل هذه لم تعد متاحة. اختر من جديد
كيف تحب أن يصلك طلبك؟
سعر التوصيل لا يتغير
المتجر يختار لي
نختار الأنسب لطلبك
من :from إلى :to أيام عمل
تستلمه من فرع شركة التوصيل
عند الدفع الآن فقط
فروع شركة التوصيل في مدينتك
شركة التوصيل تخبرك بالفرع الذي تستلم منه
الوقت الذي يناسبك
ننقله إلى شركة التوصيل. هو رغبة وليس وعدا
قُرئت قوائم الأموال
رسائل عن الأموال بانتظار قراءة قوائمها
إدارة حسابات شركات الشحن
رؤية المفاتيح المحفوظة محجوبةً وكتابة مفاتيح جديدة
كتابة قواعد «من يشحن لمن»
اعتماد قواعد الشحن والرجوع إلى نسخة أقدم
حجز طرد لدى شركة شحن
إلغاء طرد محجوز
طلب إرجاع بضاعة
تسوية النقد الذي حصّلته شركات الشحن
هذه الخطوة مع شركات الشحن غير ممنوحة لدورك. اطلبها ممن يدير الأدوار
صلاحيات الشحن منفصلة
تغيير حساب شركة الشحن والحجز والإلغاء والإرجاع وتسوية النقد: كل واحد منها يحتاج إذنًا باسمه في الدور. ما دام مغلقًا يبقى باب الربط كافيًا كما هو اليوم
طرود هذا الطلب
بانتظار تأكيد الحجز
تأكّد الحجز
يرى البائع طرود طلباته
يرى البائع في لوحته وفي تطبيقه حال كل طرد ترسله المنصة من بضاعته، وما يوقفه، ورقم تتبّعه. لا يرى الكلفة ولا حساب الشركة ولا اسم المخزن ولا طرود غيره.
من يشحن لمن
شركاتك وحساباتها، وما الذي أُسند إلى كل حساب
افتح حسابًا
حسابات تعمل الآن
الشركات مرتبة بالاسم، وليس هذا ترتيب استخدامها.
غير مسندة
تعمل كما كانت
متوقفة عن الحجز
خارج مدة العقد
لا حساب لك عند هذه الشركة بعد.
غير مرتبط بمتجر واحد
يعمل بإعداداته السابقة
لم يُسند إليه أي عمل
إلى أين يشحن
يبدأ الحساب الجديد مطفأً بلا عمل ولا طرق، ولا يُنشأ شيء عند الشركة.
الشركة وفرعها
ليس لهذه الشركة فرع بهذا الاسم.
اسم الحساب
اسم تعرفه أنت، مثل: بوسطة القاهرة.
المتجر الذي يخدمه
لا يمكن اختيار هذا
لم يُبنَ الربط مع هذه الشركة بعد.
الخدمة
الحساب كله
لا ينقصه شيء
الخطوة التالية
آخر فحص
حفظ المفاتيح
إثبات العقد
فحص الحساب بنجاح
إسناد عمل إليه
فتح طريق
افحص الحساب الآن
يقرأ فقط ولا ينشئ شيئًا عند الشركة.
استأنف الحجز
أوقف الحجوزات الجديدة فورًا
لا يخرج حجز جديد من هذه اللحظة. الطرود التي في الطريق يستمر تتبّعها ويمكن إلغاؤها.
لمن هذا الحساب
شركتك صاحبة العقد
غير مسجل
رقمك لدى الشركة
إذا غيّرت رقم العقد أو إصداره يُطلب إثباته من جديد.
إصدار العقد
الباقة
العملات
قد تكون أربع عملات مختلفة. اتركها فارغة إلى أن تقرأها في العقد.
عملة أسعار البضاعة
عملة الطرد
عملة التحصيل
عملة التسوية
احذف هذا المفتاح
احفظ المفاتيح
لم تُمنح صلاحية المفاتيح.
إثبات العقد
مكان الإثبات
مثل: ملف العقد، الصفحة 4. لا تكتب مفتاحًا ولا كلمة سر.
تاريخ الاطلاع
اطّلعتُ على العقد
لم يُثبت بعد.
عند الشركة
الوثيقة
المطلوب من الشركة
المستودعات ونقاط الاستلام
آخر ما قُرئ من الشركة
الحساب يعمل.
الحساب مطفأ.
التشغيل وحده لا يفتح طريقًا ولا عملية.
ماذا يعمل هذا الحساب لمتجرك؟
يمكن اختيار ما تقدمه الشركة فقط، وما عداه مكتوب سببه.
مثبت في العقد
موجود في وثائق الشركة، ولم يُثبت لهذا الحساب.
احفظ عمله
سجّل ما في العقد
التسجيل لا يسند عملًا. الاختيار لك بعده.
هل يشمله العقد؟
إلى أين تصل كل عملية
كل مجموعة تُفتح وتُغلق وحدها، ولا يُرسل شيء بمجرد الحفظ.
المفتوح منها
أغلقها كلها
القراءة
أسئلة للشركة لا تغيّر شيئًا عندها.
الإرسال والحجز
ما ينشئ طلبًا أو طردًا عند الشركة وقد يكلّفك.
الإلغاء
اتركه مفتوحًا عند إيقاف الإرسال لتتمكن من إلغاء الطرود القديمة.
قراءة كشوف الشركة لمطابقة النقد والرسوم.
مغلقة
بعد موافقة
اختره
البضاعة تخرج من
الطرد يذهب إلى
ما تقوله الشروط العامة
ما ثبت على الحساب
النقد عند الباب في الشروط العامة
النقد عند الباب على الحساب
إصدار الوثيقة
أعلى مبلغ للطرد
يُفتح الطريق إذا كانت الإجابات الثلاث: نعم.
الطرق المفتوحة
سجّل طريقًا
لا طرق بعد
سجّل من أين تخرج البضاعة وإلى أين تذهب، وما تقوله الشركة عن هذا الطريق.
الطرق
النقد عند الباب
طريق مفتوح لا يعني أن الشركة تحصّل النقد عليه. لكل طريق قراره.
من وإلى
سجّل ما تعرفه
التسجيل لا يفتح الطريق. الفتح قرارك بعده.
الشركات وحساباتها وما يعمله كل حساب
نقل هذه البضائع مع هذه الشركة على هذا الطريق لم يُثبت بعد
تغيّر العنوان بعد اختيار الشركة. يلزم قرار جديد لهذه الشحنة
عطور
سوائل
بخاخات
مستحضرات تجميل
هذه الشركة لا تنقل بضائع المتجر من هنا
بيع نقطة البيع لا يُشحن
هذا الطلب منتهٍ فلا يُرسل له شيء آخر
هذا الطلب من قناة بيع لها طريقتها في الشحن
الطلب لدى مندوب آخر بالفعل
هذا الطلب غير جاهز للإرسال بعد
هذه القطع في شحنة أخرى أو ليست من بضائع المتجر
لم يبقَ من هذا الطلب ما يُرسل
قد تكون هذه الشحنة محجوزة، لذلك تبقى شركتها وحسابها وخدمتها وسعرها كما هي
لا يُستبدل إلا ما انتهت رحلته من الشحنات
جرد هذا المكان أقدم من أن يُحجز منه. حدّث المخزون أولًا
استلام من المستودع
تغيير موعد الاستلام
تحصيل مبلغ باقٍ
غيّر العميل رأيه
وصل تالفًا
منتج غير المطلوب
المقاس غير مناسب
اللون أو الشكل غير مناسب
وصل متأخرًا
الجودة ضعيفة
أجزاء ناقصة
سبب آخر
مضى يوم هذه الزيارة والطرد ما زال هنا
أُلغيت هذه الزيارة
إثبات التسليم
محاولة تسليم لم تنجح
مغلق وصالح للبيع
منتهي الصلاحية
هذه الشركة تستقبل هذه الخطوة على صفحتها. رتّبها هناك ثم اكتب رقمها هنا
هذا تبلغ به الشركة من نفسها
أُرسل الطلب نفسه ولم يُعرف جوابه بعد. راجع صفحة الشركة وسجّل ما حدث
لا يُرجع إلا ما تم تسليمه
الاستلام لشحنة محجوزة لم تغادر بعد
موعد الاستلام محدد بالفعل. يمكن تغييره فقط
لا يوجد موعد استلام لتغييره
هذه القطع ليست لدى العميل أو في طريق العودة
لم يبقَ من هذه الشحنة ما يُرجع
حدّد حالة كل قطعة عادت
الشركة ترد والمفاتيح صحيحة
تغيّر الحساب أثناء تسجيل الدخول. حاول مرة أخرى.
هذا الحساب لدولة غير دولة الطلب
العنوان قصير ولا يكفي المندوب للوصول إلى الباب
العميل لا يدين بهذا المبلغ
المبلغ المطلوب تحصيله أكبر مما تقبله الشركة للشحنة الواحدة
الشركة لا ترد الآن
الشركة لا تعرف هذا الرقم لهذه الشحنة
لم تعطِ الشركة بوليصة لهذه الشحنة
هذه الشركة لا تقدم هذه الخدمة من هنا
الشركة تطبع البوليصة بنفسها في مستودعها
رفضت الشركة
تعذر الدخول إلى الشركة. راجع المفاتيح.
طُلب مندوب لهذا المكان في ذلك اليوم من قبل
العملة ليست عملة هذا الحساب
اختر اليوم أو يومًا بعده
ابحث عن هذا الطلب في لوحة الشركة ثم اكتب رقمه هنا
لا يُدفع ولا يُستلم مال عند الباب في هذه العملية
لم يُرسل شيء إلى الشركة
لا يمكن قراءة هذا الملف. استخدم ملف CSV بترميز UTF-8 حتى 5 ميجابايت.
ينقص الملف عمود
سطر في الملف ناقص أو غير صحيح
الحساب يسجّل الدخول الآن. حاول بعد لحظات.
مفاتيح هذا الحساب غير مكتملة
لا توجد بضاعة للمتجر لدى هذه الخدمة
لا توجد بوليصة لشحنة انتهت
لا يوجد هذا المنتج أو هذا النوع منه
لا توجد شحنة محجوزة تنتظر في هذا المكان
هذا الرقم ناقص أو تتم متابعته من قبل
لم تُجهَّز هذه الشحنة لهذه الشركة
اختر المكان الذي يأتي إليه المندوب
لم يُحدَّد بعد أي مكان لدى الشركة يطابق هذا العنوان
لم يصل رد واضح. اقرأ قائمة منتجات الشركة قبل المحاولة مرة أخرى.
اختر السبب
العنوان بدون اسم مستلم
طلبت الشركة الانتظار. لم يُرسل شيء، حاول بعد دقيقة.
الشركة لا تعرف هذا الحجم
هذا الرمز لمنتج آخر أو تمت مطابقته من قبل
المخزون الذي أبلغت به الشركة قديم أو لا يكفي
بانتظار تأكيد الشركة. لا يُطلب مرة ثانية.
تحتاج بوسطة إلى تكلفة أكبر من صفر وأقل من السعر
لا تسمح بوسطة بفتح الشحنة إلا مع صور للمنتجات، ولا يمكن إرسالها من هنا بعد
اكتب أولًا رمز فليكستوك لهذا الطلب. تجده في بوابة فليكستوك ويبدأ بـ FTT.
حدّد أولًا من يوصل حسب العقد مع فليكستوك: فليكستوك أو المتجر
فليكستوك توصل هذا بنفسها، فلا يُذكر ناقل آخر
لم تُقرأ بعد قائمة المدن والمناطق من فليكستوك
اكتب رمز الناقل ورقم بوليصة المتجر، أحرف إنجليزية وأرقام فقط
تحتاج فليكستوك إلى رمز من 3 إلى 100 حرف واسم من 3 إلى 200 حرف وصورة
ما أرسله المتجر مع ناقله يسترجعه المتجر بنفسه
التخزين والتجهيز
تتبع الطلب
رصيد المحفظة
استجابة التتبع
استجابة المحفظة
هذا العنوان لفرع آخر من M5AZN. لم يُرسل شيء: مفاتيح هذا الحساب لا تذهب إلا إلى فرعه.
لا يوجد بعد طلب لهذا الحساب برقم من M5AZN، فلا تتبع يُقرأ.
أرامكس لا تتيح إلغاء الشحنة بطلب من هنا. تواصل معهم لإلغائها
لا يمكن سؤال أرامكس عن الشحنة بدون رقمها، فابحث عنها عندهم
أرامكس لم تعطِ رقمًا للشحنة
الحساب يعمل ويرد
تغيرت بيانات الحساب بعد تجهيز الشحنة، فجهّزها من جديد
بيانات الحساب ناقصة
شركة الشحن لا ترد الآن
شركة الشحن لا تصل إلى هذا العنوان
شركة الشحن لم تعطِ سعرًا لهذه الشحنة
رفضت شركة الشحن الطلب
الدفع عند الاستلام مغلق في هذا الحساب
مدينة العنوان غير مربوطة بمدينة عند شركة الشحن
اكتب قيمة البضاعة للجمارك
تعذرت قراءة الملف
الملف غير موجود أو كبير جدًا
أعمدة ناقصة في الملف
تم اعتماد هذا الملف من قبل
لا يوجد دفع عند الاستلام في الشحن الدولي
تغير الطلب أثناء التجهيز، فأعد المحاولة
ارتفع سعر الشحن، فوافق عليه قبل الإرسال
القواعد تعطي هذا الإرجاع لشركة :company ولم تكن هي من سلّم الشحنة. رتّبه عندها، وهو ينتظر هنا.
لا توجد هذه الخدمة في هذا الحساب
لم يُطلب حضور المندوب
اكتب عند المكان متى تكون الطرود جاهزة ومتى يغلق
الطرد في ملف لدى شخص يحجزه عند الشركة، وهو ينتظر رقم البوليصة.
هذا الطلب منتهٍ ولا يُرسل
هذا بيع من الكاشير ولا يُشحن
الطلب مع مندوب أو شركة أخرى
هذا الطلب من منصة بيع وهي التي تشحنه
أوقات الاستلام غير صحيحة
هذه الشحنات لا يمكن طلب مندوب لها معًا
هذه الخدمة مغلقة في الحساب
هذا الرقم لشحنة أخرى
لم يتم تجهيز هذه الشحنة لشركة الشحن
مكان الاستلام هذا غير مستخدم
هذا المكان يصدر بوليصته بنفسه ولا يقبل بوليصتنا
الشحن بين هذين البلدين مغلق في الحساب
لا يمكن إلغاء زيارة المندوب هذه
تم إرسال هذا الطلب من قبل وننتظر الرد
بانتظار التأكد من حجز الشحنة، ولن تُرسل مرة أخرى
وزن المنتج غير معروف
مايلرز غير مربوطة، والعمل معها يدوي بالملفات
الإرجاع مع مايلرز ينتظر الاتفاق معهم
عقد للتاجر في مصر والخدمات المتفق عليها
عنوان بيئة تجريبية وحساب تجريبي
مستند الربط وعنوان كل طلب
طريقة الدخول ومدة صلاحيتها
بيانات الشحنة المطلوبة وحدودها
البحث عن الشحنة برقمنا ومنع التكرار
قائمة الأخطاء ومعنى كل خطأ
قائمة حالات الشحنة ومعنى كل حالة
كيف تصل إشعاراتهم وكيف نتأكد أنها منهم
قائمة المحافظات والمدن والمناطق بأرقامها
أنواع الخدمة ورمز كل خدمة
شكل البوليصة وطريقة طباعتها
طلب المندوب ومواعيده وإلغاؤه
إلغاء الشحنة وحتى أي مرحلة
الإرجاع والاستبدال والتسليم الجزئي
الأسعار والضريبة والوزن الحجمي
عدد الطلبات المسموح في الدقيقة
كشف التحصيل: أعمدته ومواعيده ورسومه
نموذج الملف المعتمد عندهم لرفع الشحنات
أرقام البوالص
حالات الشحنات
كشف التحصيل
شحنة غير معروفة
يتعارض مع بيانات الشحنة
بيانات غير واضحة
المبلغ مختلف عن المطلوب تحصيله
قراءة المدن
أسعار الشحن
إصدار البوالص
طباعة البوالص
طلب المندوب للاستلام
متابعة الشحنات
إرجاع الشحنات
إلغاء الشحنة
الإشعارات التلقائية
كشف التحصيل
لا يوجد طلب لإلغاء الشحنة
لا يمكن البحث عن الشحنة برقمنا
لا توجد إشعارات تلقائية
لا يوجد طلب لقراءة كشف التحصيل
معاني رموز المتابعة غير مذكورة
عنوان البيئة التجريبية غير مذكور
لا توجد طريقة ربط منشورة للتجار
شحن وتجهيز. توصل طرودك، وتخزن بضاعتك وتجهزها إذا نص عقدها على ذلك.
مركز تجهيز، يخزن بضاعتك ويجهز طلباتك.
شركة شحن، توصل طرودك داخل البلد أو خارجه.
توريد البضاعة
تخزين البضاعة
استلام البضاعة في المستودع
جرد المخزون
حجز البضاعة للطلب
التجهيز والتغليف
التوصيل داخل البلد
التوصيل إلى بلد آخر
استلام الطرود منك
تتبع الطرد
طباعة البوليصة
إرجاع الطرود
استبدال طرد بآخر
تحصيل النقد عند الباب
قراءة كشوف الحساب
فحص الحساب
قراءة قائمة المنتجات
قراءة المخزون
قراءة الأماكن
قراءة الأسعار
تتبع الطرد
جلب بوليصة طرد محجوز
قراءة الكشوف
استقبال رسائل الشركة
إرسال بيانات البضاعة
الإبلاغ عن بضاعة في الطريق إلى المستودع
طلب تجهيز البضاعة
حجز طرد
تعديل طرد محجوز
إلغاء طرد
طلب استلام
إلغاء الاستلام
حجز إرجاع
حجز استبدال
تجربة: لا يُرسل شيء
بعد موافقة شخص
موجود في وثائق الشركة
ينتظر وثائق الشركة
لا تقدمه الشركة
حساب تجريبي
حساب حقيقي
توصيل إلى العميل
إرجاع من العميل
استبدال عند العميل
كما كان: لا توجد قاعدة لهذا الطرد
تم اختيار الشركة
لا توجد شركة يمكنها حمله
لم يُحسم: أكثر من شركة متساوية
محجوز من قبل، أو يجري التأكد من حجزه
يُحجز تلقائيًا
يُحجز بعد موافقة شخص
تجربة: لا يُحجز شيء
حسب الترتيب الذي وضعته
الأرخص أولًا
الأسرع أولًا
مدفوع جزئيًا
مدفوع عبر شركة تقسيط
الدفع عند الباب
اطلب من الشركة عقدًا يشمل هذا الدور.
اطلب من الشركة وثائقها.
اختر حسابًا آخر.
اختر شركة أخرى لهذا الدور.
اختر وضعًا آخر.
أكمل العنوان.
أعط الحساب هذا الدور.
:account: طريقة عمل «:role» غير موجودة في الوثائق التي لدينا.
غير معروف من أي بلد تخرج البضاعة.
غير معروف إلى أي بلد يذهب الطرد.
أعد تشغيل الحساب.
الحجوزات الجديدة في :account متوقفة.
لا توجد وثيقة من الشركة تصف «:operation».
:account: لا توجد وثيقة من الشركة تذكر الطريق :road.
افتح التحصيل النقدي على هذا الطريق، أو اعرض طريقة دفع أخرى.
افتح العملية للحساب.
افتح الطريق للحساب.
سجل ما يثبت أن الحساب لديه هذا الطريق.
شغّل الحساب.
عقد :account لا يشمل اليوم.
عقد :account لا يشمل «:role».
:account: أيام الاتفاق على الطريق :road انتهت أو لم تبدأ.
:account: أغلقتَ الطريق :road.
لم يُعطَ :account دور «:role».
:account: الطريق :road لم يُفتح.
:account: شروط الشركة لا تشمل الطريق :road.
:account لا يحصّل نقدًا على الطريق :road.
:account لا يخدم الطريق :road.
الحساب :account لم يعد موجودًا.
:account متوقف.
:account: الشركة لا تقدم «:role».
لا يمكن ضبط «:operation» على هذا الوضع.
«:operation» مغلقة في :account.
«:operation» تجربة فقط في :account؛ لا يُرسل شيء.
«:operation» في :account تنتظر موافقة شخص.
:account: لا يوجد إثبات بعد أن الحساب لديه الطريق :road.
:account: الطريق :road مرفوض في هذا الحساب.
سجل الوثيقة التي تذكر الطريق.
سجل العقد الجديد.
سجل أيام الطريق الجديدة.
سجل مكان وجود البضاعة.
لم يتم بعد
لا توفر هذه الشركة قائمة تُقرأ تلقائيًا. ارفع الملف الذي أرسلته لك.
قائمة الشركة
قائمة أحدث
عدد المدن الذي تذكره الشركة
اتركه فارغًا إن لم تذكره الشركة. وإن اختلف عدد المدن في الملف عنه فلن يُربط منه شيء.
هذه قائمة الشركة الكاملة لهذه الدولة
لا تُربط الأماكن إلا من قائمة كاملة. والمكان الذي لم يعد فيها يتوقف استخدامه.
تُقرأ القائمة الآن. حاول مرة أخرى بعد دقيقة.
لا يوجد في الملف مكان من هذه الدولة
توجد دولة في الملف غير مكتوبة برمزها من حرفين مثل SA
في عمود المستوى كلمة غير معروفة. اترك هذا العمود أو صححه.
قائمة أماكن من شركة شحن
رُفع ملف شركة
توجد صفوف بلا اسم مكان
شركة تختارها بيدك
المسودة لا تشحن شيئًا ولا تغيّر شيئًا حتى تضعها موضع العمل.
توجد مسودة تنتظر
أضف شركة أخرى
بعد التغيير
نسخة سابقة
يُنظر في الممنوع أولًا، ثم في ترتيبك.
بحسب القاعدة
صافي النقد بعد الشركة
تعديل قاعدة
عدّل شيئًا
الشركة وحسابها وخدمتها
كل طرد يمضي كما كان يمضي دائمًا.
ما عدا
من يبيع ولمن
من أين وإلى أين
ما في الطرد
كيف ومتى
اكتب ما تعرفه عن الطرد
ابحث بالاسم
من يحمل أحد هذه الأدوار يستطيع أن يتجاوز المنع لطرد واحد بيده.
من :from إلى :to
الطرود الجديدة تتبع هذه القواعد من الآن. ما حُجز من قبل يبقى مع شركته.
ارجع إلى هذه النسخة
البضاعة موجودة عند
مليمتر
طرود متخيَّلة لا تخص أي عميل، ولا تُسأل عنها أي شركة.
أقصى عدد في اليوم
اسم القاعدة
لا توجد مسودة تنتظر.
لا يقل عن
لم تُنشأ أدوار للموظفين بعد.
لا توجد قواعد موضع العمل بعد
لم تُكتب أي قاعدة بعد
اكتب قاعدة تقول لمن تشحن كل شركة، أو من لا تشحن له. اقرأها وجرّبها قبل أن تعمل.
بلا اسم
لا أختار، القواعد تختار
إن لم تختر أحدًا فالمنع يشمل كل الشركات.
يبقى كما هو
لأي طرود
أولوية القاعدة
ضعها موضع العمل
احفظها في المسودة
اقرأها قبل الحفظ
أدوار يُسمح لها بالتجاوز
قواعد الشحن
من يشحن لمن، بكلماتك وبترتيبك.
انظر ماذا سيتغيّر
سريع
عادي
في موعد محدد
سرعة التوصيل
احذفها
رجوع إلى النسخة :number
تكلفة الشركة
ما يدفعه العميل للتوصيل
يرى العميل اسمها
تُسأل الشركات بترتيبها، وتؤخذ أول شركة يُسمح لها بهذا الطرد.
القاعدة ناقصة:
القاعدة تعمل
القواعد محفوظة لكنها مطفأة
قواعدك تختار الشركة
من عنده البضاعة
الرقم الأصغر يُسأل أولًا.
طلب متخيَّل: لا يُحجز شيء، ولا تُسأل أي شركة.
اكتب ثم اضغط إدخال
قيمة البضاعة
وزن القطعة بالغرام
ما تتركه فارغًا يبقى غير معروف، ونقول لك إن منع ذلك الجواب.
الممنوع أولًا
ما يعمل الآن
ماذا تفعل بالطرد
ماذا ستغيّر
ماذا ستغيّر المسودة
إن صلح أكثر من شركة
من يستطيع، بترتيبهم
من لا يشحنها
من يجهّز البضاعة
من يشحن، بترتيبك
من يشحنها
كيف يُحجز
من استُبعد ولماذا
من سيشحنه؟
لماذا تغيّرها؟
اكتب قاعدة
أنت تنظر إليها فقط، ولا تعمل الآن.
الرسوم المدفوعة عبر منصة تُحسب هناك ولا تُحسب هنا مرة ثانية
يُعرض الملف أولًا ولا يُحتسب إلا بموافقتك
كشف لاحق يكرر سطورًا من هذا الكشف. تراجع عن اللاحق أولًا
المكان الذي لا قاعدة له يعمل كما كان
اختر مكانًا يُجرد بنفسه، لا صورة أخرى
صورة المكان تُعرض ولا تُضاف إلى المجموع
الجرد القديم يوقف البيع
كل سطر يحتاج رقم طلب أو بوليصة ومبلغًا واحدًا على الأقل
إضافة كشف حساب
الأعمدة التي تُقرأ
الشركة التي توصل
ملف CSV أو Excel، سطر لكل شحنة
كل قطعة تُحسب في مكان واحد وحالة واحدة
اتركه فارغًا إذا كانت البضاعة للمتجر
رسوم تشملها الباقة أصلًا
تُدفع الرسوم
ملف الشركة
كشوف حساب الشركة
نقد كل شحنة
ساعات الثقة بالجرد
مدى الثقة بجرد كل مكان
طريقة كتابة التاريخ في الملف
الرف نفسه في مكان آخر
هل تطابق؟
عادت: افحصها
شحنة بديلة عن هذه
صحيح، احتسبه
تحوّل النقد كاملًا وتطالب برسومها منفصلة
تخصم رسومها من النقد قبل تحويله
تم هناك
لم يتم هناك
جرد قديم
تُلغى مبالغه ونقده وتكاليفه من الحساب
الرقم، إن رتبته هناك بالفعل
الرقم لدى الشركة
كشوف الحساب
لا الملف ولا الحساب يذكر العملة
لا يوجد جرد لهذا المنتج في أي مكان
لا توجد كشوف حساب بعد
التسليم والتحصيل والاستلام والمطابقة يُفحص كل منها وحده
مرجع الحجز
لا يعود للبيع إلا المغلق
الطلب أو البوليصة
السعر المتوقع
سجّل ما حدث
حدّد هل يأتي اليوم أم الشهر أولًا في هذا الملف
سطور مستبعدة
أقل صلاحية للبيع بالأيام
مباشرة لهذه الشركة
وصل إلى البنك
حصّلته الشركة
اليوم أولًا
الشهر أولًا
واضح من الملف
اختر المكان إذا كان هذا هو الرف نفسه في نظام آخر
تم احتساب الكشف
تم التراجع عن الكشف
لا يمكن قراءة هذا بشكل مؤكد
لا توجد مبالغ في هذا الملف
يحتاج الملف عمودًا للطلب أو البوليصة وعمودًا لمبلغ
احتُسب هذا الملف من قبل
القطع بلا تاريخ صلاحية لا تُوقف
في انتظار الفحص
التاريخ المطلوب
هل سُلّمت؟
ماذا راجعت؟
ماذا تُظهر صفحة الشركة؟
قرار الشحن
أين توجد البضاعة
مالك البضاعة
سبب التراجع
مع الرقم لا يُرسل الطلب إلى الشركة
إرسال بضاعتنا مع هذه الشركة
طلب الاستلام والإرجاع والاستبدال
قراءة كشوف حسابها من ملف
محتسب
متراجَع عنه
لم يُحتسب منه شيء بعد
محتسب في المبالغ والنقد والتكاليف
لم يعد محتسبًا
النقد المحصّل
رسوم
مسترد
الصافي
احتُسب من قبل
بلا رقم طلب
التحصيل
استلام البضاعة
رسوم أخرى
مرتجع تحت الفحص
توصيل داخل الدولة
توصيل إلى دولة أخرى
بضاعة يرسلها المورد
الطرود :parcels، والطلبات :orders
تقرير الشركات
ماذا كلّفت كل شركة وماذا أوصلت، في السوق نفسه والأيام نفسها.
طرد حُجز في هذه الأيام
نوع الخدمة
لا توجد طرود في هذه الأيام
اختر أيامًا أخرى أو نوع خدمة آخر.
ما زال في الطريق
عاد بعد التسليم
عاد دون تسليم
متوسط تكلفة الطلب
بعضها تقدير لم يؤكده كشف بعد
متوسط الوقت حتى الباب
:number ساعة
:number يوم
تأخر عن موعده
لم يوعد بيوم
:number من :all
نقد لم تسلّمه بعد
لم تخبر الشركة بعد عن :number من الطرود التي سلّمتها
فروق لم تُفسَّر
عدد الطرود: :number
رسوم لا تخص طردًا
لم تُعرف بعد تكلفة :number من هذه الطرود، فهي خارج المتوسط.
الشركات بترتيب أسمائها. هذا التقرير لا يغيّر قاعدة ولا يفضّل شركة: القرار لك.
من غيّر ماذا
تشغيل الحساب
فُتح الحساب
تغيّر الحساب
أُثبت العقد
أُوقفت الحجوزات الجديدة
عادت الحجوزات الجديدة
أُسند إليه عمل
سُحب منه عمل
سُجّل ما يقوله العقد عن عمله
تغيّر وضع عملية
سُجّل ما يُعرف عن طريق
فُتح طريق
أُغلق طريق
فُتح الدفع عند الباب على طريق
أُغلق الدفع عند الباب على طريق
شغّل القواعد
أطفئ القواعد
من الآن تختار قواعدك شركة كل طرد جديد. ما حُجز من قبل يبقى مع شركته.
كل طرد جديد يمضي كما كان يمضي قبل القواعد. القواعد تبقى محفوظة، وما حُجز من قبل يبقى مع شركته.
القواعد مطفأة الآن. تُحفظ هذه النسخة ولا تغيّر شيئًا حتى تشغّلها.
خذ هذه الدفعات أولًا
كشف حساب
بضائع تقبلها هذه الشركة
العطور والبخاخات والسوائل ومستحضرات التجميل تنتظر حتى يُكتب هنا أن الشركة تقبلها
أين قالت الشركة ذلك
فارغ يعني الكل
حرفا الدولة، مثل SA
لم تختر شيئا في «:fact». اختر قيمة أو احذف الشرط.
«:fact» يحتاج رقما، والأصغر أولا.
مكان تابع للمتجر
القاعدة تسأل عن «:fact» وهو غير معروف هنا.
القاعدة «:rule» لا تذكر أي شركة.
حدد لماذا القاعدة «:rule»: توصيل أو إرجاع أو استبدال.
قد تخص القاعدة «:rule» هذا الطرد، لكن هذا غير معروف: :facts.
القاعدة «:rule» تذكر حسابا أو خدمة غير موجودة: :account.
القاعدة تذكر حسابا غير موجود.
القاعدة «:rule» تذكر الشركة نفسها مرتين.
سم القاعدة باسم لا يزيد على 120 حرفا.
«:fact» مبلغ مالي. حدد عملته.
هذه بضاعة مورد وهو من يرسلها. لا يمكن لـ :account حملها.
غير المنع أو اختر شركة أخرى.
اختر خدمة من خدمات هذه الشركة.
اختر شركة أخرى لهذا المكان.
اترك الطرد لمورده.
اختر الحساب الذي توجد البضاعة عنده.
من يأتي أولا: :how. أولوية القاعدة: :priority.
صحح القاعدة ثم احفظها.
أدخل الأسعار، أو رتب الشركات بترتيبك.
أدخل أسعار هذا الحساب.
أكمل الناقص في المنتج أو الطلب.
أعط إحدى هذه القواعد أولوية مختلفة.
قدم إحداها على الأخرى.
لا يعرف هل حجز هذا الطرد أم لا.
لا يعرف أي مورد لديه هذه البضاعة.
اربط هذا المكان بقائمة الشركة.
تحقق من الحجز عند الشركة أولا.
لا يسمح لأي شركة بحملها.
لا توجد قاعدة تسند هذا الطرد إلى شركة.
لا يعرف هل يصل :account إلى هذا المكان.
لا يسمح لأحد بتجاوز هذا المنع يدويا.
لا يمكن لأي شركة حددتها أن تحمل هذا الطرد.
:number طرد في اليوم كحد أقصى.
لا توجد وثيقة تقول إن البضاعة تخرج من مخزن :account مع شركة أخرى.
اعرض طريقة دفع أخرى أو شركة أخرى.
افتح القواعد من جديد وأعد تعديلك.
:place. :company، الحجز: :booking.
ارفع الحد الأقصى لليوم أو انتظر إلى الغد.
اقرأ قائمة الأماكن لهذا الحساب.
عالج أحد الأسباب أدناه أو حدد شركة أخرى.
الأدوار التي حددتها تستطيع تجاوز هذا المنع يدويا، لطرد واحد في كل مرة.
منطقة الخدمة
فرع المتجر
المبلغ عند الاستلام
عملة المبلغ عند الاستلام
المركز
قناة البيع
عملة الطلب
فئة العملاء
سياسة التوصيل
بلد خروج البضاعة
نوع البضاعة
المحافظة أو المنطقة
من يخزن البضاعة
متجر المؤثر
شحن إلى خارج البلد
السلة تخرج في أكثر من طرد
الكيان القانوني البائع
أطول ضلع
حالة الدفع
الرمز البريدي
رمز الصنف
سرعة التوصيل
نوع المخزون
بلد التوريد
المورد
الوقت من اليوم
بلد التوصيل
قيمة البضاعة
القرية
الوزن
من أين إلى أين
كيف ومتى
ماذا يرسل
من يبيع
تسند الطرود إلى شركة
تمنع شركات
قواعد بالأولوية نفسها تحدد شركات مختلفة: :rules.
حدد في القاعدة من يجهز البضاعة.
هذه الشركات متساوية في القاعدة «:rule»: :accounts.
:number غرام
:number مم
حفظ شخص آخر القواعد في هذه الأثناء. لم يحفظ تعديلك.
المبلغ عند الاستلام وسعر الشركة بعملتين مختلفتين، لذلك لا يظهر الصافي.
المبلغ أكبر مما يحصله :account عند الباب.
مدينة العنوان غير معروفة، لذلك لا يمكن التحقق من :account.
لا يرى العميل اسم الشركة.
يرى العميل اسم الشركة.
القاعدة «:rule» تريد الأسرع، ولا يعرف كم يوما يستغرق: :account.
:fact: :min أو أكثر
:fact: حتى :max
:fact: الكل ما عدا :exceptions
:fact: :choices ما عدا :exceptions
:fact: من :min إلى :max
يجهز البضاعة :company.
البضاعة ليست عند :account.
البضاعة عند شركة أخرى ولم يحدد من يجهزها لـ :account.
سعر :account لهذا الطرد غير معروف.
القاعدة «:rule» تريد الأرخص، والأسعار بعملات مختلفة.
لكل الطرود (:jobs).
للطرود (:jobs) إذا كان: :conditions.
لا يسمح لهذه الشركات بحملها: :companies.
يحصل :account عملة أخرى عند الباب في هذا المسار.
لا يصل :account إلى هذا المكان.
وصل :account إلى أقصى عدد طرود سمحت به اليوم.
لا توجد هذه الخدمة عند :account.
لم يربط هذا المكان بقائمة :account بعد.
هذه النسخة من القواعد غير موجودة.
حساب تجريبي
لا يعرف ما يدفعه العميل للتوصيل.
اكتب قاعدة له أو اختر شركة يدويا.
اكتب ما يدفعه العميل للتوصيل.
قد يخص المنع «:rule» هذا الطرد، لكن هذا غير معروف: :facts.
المنع «:rule» يشمل هذا الطرد.
لا توجد شركة تستطيع توصيل هذا الطلب إلى هذا العنوان الآن. اختر عنوانا آخر أو تواصل مع المتجر.
من يشحن لمن
قواعدك تختار شركة الشحن لكل طرد، ولا يدفع العميل لطلب لا تستطيع أي شركة توصيله.
اكتب قواعدك وجربها على بعض الطلبات أولا.
بانتظار القرار: لم يتحدد من يشحن هذا الطرد، أو اختيرت له شركة أخرى.
اختيرت «:account» لهذا الطرد، لا هذه الشركة.
«:account» في وضع التجربة لهذا الطرد، فلا يتم حجز حقيقي.
«من يشحن لمن» غير مفعل.
فعله أولا.
هذا الطرد ليس في الطلب.
افتح الطلب من جديد.
هذا الطرد محجوز ويبقى مع شركته.
ألغ الحجز أولا وانتظر حتى تؤكده الشركة.
بضاعة هذه الشحنة في أماكن مختلفة.
أنشئ شحنة لكل مكان.
بضاعة المتجر
بضاعة بائع
بضاعة في مستودع شركة
بضاعة مورد
أسعارها وعملتها وتقريبها ومدة صلاحيتها غير موجودة في وثائقها
طريقة قراءة الكشوف غير موجودة في وثائقها. تُقرأ من ملف.
لا تذكر بيئة تجربة
طريقة حساب الحجم كوزن غير موجودة في وثائقها. اكتبها من العقد.
لا تصف رسائل تنبيه، لذلك نسأل عن الحالة
ردها عند البحث عن رقم غير موجود ليس في وثائقها
إبلاغها بأن البضاعة في الطريق لم يُبنَ بعد
طريقة طلب الاستبدال غير موجودة في وثائقها
طريقة طلب حضور المندوب غير موجودة في وثائقها
لا تذكر البضاعة المحجوزة أو قيد الفحص
وثائقها لا تذكر كل الحالات التي ترد بها
وثائقها تذكر أمرين مختلفين عن حق المفتاح في طلب الاستلام
قائمة المدن والمناطق تأتي من مدير الحساب لديهم وتُقرأ من ملف
أكواد شركات التوصيل تأتي من مدير الحساب لديهم
لا ترسل رقمها الخاص للطلب. ينسخه شخص من لوحتها.
قراءة الملفات غير مفتوحة لهذا الحساب
لهذا الحساب خدمتان. حدد لأي منهما هذه القائمة.
السعودية (m5azn.com)
الإمارات (m5azn.ae)
عُمان (m5azn.om)
بضاعة من مخزون الفرع
بضاعة تأتي من الخارج مثل الصين
ذكر المالك هذه الاتفاقية. لم يستطع نظامنا قراءتها، فيجب أن يراجعها شخص.
مثال على رد الطلب الجديد وقائمة الطلبات والتتبع والمحفظة
ماذا يحدث إذا أُرسل رقم الطلب مرتين، وكم أقصى طول له
عملة التكلفة والنقد والمحفظة
متى يُحوَّل النقد المحصَّل، وكشف به
أي قوائم المنتجات تأتي من الصين
بيئة للتجربة
الدول التي يوصل إليها هذا الفرع، وهل يوصل داخل عُمان، وهل يحصّل نقدًا
كيف يُلغى الطلب أو يُرجَع، ومن يدفع
هل يمكنه إرسال رسائل لنا عن الطلب
لا يمكن جمع بضاعة من الخارج وبضاعة من مخزون الفرع في شحنة واحدة. لم يُرسل شيء.
لا يحصّل M5AZN نقدًا عند الباب لهذه البضاعة.
يحصّل هذا الحساب النقد بعملة غير عملة الطلب، أو لم تُكتب عملته.
نقد هذه الشحنة أكثر مما يحصّله هذا الحساب على هذا الطريق.
هذا الحساب لمتجر آخر
عقد شحن لمصر، فيه رقم الحساب ورمز الكيان
عنوان نظام التجربة وحساب للتجربة
الخدمات المتاحة في حسابنا ورمز كل منها، وطريقة كتابة الدفع
الدول التي يشحن منها وإليها حسابنا
عدد الطلبات المسموح بها في الدقيقة وحدود كل خانة
ما تطلبه الجمارك للشحنة الدولية
رموز أنواع الطرود والوحدات في طلب الاستلام
قائمة رموز التتبع ومعنى كل رمز
رقم نموذج بوليصتنا
رمز الدفع عند الاستلام وحدوده ورسومه
رمز شحنة الإرجاع ومن يدفع ثمنها
كشف التحصيل: كيف يصل وأعمدته ومواعيده
هل يمكن الاستبدال في زيارة واحدة، وكيف يُطلب
عقد منفصل للتخزين والتجهيز مع وثيقته
الأرقام المستخدمة عند السؤال هل العنوان مخدوم
مدة صلاحية السعر
كيف يُحسب الوزن من حجم الطرد
كيف تُلغى الشحنة أو تُعدّل، وحتى أي مرحلة
هل يرسلون إشعارات، وكيف نتأكد أنها منهم
لا يوجد ما يبين البضاعة التي في هذه الشحنة.
ألغها وأنشئها من جديد.
لا يُعرف أي شركة أوصلت هذا الطرد.
بدون قاعدة ترجع البضاعة مع الشركة التي أوصلتها. وإن كان حسابها لا يسمح بذلك ينتظر المرتجع موظفًا ويظهر السبب.
لا يُطلب من :account إلا بعد موافقة موظف.
وافق على المرتجع.
اختر البضاعة التي سترجع.
طُلب هذا المرتجع من قبل ويبقى مع شركته.
ألغِ المرتجع أولًا.
من يشحن هذا الطلب
طرد لكل مكان توجد فيه البضاعة.
اسأل القواعد من جديد
اسأل القواعد
لم تُسأل القواعد عن هذا الطلب بعد
جاء الطلب قبل تشغيل القواعد، أو ليس فيه ما يُشحن.
محجوز، ويبقى مع شركته.
اختارها بيده: :name
من يشحن هذا الطرد؟
ما قبل ذلك
زنديت
أمازون باي
إيزيكو
هايبر باي
فلوسي
سي سي أفينيو
بي فيت
مون كاش
ثواني
تاب للمدفوعات
فيفا واليت
هابتل
ماكسي كاش
إي سيوا
سويش
إم تي إن مومو
باي فاست
وورلد باي
سيكس كاش
فون بي
كاش فري
إنستاموجو
ميركادو باغو بيكس
سينت باي
تمارا
مستخدم الواجهة البرمجية
مفتاح الاشتراك
رمز الوصول
عبارة المرور
معرّف التاجر
رقم التاجر
معرّف الوحدة التنظيمية
جهة إصدار JWT
مفتاح MAC
رمز التاجر
كلمة مرور XML
المفتاح المؤمَّن
كلمة مرور التاجر
معرّف الواجهة البرمجية
رمز مصدر صفحة الدفع
رقم هاتف التاجر للدفع بالجوال
رمز التاجر للدفع بالجوال
رمز التفعيل
عملة نقطة البيع
يُعاد المال من موقع مزود الدفع، وليس من هنا.
لا يستطيع المتجر أن يسأله عن مصير الدفعة، ولا يُعرف ذلك إلا من رده الموقَّع. ويُعاد المال من موقع مزود الدفع.
لا يعمل إلا بإضافة غير مثبتة في هذا المتجر.
لا يوجد منه هنا إلا الاسم، ولا توجد صفحة تبدأ الدفع به.
يؤكد شخص تنفيذ الاسترداد من موقع مزود الدفع.
بوابة أو حساب
السوق الذي لا تختار له شيئًا يتبع سطر «كل الأسواق».
الحساب الجديد يبدأ متوقفًا ولا يخدم أي سوق.
الدفع يعمل من دونها، وتُسجَّل التسويات بعد تفعيلها.
أضف إلى المسودة
عنوان الإشعارات
عنوان التوصيل
عنوان العودة بعد الدفع
افتح حسابًا أولًا، ثم اختر أسواقه.
حساب محفوظ بمفاتيحه
الحد الذي تتركه فارغًا لا يُطبَّق.
كما في كل الأسواق
كما هو الآن
كما سيصبح
بدأت من النسخة
غيّرتما هذا معًا، وبقيت القيمة المنشورة.
انقل تغييراتي
انقل تغييراتك إلى النسخة الجديدة وراجعها من جديد.
حسب أي إعدادات
غيّر الاسم أو المفاتيح
تغييرات في مسودتك لم تُطبَّق بعد
افحص الاتصال
اختر أسواق الحساب أولًا.
مختارة مسبقًا
الشركة صاحبة الحساب
الشركة البائعة
انسخ إلى سوق آخر
يمكن أن يخدمه
اسحب الطريقة إلى مكانها أو اكتب رقمها. الرقم الأصغر يظهر أولًا.
كل العملات
الرسوم (تقدير)
لأي قناة
لأي عملة
من سوق
إلغاء دفعة
تحصيل مبلغ محجوز
فحص الحساب دون تغيير شيء
الإبلاغ عن الاعتراضات
إيجاد الدفعة برقمنا
إرسال الإشعارات
إعادة جزء من المبلغ
معرفة حالة الاسترداد
معرفة حالة الدفعة
إعادة المال
التسوية بعملة أخرى
العمل بعدة حسابات
استلام دفعة
تقديم كشف حساب
طرق الدفع والقنوات
العملات والحدود
الاختبار والسجل
التشغيل والأسماء
يدوية
غير مربوطة
على إعداداتها القديمة
أخفاها
أعرف أن لا بوابة تستقبل الدفع هناك حتى يتغير هذا.
داخل السوق نفسه
ينتهي قبل أن يبدأ.
يُحفظ في مسودتك ويُطبَّق عند النشر.
محفوظ. اتركه فارغًا ليبقى كما هو.
تم الإيقاف.
تحل محل مسودتك وتُطبَّق عند النشر.
تخدم سوقًا
يتوقف فورًا عن استقبال دفعات جديدة.
تغيير مفاتيحه أو إيقافه يؤثر فيها كلها.
لا يغيّر مفاتيحه إلا من يكون مسؤولًا عن كل الأسواق التي يخدمها.
إعداداتها القديمة
مكانها مأخوذ من
مكانها هنا
مكانها في كل سوق
احفظ في المسودة
حُفظ في مسودتك، ولم يُطبَّق شيء بعد.
آخر فحص
آخر إشعار
آخر دفعة تجريبية
الحد الأدنى
ما لم يظهر، ولماذا
تغيّر شيء هنا. راجع الصفحة قبل الإيقاف.
الأسواق التي تشترك في هذا الحساب
اعتماد تسويات البوابات
فتح حسابات التاجر وتغيير مفاتيحها
تنزيل الدفعات والتسويات
إعادة المال عبر البوابة
ترتيب البوابات وتشغيلها وإيقافها
رؤية حسابات التاجر
ربط الحساب بسوق أو شركة أو بنك
الاسم بالعربية
الاسم بالإنجليزية
الصافي للمتجر (تقدير)
لم يُفحص بعد
لا يخدم أي حساب سوقًا بعد
لا حساب لها هناك، فلن تظهر بعد
بلا شركة
لا توجد شركة تبيع في هذا السوق بعد.
لا توجد بوابة مطابقة
لا يوجد حساب تاجر بعد
لا يُتصل بأي مزود ولا يُدفع شيء.
لا قاعدة هنا
لا توجد طريقة دفع في هذا السوق بعد
لم يتغير شيء في أسواقك.
لا شيء مختار مسبقًا
لا فرق عمّا هو مطبَّق الآن.
لم يُستبعد شيء.
لا شيء يمنعها
لم يُنشر شيء عنها بعد.
لم يُنشر شيء بعد
حساب سوق آخر
أقدم تسوية غير مطابقة
عملة إضافية في سوق
فُحصت الحقول فقط
فُحص شكل المفاتيح فقط
تظهر هنا فقط الطرق التي تنفذها هذه البوابة فعلًا.
افتح حسابًا بالمفاتيح التي أعطاك إياها المزود.
دفعات لم تُحسم بعد
ترتيب طرق الدفع
تطبيق أندرويد
تطبيق آيفون
رابط الدفع
آبل باي
تحويل بنكي
نقدًا عند الاستلام
جوجل باي
صفحة المزود
تحويل يدوي
محفظة الهاتف
ادفع لاحقًا
محفظة المتجر
الدفعات التي بدأت تكتمل، والاسترداد يستمر.
معاينة الدفع
انشر هذه التغييرات
المنطقة عند المزود
احفظ الآن
غير محدد
راجع الفرق وانشر
يخدمه
الوضع
مختارة مسبقًا
الطرق
الحد الأدنى
الاسم بالعربية
الاسم بالإنجليزية
الأولوية
حتى يوم
عملة التسوية
أظهر كيف سيصبح
أصغر خطوة
بعض الأسطر لا يمكن نشرها كما هي
نشر شخص آخر بعد أن بدأت
إيقاف حساب
أوقفه في هذا السوق
أوقفه الآن
أوقف هذا الحساب في كل الأسواق
متوقف هنا
شغّله في المسودة
أوقف هذه الصفحات
شغّل هذه الصفحات
غيّر البحث أو أزل أحد الشروط.
إذا أزلت سوقًا تزول معه حدوده وقنواته وطرقه.
حُفظ الحساب وهو متوقف. اختر أسواقه الآن.
الربط جاهز في النظام
لا توجد طريقة يدفع بها العميل.
تغيّرت المسودة بعد أن راجعتها. راجعها من جديد.
الحد الأعلى أقل من الحد الأدنى.
صفحات البوابات الجديدة متوقفة
صفحات البوابات الجديدة تعمل
النسخة القديمة في مسودتك. راجعها وانشرها.
الخاصة بالسوق
الحساب الوحيد المناسب
يُنسخ الترتيب والأسماء وما هو مخفي، ولا يُنسخ أي حساب أو شركة أو مفتاح.
الترتيب كاملًا
أسواق أخرى لهذا الحساب تستمر
التسويات غير مفعّلة بعد
الجزء الذي يختار الحساب غير مركّب بعد، فلا يوجد ما تعمل عليه هذه الصفحات.
المزود يعرف هذا الحساب
المزود لا يذكر قائمة عملات
سُئل المزود
سُئل المزود ويعرف الحساب
لم يُسأل المزود
لا توجد مسودة
يمكنك إيقاف هذه الصفحات، ويبقى ما نُشر.
هذا الحساب يعمل بالطريقة القديمة ويُعدَّل من صفحته القديمة.
لا توجد في هذه العملة قطعة بهذا الصغر.
لا يمكن فتح حساب لهذه البوابة هنا.
هذا السوق ليس من أسواقك.
هذه القاعدة أدق، وهي التي تُطبَّق
هذا يزيل آخر بوابة دفع
اختر هذا السوق لأحد الحسابات أولًا.
إلى سوق
النسخة المطبَّقة
الطرق التي تقبلها
ما يحدث في الخلفية
المطبَّق الآن
المطبَّق الآن يبقى كما هو.
ما أصبح جاهزًا
ما يراه العميل
ما تستطيع هذه البوابة فعله
ما غيّرته هذه النسخة
ما الذي سيتغير
ما تغيّره ينتظر هنا حتى تنشره.
حيث يخدم أحد الحسابات
إذا ناسب حسابان، يُستخدم صاحب الرقم الأصغر.
ما دامت متوقفة يعمل الدفع بإعداداته الحالية ولا يتغير شيء.
أي حساب يستلم المال، وفي أي سوق، وبأي ترتيب.
السبب في كلمات قليلة
الحساب لم يُتحقق منه بعد
الحساب متوقف
المبلغ أعلى من حدها
المبلغ أقل من حدها
لا تستطيع استلام هذا المبلغ بدقته
الحساب لشركة أخرى
الحساب لا يخدم هذه القناة
الدفع متوقف في هذه القناة
الحساب لا يقبل هذه العملة
وضع الاختبار والوضع المباشر غير متطابقين
البوابة متوقفة
هناك قاعدة تخفيها
الدفع متوقف في هذا السوق
لا تقبل طريقة الدفع هذه
هناك مفاتيح ناقصة
لا حساب يخدم هذا السوق بهذه العملة
الربط غير جاهز بعد
الشركة البائعة غير معروفة
متوقفة هنا أو خارج أيامها
حساب آخر للبوابة نفسها له الأولوية
منطقة الحساب غير معروفة
أُوقفت للحماية
حسابان مناسبان بالدرجة نفسها
لماذا هذا الحساب
اكتب مبلغًا لترى أثر الحدود والرسوم.
لا يحق لك تغيير هذا في كل سوق يتأثر به
مسودتك
زينة تحتفظ بعنوان واحد فقط للإشعارات، والعنوان الجديد يحل محل القديم.
يدوية وبلا حساب
يمكنك الاطلاع هنا دون تغيير شيء.
ما زلنا نتأكد من دفعتك الأولى. لا تدفع مرة أخرى.
تغيّر المبلغ أو المتجر. راجع طلبك ثم اختر طريقة الدفع.
دفعة سابقة ما زالت قيد التأكيد
لا تدفعها مرة أخرى.
تابع حالتها
لم تصلنا نتيجة الدفع بعد. لا تدفع مرة أخرى، وستظهر النتيجة هنا فور وصولها.
تحقق الآن
لكل متجر أسعاره وسلته. ما وضعته في هذا المتجر يبقى فيه.
تم دفع هذا المبلغ من قبل. لا تدفع مرة أخرى.
ما زلنا نتحقق من دفعتك الأخيرة. انتظر قليلًا ولا تدفع مرة أخرى.
دُفع ثمن السلة نفسها أو الطلب نفسه من قبل. تحقق هل يجب رد إحدى الدفعتين.
أُلغي الطلب قبل وصول المبلغ. لا يُشحن شيء تلقائيًا.
انتهى حجز المنتجات قبل وصول المبلغ. راجع المخزون قبل شحن أي شيء.
تنقص هذا الحساب مفاتيح يحتاجها الدفع.
تاريخ النهاية قبل تاريخ البداية.
لا يمكن بدء أي دفعة بهذه البوابة.
اكتب سبب الإيقاف.
اكتب اسم المستند الذي يُبنى عليه هذا.
لم يؤكد مزود الدفع أن هذه المفاتيح تخص هذا التاجر.
اكتب أين وافق مزود الدفع على ذلك قبل الاعتماد.
إعدادات الدفع غير جاهزة بعد. شغّل تحديث قاعدة البيانات أولًا.
هذا الحساب يخص دولة واحدة فقط. عدّله من صفحته.
استلم هذا الحساب دفعات في منطقته. أضف حسابًا جديدًا لمنطقة أخرى.
لا توجد هذه المنطقة لدى بوابة الدفع.
لهذا التاجر حساب مسجل. استخدمه للسوق الآخر أيضًا.
توجد شركة أخرى تبيع في هذا السوق في بعض هذه الأيام.
رمز الوصول
أنشئه في ziina.com/business/connect من خيار "Other builder or custom". تعرضه Ziina مرة واحدة، وهو يفتح الحساب كله، فاحفظه هنا فقط.
سر الإشعارات
نص طويل عشوائي تختاره أنت وتعطيه لـ Ziina مع عنوان الإشعارات. وما دام فارغًا فلن يُقبل أي إشعار.
رقم الحساب لدى Ziina
يمكن تركه فارغًا. وعند كتابته، تُوقَف للمراجعة أي دفعة تذكر Ziina أنها لحساب آخر.
أقل دفعة بالدرهم هي 2. الدنانير والريال العُماني تُقبل بمضاعفات 0.010. يمكن رد المبلغ خلال 60 يومًا. تحوّل Ziina المستحقات بالدرهم. والدفعة التي ضاع ردّها يُبحث عنها في تطبيق Ziina.
رمز الوصول ناقص أو فيه مسافة. انسخه من جديد.
لم تردّ Ziina. حاول بعد قليل.
الحقول مكتملة، لكن Ziina لم تؤكد الرمز. فهي لا تجيب عن هذا السؤال إلا لبعض الرموز، والتأكد يكون بدفعة تجريبية صغيرة.
هذا الرمز لحساب آخر في Ziina غير المكتوب هنا.
هذا الحساب ليس حساب أعمال لدى Ziina.
تقول Ziina إن هذا الحساب غير مفعّل.
ردّت Ziina والحساب مفعّل.
تُضبط هذه البوابة من حساب دفع خاص بشركة، وليس من هذه الصفحة.
عنوان الإشعارات
تخبر Ziina هذا العنوان بما آلت إليه الدفعة، وتحتفظ بعنوان واحد لكل حساب.
العنوان المطلوب نسخه
الحفظ والاختبار هنا لا يرسلان هذا العنوان إلى Ziina أبدًا، فأنت من يسجّله.
تسجيل عنوان جديد يلغي العنوان الموجود في الحساب، وما كان يعتمد على القديم لن تصله أخبار الدفعات.
لا تتيح Ziina معرفة العنوان المسجّل حاليًا. إن كان موقع أو نظام آخر يستخدم هذا الحساب، فاسأل صاحبه أولًا.
سجّله مع سر الإشعارات نفسه المحفوظ هنا.
المبالغ التي تُرسل إلى Paymera
التوصيل ورسوم أخرى
كل المبالغ، بعد تقريبها إلى رقم صحيح
المبالغ الصحيحة فقط
عند اختيار «المبالغ الصحيحة فقط» لا يُرسل مبلغ فيه كسور، ويختار العميل طريقة دفع أخرى
طريقة الدفع هذه تقبل المبالغ الصحيحة فقط. اختر طريقة أخرى.
رقم الطرفية
الرقم التسلسلي للطرفية
عنوان خدمة MTN
المفتاح الخاص للطرفية
عدد أصغر الأجزاء في الليرة الواحدة
تعطيك إياه MTN مع العقد
تعطيك MTN عنوانًا للتجربة وعنوانًا آخر للدفع الحقيقي
المفتاح الذي جرى به تفعيل الطرفية
تذكره MTN باسم Currency.Fractional في ردها على التفعيل
يكتب العميل رمزًا يصله برسالة. وتُعاد الأموال يدويًا.
ردّت MTN. ولا يثبت أن الطرفية تستلم الأموال إلا دفعة تجريبية أولى.
لم يصل من MTN رد يمكن قراءته
رقم الطرفية أو مفتاحها الخاص غير مكتوب
عنوان خدمة MTN غير مكتوب أو لا يبدأ بـ https
اكتب عدد أصغر الأجزاء في الليرة كما ذكرته MTN
MTN Cash غير متاح الآن. اختر طريقة دفع أخرى.
لم ترد MTN. انتظر قليلًا ثم حاول مرة أخرى.
الرمز غير صحيح. حاول مرة أخرى.
انتهت مدة الرمز. اطلب رمزًا جديدًا.
كُتب الرمز خطأ مرات كثيرة. ابدأ الدفع من جديد.
لم يتم الدفع. ولم يُخصم أي مبلغ.
انتهى وقت هذه الدفعة. ابدأ الدفع من جديد.
هذا الرقم ليس له محفظة MTN Cash
هذه المحفظة موقوفة مؤقتًا. اسأل MTN.
نتحقق من دفعتك. لا تدفع مرة أخرى.
اكتب رقم MTN يبدأ بـ 09
رقم الطرفية
الرمز المميز
اسم المستخدم
اسم المنصة
الوحدة التي تعد بها الطرفية
ما الذي أثبت الوحدة
تعطيك إياه Paymera مع العقد
مطلوب إذا لم تعطك Paymera مفتاحًا سريًا
فقط إذا أعطتك Paymera واحدًا
تذكره Paymera مع المفتاح السري
يجب أن تكون SYP قبل بدء أي دفع
اكتب whole بعد أن تُظهر دفعة تجريبية أن 1500 تعني 1500 ليرة
رقم تلك الدفعة التجريبية لدى Paymera
تقبل الليرات السورية الصحيحة فقط. وتُعاد الأموال يدويًا.
الحقول مكتملة. ولم تُسأل Paymera لأن سؤالها لا يكون إلا بإنشاء دفعة.
رقم الطرفية أو الرمز المميز غير مكتوب، أو لا يوجد اسم مستخدم ولا مفتاح سري
عملة الطرفية غير مكتوبة على أنها SYP
لم تثبت وحدة الطرفية بدفعة تجريبية بعد
سر HMAC
رقم التكامل للبطاقات
رقم التكامل للمحافظ الإلكترونية
رقم التكامل لـ Apple Pay
رقم التكامل لـ Google Pay
في لوحة Paymob: Settings ثم Developers ثم API Keys. ولكل من التجربة والتشغيل الحقيقي مفاتيحه.
من الصفحة نفسها. وهو لازم لسؤال Paymob عن مصير الدفعة.
من لوحة Paymob. وهو يثبت أن الإشعار من Paymob فعلًا.
في لوحة Paymob: Settings ثم Payment Integrations. ويجب أن يكون الرقم للعملة والبيئة نفسيهما.
تحتاج Paymob إلى اسم العميل وبريده وهاتفه. وإن نقص أحدها فلا نخترع بديلًا.
هذه المفاتيح لحساب تاجر آخر
لم تقبل Paymob مفتاح API في هذه المنطقة
لم يصل من Paymob رد يمكن قراءته
قبلت Paymob مفتاح API. أما أرقام التكامل فتثبتها أول دفعة.
اختر منطقة حساب Paymob هذا
أحد المفاتيح الأربعة غير مكتوب
المفاتيح من منطقة غير التي اخترتها
اختلطت مفاتيح التجربة بمفاتيح التشغيل الحقيقي
اكتب رقم تكامل واحدًا على الأقل
فوري باي
كود التاجر
المفتاح السري للتوقيع
مدة صلاحية رقم الدفع بالدقائق
تعطيه فوري عند إعداد الحساب
يوقّع كل طلب وكل إشعار بين المتجر وفوري
لا يبقى الرقم صالحًا بعد انتهاء حجز البضاعة. إذا تُرك فارغًا ولا حجز للبضاعة، فالمدة هي التي حددتها فوري للتاجر.
صفحة البطاقات عند فوري لا يمكن حصرها ببنك واحد أو شبكة بطاقات واحدة
كود التاجر أو المفتاح السري غير مكتوب
كود التاجر يخص حسابًا آخر غير هذا الحساب
قبلت فوري كود التاجر والمفتاح. طرق الدفع تثبت بأول دفعة لكل منها.
لم تقبل فوري كود التاجر أو المفتاح السري
لم تصل من فوري إجابة يمكن قراءتها
غيّر شخص آخر إعدادات الدفع في هذه الأثناء. راجع التغييرات ثم احفظ مرة أخرى.
اختر حسابًا يمكنه خدمة أكثر من متجر.
هذا الحساب تابع لبوابة دفع أخرى.
اختر المتجر والعملة.
أقل مبلغ وأعلى مبلغ غير صحيحين.
اختر أين تظهر: الموقع أم التطبيقات.
اختر طريقة دفع توفرها هذه البوابة.
هذه البوابة لا تقبل هذه العملة.
لا يشترك متجران مستقلان في حساب واحد إلا إذا كانت البوابة تبيّن لمن كل دفعة.
اختر تجريبي أو حقيقي.
السطر نفسه مكتوب مرتين.
حسابان سيستقبلان الدفعة نفسها. غيّر أولوية أحدهما أو مبلغه أو مكان ظهوره.
يمكن الرجوع فقط إلى نسخة سبق نشرها.
هذه المسودة نُشرت أو حُذفت من قبل.
هذه البوابة لا تستطيع خدمة أكثر من متجر بعد.
حدد أولًا الشركة التي تبيع في هذا المتجر.
ليس لهذا المتجر عملة واحدة. أضف حساباته يدويًا.
لم تُنقل هذه البوابة في هذا المتجر.
هذا الحساب يخدم متاجر أخرى الآن. أرجع تلك المتاجر أولًا.
حلّ حساب آخر محل هذا الحساب.
هذا الحساب لشركة أخرى، ولم يوافق أحد على أن تحصّل المال عن البائع.
حدد الشركة صاحبة حساب التاجر هذا.
حدد منطقة هذا الحساب.
الإعدادات المشتركة لا تحتوي على كل المفاتيح التي يحتاجها الدفع.
تغيّرت المفاتيح المشتركة بعد إنشاء حساب منها.
من الإعدادات المشتركة
أُعيد إلى الإعدادات السابقة
نُقل من الإعدادات السابقة
هذه البوابة ترد المال من موقعها فقط. نفّذ الرد هناك ثم سجّله هنا.
نتيجة هذا الرد معروفة من قبل.
طُلب هذا الرد من قبل بمبلغ آخر.
لا يُرد إلا المال الذي تم تحصيله.
اكتب مبلغًا أكبر من صفر.
هذا أكبر من المبلغ المتبقي للرد.
هذه البوابة ترد الدفعة كاملة فقط.
اكتب المرجع الذي يثبت أن المال رُدّ.
رمز التاجر
المفتاح السري لهذا الحساب. لدى Tabby منصتان منفصلتان للسعودية والإمارات، ولا يعمل المفتاح إلا في منصته. تبدأ مفاتيح التجربة بـ sk_test.
الرمز الذي أعطته Tabby لهذا المتجر في هذا البلد، وهو ليس المفتاح.
هذا المفتاح يمكن أن يراه العملاء. وما دام فارغًا فلن تظهر خطة المزود تحت الأسعار.
سر الإشعارات
ما دام فارغًا فلن يُقبل أي إشعار لهذا الحساب، ويسأل المتجر المزود بنفسه.
يتعهد المزود بكامل المبلغ، ويُحصَّل عند الشحن أو التسليم. وتُعاد الأموال من صفحة الطلب.
رمز الاتصال (API)
رمز الإشعارات
رمز هذا الحساب. تعطي Tamara بيئة التجربة والبيئة الفعلية رمزين مختلفين، ولا يعمل كل منهما إلا في بيئته.
اختر منطقة هذا الحساب أولًا. لم يُسأل المزود عن شيء.
مفاتيح هذا الحساب ناقصة. لم يُسأل المزود عن شيء.
مفتاح تجربة محفوظ في حساب فعلي، أو مفتاح فعلي في حساب تجربة. لم يُسأل المزود عن شيء.
لم يرد المزود. حاول مرة أخرى لاحقًا.
لا يقبل المزود هذه المفاتيح.
يقبل المزود هذه المفاتيح. أما أنها للمتجر الصحيح فتثبته أول عملية دفع.
انسخه من بوابة التجار لدى ديمة. والمفتاح نفسه يثبت أن الإشعار من ديمة.
اسم ترويسة التوقيع
الاسم الذي كتبته في خانة «Secret Header Key» ضمن إعدادات الإشعارات في بوابة ديمة. وما دام فارغًا فلن يُقبل أي إشعار، ويسأل المتجر ديمة بنفسه.
بالدينار الكويتي فقط. ولا تصبح العملية الموافق عليها طلبًا إلا حين تقول ديمة إن المبلغ حُصِّل.
رمز التطبيق
رقم المنصة (PlatformTypeId)
قيمة التفويض (Authorization)
اسم مستخدم التاجر
كلمة مرور التاجر
ترسل مدفوع هذه القيم عند قبول المتجر: مجموعة للتجربة وأخرى للدفع الفعلي.
تقول مدفوع إن الطلب دُفع من دون ذكر المبلغ، لذلك تنتظر كل عملية مراجعة شخص. وتُعاد الأموال من بوابة مدفوع.
اسم العميل التقني (client)
سر العميل التقني (client)
اسم مستخدم التاجر
كلمة مرور التاجر
عدد الدفعات
3 أو 4 كما في عقدك مع تالي. وما دام فارغًا فلن تظهر خطة تحت الأسعار.
ترسل تالي هذه القيم بالبريد الإلكتروني عند قبول المتجر.
ترسل تالي هذا المفتاح بالبريد الإلكتروني. ولا يُعد الطلب مدفوعًا إلا بإشعار من تالي موقَّع به.
بالدينار الكويتي فقط، وفي بيئة التجربة وحدها حاليًا: فوثائق تالي لا تذكر خادمها الفعلي.
لا تذكر وثائق المزود خادمه الفعلي، لذلك لا يمكن استخدام حساب فعلي بعد. ولم يُسأل عن شيء.
رد بوابة الدفع لا يطابق هذه الدفعة، ولا يُعرف هل أُخذ المبلغ. راجع الدفعة في موقع البوابة نفسها.
وصل المبلغ بعد أن أنهى أحد الموظفين هذه الدفعة يدويًا. تأكد هل دفع العميل بطريقة أخرى، ثم أعد المبلغ أو أنشئ الطلب.
لا يمكن إنهاء دفعة يدويًا إلا إذا لم ترد البوابة عليها ردًا واضحًا.
انتظر نصف ساعة من بدء الدفعة، فقد يكون العميل ما زال يدفع.
اكتب ما رأيته في موقع بوابة الدفع.
جاهز لاستقبال المدفوعات
جاهز للاختبار
بانتظار اعتماد الشركة
عملة غير مشمولة بالعقد
السوق غير مصرح به في العقد
منطقة المزوّد غير محددة
تعارض حسابين
يتطلب تحديث الموصل
مفاتيح هذا الحساب ناقصة
العقد غير سارٍ اليوم
لا يوجد إثبات أن المزوّد يخدم هذا البلد
لا يوجد ما يسمح به العقد وإعدادات هذا المتجر معًا
هذا الحساب غير مرتبط بأي متجر بعد
اكتب رمز كل بلد بحرفين، مثل AE
المنطقة اسم قصير وليست عنوان موقع
راجع العملات وأقل مبلغ وأعلى مبلغ لكل منها
اكتب إصدار واجهة المزوّد الذي ينطبق عليه هذا
اكتب المصدر الذي ذكر فيه المزوّد ذلك
تاريخ الإثبات غير صحيح
غيّر شخص آخر بيانات هذا البلد الآن. راجعها ثم احفظ.
اكتب من أكد هذه العملة وفي أي يوم
حل محله حساب تاجر آخر، ويكمل فقط المدفوعات التي استقبلها.
لا تمر أي دفعة عبر هذا الحساب اليوم
سيختلف الاختيار عما هو عليه اليوم، لذلك لم يتغير شيء
سيجد العميل نفس ما يجده اليوم.
يوافق شخص آخر على ما كتبته.
الموافقة على هذه الورقة
اختر سوقًا.
شركة الحساب
أكّده بنفسك
افعل هذا فقط بعد أن ترى هذا التاجر في صفحة مزود الدفع.
يتغير على العميل
تبيع في هذا السوق شركة أخرى. لا يحصّل هذا الحساب لها إلا بورقة تسمح بذلك.
عاد يعمل بإعداداته القديمة.
يعمل بإعداداته القديمة في هذا السوق
يعمل بالإعدادات الجديدة
أصبح يعمل بالإعدادات الجديدة في هذا السوق.
لا يستقبل أي دفعة حتى يؤكد المزود أو شخص أن هذه المفاتيح تخص هذا التاجر.
حساباته وترتيبه تُختار من هذه الصفحات
مكانه في الترتيب
المفاتيح التي يأخذها معه
اتركه فارغًا إذا كان المزود يخبرنا به بنفسه.
اطّلع على نقله
مسموح له بالتحصيل
انقله في هذا السوق
النقل إلى الإعدادات الجديدة
الإعدادات الجديدة
لا توجد ورقة بعد
رقم التاجر عند المزود
رقم المستند أو اسمه
الإعدادات القديمة والجديدة
يُنشأ حساب من المفاتيح التي يستخدمها الآن
مثل رقم رسالته التي تسمح بذلك.
أعده إلى إعداداته القديمة
إذا أعدته عمل كما كان من قبل، وتبقى كل دفعة استقبلها على حسابها.
الحساب الذي يستقبل المال
تمت الموافقة على الورقة.
سُحبت الورقة. لم يعد الحساب يحصّل لتلك الشركة.
كُتبت الورقة، وتنتظر موافقة شخص آخر.
هذه المفاتيح تخص هذا التاجر
يستقبل هذا الحساب أيضًا دفعات متجر أو برنامج آخر
يمكن لهذا الحساب استقبال الدفعات حيث هو مفعّل.
لا يمكن سؤال هذه البوابة من هنا.
سبق البتّ في هذه الورقة.
ما يحمله الحساب
ينتظر الفحص
تنتظر شخصًا آخر
ما قاله المزود
لا يسري عليه ما تكتبه في هذه الصفحات إلا بعد نقله.
ظهوره للعميل
الحساب الوحيد المناسب
اختير لهذه القناة تحديدًا
اختير لطريقة الدفع هذه تحديدًا
حدوده أقرب إلى هذا المبلغ
يأتي أولًا بين ما يساويه
يعمل بإعداداته القديمة
اكتب بيانات الورقة
لا يُعرض على العملاء هناك اليوم، فلا يوجد حساب يُنقل معه.
هذه ما زالت تعمل بإعداداتها القديمة. لن يرى العملاء شيئًا من هذا حتى تُنقل.
إعداداتها القديمة تحدد مكانها هنا.
اسحب هذه الورقة
لا تظهر هنا أي بوابة دفع. الدفع عند الاستلام والتحويل البنكي والمحفظة تتبع إعداداتها الخاصة.
لا يوجد عنوان إشعارات لهذا الحساب بعد.
رسم بلا رقم:
الفترة المقفلة لا تُفتح من هنا.
فرق حتى هذا الحد هو تقريب
تظهر الدفعة هنا بعد أن يدفع العميل عبر بوابة دفع.
حساب تجريبي
الحسابات وقواعدها
بعد الحفظ يظهر مكان لرسمين آخرين.
وافق عليه شخص أو انتهى
هناك رسم آخر لبعض البطاقات أو طرق الدفع، ولم يذكر مزود الدفع نوع هذه الدفعة.
يجب أن يوافق عليه شخص آخر.
تم الحفظ. سيراجعه الآن شخص آخر.
توجد قواعد أخرى للشيء نفسه تبدأ في اليوم نفسه.
قبل الرسوم
الدفاتر مقفلة حتى
بطاقات أجنبية
بطاقات محلية
تغييرها من يوم لاحق
الرسم على
تحويل العملة
اعتراض على دفعة
تحويل إلى البنك
مبلغ ثابت
نسبة ومبلغ ثابت
شرائح بحسب المبلغ
مركز التكلفة
عملة الدفاتر
عملة التسوية
العملة التي يدفع بها العميل
أيام التأخير
أيام إضافية قبل التنبيه
أيام حتى الوصول
هل يعود هذا الرسم عند الاسترداد؟
تُقارن كل دفعة بكشف المزود والتحويل والبنك. لا يتحرك أي مال ولا ينتظر أي عميل بسببها.
اتركه فارغًا لكل العملات.
تسوية بوابة الدفع
المتوقع بعد الرسوم
غير مربوط
ليس بعد
جزئيًا
نعم
رسم مزود الدفع
من مبلغ
رصيد مرحّل
رسم تحويل العملة
اعتراض
رسم الاعتراض
اعتراض كسبه المتجر
ضريبة الرسم
رسم الاسترداد
أُفرج عنه
تحويل إلى البنك
رسم التحويل
سطر لم يُحدد نوعه بعد
محجوز لدى مزود الدفع
لكل ما ليست له قواعد خاصة
في الدفاتر
بعملة التسوية.
يمكن أن تنتهي اليوم أو بعده، وليس قبل أول يوم لها.
الفترة المقفلة لا تُفتح مرة أخرى.
ليس هذا هو السبب
رقمه في قائمة مصادر الكشوف.
نوع المال
آخر يوم لسريانها
اترك المجهول فارغًا. لا نعدّه صفرًا أبدًا.
الباقي للمتجر
يتابعه
إعادتها إلى مسودة
حساب التاجر
لم يعتمد أحد رسوم هذه البوابة بعد
لا يوجد رسم
لا يوجد حساب تاجر بعد
لن تُطبق هذه القواعد على أي دفعة بعد ذلك اليوم.
لا توجد دفعات هنا
لم تكن هناك قواعد لهذه الدفعة، لذلك لا يوجد مبلغ متوقع لها بعد.
لا توجد قواعد سارية بعد
لم يذكرها أي كشف بعد.
لم يُقرأ أي كشف لهذا الحساب بعد
لم يُعلن عن أي تحويل لها بعد.
رقم المحاولة
رقم العقد
رقمها لدى مزود الدفع
مسجلة في Odoo
من الأسبوع بدءًا من 0 للأحد، أو من الشهر.
شخص يكتب السبب وآخر يوافق. لا يُسجل أي قيد لموازنة الفرق.
يمكن تغيير المسودة فقط.
هذه البطاقات فقط
طريقة الدفع هذه فقط
مستحق ولم يصل إلى البنك
تطبيق أندرويد
تطبيق آيفون
رابط دفع
صندوق البيع
اعتراض
دفعات تجريبية
اقتراح هذه القواعد
سعر الصرف
الفعلي
وصل إلى البنك
القواعد سارية
قواعد تنتظر موافقة شخص ثانٍ
احفظ ما غيّرته قبل الاقتراح.
كتابة السبب
دفتر يومية البنك
الحساب الوسيط
الاعتراضات
فرق العملة
الرسوم
ضريبة الرسوم
المال المحجوز
المقبوضات
المبالغ المستردة
محفظة مزود الدفع
كل يوم
مرتين في الشهر
عند طلب المتجر
تمت الموافقة
انتهى بوصول الدليل
ينتظر الموافقة
ينتظر الدليل
ضمن التقريب
تعديل غير متوقع
مبلغ الدفعة
الرسم
ضريبة الرسم
لم يصل الكشف في موعده
ذكر المزود دفعة غير معروفة هنا
سطر لا يخص أي دفعة
سعر الصرف
التحويل أقل من الكشف
الدفعة نفسها ذُكرت مرتين
لم يصل التحويل في موعده
وصل إلى البنك أقل مما حُوّل
وصل إلى البنك أكثر مما حُوّل
تنتظر الموافقة
خصم البنك رسمًا
طالبنا به مزود الدفع
لم يُرد الرسم عند الاسترداد
سبب آخر
خطأ من المتجر
استخدم المزود سعر صرف آخر
غيّر المزود رسومه
هما حركتان مختلفتان
وصلت إلى البنك
فيها فرق
في الكشف ولم تصل إلى البنك
تنتظر الكشف
تسويات بوابات الدفع
يجب أن يصل إلى البنك
سبقك شخص آخر. راجعه مرة أخرى.
بحسب كشف المزود
شرائح بحسب المبلغ
ما زال مال المتجر وليس رسمًا
ضريبة الرسم
نسبة ضريبة الرسم
يحددها المحاسب. لا يُسجل أي قيد من هنا.
أُقفلت دفاتر هذه الأيام.
ينتهي اليوم عند
تمت الموافقة على الفرق وما زال ظاهرًا.
الفرق مفتوح من جديد.
الدليل ومكانه.
رسم الدفعة يُؤخذ من تسويتها
رقم دفعة أو كشف أو تحويل.
رقم طلب أو دفعة أو كشف أو تحويل.
الدفعة الأصلية
المستحق على مزود الدفع
حوّل مزود الدفع
عادت القواعد مسودة.
حُفظت القواعد كمسودة.
تسري القواعد من أول يوم لها.
القواعد التي طُبقت عليها
عندها تأخذ تكاليف التشغيل الرسم الفعلي للبوابة بدل الرسم المقدّر.
حصة هذه الدفعة
مصدر كشوفه
كشف المزود
التحويل والبنك
وصل التحويل ناقصًا، ولا يُعرف من أي دفعة نقص.
هذه تجربة. لم يتحرك أي مال.
المنطقة الزمنية لمزود الدفع
إلى مبلغ
ذُكر مرة ثانية
هناك رسمان للشيء نفسه.
تقسيط بطاقات البنوك
تحويل بنكي
صفحة مزود الدفع
إنستا باي
تحويل يدوي
محفظة الهاتف
كود دفع نقدي
الدفع لاحقًا
تطبيق مزود الدفع
محفظة المتجر
الفروقات
متابعة المستحق على كل بوابة، دفعة بدفعة
المبلغ المتوقع من كل دفعة وما وصل منه فعلًا.
ما يأخذه مزود الدفع
مجموع الكشوف
على ماذا تسري
المتوقع
متى يصل المال
موعد وصول مال كل حساب وما يأخذه مزود الدفع.
أين يُسجل
مكان الدفع
كتابة قواعد جديدة
سعر مزود الدفع
أين وصل المال
قواعد هذا الحساب
موعد التحويل
في أي يوم
أقل رسم
أعلى رسم
ضمن تحويلات وصلت ناقصة، ولم يُحسب هنا في ما وصل
ينتظر من يراجعه
كشف مزود الدفع
في Odoo
رقم التكامل للدفع نقدًا في المنافذ (Kiosk)
رقم التكامل لتقسيط بطاقات البنوك
رقم التكامل لتقسيط valU
رقم التكامل لتقسيط Souhoola
رقم التكامل لتقسيط Forsa
رقم التكامل لتقسيط Aman
رقم التكامل لتقسيط Contact
رقم التكامل لتقسيط MOGO (MID Takseet)
رقم التكامل لتقسيط TRU
رقم التكامل لتقسيط Sympl
رقم التكامل لتقسيط Seven
رقم التكامل لتقسيط KLIVVR
رقم التكامل لتقسيط Halan
رقم التكامل لتقسيط Premium
رقم التكامل لتقسيط Mylo
لحساب في مصر فقط. في لوحة Paymob: Settings ثم Payment Integrations. اترك ما لا تعرضه فارغًا. إذا اختلف الرقم بين عملة وأخرى فاكتب: EGP 123, USD 456
أحد أرقام التكامل غير مفهوم. اكتب الرقم وحده، أو: EGP 123, USD 456
أُلغي الطلب، لكن العميل ما زال يستطيع الدفع له، لأن إنهاء الدفعة لدى بوابة الدفع لم ينجح. أنهِ الدفعة في موقع البوابة
لم تُنهِ بوابة الدفع هذه الدفعة، وما زال العميل يستطيع دفعها هناك. أنهِها هنا فقط إن أردت أن يدفع العميل بطريقة أخرى رغم ذلك
اكتب عدد ساعات حجز البضاعة رقمًا صحيحًا من 1 إلى 720، أو اتركه فارغًا
ساعات حجز البضاعة لرمز الدفع
لا يستطيع أحد غير العميل شراء هذه البضاعة إلى أن يدفع، وقد يبدو المنتج نافدًا إن كثرت الرموز غير المدفوعة. لا تُحجز البضاعة أطول من مدة صلاحية الرمز. اتركه فارغًا لتُحجز بالدقائق المحددة للمتجر كله
لا تُحجز البضاعة بالساعات إلا لطريقة يمكن للعميل أن يدفع بها لاحقًا، مثل رمز الدفع
يستطيع إنهاء دفعة لم ترد البوابة عليها بوضوح
انتهت هذه الدفعة ويستطيع العميل الدفع من جديد
دفعات بلا رد
لا يمكن دفع السلة نفسها مرة أخرى حتى ترد البوابة أو تنهي أنت الدفعة
ماذا قالت البوابة
رد يحتاج أن يقرأه شخص
الرقم لدى البوابة
رقم هذه الدفعة
أنهِ هذه الدفعة
ابحث عن هذه الدفعة في صفحة البوابة أولًا. إذا وصل مالها لاحقًا نسجله ولا ننشئ طلبًا.
كل دفعة لها رد
تظهر هنا كل دفعة لا ترد عليها البوابة
ردّت البوابة الآن ولم نحتج إلى إنهاء شيء
لم يُكتب طلب بعد
دفعة|دفعات|دفعة
الدفع لاحقًا
كيف يعمل؟
قارن بين الخطط
تقرر الشركة بشأن طلبك عند الدفع. ما تراه هنا لا يبدأ شيئًا.
تدفع اليوم
عدد الدفعات
مجموع ما تدفعه
رسوم الشركة
اقرأ الشروط
لم تذكره الشركة
تعرض هذه الشركة خطتها بنفسها.
لم تذكر الشركة شيئًا عن الرسوم.
بلا رسوم
المجموع يشمل رسومًا قدرها :amount
المجموع أعلى من السعر بمقدار :amount
كل يوم
:payments، كل دفعة :amount
تدفع اليوم :amount
تدفع اليوم :first، ثم :payments، كل دفعة :amount
تدفع اليوم :first، ثم :payments
اكتب 0 فقط إذا ذكرت الورقة أنه لا رسوم. الفارغ يعني أنها لم تذكر.
كل البضائع
بلا ترتيب محدد
يوم أو أسبوع أو شهر
اتركه فارغًا إذا كانت الدفعات متساوية.
الدفعة الأولى بالنسبة المئوية
من مبلغ
حتى مبلغ
البضائع المخفضة
المخفضة فقط
غير المخفضة فقط
إخفاء الخطة لا يغيّر الدفع بهذه الشركة.
تحت سعر المنتج
يلزم عقدها بعرض أداتها، ولم يقرر أحد بعد.
يلزم عقدها بعرض أداتها هنا، فلا يمكن إخفاؤها ما دامت الشركة تستقبل الدفع.
يلزم عقدها بعرض أداتها مع كل سعر هنا، فلا يجوز أي شرط يضيّقها.
احفظ الشعار
احفظ الورقة
اتركها مخفية
رابط الشروط
اسم الخطة
هذه الأقسام فقط
هذه المنتجات فقط
هؤلاء البائعون فقط
ما عدا هذه الأقسام
ما عدا هذه المنتجات
ما عدا هؤلاء البائعين
لا توجد في هذا المتجر شركة للدفع لاحقًا.
لم يقرر أحد بعد
لا يُدفع شيء ولا يبدأ أي طلب.
رقم المنتج
على الحاسوب
على خلفية داكنة
على خلفية فاتحة
فقط الملف الذي تعطيه الشركة لتجارها. إلى أن يُرفع يظهر اسمها نصًا.
ترتيب الشركات
الخطة تحت السعر
الخطط تحت السعر
خطط مؤكدة كتابيًا
معاينة
جرّب سعرًا مخفضًا للقطعة
اضبطها
اعرضها
هل تعرض خطتها تحت سعر المنتج؟
شغّل الدفع أو أوقفه
لا تستقبل الدفع هنا، فلا يظهر شيء
تستقبل الدفع هنا
يلزم عقد هذه الشركة بعرض أداتها.
الدفعة الأولى
الدفعة الأخيرة
حُفظ الشعار.
شعار الشركة
أرقامها وبينها فاصلة
أرقامهم وبينها فاصلة، و0 هو المتجر نفسه
هذه الشروط تضيّق ما يسمح به العقد ولا توسّعه أبدًا.
هذه الأرقام غير موجودة:
ليس لهذا الاختيار سعر.
تعرض هذه الشركة خطتها بنفسها. تُستعمل الورقة فقط حيث لا تذكر خطة.
لا تعرض هذه الشركة خطة بنفسها. لا يظهر شيء بلا ورقة معتمدة.
تستقبل هذه الشركة الدفع هنا ولم يقرر أحد بعد. إخفاء الخطة يُبقي الدفع كما هو.
لا يُباع هذا المنتج في هذا السوق.
ما يمكن للعميل دفعه لاحقًا يظهر تحت السعر. رؤيته لا تبدأ أي طلب.
ما تسمح به الشركة عند استعماله
متى تظهر
أين كُتب ذلك
مصدر الملف
أي دفعة تحمل باقي القسمة
بدونه لا تظهر خطة لمبلغ لا يقبل القسمة بالتساوي.
يُكتب المفتاح مرة واحدة ولا يُعرض بعدها.
إثبات البلد وحده لا يفتح شيئًا. يلزم معه عقد وسوق وتشغيل.
إضافة بلد للمزود
معلن ولم يثبت بعد
يستقبل هذه الدفعة حساب آخر
اكتب ما ينص عليه العقد. توسيع الحد هنا لا يوسّع العقد.
كما في العقد
حسابات الشركة المحاسبية
الفرع عند المزود
بأسمائها عند المزود، وبينها مسافة.
أقسام لا يقبلها
أغلق هذا البلد الآن
يبدأ العقد في
ينتهي العقد في
عقود هذه البوابة الموجودة من قبل
البلدان التي يُشحن إليها الطلب
بلدان المزود
بلد العقد
بلد عمل التاجر عند المزود
عملة عرض السعر
ألغه
خطط التقسيط في العقد
حالته في كل متجر
قرأت المصدر وأوافق
معرّفات التطبيقات
يسري فورًا على المدفوعات الجديدة، وما بدأ من قبل يكمل كما كان.
لا يسري إلا بعد موافقة شخص آخر.
كُتب وينتظر موافقة شخص آخر.
أُلغي ولم يتغير شيء.
تخدم عقوده عندئذ البلد الذي وُقّعت فيه.
صفحته، أو رقم رسالته.
اتركه فارغًا إذا لم يكن للعقد نهاية.
اتركه فارغًا إذا لم يعطك المزود رقمًا.
المتبقي للدفع قبل التوصيل والضريبة
العملات والحدود في العقد
مطلوب متى اخترت عملة.
لا يوجد بلد مسجل لهذا المزود
الرقم والمفاتيح
تاريخ قراءة المصدر
تعطل حساب لا يغلق غيره.
العقد الذي يشمل عدة متاجر يُربط بكل منها. لا تكتب مفاتيحه مرتين.
فقط إذا نص العقد على أكثر من ذلك
تقسيط ببطاقة البنك
إنستاباي
رمز يُدفع في منفذ
تطبيق المزود
السعر بعد الخصم
المنتج (رقمه أو رمزه)
مثبت
يُسجل في حسابات
سجّل الشركة أولًا ثم عد إلى هنا.
احفظ وانتقل إلى الاختبار
احفظ العقد
خادم المنطقة
أقسام لا يقبلها
بلدان الطلبات
خطط التقسيط
المتاجر التي يسمح بها العقد
اختبر التوافق
اختر المنطقة. عنوانها معروف ولا يُكتب.
الاتصال بالمزود
العقد واختباره
يخصم الكوبون
تتغير المفاتيح من صفحة الحسابات.
اعتماد التاجر
البلدان مقترحة حسب المتجر. راجعها قبل الحفظ.
يعمل هذا الحساب على إعداداته القديمة
دفع هذه السلة
أصبح هذا البلد مثبتًا.
أُغلق هذا البلد.
هذا الكوبون للتوصيل لا للمنتجات.
لا يباع في هذا السوق منتج بهذا الرقم أو الرمز.
اتُّخذ القرار في هذا من قبل.
ثلاثة أحرف لكل عملة، مثل AED SAR.
اربطه بالأسواق
حرفان لكل بلد، مثل AE SA.
إصدار واجهة المزود
المواقع
ما يسمح به العقد
ما تتركه فارغًا لا يقيّد شيئًا.
مصدر الإثبات عند المزود
الطلبات التي يقبلها
الشركة والبلد
من أكد هذه العملات
الشركة التي تقبض
يلزم تحديث الموصل لهذا البلد
العقد غير سارٍ اليوم
العملة غير مشمولة بالعقد
لا يقبل منتجًا في هذه السلة
السوق غير مصرح به في العقد
لا يوجد إثبات أن المزود يخدم هذا البلد
لا يقبل الطلبات المرسلة إلى هذا البلد
خطة التقسيط غير مفتوحة هنا
العقد لا يذكر هذا الموقع أو التطبيق
اختير لبلد هذا الطلب تحديدًا
يمكن بدء الدفع بهذه الصورة.
لا يمكن بدء الدفع بهذه الصورة.
لا يوجد سوق مناسب لهذا الحساب. لم يُنشأ شيء.
قد تعرض صفحة المزوّد طريقة أخفيتها هنا. أغلقها عنده أيضًا.
لكل حساب قواعده للرسوم والتسوية.
عرض تسوياته
نراسلك بخصوص هذه الدفعة على
نرسل إليه الإيصال وأي جديد عن الدفعة.
اطّلعت على هذه الطريقة بجانب السعر
انتهت مهلة الدفع، ونتحقق الآن إن كنت قد دفعت
انتهت صلاحية هذا الرقم
انتهت مهلة الدفع
رُفضت الدفعة
أُلغيت الدفعة
نراجع دفعتك
امسح الرمز للدفع
ادفع بهذا الرقم
أرسلنا إليك طلب دفع
إن كنت قد دفعت فستظهر النتيجة هنا وحدها. لا تدفع مرة أخرى قبل ذلك.
لم يُخصم أي مبلغ. ما اخترته ما زال محفوظًا، ويمكنك الدفع من جديد.
لم تتم الدفعة ولم يُخصم المبلغ. اختر طريقة أخرى أو حاول من جديد.
نحتاج إلى مراجعتها بأنفسنا. لا تدفع مرة أخرى، وسنتواصل معك.
افتح تطبيق الدفع على هاتفك
امسح هذا الرمز وتأكد من المبلغ
وافق من تطبيقك، ثم عد إلى هنا
توجّه إلى أقرب منفذ أو افتح تطبيقه
أعطهم هذا الرقم وادفع المبلغ كاملًا
احتفظ بالإيصال، وسيكتمل الأمر وحده بعد الدفع
افتح تطبيق البنك أو تطبيق الدفع
تأكد من الاسم والمبلغ، ثم وافق
عد إلى هنا، وستظهر النتيجة وحدها
لديك جهاز آخر؟ امسح الرمز منه
افتح صفحة الدفع
ادفع قبل
بتوقيت
ادفع من هاتفك بطلب دفع
عنوان الدفع الخاص بك
أوافق على إرسال طلب دفع بهذا المبلغ إلى هذا العنوان
أرسل الطلب
تتم الموافقة من تطبيقك وحده. لا نطلب رقمك السري ولا أي رمز وصلك.
لم يصلك الطلب؟
ألغِ الطلب واعرض رمزًا للمسح
لم تصلنا الدفعة بعد. يمكنك إغلاق الصفحة، وستجد الرقم نفسه عند عودتك.
ننتظر تأكيد الدفع. يمكنك إغلاق الصفحة والعودة إليها من سلتك.
دفعت، تحقق الآن
اختر طريقة الدفع
لم نتمكن من التغيير. ما تراه هنا ما زال ساريًا.
اكتب العنوان كاملًا مثل name@instapay، فرقم الهاتف وحده لا يكفي.
وافق أولًا على إرسال الطلب.
لديك دفعة لم تكتمل
المحافظ الإلكترونية
اختر محفظتك
إنستا باي
فوري
بساطة
أمان ومصاري
الوقت المتبقي:
تحصل على رقم وتدفع به في أقرب منفذ أو من التطبيق
تمسح رمزًا أو توافق على طلب دفع من تطبيقك
توافق على الدفع من محفظتك
تدفع على أقساط بعد موافقة الشركة
ادفع من تطبيقك
رقم محفظتك
اكتب رقم محفظتك كاملًا
أُرسل الطلب إلى
كي كارد
اسم المستخدم
رقم الجهاز (Terminal ID)
المفتاح العام من كي كارد
عنوان الدفع الحقيقي
تعطيك إياه كي كارد مع العقد. للتجربة واحد وللدفع الحقيقي آخر
اطلبه من كي كارد. يثبت أن الإشعار منها فعلًا. ومن دونه يسأل المتجر كي كارد بنفسه كل بضع دقائق
تجده في عقدك مع كي كارد، وينتهي بـ qi.iq. اتركه فارغًا لحساب التجربة
بالدينار العراقي فقط ومن دون كسور. كي كارد هي من تحدد الطرق الظاهرة في صفحتها، فاطلب منها إبقاء التقسيط (أقساطي) مغلقًا
اكتب اسم المستخدم وكلمة المرور ورقم الجهاز
الحساب الحقيقي يحتاج إلى العنوان المذكور في عقدك. ينتهي بـ qi.iq وليس عنوان التجربة
كي كارد تعرف هذا الجهاز. لم تُجرَ أي عملية دفع
رفضت كي كارد اسم المستخدم أو كلمة المرور أو رقم الجهاز
لم يصل رد واضح من كي كارد. حاول مجددًا بعد دقائق
زين كاش
رقم العميل (Client ID)
الرمز السري (Client Secret)
مفتاح API
عنوان الدفع الحقيقي
تعطيك إياه زين كاش مع العقد. للتجربة واحد وللدفع الحقيقي آخر
يثبت أن الإشعار من زين كاش فعلًا، وهي ترسل الإشعارات للدفع الحقيقي فقط. أعطِ زين كاش عنوان الإشعارات لهذا الحساب كي تسجّله
تعطيك إياه زين كاش عند فتح الحساب الحقيقي، وينتهي بـ zaincash.iq. اتركه فارغًا لحساب التجربة
بالدينار العراقي فقط ومن دون كسور. صفحة الدفع التي لم تُدفع تُغلق وحدها ولا يمكن إلغاؤها من هنا
اكتب رقم العميل والرمز السري
الحساب الحقيقي يحتاج إلى العنوان الذي أعطتك إياه زين كاش. ينتهي بـ zaincash.iq وليس عنوان التجربة
تعرف زين كاش هذه المفاتيح لكنها لا تسمح لها باستلام المدفوعات وقراءتها وردّها معًا. اطلب من زين كاش السماح بالثلاثة
قبلت زين كاش هذه المفاتيح. لم تُجرَ أي عملية دفع
رفضت زين كاش رقم العميل أو الرمز السري
لم يصل رد واضح من زين كاش. حاول مجددًا بعد دقائق
رقم التاجر (MID)
تجده تحت اسم المستخدم في لوحة Kashier ويبدأ بـ MID
أنشئه من Developers ثم Integrations ثم Secret Keys، مع هذه الصلاحيات: كتابة Payment sessions، وقراءة وكتابة Transactions
مفتاح الدفع (Payment API Key)
يثبت أن الإشعار من Kashier فعلًا. تجده في لوحتها ضمن Integrations
مدة صلاحية طلب InstaPay
اكتب القيمة المذكورة في عقدك مع Kashier، مثل 30. لا تنشر Kashier إن كانت بالدقائق. ومن دونها لا يظهر InstaPay لأحد
حقل رمز QR في InstaPay
اسأل Kashier في أي حقل من ردّها يأتي رمز QR واكتب مساره هنا. ومن دونه لا يُطلب رمز QR، وتعمل الطلبات المرسلة إلى عنوان InstaPay فقط
أسماء شركات التقسيط في صفحة الدفع
كما يسمّيها عقدك، مثل: forsa=forsa, mogo=mogo. اسم valU معروف مسبقًا. والشركة التي لا اسم لها هنا لا تظهر
يعمل InstaPay ومحافظ الهاتف وبساطة والتقسيط بالجنيه المصري فقط. ويجب أن تكون كل طريقة مفعّلة في عقدك مع Kashier.
اكتب رقم التاجر
أحد المفتاحين ناقص أو فيه مسافة. انسخه من جديد
رقم التاجر يختلف عن الرقم الذي فُتح به هذا الحساب
هذا المفتاح السري للبيئة الأخرى. للتجربة مفاتيح وللدفع الفعلي مفاتيح غيرها
قبلت Kashier المفتاح السري. أما رقم التاجر ومفتاح الدفع فتثبتهما أول دفعة.
رفضت Kashier المفتاح السري. تأكد أنه مفعّل، وأن له صلاحية قراءة العمليات، وأن عنوان هذا الخادم مسموح
لم تردّ Kashier. حاول بعد قليل
الدفع عبر AsiaPay
رمز التاجر
رقم التطبيق (App ID)
مفتاح التطبيق (App Key)
سر التطبيق (App Secret)
المفتاح الخاص (Private Key)
يوقّع كل طلب إلى AsiaPay ويتأكد من كل إشعار يصل منها
عنوان الدفع الفعلي
تعطيه AsiaPay مع العقد. يبدأ بـ https وينتهي بـ asiapay.iq. حساب التجربة لا يحتاجه
بالدينار العراقي فقط. ترد AsiaPay المبلغ كاملًا ولا ترد جزءًا منه. وما دامت صفحتها تقبل الدفع فلا تفتح طريقة دفع أخرى للطلب نفسه.
واحدة من القيم الخمس التي أعطتها لك AsiaPay ناقصة
رمز التاجر غير الرمز الذي فُتح به هذا الحساب
اكتب عنوان الدفع الفعلي الذي أعطته لك AsiaPay. عنوان التجربة لا يُقبل هنا
قبلت AsiaPay مفتاح التطبيق وسره. أول دفعة تثبت رمز التاجر ورقم التطبيق والمفتاح الخاص.
رفضت AsiaPay مفتاح التطبيق أو سره
لم ترد AsiaPay. أعد المحاولة بعد قليل
الدفع عبر ويل
مفتاح الربط (API)
تنشئه من لوحة ويل ويُرسل مع كل طلب
سر الإشعارات
أنت تختاره: من 10 إلى 255 حرفًا لا يمكن تخمينها. توقّع به ويل كل إشعار
بالدينار العراقي فقط، دون كسور، وأقل مبلغ 1,000. ويل هي التي تختار طرق الدفع الظاهرة في صفحتها، ولا يستطيع المتجر إخفاء أي منها. إذا كانت إحداها ممنوعة في هذا المتجر فاترك ويل مغلقة.
يعيد المتجر هذا المبلغ إلى العميل عن دفعة تمت عبر ويل، بعد أن وافق المتجر على الاسترداد. رقم هذا الاسترداد هو
مفتاح الربط ناقص
اكتب سرًا للإشعارات من 10 إلى 255 حرفًا
قبلت ويل مفتاح الربط. لكنها لا تذكر هل المفتاح للتجربة أم للدفع الفعلي، وأول دفعة تثبت ذلك.
رفضت ويل مفتاح الربط
لم ترد ويل. أعد المحاولة بعد قليل
لا يوجد في حساب Paymob رقم تكامل لطريقة الدفع هذه بهذه العملة. اكتبه في الحساب أولًا.
الرقم المكتوب هنا لطريقة الدفع هذه يختلف عن الرقم الموجود في حساب Paymob.
لا تقدّم Paymob طريقة الدفع هذه في منطقة هذا الحساب.
ستعرض صفحة Paymob طريقة دفع أغلقها هذا المتجر. افتح طرق الدفع واحدة واحدة بدلًا من الصفحة.
ڤاليو
سهولة
فرصة
تقسيط أمان
كونتكت
موجو (ميد تقسيط)
سيمبل
سيفن
كليفر
حالا
بريميوم
مايلو
أوكتو
ماي فوري تقسيط
إرادة للتمويل
قبل تشغيل المتجر تتأكد تابي من أن سطرها ظاهر تحت كل سعر، في صفحة المنتج وفي السلة، مهما كان المبلغ.
اختر طريقة الدفع، واكتب اسم البرنامج بحروف إنجليزية صغيرة وبدون مسافات
طريقة الدفع هذه لا تتبع أي حساب في هذا المتجر
افتح طريقة الدفع هذه للحساب أولًا
صفحة بوابة الدفع هذه تعرض أيضًا طريقة دفع أغلقها هذا المتجر. اطلب من مزود الخدمة رقم ربط لا يتضمنها
المبلغ المدفوع بهذه الطريقة لا يرجع عن طريق بوابة الدفع. افتح مطالبة ليتابعها موظف
إرجاع المبالغ متوقف لطريقة الدفع هذه
طريقة الدفع هذه متوقفة لهذا الحساب
هذا البرنامج متوقف لهذا الحساب
خطة التقسيط هذه غير متاحة من هذا الحساب لهذا المبلغ
عنوان طلب الدفع أو موافقة العميل غير موجودة
خطة
البنوك وشركات التقسيط
مدفوعات جديدة
الظهور في المنتج والسلة
رقم هذه الطريقة عند المزوّد
طرق الدفع والشركات في هذا السوق
رقم السطر هو مكان الطريقة أمام العميل. ورقم الحساب يحدد من يأخذ الدفعة أولًا: الأصغر قبل الأكبر.
بلا رقم تظهر في مكان بوابتها
لكل سطر ثلاثة مفاتيح مستقلة. إذا أوقفت المدفوعات الجديدة، نستمر في متابعة ما بدأ منها حتى ينتهي.
لم تُضف بنوك أو شركات لهذا الحساب. يفتح الطرق المختارة في «طرق الدفع والقنوات».
الحدود والرقم عند المزوّد
فقط إذا أعطى المزوّد هذه الطريقة رقمًا خاصًا بها
إضافة بنك أو شركة أو خطة
البنك أو الشركة
بحروف إنجليزية صغيرة مثل valu. اكتب البنك برمزه عند المزوّد.
فقط للتحكم في خطة واحدة وحدها
أضفه إلى المسودة متوقفًا
بعد أول سطر هنا لا يفتح الحساب إلا السطور المشغّلة. نضيف سطرًا لكل طريقة مفتوحة الآن حتى لا تُغلق طريقة دون علمك. وإذا حذفت كل السطور، يفتح كل طرقه المختارة من جديد.
لا تظهر في صفحة المنتج ولا في السلة
محفظة بنكية
منفذ Paymob
أمان
بساطة
كونتكت
إي آند موني
إرادة
فوري
فرصة
حالًا
كليفر
تقسيط ماي فوري
مايلو
أوكتو
أورنج كاش
بريميوم
سڤن
سهولة
سمبل
ڤاليو
فودافون كاش
وي باي
الشركة تقرر بعد الطلب.
تدفع اليوم :first، ثم :payments، كل دفعة :amount، والأخيرة :last
تعرف على الخطط عند الدفع
هذه الخطة تختلف عن التي اخترتها قبل ذلك. راجعها قبل أن تدفع.
اطلعت على الخطة الجديدة
ببطاقة بنك. يظهر بعد شركات التقسيط.
الأولى اليوم
حصة المتجر من تكلفة التقسيط
حصة المتجر من تكلفة التقسيط
حصة المتجر من تكلفة التقسيط
دفع العميل مرتين
وصل الدفع بعد إلغاء الطلب
وصل الدفع بعد انتهاء حجز المنتجات
رفضت بوابة الدفع رد المبلغ
مبلغ مستحق للعميل
يجب أن يكون المبلغ أكبر من صفر ولا يزيد على الدفعة.
يوجد مبلغ مستحق مسجل على هذه الدفعة.
أنت تتابع هذا الأمر الآن.
سأتابع هذا الأمر
تم التسجيل، ولم ينتقل أي مبلغ.
بوابة الدفع لا تستطيع رد هذا المبلغ
سجل المبلغ المستحق للعميل. يبقى مفتوحا حتى يتفق شخصان، ولا ينتقل أي مبلغ من هنا.
سجل المبلغ
البنك أو شركة التقسيط
هذا البنك أو شركة التقسيط فقط
الاسم المختصر بحروف إنجليزية، مثل valu
منها حصة المتجر من التقسيط
تقرير بوابات الدفع
ما دفعه العملاء وما رد إليهم وما أخذته البوابات وما وصل فعلا
عرض حسب
حسب المتجر
حسب الشركة
حسب حساب التاجر
حسب بوابة الدفع
حسب طريقة الدفع
حسب البنك أو شركة التقسيط
حسب الشهر
المحاولات
المدفوعة
الرسوم وضريبتها
غير متطابقة
دفعات لم تعرف رسومها أو مبلغها بعد
الرسوم هي رقم بوابة الدفع إن ورد في كشفها، وإلا فالرقم المتوقع.
المحصل
التقرير
رد للعملاء
لم يصل بعد
رقم المتجر (Store ID)
يعطيك إياه FastPay مع كلمة مرور المتجر
كلمة مرور المتجر
تبقى على الخادم، ولا تصل إلى التطبيق أو المتصفح أبدًا
عنوان الخدمة
اكتب العنوان المذكور في عقدك مع FastPay. عنوان التجربة غير عنوان الدفع الحقيقي
المفتاح السري لإعادة المال
تجده في Store Details في لوحة التاجر لدى FastPay. من دونه لا يُعاد أي مبلغ من هنا
بالدينار العراقي فقط، ومن دون كسور. يُعاد مال الدفعة من هنا مرة واحدة، كله أو جزء منه، وما بعد ذلك يتم من لوحة FastPay.
رقم المتجر أو كلمة مروره غير مكتوب
رقم المتجر يختلف عن الرقم الذي فُتح به هذا الحساب
هذا ليس عنوان https تابعًا لـ FastPay
هذا العنوان للبيئة الأخرى: للتجربة عنوان وللدفع الحقيقي عنوان آخر
قبل FastPay رقم المتجر وكلمة مروره. وأول دفعة تثبت الباقي.
رفض FastPay رقم المتجر أو كلمة مروره. انسخهما من جديد
لم يرد FastPay. حاول مرة أخرى بعد قليل
المصرف العراقي الأول (FIB)
المصرف العراقي الأول (FIB)
معرّف العميل (Client ID)
يعطيك إياه المصرف مع المفتاح السري
المفتاح السري (Client secret)
يبقى على الخادم، ولا يصل إلى التطبيق أو المتصفح أبدًا
عنوان الخدمة
يلزم للدفع الحقيقي فقط: اكتب العنوان المذكور في عقدك مع المصرف. وللتجربة اتركه فارغًا
المدة التي يمكن فيها إعادة الدفعة
كما في عقدك: P7D تعني سبعة أيام، وPT48H تعني 48 ساعة. يُبلَّغ المصرف بها عند إنشاء الدفعة، فالدفعة التي أُنشئت من دونها لا يمكن إعادتها من هنا
بالدينار العراقي فقط، ومن دون كسور. تُعاد الدفعة كاملة، وفقط إذا كان عقدك مع المصرف يسمح بذلك.
معرّف العميل أو المفتاح السري غير مكتوب
معرّف العميل يختلف عن الذي فُتح به هذا الحساب
اكتب عنوان الخدمة للدفع الحقيقي
هذا ليس عنوان https تابعًا للمصرف العراقي الأول
هذا العنوان للبيئة الأخرى: للتجربة عنوان وللدفع الحقيقي عنوان آخر
مدة إعادة الدفعة مكتوبة بشكل خاطئ. اكتبها مثل P7D أو PT48H
قبل المصرف المفاتيح. وأول دفعة تثبت الباقي.
رفض المصرف معرّف العميل أو المفتاح السري. انسخهما من جديد
لم يرد المصرف. حاول مرة أخرى بعد قليل
كي كارد
زين كاش
فاست باي
المصرف العراقي الأول
آسيا باي
افتح تطبيق FIB
افتح تطبيق FIB للأعمال
افتح تطبيق FIB للشركات
أو اكتب هذا الرمز في التطبيق
لا يمكن إلغاء هذا الرقم. إذا اخترته، فلن تستطيع الدفع بطريقة أخرى حتى تنتهي مدته
لا أحد يستطيع إلغاء هذا الرقم لدى بوابة الدفع. إذا سمحت للعميل بالدفع بطريقة أخرى، فقد يدفع مرتين. اكتب السبب
مبالغ تُرد يدويًا
لا يُرسل شيء من هنا. أعد المال أولًا، ثم سجّل ذلك.
سبب الانتظار
البوابة لا تستطيع رد هذا المبلغ
لم تخبرنا البوابة هل ردّت المبلغ
سجّل ما حدث
هل استلم العميل هذا المبلغ؟
نعم، وصل المبلغ إلى العميل
لا، وأغلق هذا الطلب
اختر هل استلم العميل المبلغ.
ما يثبت ذلك، مثل رقم التحويل
لا توجد مبالغ تنتظر الرد
يظهر هنا كل مبلغ لا تستطيع البوابة إتمام رده.
أُغلق هذا الطلب وسُجّل.
ردّت البوابة الآن، فلم نحتج إلى تسجيل شيء.
ينتظر الموافقة
سُجّلت الورقة وهي تنتظر الموافقة.
المزوّد هو من يختار طرق الدفع داخل صفحته.
إن أراد العميل طريقة أخرى
ينتظر حتى تنتهي صلاحية هذا الرقم، لأن لا أحد يستطيع إلغاءه
بلا رد من البوابة
أرقام لم يدفعها العملاء بعد
ينتظر العميل
يمكن دفعه حتى
اسمح للعميل بالدفع بطريقة أخرى
لا يوجد رقم دفع لم يُدفع بعد
يظهر هنا كل رمز أو طلب دفع ما زال العميل يستطيع دفعه
كلمة مرور الواجهة البرمجية
عنوان عقد المزوّد ناقص
عنوان MTN من العقد ناقص. يُضاف إلى قائمة المتجر قبل فحص الحساب.
هذا ليس عنوانًا لـ MTN يعرفه المتجر
اختر خطة السداد
نسأل الشركة عن خططها
الخطة التي اخترتها لم تعد متاحة. راجع الخطط واختر من جديد.
اطّلعت على هذه الخطة بجانب السعر
الخطة التي اطّلعت عليها بجانب السعر غير متاحة لهذا المبلغ. اختر واحدة من هذه الخطط.
أعادت بوابة الدفع هذا المبلغ
لا تستطيع بوابة الدفع إعادة هذا المبلغ بنفسها، فصار مهمة لموظف في قائمة المبالغ التي تُعاد يدويًا. لم يُرسل شيء بعد
رفضت بوابة الدفع إعادة هذا المبلغ، ولم يُرسل شيء. يمكن المحاولة مرة أخرى
استلمت بوابة الدفع طلب إعادة المبلغ ولم تنهه بعد. اضغط لاحقًا لمعرفة النتيجة، ولن يُرسل مرتين
لا يُعرف بعد هل أعادت بوابة الدفع هذا المبلغ، ولن يُرسل مرتين. إن لم يصل جوابها، يؤكد موظف ما حدث من قائمة المبالغ التي تُعاد يدويًا
تعذر تحديد ما يقابل هذا المبلغ من الدفعة الأصلية، فلم يُرسل شيء
أُعيد هذا المبلغ من قبل
هذا المبلغ في طريقه إلى العميل عبر بوابة الدفع، فلا يمكن اختيار طريقة أخرى أو رفض الطلب
دُفع هذا الطلب عبر المنصة، لذلك تعيد المنصة وحدها مبلغه
إذا اخترت الإعادة بطريقة الدفع نفسها، تُرسل بوابة الدفع المبلغ إلى العميل عند الضغط على الزر
إذا اخترت الدفع الرقمي، تُرسل البوابة التي استلمت المبلغ المال إلى العميل عند الضغط على الزر
حسابات الموردين
ما علينا لكل مورد، وما لنا عنده، وما نطالبه به. لا يُخصم أحدها من الآخر.
أضف فاتورة
احفظها كما كتبها المورد. لا تُحسب في التكاليف حتى تُعتمد.
أضف إشعارهم الدائن
اعتُمدت الاتفاقية
حُفظت الاتفاقية مسودةً
أُلغيت الاتفاقية
الاتفاقيات مع الموردين
هل يشتري المتجر البضاعة ويبيعها، أم يكون وسيطًا بعمولة فقط.
كل ما بقي
المبلغ غير معروف
الاعتماد يُدخل السطور الموزعة في التكاليف، ولا يدفع شيئًا.
طالِب به
الفاتورة التي يرسلها المورد
الفاتورة التي يصححها
للإشعار الدائن فقط: رقم تلك الفاتورة في هذه اللوحة.
رسوم
وُزّع السطر
فاتورة المورد
النوع يجب أن يكون goods أو shipping أو fee
يجب أن يحمل الصف الأول أسماء الأعمدة، ومنها amount أو unit_price
لا مبلغ فيه ولا سعر
رقم غير مكتوب بصيغة بسيطة مثل 1234.50
الملف غير محفوظ بترميز UTF-8
نص أطول من اللازم
السطور أكثر من 500
الضريبة تكلفة علينا
الضريبة ليست تكلفة علينا
لم يُقرَّر بعد
اعتُمدت الفاتورة
حُفظت الفاتورة
فواتير الموردين
فواتير الموردين الذين يرسلون البضاعة إلى العملاء مباشرة، وإشعاراتهم الدائنة.
أُقفلت الدفاتر حتى هذا اليوم
ألغِ الطلب
بعد إرسال الطلب إلى المورد، لا تُلغى القطع إلا بموافقته.
مطالبة على المورد
حُسب ثم أُلغي
سعر خاطئ
أرجعه العميل
وصل أقل مما حُسب
تنازلنا عنها
سُدّد بعضها
سُوّيت
تنازلنا عن المطالبة
فُتحت المطالبة
مطالبات بلا مبلغ
أقفل الدفاتر
الدفاتر المقفلة
تكاليف الأيام المقفلة لا تتغير. والفاتورة التي تصل بعدها تُسجل في الأيام المفتوحة.
مقفلة حتى
قناة البيع
المورد
ما حُصّل من العميل
منفصل عما علينا للمورد.
أُخذ من العميل
سُلّم إلينا
حُفظ التحصيل
تكلفة القطعة
حُفظت التكلفة
بلد المتجر
عمولة صانع المحتوى
سُلّم إلى العميل
رجع إلى المورد
أرسله المورد
حُفظ. لم يتغير مخزوننا.
قبله المورد
لم يُرسل بعد
أُرسل إلى المورد
في الطريق إلى العميل
ينتظر أن يرسله Odoo
حسابات الموردين
سجّل ما دُفع للموردين، وما استُعمل منه، وما عليهم لنا. لا يدفع لأحد.
فواتير الموردين
فاتورة المورد بعد اعتمادها تصير تكلفة السطور التي تخصها.
قراءة شحنات خدمات الموردين
الشحنة التي تستلمها خدمة المورد تكتب الطلب ورقمه ورقم تتبعه بنفسها.
يجوز أن يرسل Odoo الطلب
يمكن عندها أن تنص الاتفاقية على أن Odoo هو من يطلب من المورد لا المتجر. الطلب من جهة واحدة فقط.
بضاعة يرسلها الموردون
حدد لكل سطر من البيع مصدر بضاعته، مع طلب واحد لكل مورد. المفاتيح الأخرى تحتاج هذا المفتاح.
وزّع
حدد الطلب الذي يخصه كل سطر. لا يمكن أن تزيد الأجزاء على السطر.
وزّع بحسب تكلفة البضاعة
فاتورة المورد الذي أرسل البضاعة
تكلفة تقديرية بانتظار فاتورة المورد
كل القنوات
كل الشركات
كل الحالات
كل الموردين
في كل مكان
ملف الفاتورة
يُحفظ بشكل خاص مع الفاتورة. وتُقرأ السطور من ملف CSV.
الصف الأول يحمل أسماء الأعمدة
من وإلى
تنازل عنها
بضاعة يرسلها الموردون
البضاعة التي تذهب من المورد إلى العميل مباشرة لا تدخل مخزوننا أبدًا.
بضاعتنا في مستودع القناة
بضاعتنا، تجهزها وترسلها شركة أخرى
بضاعتنا في مخزن شركة أخرى
مستودعنا
من المورد مباشرة
لم يُحدَّد بعد
بائع في السوق
يرسل Odoo هذا الطلب، أو تنطبق اتفاقيتان معًا
ضمن التكاليف
إشعار دائن من مورد يرسل إلى العملاء
فاتورة مورد يرسل إلى العملاء
احفظ الفاتورة
نوع البيع
سطر من طلب
مصدر بضاعة كل سطر، وما يبقى منه ربحًا.
سطور رُبطت برقمها:
انظر وقرر
أبطلها
الهامش، ما زال تقديريًا
الهامش غير معروف بعد
سجّله مرسلًا
لا يوجد سعر صرف معروف لذلك اليوم
لم يُطلب من المورد بعد
ما دُفع لهم
اكتب ما دُفع فعلًا. هذه الصفحة لا تدفع شيئًا. تعبئة المحفظة ليست تكلفة، واستعمالها لفاتورة هو السداد.
استُعمل للفاتورة
اتفاقية جديدة
تبقى مسودة حتى يعتمدها شخص آخر، ولا تُعدَّل بعد ذلك.
لا حركة في حسابات الموردين بعد
يظهر الحساب مع أول فاتورة معتمدة أو دفعة أو مطالبة.
لا اتفاقيات بعد
لا يأتي سطر من المورد مباشرة إلا بعد اعتماد اتفاقية معه.
لا فواتير موردين هنا
حتى تصل الفاتورة تبقى تكلفة البضاعة تقديرية.
لا طلبات للموردين هنا
افتح بيعًا، وحدد السطور التي يرسلها المورد، ثم جهّز الطلبات.
لا يوجد بيع بهذا الرقم
بلا مورد
لم يوزَّع بعد
لم يُستخدم بعد
لم يُرسل شيء بعد
الرقم عند المورد
رقم المستند
فقط حين يكون المتجر وسيطًا
افتح بيعًا
افتح حساب مورد
افتح البيع
طلب من قناة بيع
طلب من المتجر
عمولتنا
رقمنا أو رقمهم أو رقم التتبع
يُدفع قبل
جهّز الطلبات
سجّل مبلغًا مدفوعًا
يرسل Odoo الطلب
يرسل المتجر الطلب
حُفظ قبول المورد
سُجّل الطلب مرسلًا
طلبات الموردين
طلب واحد لكل مورد في البيع، من الطلب حتى التسليم.
الطلبات جاهزة
احفظها مسودة
خدمة الشحن التي ترسل عنهم
حُفظ مصدر البضاعة
فاتورة مورد
إشعار دائن من مورد
دفعة مقدمة
تعبئة محفظة عندهم
موردون لم يُطلب منهم بعد
اترك التكلفة فارغة إن لم تُعرف: تبقى غير معروفة ولا تُحسب صفرًا.
أُلغيت هذه الاتفاقية. اكتب اتفاقية جديدة.
توجد اتفاقية معتمدة أخرى تنص على غير ذلك للمكان والأيام نفسها.
هذا الطلب مرتبط بشحنة أخرى.
يجب أن يعتمد شخص آخر ما كتبته.
مجموع السطور لا يساوي إجمالي الفاتورة.
تحتاج الفاتورة إلى سطر واحد على الأقل.
هذه الفاتورة مبطلة.
السعر والكمية والخصم لا تعطي مبلغ السطر.
السطر بضاعة أو شحن أو رسوم.
سطر بلا مبلغ ولا سعر.
فواتير الموردين متوقفة.
الدفاتر مقفلة أصلًا حتى يوم أبعد.
هذه المطالبة مغلقة.
الوساطة تحتاج عمولة بين 0 و100 بالمئة.
لا توجد لهذا المورد فاتورة كهذه لتصحيحها.
اذكر ما حدث وعدد القطع ورقم المستند.
تنتهي الاتفاقية قبل أن تبدأ.
لا يمكن أن يكون الرقم هنا أقل من صفر.
المتجر وسيط في هذه البضاعة فقط، ففاتورتها ليست علينا.
اذكر عدد قطع البضاعة في هذا الجزء.
ذلك السطر يخص شركة أخرى من شركاتنا.
ذلك السطر طُلب من مورد آخر.
هذا السطر لم يعد موجودًا.
اذكر سبب المبلغ، وقيمة أكبر من صفر، ورقم المستند.
هذا المبلغ وهذه الفاتورة من حسابين مختلفين.
سيُحسب عدد قطع أكبر مما طُلب.
سيُرد أكثر مما حُسب.
هذا أكثر مما بقي.
هذا أكثر مما بقي للسداد.
ستزيد الأجزاء على سطر الفاتورة.
ما لنا عند المورد أقل من ذلك.
سيُسلَّم أكثر مما حُصّل.
لا توجد قطع بهذا العدد في هذا السطر.
لا توجد اتفاقية معتمدة مع هذا المورد تشمل هذا البيع.
الطلب ليس في هذه المرحلة.
لا يجوز أن يرسل Odoo الطلبات ومفتاحه متوقف.
يرسل Odoo هذا الطلب، فلا يرسله المتجر أيضًا.
هذا الجزء ضمن التكاليف أصلًا. يُصحَّح بإشعار دائن.
اذكر السبب.
رقم المستند هذا محفوظ بمبلغ آخر.
هذه الحوالة محفوظة لهذا المورّد بنوع آخر. الحوالة الواحدة تُحسب مرة واحدة.
حدد هل يشتري المتجر ويبيع، أم هو وسيط فقط.
أُلغي هذا البيع.
طُلب من المورد بالفعل. لا تُلغِ إلا بعد موافقته.
اكتب الرقم الذي أعطاه المورد.
اختر أحد موردينا.
طُلب هذا السطر من المورد بالفعل.
حدد ما تعنيه ضريبة هذه الفاتورة لنا.
تنطبق اتفاقيتان على هذا البيع بالتساوي. ألغِ إحداهما.
المتجر يشتري ويبيع
المتجر وسيط فقط
هذا متوقف
حُفظت المفاتيح
حُفظ قرار الضريبة
وصلت الفاتورة
قبِل المورد
وافق المورد
هذه التكلفة من المورد
طُلب من المورد
اضغط بعد أن ترسل الطلب. هذه الصفحة لا ترسل رسالة.
ضريبة هذه الفاتورة
حتى يقرر شخص هل الضريبة تكلفة علينا، تبقى التكلفة تقديرية.
لنا عندهم
لا شيء عليهم لنا
هذا السطر غير مرتبط بطلب بعد
كما كُتب في الفاتورة. يجب أن يساويه مجموع السطور.
حرفان، أو اتركه فارغًا لكل البلدان
استعمله لفاتورة
نطالبهم به
علينا لهم
سبب المبلغ
دور المتجر
ما عليهم لنا
تبقى مفتوحة حتى يصل إشعارهم الدائن، وليست مالًا قبل ذلك.
أين تسري
مصدر البضاعة
من يرسل الطلب
من أخذ المال
سبب المطالبة
أودو يحسب مخزون هذا المنتج. غيّره هناك.
بيع مؤكد في أودو أُلغي هنا
بيع مؤكد في أودو تغيّر هنا
يُعمل بالرقم لمدة
يؤكده موظف في أودو
يقرر موظف
بيع لم تُسجل ضريبته
الأسواق تعطي مبلغ الضريبة ولا تذكر نوعها. اسأل المحاسب.
متاجر أخرى تبيع هذه القطع أيضًا. اجعل أودو يحجز القطع لمن يدفع، واختر نوع التسليم ومكان العملاء.
مبالغ البيع
يجب أن يساوي المجموع في أودو ما يدفعه العميل هنا. البيع المختلف لا يُؤكد.
أُنشئ طلب من هذا البيع.
رف آخر يبيع من هذا المكان في أودو. يجب أن يسأل كلاهما أودو قبل أن يدفع العميل.
فور تقديم الطلب
في متاجر أخرى أيضًا
في هذا المتجر فقط
يُلغى في أودو ويُكتب من جديد
يُلغى في أودو أيضًا
أعد الحساب إلى المتجر أولًا، ثم غيّر الرف.
الربط مع أودو
جهة اتصال للضيوف
رقم جهة الاتصال في أودو التي تُكتب عليها الطلبات بلا حساب.
جهة اتصال للأسواق
تالف أو لم يُفحص
الأيام الباقية قبل انتهاء الصلاحية
لا تُباع دفعة بقي لها أقل من ذلك.
التسليمات في أودو
ما قاله أودو عن البضاعة الخارجة والراجعة. حالة الطلب لا تتغير بذلك.
الحقل الذي فيه العلامة
الاسم التقني لحقل في بيع أودو يقول من أي متجر هو.
أرقام قديمة
متاح للبيع
إعادة الحساب إلى المتجر
تعود لهذا الرف أرقام ما قبل الفتح. عُدّ البضاعة بعد ذلك.
بضاعة رجعت
بضاعة خارجة
وصل الرقم في
الفرق المقبول بين المجموعين
للتقريب فقط، مثل 0.005. الفارغ يعني لا فرق.
كيف يُبلَّغ أودو بالمبيعات
ما لا يُقرَّر هنا يبقى بيد الموظف. الحفظ لا يشغّل شيئًا.
في أودو
تُرك كما هو.
محجوز لعملاء يدفعون الآن
نوع التسليم في أودو
نوع الاستلام في أودو
اجعل أودو يحسب هذا الرف
من الآن لا يكتب أحد مخزون هذه المنتجات هنا. تأكد أولًا أن أرقام أودو صحيحة.
مخزون المنتجات المربوطة بأودو يأتي منه. والباقي يبقى كما هو.
أطول عمر للرقم
لا يُباع من رقم أقدم من ذلك.
صار طلبًا
أنشئ طلبًا منه
إنشاء الطلبات من المبيعات المعلَّمة تلقائيًا
عند الإيقاف ينتظر كل بيع في «الموضوع جانبًا» حتى يقرر موظف.
علامة هذا المتجر
حدد أولًا من يقوم بكل خطوة.
لا يوجد ربط مع أودو بعد
اربط أودو واختر شركته أولًا.
لم يصل خبر أي تسليم
تظهر التسليمات هنا عندما يبلغنا أودو بها.
لا يوجد منتج في هذا الرف مربوط بأودو بعد.
لا يوجد رف للمتجر بعد
رفوف شركات الشحن والأسواق تحسبها هي ولا تظهر هنا.
لم يُقرَّر
لم يصل بعد
لا يُباع
لم يصل خبر عن هذا الرف بعد
تُقرأ أرقام أودو كل عشر دقائق.
لا يوجد شيء موضوع جانبًا
ما لا يتفق بين المتجر وأودو يظهر هنا مع سببه.
الرقم في أودو
رقم طلب أو تسليم أو شحنة
رقم الضريبة في أودو
أودو
أودو يحسب من الآن
أودو يحسب هذا الرف
أودو يحسب هذا الرف الآن.
ملغى
ينتظر البضاعة
لم يجب أودو كما يلزم. لم يتغير شيء.
لا توجد في أودو جهة اتصال بهذا الرقم في هذه الشركة.
البيع بدأ في أودو وينتظر قرارًا
أُلغي هنا بعد خروج البضاعة
ملغى هنا وما زال مؤكدًا في أودو
ملغى في أودو وما زال مفتوحًا هنا
تغيّر هنا بعد خروج البضاعة
تغيّر هنا بعد إصدار الفاتورة
تغيّر هنا بعد تأكيده في أودو
العملة مختلفة
العميل غير مربوط بأودو
تم البت في هذا من قبل
خرجت البضاعة هنا، وفي أودو كمية أقل
خرجت البضاعة في أودو، والطلب ملغى هنا
سطر بلا منتج
لم تُختر خدمة الخصومات
البيع بلا بضاعة
لم يُختر نوع الاستلام لهذا الرف
لم يُختر مكان العملاء لهذا الرف
الربط لا يذكر أي بلد
لم تُختر جهة الاتصال لهذا النوع من البيع
لم يُختر مكان البضاعة التالفة
لم تُختر خدمة التوصيل
لم يستطع أودو حجز كل القطع
لم يعد البيع مؤكدًا بعلامة هذا المتجر
منتج ليس على رف يحسبه أودو
كمية ليست بقطع كاملة
لا يعرف أودو تسليمًا يمكن أن ترجع منه هذه البضاعة
البيع يحمل رقمنا وغير مربوط بطلب
منتج غير مربوط بأودو
استُلم في أودو مع أن المتجر هو من يستلم المرتجعات
تعذر استلام المرتجع هنا
رجعت البضاعة إلى مكان ليس من رفوفنا
رجعت بضاعة في أودو ولا يوجد مرتجع مفتوح هنا
أُرسل هنا وفي أودو معًا
لم تُسجل ضريبة البيع
الضريبة غير مربوطة بأودو
المجموعان مختلفان
أوقفه الربط
بعد الدفع
مسؤول واحد لكل خطوة
ما يفعله طرف يسمع به الآخر فقط. لا يُحسب شيء ولا يُرسل مرتين.
فُتح في
مكان العملاء في أودو
مكان البضاعة التالفة في أودو
البضاعة هناك لا تُباع أبدًا، حتى لو كان المكان داخل الرف.
مكان البضاعة في أودو
مُجهَّز وغير مفتوح
قائمة الأسعار في أودو
اقرأ الأسماء من أودو
قراءة المخزون من أودو غير مشغّلة.
مبيعات الصندوق
لا يوجد هذا الحقل في مبيعات أودو.
مبيعات البائعين
مبيعات الأسواق الإلكترونية
فريق المبيعات في أودو
مبيعات تبدأ في أودو
لا يُنظر إلا في بيع عليه علامة هذا المتجر. وبلا علامة لا يُنظر في أي بيع.
حدد أولًا أطول عمر للرقم.
حدد أولًا أن أودو هو من يحسب قطع هذا الرف.
نبيع ونترك بعض القطع
خدمة التوصيل
خدمة الخصومات
خدمة في أودو يُكتب الخصم في سطرها، فيبقى سعر البضاعة كما كان.
موضوع جانبًا
ما لا يتفق عليه المتجر وأودو. لا يحدث له شيء حتى يقرر موظف.
غيّر شخص آخر هذا في الأثناء. راجعه ثم احفظ.
بقي أن يُقرَّر
المخزون والطلبات مع أودو
من يحسب كل رف، ومن يقوم بكل خطوة من بيعه.
يُكتب بضريبة من أودو
يُكتب بلا ضريبة
هذا الربط مع أودو غير معروف.
لا يدفع العميل حتى يجيب
مراحل البيع
التأكيد يحجز البضاعة في أودو.
قُرئت الأسماء من أودو.
الباقي يُرسل لاحقًا
حُفظت إعدادات المبيعات.
الرف في أودو
اضغط «اقرأ الأسماء من أودو» لتختار بالاسم.
يُحسب الرف كما كان من قبل.
حُفظ الرف.
المتجر يحسب من جديد
المتجر يحسب هذا الرف
تُباع هذه القطع
هذا القسم غير مثبت بعد
جداوله غير موجودة. اطلب ممن يدير الخادم تشغيل التحديثات.
شركة شحن أو سوق يحسب هذا الرف بالفعل.
هذا الرف يتبع بلدًا غير بلد الربط.
قديم، لا يُباع
القطع التي تُترك
ينتظر قرارًا
المستودع في أودو
ما على الرف
متى يُؤكد البيع في أودو
قبل التأكيد تستطيع المتاجر الأخرى بيع القطع نفسها.
عندما لا يجيب أودو
يخص القطع التي تبيعها متاجر أخرى أيضًا فقط.
أين يُكتب البيع
أي مبيعات أخرى يُبلَّغ بها
طلبات المتجر نفسه يُبلَّغ بها دائمًا بعد تشغيل المبيعات.
من يحسب القطع
من يبيع هذه القطع أيضًا
إذا باعتها متاجر أخرى أيضًا، يُطلب من أودو حجزها قبل أن يدفع العميل.
من يحجز القطع لعميل يدفع
من يستلم البضاعة الراجعة
من يرسل البضاعة
طلبات هذا البلد لا تُسجَّل هنا بعد
سطور جديدة
سطور موجودة من قبل
سطور صار لها اسم
اعتُمد هذا الكشف
لا توجد دفعة بهذا المرجع
اكتب العملة بحروفها الثلاثة
هذه السطور نفسها أُخذت من قبل من ملف باسم
هذا الحساب البنكي لشركة أو دولة أخرى
أُلغيت هذه الدفعة أو فشلت
لم يبقَ في هذا السطر هذا المبلغ
في العملة الواحدة، المسدَّد هو ما وصل مع ما أخذه البنك
هذا أكثر مما بقي مفتوحًا من الدفعة
لا يوجد سعر صرف بين العملتين. اكتبه.
لا يوجد ما يُقرَّر في هذا السطر
هذان السطران لا يلغي أحدهما الآخر
لا يوجد في الملف سطر بأسماء الأعمدة المطلوبة. اكتب أسماءها كما يسميها المصدر.
هذه السطور ليست بعملة هذا الحساب
لم يعد هذا الملف محفوظًا. اختره من جديد.
تحتاج الدفعة إلى مرجعها ومبلغ أكبر من الصفر
هذه الدفعة مسجلة من قبل
هذه الدفعة لا تخص ذلك الكشف
لم يبقَ في الدفعة هذا المبلغ
المستحق في الكشف أقل من هذا المبلغ
وصل إلى البنك مال من هذه الدفعة
هذا النوع من الكشوف لا يصدر عن ذلك الحساب
هذا المصدر موجود من قبل
كل سطور هذا الملف أُخذت من قبل
يوجد كشف بهذا الرقم. تراجع عنه أولًا.
هذا الكشف معتمد ويبقى كما هو
سمِّ أولًا ما وُضع جانبًا، وراجع الفرق مع الورقة
وصل إلى البنك مال من هذا الكشف
لا يُظهر الملف هل تُكتب الرسوم بإشارة سالبة أم بدونها. حدّد ذلك في إعدادات هذا المصدر.
ليس واضحًا أي يوم تقصده هذه السطور
لا يذكر الملف رقم الكشف. اكتب رقمه.
من القناة نفسها
فقط إذا لم يذكره الملف
الإجمالي في الورقة
تُقارن السطور به
مرجع الدفعة
أسماء الأعمدة عند هذا المصدر
كل مبلغ يُستخدم مرة واحدة
سطور البنك
أحضر ملف البنك
ملف البنك
الأيام التي يغطيها الملف، حتى التي بلا سطور
خذ السطور
لم يُقرأ منه أي سطر بعد
ما كتبه البنك
سدّد
قد يكون مكررًا
استرده البنك
رسوم البنك
فرق الصرف
ماذا سدّد هذا السطر؟
وصل اليوم والمبلغ نفسهما من طريق آخر أيضًا. هل هو سطر واحد أم اثنان؟
هو نفسه مكرر
لا توجد دفعة مفتوحة توافق نصه أو مبلغه
السطر يذكرها
المبلغ وحده متطابق. راجعها أولًا.
ما أخذه البنك
فقط ما يذكره البنك نفسه
المسدَّد من الدفعة بعملتها
تركه فارغًا يعني كل المتبقي
سعر الصرف
تركه فارغًا يأخذ سعر المتجر اليوم ويثبّته
يوم السعر
سدّد هذه
رسم يخص أي كشف؟
الرسم
كان هذا الرسم
أو أنه يلغي سطرًا سابقًا
أحدهما يلغي الآخر
الملفات المأخوذة
هي وحدها تثبت وصول المال
ما على القنوات
أضف حسابًا بنكيًا
آخر أربع خانات منه
لا تكتب الرقم كاملًا هنا
أضف الحساب
مقروء حتى
لا يوجد حساب بنكي بعد
من كل كشف إلى سطره في البنك
أضف مصدرًا
نوع الكشف
حساب القناة
يأتي معه بدولته وشركته
يدفع إلى حساب
لم يُحدد بعد
أيام وصول الدفعة
كيف يكتب ما يخصمه
يظهر من الملف
بإشارة سالبة
بدون إشارة سالبة
أضف المصدر
لا يوجد كشف بعد، فلا يُعرف شيء
مستحق ولم يظهر في البنك
محتجز
الكشوف حتى
كشوف تنتظر قرارًا
لا يوجد مصدر للكشوف بعد
أضف سوقًا أو بوابة دفع أو شركة شحن، وأحضر أول ملف لها
لم يُسجَّل شيء بعد
خذ هذا الكشف
جانبًا حتى يُسمّى
المستحق في الكشف
بنود لم تُسمَّ بعد
بعد أخذ الملف تحدد معناها، ويُحفظ جوابك للملفات القادمة.
أي عمود أُخذ لأي شيء
أعمدة لم يُقرأ منها شيء
صحّح ثم اقرأ الملف من جديد
ملف الكشف
ترى ما فيه قبل تسجيل أي شيء
عاينه أولًا
لم تُقارن أعمدة هذا القالب بملف حقيقي بعد. راجعها في المعاينة.
تسويات أرسلتها القناة بنفسها
أنشئ كشفها
دفعات أعلن عنها
لم تُسجَّل أي دفعة بعد
الرصيد في البداية
اعتمد هذا الكشف
الدفعة لعدة كشوف ووصل بعضها فقط، فلا يُعرف نصيب هذا الكشف
اعتُمد في
من البيع إلى البنك
الورقة تذكر إجماليًا آخر
ما هذه البنود؟
لا تدخل تحت أي بند حتى تسمّيها، ويُحفظ جوابك لهذا المصدر.
هل هذه هي نفسها في كشف آخر؟
كل رسم ومن يذكره
قد يذكر الرسم الواحد أكثر من جهة، ويُحسب مرة واحدة.
يُحسب مرة
عن الفترة
بينها فرق
دفعات هذا الكشف
سجّل دفعة
منه لهذا الكشف
تركه فارغًا يعني كله
يوم الإعلان عنها
الدفعة مسجلة من قبل: اجعل هذا المبلغ منها هنا
المستندات في Odoo
العمل مع Odoo غير مفعّل للتسويات
لا يوجد مستند مرتبط به
سطور الكشف
من يشحن
لم يُذكر من يتحمله
ضريبة البيع
شحن دفعه العميل
نقد محصَّل عند الباب
مبالغ مردودة للعملاء
رسوم تحصيل
رسوم تقسيط
رسوم شحن
تجهيز وشحن من القناة
رسوم تغليف
رسوم تخزين
سحب المخزون أو إتلافه
رسوم المرتجعات
اشتراك
إعلانات
غرامة
ضريبة الرسوم
ضريبة مستقطعة
تعويض
دفعة متنازع عليها
رصيد سابق
مبلغ محتجز
إفراج عن محتجز
حوالة إلى المتجر
الرسوم
ضرائب الكشف
تصحيحات
بوابات الدفع
شركات الشحن
تقرير تسوية أمازون
كشف حساب ترينديول
تقرير تفاصيل كشف نون
كشف بوابة دفع
كشف شركة شحن
كشف سوق آخر
بيان السطر
بيان السطر، عمود ثانٍ
بيان السطر، عمود ثالث
صافي السطر
أول يوم في الفترة
آخر يوم في الفترة
يوم الدفعة
إجمالي الكشف
مرجع الدفعة
يوم السطر
رقم الشحنة أو التتبع
رقم الصنف أو العملية
من يشحنه
من يتحمل الخصم
دائن
ضريبة داخل المبلغ
خصم تتحمله القناة
يوم القيد
تاريخ الاستحقاق
بيان البنك
رسوم أخذها البنك
عملة الإرسال
المبلغ المرسل
حالة السطر
وصل كله
السطور متوافقة والبنك يُظهر المبلغ كله.
وصل بفرق أقل من أصغر وحدة
الفرق أصغر من أصغر وحدة في العملة.
وصل بعضه
يبقى الباقي مفتوحًا حتى يظهر في البنك.
بانتظار الحوالة
المبلغ مستحق ولم يصل بعد.
غير موجود هنا
موجود عند الطرف الآخر وليس في المتجر.
غير موجود في Odoo
موجود في المتجر وليس في Odoo.
سجلان لشيء واحد.
يحتاج إلى قرار
يوجد سطر بلا اسم أو قد يكون مكررًا، أو يختلف الإجمالي عن الورقة.
لا دليل على وصوله
لم تُقرأ سطور البنك لهذه الأيام، فلا يمكن القول إنه وصل أو لم يصل.
لا شيء للمقارنة
لا تتحرك أموال هنا.
متصل
أجابت القناة، ونجحت آخر قراءة لأموالها.
جاهز للتجربة
الطريق جاهز، لكن لم تنجح قراءة هذا الحساب بعد.
بالملفات
تأتي كشوفه ملفاتٍ يحضرها موظف.
القناة نفسها
فاتورة الرسوم
تتحمله القناة
يتحمله المتجر
القناة
أُعلن دفعه
وصل إلى البنك
باقٍ عند القناة
كشف سوق أو بوابة دفع أو شركة شحن
سطور يعطيها البنك لحساب واحد
حفظ كشوف الأسواق وبوابات الدفع وشركات الشحن
صفحة بجانب المحاسبة تأخذ ملفاتها وتعرض المستحق والمحتجز والمدفوع. لا تحرّك أي مال.
مقارنة سطور البنك بالدفعات
سطر البنك وحده يثبت وصول الدفعة. يعمل مع المفتاح السابق.
احتساب رسوم الكشف المعتمد ضمن التكاليف
فقط عندما لا ترسل القناة رسومها بنفسها، حتى لا يُحسب رسم مرتين
سمِّه
حصة شركة أخرى تنتظر فاتورة بين الشركتين بعد الموافقة، ولا ينتقل شيء قبلها.
صورة أو ملف PDF
إضافة عقد
إضافة ورقة
إضافة حصة
إضافة مصروف
اكتب ما تقوله الورقة، ثم حدد من يتحمل المبلغ.
كل المصروفات
محسوب من قبل في تكلفة المبيعات
دفعه موظف من ماله ويُرد إليه
ملف فارغ للتعبئة
شركة أخرى
أي شخص له حق الموافقة
بجانب المجموع
مبالغ معروفة لكنها لا تدخل في المجموع، أو تحتاج إلى نظرة.
فاتورة المصروف أو إيصاله
الميزانيات
مبلغ لكل نوع في شهر أو في سنة. إذا تجاوزه مصروف ظهر ذلك قبل الموافقة.
إلغاء هذا المصروف
تعديل المصروف
تاريخ الورقة
مهلة الدفع بالأيام
تاريخ الاستحقاق
إذا تُرك فارغًا فهي عملة الشركة
ترحيل إلى الدفاتر
مرحّل في الدفاتر
كل الأنواع
الجهة نفسها مذكورة مرتين في التوزيع.
كل حصة يجب أن تكون أكبر من صفر.
اكتب من يتحمل كل حصة.
اكتب مصدر سعر الصرف مع السعر.
اكتب السبب.
الموافقة على المصروفات
تسجيل المصروفات
تنزيل المصروفات في ملف
تسجيل الدفعات
الترحيل إلى الدفاتر
رؤية كل المصروفات
الإرسال إلى Odoo والأوراق بين الشركات
القواعد والميزانيات والصلاحيات
هذا المصروف محسوب بنفسه وعليه موافقة أو دفعة.
لا يكون المبلغ أقل من صفر. استخدم الإشعار الدائن للتخفيض.
أحد المبالغ ليس رقمًا.
حُفظت الميزانية
لا يمكن ضم هذه الورقة إلى ذلك المصروف.
نوع المصروف
الإعلانات
رسوم البنوك
التخليص الجمركي
الرسوم الجمركية
البضاعة التالفة
مطالبات الموظفين
بضاعة ومواد
المصروفات النثرية
الإيجار
الخدمات
البرامج
الاشتراكات
الاتصالات
تغيّر المصروف بعد أن فتحته. راجعه من جديد.
حُفظ العقد
حُفظ القرار
اكتب لكل حصة نسبة أو مبلغًا، لا الاثنين.
وزّع كل الحصص بالنسب أو كلها بالمبالغ.
خصم من البنك
فاتورة مورد
إيصال بطاقة
مطالبة
إشعار دائن
كشف من منصة
إيصال
هذا المصروف لا ينتظر موافقة.
كل ثلاثة أشهر
كل سنة
الحملة
قناة البيع
مركز التكلفة
رقم فاتورة التكاليف
إذا كانت هذه الفاتورة مسجلة في فواتير التكاليف فاكتب رقمها هناك، حتى لا تُحسب مرتين.
دفتر اليومية
نهاية الفترة
بداية الفترة
المشروع
تاريخ الخدمة
رقم التسوية
رقم الشحنة
الملف طويل. قسّمه إلى ملفات أصغر.
أعمدة ناقصة في الملف: :columns
نوع المصروف أو نوع الورقة غير معروف.
تاريخ غير صحيح. اكتبه هكذا: 2027-01-31
هذا المصروف مغلق ولا يتغير.
هذا المصروف ليس مسودة.
هذا المصروف غير موجود.
تُسجل الدفعة بعد الموافقة.
يُرحّل بعد أن يصل إلى Odoo.
يُرسل بعد الموافقة.
أنت كتبت هذا المصروف أو عدّلته أو ستسترد مبلغه، فيوافق عليه شخص آخر.
الجهة نفسها والمبلغ نفسه في أيام متقاربة:
العقد نفسه والفترة نفسها:
الملف نفسه مرفق بمصروف آخر:
الجهة نفسها ورقم الورقة نفسه في السنة نفسها:
رقم التسوية نفسه:
يوجد فرق
لم يُطابق بعد
قد يكون هذا المصروف مكررًا مع :expense. افتحه وحدد أولًا.
سقطت الموافقة بسبب تعديل
تمت الموافقة
موافقة أولى، وتبقى أخرى
طُلب ترحيله
طُلب إرساله إلى Odoo
ضُمت إليه ورقة أخرى
انتقلت حصة إلى شركة أخرى
توقف قبل Odoo
حُفظ كورقة لمصروف آخر
دُفع في Odoo
أُضيفت ورقة
ورقة لم نجد ملفها فلم تُرسل
قُرئ من Odoo
رُد المبلغ إلى الموظف
أُعيد للتصحيح
تأكد أنه ليس مكررًا
وصل إلى Odoo
قُدم للموافقة
رُبط بمستند في Odoo
المدفوع أكبر من هذا المبلغ.
اكتب لمن هذا المصروف.
حدد الموظف الذي دفع.
سلفة
تأمين مسترد
مدفوع مقدمًا
مصروف تشغيل
تحويل بين حسابات
المبلغ أكبر من المتبقي.
المورد غير موجود.
لم يجب أودو الآن. حاول بعد قليل.
المبلغ في Odoo مختلف. راجع الفرق أولًا.
لا يوجد اتصال مع Odoo. المصروفات تعمل من دونه.
لا يوجد حساب محدد في Odoo لـ :kind.
لا يوجد مركز في Odoo لـ :part.
العملة :currency غير مفعلة في Odoo.
الموظف غير مربوط بموظف في Odoo.
وحدة مصروفات الموظفين غير مثبتة في Odoo.
لا يوجد دفتر يومية محدد في Odoo.
المورد غير مربوط بمورد في Odoo.
هذه الشركة غير مربوطة بشركة في Odoo، أو الإرسال مغلق لها.
لا يوجد منتج محدد في Odoo لمصروفات الموظفين.
لا توجد ضريبة مشتريات محددة في Odoo.
ضريبة هذا المصروف لم تُحسم بعد: :why
لم تُحسم ضريبة هذا المصروف. شغّل حسم الضرائب للشركة أولًا.
الضريبة على الورقة تختلف عما تنتهي إليه قواعد الشركة. راجع الفرق أولًا.
ضريبة هذا المصروف غير مربوطة بعد بضريبة واحدة في Odoo. راجع ملف ضرائب الشركة.
للبنود ضرائب مختلفة، ومصروف الموظف في Odoo يحمل واحدة. اكتب مصروفًا لكل منها.
اختر فئة تبيّن هل اشتُريت بضاعة أم خدمة، فالضريبة تتوقف على ذلك.
ضريبة الإشعار الدائن تتبع فاتورته الأصلية. أنشئه في Odoo من تلك الفاتورة ثم اربطه هنا.
الدفاتر في Odoo مغلقة ليوم :day، وسيقيّد Odoo الفاتورة في شهر لاحق. راجع المحاسب.
الضريبة المختارة في أودو تُسجَّل ضمن التكلفة ولا تُسترد. اختر ضريبة لها حساب خاص.
هذا مستند آخر: النوع أو الشركة أو العملة أو المبلغ مختلف، أو هو مربوط من قبل.
في Odoo فاتورة لهذا المورد بالرقم :number. اربط المصروف بها، فلا تُنشأ فاتورة ثانية.
تكاليف هذه الفاتورة مسجّلة في Odoo كقيود بالفعل، وإضافة فاتورة إلى جانبها تحسبها مرتين.
هذا يُربط بحركة البنك الموجودة في Odoo، ولا يُنشأ له مستند جديد.
تُكتب الورقة بين الشركتين مرة واحدة وبعد الموافقة.
الورقة صورة أو ملف PDF حتى 10 ميجابايت.
ورقة أخرى
إيصال
إثبات تحويل
مبلغ الورقة لا يساوي الحصة.
أُضيفت الورقة
مدفوع جزئيًا
غير مدفوع
سُجلت الدفعة
أُلغي في الدفاتر
غير مرحّل
مرحّل
ينتظر الترحيل
بعض المصروفات قد تكون محسوبة من قبل في تكلفة المبيعات، فلم تُخصم هنا.
بعض المصروفات لم توزع على أحد.
بعض المصروفات تنتظر الموافقة.
سعر الصرف غير معروف لبعض المبالغ.
بعض المبيعات تنقصها فواتير التكلفة.
المبيعات في هذه الأيام كثيرة ولم تُقرأ كلها. اختر أيامًا أقل.
رقم التحويل هذا مسجل بمبلغ آخر.
تقرير المصروفات
حُذفت القاعدة
حُفظت القاعدة
بدأ في Odoo
لم يُرسل
لا يُعرف هل وصل
ينتظر الإرسال
حُفظت الإعدادات
قناة بيع
عقد متكرر
كُتب باليد
هذا المصروف موجود في Odoo أو قد يكون هناك. صححه بإشعار دائن.
تمت الموافقة
ملغى
أُعيد للتصحيح
ينتظر الموافقة
العقود المتكررة
تُكتب مسودة واحدة لكل فترة، ويراجعها شخص.
صفحة المصروفات
إذا أُغلقت اختفت الصفحة وكل ما تحتها.
قراءة المصروفات من Odoo
يظهر هنا ما سُجل هناك في الدفاتر المحددة لهذه الشركة.
تطبيق الإدارة على الهاتف
تصوير الفاتورة والموافقة من التطبيق بالصلاحيات نفسها.
أثر المصروفات على الربح
يظهر في التقرير لمن يرى كل الشركات فقط.
الإرسال إلى Odoo
تصل كمسودة بعد الموافقة، والترحيل خطوة مستقلة.
ضريبة لا تُسترد
تبقى جزءًا من تكلفة المصروف.
ضريبة تُسترد
تستردها الشركة من الجهة الضريبية، فلا تدخل في التكلفة.
مجموع البنود :lines ولا يساوي الصافي.
مجموع الحصص أكبر من المبلغ.
يجب أن يكون الإجمالي أكبر من صفر.
عملة :currency لها :decimals منازل عشرية على الأكثر.
قد يكون مكررًا
مستحق الدفع
فوق الميزانية
من عقد
غير مطابق مع Odoo
ينتظر الموافقة
بلا ورقة
الموافقة المطلوبة الآن من دور آخر.
ينتظر الترحيل
ينتظر الإرسال إلى Odoo
أُلغي المصروف
حُفظ التعديل
قُدم المصروف للموافقة
بقي مسودة
تم الربط
سُجل المصروف
سبق أن قررت في هذا المصروف.
ليست لديك صلاحية لهذا.
مصروفات الشهر
العقود المتكررة
الإيجار والاشتراكات وما يشبهها: مسودة لكل فترة تنتظر الفاتورة.
كانت موجودة من قبل
مصروفات بلا سعر صرف معروف
مصروفات كُتبت من الملف
أول يوم
ابتداءً من مبلغ
أوراق أخرى للمصروف نفسه
تقديم للموافقة
انتقل إلى شركات أخرى
عدد الأشخاص
كم المبلغ على الورقة؟
رقم معرّف الفاتورة في Odoo
بعملة الشركة
مصدر التسجيل
لا يُحسب بنفسه.
موجود هناك من قبل
اكتب معرّف الفاتورة. لا يتم الربط إلا إذا تطابقت الشركة والعملة والمبلغ.
الاسم أو الرقم
حفظ الميزانية
محفوظ كورقة أخرى للمصروف
نوع الورقة
آخر يوم
المتبقي حتى الآن
بنود الورقة
المطابقة مع Odoo
قد يكون مكررًا
قد يكون محسوبًا في تكلفة المبيعات
الشهر أو السنة
مالي الخاص ويُرد إليّ
الصافي قبل الضريبة
أضف الإيجار أو الاشتراك مرة واحدة، فتُكتب مسودته في كل فترة وتنتظر الفاتورة.
لا توجد مصروفات بعد
صوّر فاتورة من هاتفك أو اكتب المصروف هنا.
هذا تسجيل فقط، ولا يُحوّل أي مبلغ من هنا.
لا توجد أدوار أخرى بعد
بلا ورقة
أضف صورة الفاتورة أو الإيصال.
لا يوجد سعر صرف بعد
غير موزع
لا يوجد موعد قادم
ليس في القائمة
لم يوزع شيء بعد
رقم التحويل أو الإيصال
رقم الورقة
في Odoo
منه تكلفة
تُكتب مسودة واحدة لكل فترة مهما تكرر التشغيل.
أو مبلغ
أو اختر صورة أو ملف PDF
أو اكتب ما يحتاج إلى تصحيح
دُفع من
البنك أو البطاقة أو الصندوق
مدفوع جزئيًا والباقي
الورقة بين الشركتين
اكتب الفاتورة التي صدرت بين الشركتين. المبلغ بعملة الشركة التي تتحمل الحصة.
الأوراق محفوظة في المتجر ولا تُرسل إلى أي خدمة خارجية لقراءتها.
إذا لم يكن المورد في القائمة
جهة أو رقم أو كلمة
الموافقة على مصروف أو رفضه
تصوير فاتورة وتسجيل مصروف
تسجيل دفعة لمصروف
قراءة المصروفات وأوراقها
تصوير فاتورة
صورة ومبلغ ونوع، والباقي عند المراجعة.
ربح المبيعات
إذا تُرك فارغًا أُخذ سعر المتجر إن وُجد
سعر المتجر
سعر الصرف إلى عملة الشركة
قراءة من ملف
كل سطر يصبح مسودة. إذا قُرئ الملف مرة أخرى لا يتكرر شيء.
المراجع والفترة والحسابات
رد المبلغ
القواعد والميزانيات
ما هو مفعّل، ومن يفعل ماذا، ومتى تُطلب الموافقة.
مصروفات كل الشركات
تكلفة تشغيل المتجر في
حفظ وتقديم للموافقة
إعادة للتصحيح
إرسال إلى Odoo كمسودة
الإرسال إلى Odoo
ملف المصروفات المراد إدخالها
تكاليف تشغيل المتجر، من الورقة إلى الدفع.
كشف حساب هذه الجهة
لم يُدفع بعد
صوّر الورقة
حصص من شركات أخرى
إضافة التسجيل
موجود في ملفك
من يحصّل الضريبة من العميل
السلع والأسعار مع أودو
ما ينتظر قرارك. لا يُربط شيء ولا يُغيّر قبل أن تجيب.
الأسئلة
لا يوجد ربط مفتوح
بعد فتح ربط للسلع أو الأسعار أو العملاء مع أودو يظهر هنا ما يحتاج إلى قرار.
لا شيء ينتظرك
كل ما وصل من أودو أو ذهب إليه واضح.
هل هما واحد؟
قيمتان مختلفتان
يحتاج إلى إصلاح
في أودو
اعتمد هذه
اعتمد الاختيار
اربطهما
يُكتب الربط وحده. وما يختلف بينهما يُسأل عنه بعد ذلك.
أيّها هو؟
رقمه في المتجر
أضفه إلى المتجر مخفيًا
أنشئه جديدًا في أودو
أضفه موردًا
أكواد الأنواع لا تتطابق. اختر لكل نوع في أودو ما يقابله في المتجر.
لا شيء منها
اربط المتطابق بالأكواد
تم ربط
تم حفظ قرارك
حدد ما يقابل كل وحدة في المتجر بين وحدات أودو. لا يُرسل منتج قبل ربط وحدته.
اقرأ الوحدات من أودو
تمت قراءة الوحدات
مربوطة
غير مربوطة
لم نتمكن من القراءة من أودو. حاول بعد قليل.
مربوط بأودو
غير مربوط بأودو
ينتظر قرارًا
رقمه في أودو
آخر تطابق
الوزن بالكيلو
الرمز الجمركي
الكود
يبدأ العرض
ينتهي العرض
الرمز البريدي
الجوال
الرقم الضريبي
يوجد قسم في المتجر بالاسم نفسه.
لا يوجد قسم في المتجر بهذا الاسم.
يوجد مورد يشبهه في المتجر.
لا يوجد مورد يشبهه في المتجر.
منتج واحد في المتجر يحمل الأكواد نفسها.
أكثر من منتج قد يكون هو، أو بعض الأنواع لا يتطابق.
لا يوجد منتج في المتجر بهذا الكود.
كود المنتج موجود في أودو على صنف آخر.
المنتج مربوط، وهذا النوع غير موجود فيه.
تغيّر في المكانين. اختر الصحيح لكل سطر.
عليه خصم في المتجر، فلم يُؤخذ السعر القادم.
السعر القادم صفر.
سعر يُحسب في أودو بنسبة أو معادلة، ولا يُنقل.
قاعدة سعر لأصناف كثيرة، ولا تُنقل.
خدمة وليست سلعة.
أنواع المنتج غير واضحة. راجع الألوان والخيارات.
منتج آخر في المتجر يحمل هذا الكود.
السعر فيه كسور أدق من عملة السوق.
لا يوجد منه نوع مستخدم في أودو.
عرض مركب من عدة أصناف في أودو.
طقم من عدة قطع في أودو.
لم يعد موجودًا في أودو.
يُباع في أودو بوحدة أخرى.
قسمه في أودو غير مربوط بقسم في المتجر.
الكود مستخدم أكثر من مرة.
الاسم فارغ أو أطول من المسموح.
وحدته غير مربوطة. اربطها من صفحة الوحدات.
لم يُحدد هل الأسعار شاملة الضريبة.
أودو يقرّب السعر لأنه يحفظ منازل عشرية أقل.
للعنوان عنوان وطني، ولا يُغيّر من أودو.
العنوان القادم ناقص.
سطر السعر حُذف من أودو.
لا توجد عملة محددة لهذا السوق.
مقدار الوحدة غير واضح في أودو.
انتهى العرض ولا يوجد سعر أصلي في أودو.
العبوة ليست عددًا صحيحًا من القطع.
السعر بعملة غير عملة السوق.
لم يُحدد السوق لهذا الربط.
سبب آخر
هذا الجواب لا يناسب السؤال.
اختر قيمة لكل سطر.
لم نجد ما اخترته في هذا السوق.
لا يمكن ربط نوعين بنوع واحد. اختر لكل نوع مقابلًا مختلفًا.
تغيّر السؤال أو أجاب عنه غيرك. راجعه من جديد.
أحدهما مربوط بشيء آخر.
يطبق أسعار أودو التي حان يومها
يراجع ما لم يصل إلى أودو من السلع والأسعار والعملاء
كل قنوات البيع
كل الأسواق
اتجاه
نوع من البيانات
اكتب اسم الحقل فقط إذا كانت له قاعدة خاصة به. ولا يمكنه أن يفعل أكثر مما يسمح به الإعداد أعلاه.
نظرة أولى
هذه النظرة تقرأ فقط، ولا تغيّر شيئًا في Odoo.
الربط الخاص بقناة واحدة يتقدّم على الربط الذي يشمل كل القنوات.
ربط جديد
يستطيع Odoo أن ينبّهنا على عنوان خاص. لا نأخذ بما يرسله، بل نقرأ السجل من جديد في وقت أقرب.
يقرّر شخص
أوقف أحدهم كل شيء. ما ينتظر محفوظ، ويكمل عند رفع الإيقاف.
الربط
كل ربط يصل جزءًا من المتجر بشركة واحدة في Odoo، ويبدأ مغلقًا.
ما زال هناك ربط يستعمل هذا الاتصال، فلم يُحذف.
الربط يحفظ فقط أن الاثنين شيء واحد، ولا يغيّر أيًّا منهما.
أعمال تحتاج إلى إذن خاص بها
أضف الربط
العنوان والمفتاح
اسمح بالكتابة
الموافقة لهذه القيم وحدها. إذا تغيّرت طُلبت من جديد.
يردّ هذا العنوان الآن من قاعدة بيانات أخرى. أوقفنا كل ما يمرّ به حتى لا يُكتب شيء في المكان الخطأ.
آخر ردّ
كتابات تنتظر الموافقة
كما في الإعداد أعلاه
كانت القيمة عند الاثنين
في الاتجاهين
أغلق العنوان
الشركات والمستودعات
الشركة والسوق
اربط نظام Odoo
انسخ هذا العنوان الآن، فلن يظهر مرة أخرى.
العمولات
الشحن من المورّد
التكاليف والمصاريف
التجهيز والتسليم
العملاء والمورّدون
المدفوعات
المشتريات
المرتجعات والمبالغ المعادة
الضرائب
لكل اتصال مفتاحه الخاص. وإذا تعطّل واحد أكملت البقية عملها.
هذا وحده لا يكتب شيئًا. كل نوع من البيانات يُفتح في صفحة الربط الخاص به.
أمور لم تصل إلى Odoo
يُكتب هنا كل تغيير في هذه الإعدادات مع يومه وصاحبه وسببه.
اختر الشركة
يمكن أن تشترك كل الأسواق في شركة واحدة في Odoo، أو أن يكون لكل سوق شركته.
كل عمليات الربط
كل شيء متوقف
كل القراءة من Odoo
كل الكتابة إلى Odoo
حقول لها قاعدة خاصة
أولًا، أين نظام Odoo لديك؟
من Odoo إلى المتجر
من المتجر إلى Odoo
من أي يوم
اطّلعت عليها، ابدأ
محدَّث
غير مثبّت هناك
ردّ Odoo
تم الاطلاع والقبول. تبدأ القراءة في الدورة القادمة.
مكانه هنا
لم يتم الأمر
عاد إلى العمل
تم الاتصال
نعم، المقصود قاعدة أخرى
تم الإيقاف
هو المتجر نفسه
هذا هو
يمكن إرساله مرة أخرى
الكتابة مسموحة
كتابة أعمال المتاجر في أودو
يسمح للمتاجر بالكتابة في أودو عبر هذا الاتصال. وهذا وحده لا يكتب شيئًا: لكل نوع من البيانات مفتاحه الخاص.
يقرأ فقط. الكتابة إلى Odoo مغلقة على هذا الخادم.
تغيّر الأمر في هذه الأثناء. راجعه من جديد.
دعه يكمل
دع Odoo ينبّهنا عند أي تغيير
انظر مرة أخرى
تغيّرت الإعدادات بعد المعاينة. اطّلع على معاينة جديدة أولًا.
ألقِ نظرة
ضاع الردّ في الطريق. انظر في Odoo وأخبرنا بما وجدت، حتى لا يُكتب شيء مرتين.
وقت النظر
أنشئ عنوانًا جديدًا
أنشئ عنوانًا
اسم الحقل
مطلوب حتى الإصدار 18.
مطلوب حتى الإصدار 18، أو إذا كان للعنوان أكثر من قاعدة بيانات.
لم يردّ بعد
لا يوجد اتصال مع Odoo بعد
تحتاج إلى عنوان Odoo ومفتاح لمستخدم مخصّص للمتجر.
لا يوجد ما يُربط بعد
لا يقدّم أي قسم من المتجر سجلات لربطها.
لا يعمل أي قسم من المتجر بهذا بعد.
لا يناسبه أي ربط
لا يوجد ربط بعد
اربط نظام Odoo وحدّد أي شركة تتبع أي سوق.
لم يغيّر أحد شيئًا بعد
لم يُنظر فيه بعد
لم يُنظر فيه بعد
لم يُربط
لم نجد ما يناسبه
لم يبقَ هنا ما يُربط
لا يدخل شيء إلى المتجر قبل أن يرى أحدكم ما الذي سيتغيّر.
لم يُربط شيء بعد.
لا شيء يتحرك الآن بين المتاجر وOdoo
لا شيء ينتظرك
لا شيء ينتظر هنا
يظهر هنا ما لا يجوز للنظام أن يقرّره وحده.
لم يُحدَّد شيء له رقم.
الآن ألقِ نظرة عليه
الآن حدّد ما ينتقل وفي أي اتجاه
الآن حدّد أي شركة تتبع أي سوق
الرقم في Odoo
القرار لنظام Odoo
في Odoo
لا يُقرأ شيء ولا يُكتب ولا يُحفظ لوقت لاحق حتى يُشغَّل من جديد.
هذا لا يفتح أي ربط وحده. كل ربط يُفتح من صفحته.
اقرأ فقط من الآن
لا ينتقل إلا ما فُتح في الأسفل.
الاسم وحده متطابق
افتح الربط
أو جزءًا فقط
افتح أي ربط لترى ما ينقله.
اقتراحات مؤكدة
القراءة كل
اقرأه مرة أخرى
آخر قراءة
القراءة تعمل
عدد السجلات في المرة
السجلات التي قُرئت
سجلات من Odoo لم تجد مكانها
احذف الاتصال
أصلح السبب أولًا ثم أرسلها من جديد.
احفظ العنوان والمفتاح أولًا، ثم ألقِ نظرة على ما هناك.
جهّزه في الأسفل أولًا، وافتحه في النهاية.
أكثر من واحد يناسبه
أرني
أغلق الربط
تم الدخول ولم يُجرَّب
قناة البيع
غيّره شخص آخر في هذه الأثناء. هذا وضعه الآن.
أوقف كل شيء الآن
أوقفه
أوقفه الآن
عمليات الربط عليه
أوقف التشغيل
ليست هذه كلها بعد.
لم يُنظر فيه لأن هذا الإصدار من أودو لا يحتويه
الدفاتر المحاسبية
تم إيقاف التشغيل
تم التشغيل
التشغيل متوقف. لا يُقرأ شيء ولا يُكتب.
حُذف الاتصال
هو مغلق على هذا الخادم. يمكنك تجهيز كل شيء هنا في هذه الأثناء.
الاتصالات
الرمز نفسه
المرجع نفسه
الرقم الضريبي نفسه
القرار للمتجر
المتاجر وOdoo
الربط مفتوح
الربط مغلق
أُلغي الربط بينهما
لا يملك المستخدم كل الصلاحيات عليه
هذه لم تُربط بعد
هذه هي الصحيحة
هذا الاتصال يخدم المحاسبة أيضًا، لذلك يُعدَّل من صفحتها.
تغيّر عنوان هذا المتجر. لن يُكتب شيء حتى يؤكد أحدكم أنه المتجر نفسه وليس نسخة منه.
اربطها بشيء في المتجر، أو اطلب قراءتها من جديد.
اربط المحدَّد
تم الربط
إلى صفحة المحاسبة
آخر إبلاغ
قبِل قاعدة بيانات أخرى
وافق على كتابة
رفض كتابة
اختار بين قيمتين
أضاف اتصالًا
عدّل اتصالًا
ألقى نظرة على اتصال
سحب إذن الكتابة
سمح بالكتابة
حذف اتصالًا
أوقف التشغيل كله
شغّل النظام كله
أعاد إرسال خبر
ترك خبرًا دون إرسال
وضع خبرًا في ربط
طلب قراءة سجل من جديد
أغلق عنوان التنبيهات
أنشأ عنوانًا للتنبيهات
غيّر ما ينتقل واتجاهه
وافق على القراءة الأولى
أضاف ربطًا
أغلق ربطًا
فتح ربطًا
أكد أنه المتجر نفسه
رفع الإيقاف
ربط سجلات
حدّد كيف انتهت كتابة
ألغى ربط سجلين
ألغِ الربط
استعمل مستخدمًا في Odoo مخصّصًا للمتجر، وبالصلاحيات اللازمة فقط.
قيم تغيّرت في الجهتين
ينتظر اطلاعك
ينتظر الموافقة
ماذا ستفعل القراءة الأولى
ما ينتقل واتجاهه
ما ينقص هناك
ما تمت تجربته
المتوقف الآن
ما تم ربطه
مطابقة السجلات
قبل وبعد
هذه تحتاج إلى قرارك
ما ينتقل بين المتاجر وOdoo
ما ينتظر محفوظ، ويكمل عند رفع الإيقاف.
ما حدث قبل هذا اليوم لا يُمسّ.
ما وجدناه هناك
إذا تغيّر في الجهتين
أين بحثت
حدّد أيهما الصحيح، فتُعدَّل الجهة الأخرى لتطابقه.
الاتجاه
من غيّر ماذا
لماذا يمكن أن يكمل
لماذا يجب إيقافه
لماذا لا يلزم إبلاغ Odoo
ستتغيّر
فيها تعارض
تتبع ربطًا آخر
تحتاج إلى مطابقة أولًا
كتابات ضاع ردّها
الكتابة تعمل
تردّ قاعدة بيانات أخرى على هذا العنوان.
يُرسل الآن.
يطرح Odoo سؤالًا أولًا. أجب عنه داخل Odoo.
السجل يتبع شركة أخرى.
تغيّر بعد الموافقة، فيحتاج إلى موافقة جديدة.
لا يوجد المطلوب في هذا النظام. قد ينقصه تطبيق.
تعذّر الوصول إلى Odoo.
رفض Odoo القيم المرسلة.
ينتظر الموافقة.
لم يُجرَّب بعد.
لم يوجد في Odoo.
يلزم إلقاء نظرة على الاتصال أولًا.
يناسبه أكثر من واحد، ويلزم أن يختار شخص.
مستنداته أُرسلت عبر ربط آخر، ويلزم أن يقرر شخص ما يُفعل به.
الضريبة التي حمّلتها القناة على رسومها لا تساوي ما تحسبه الضريبة المختارة في Odoo.
فُتح هذا الربط قبل أن تكون للمتجر عدة شركات. حدّد الشركة التي يخصها، وحتى ذلك الحين لا يمر عبره شيء يخص أي شركة.
حُدّدت شركة الربط
أحدهما مربوط من قبل.
أوقفه أحدهم.
هناك شيء آخر في Odoo يحمل هذا المرجع.
ضاع الردّ في الطريق.
رفضه أحدهم.
الكتابة غير مسموحة على هذا الاتصال.
الاتصال في وضع التجربة، ولا يُرسل شيء.
يحتاج هذا الإصدار إلى اسم قاعدة البيانات واسم الدخول.
الموظف الذي طلبه لم يعد يملك الصلاحية.
الكتابة إلى Odoo مغلقة على هذا الخادم.
رفض Odoo المفتاح.
إعدادات هذا الربط لا تسمح بذلك.
لم يستطع المتجر إكماله. أخبر المطوّر بالاسم الذي يظهر عند الوقوف على هذا السطر.
تعثّر Odoo عدة مرات، فننتظر قليلًا قبل المحاولة من جديد.
تغيّر عنوان هذا المتجر.
هو متوقف من جهتنا.
الربط مغلق.
يوجد ربط كهذا من قبل.
لا يملك المستخدم في Odoo صلاحية لهذا.
نظرة عامة
غير مفعَّل
موجود في Odoo
غير موجود في Odoo
الضرائب وأودو
ملف الضرائب
المصادر
تقرير الضرائب
تم الحفظ.
لا شيء هنا يغيّر ما يدفعه العميل. هذه الصفحة تحدد ضريبة كل سطر وتحفظها للدفاتر فقط.
لا توجد شركة مسجلة بعد
ملف الضرائب يخص شركة واحدة في دولة واحدة. أضف الشركة أولًا.
جداول الضرائب غير مثبتة بعد
المتجر يعمل كما كان. تفتح هذه الصفحة بعد تثبيت تحديثها.
ينتظر قرار شخص
ما هو مفعّل
كل شيء متوقف حتى تشغّله لهذه الشركة.
تحديد ضريبة كل سطر
يحفظ القرار مع قاعدته ومصدره. لا يتغير أي سعر.
إيقاف المستندات التي لم تتحدد ضريبتها
ينتظر هذا المستند وحده قبل إرساله إلى أودو، ويستمر غيره.
المقارنة مع الضرائب في أودو
يقرأ الطرفين ويعرض الفروق. لا يغيّر شيئًا.
تجربة الإرسال إلى الهيئة
يعرض ما ينقص فقط. لا يُرسل أي شيء.
هذه الخاصية متوقفة لهذه الشركة.
ما لا تجيب عنه إلا الشركة
اسأل محاسبك. إلى أن تختار يُحسب يوم الطلب.
لا توجد إجابة
في أي يوم تُستحق ضريبة البيع
هذا اليوم يحدد القاعدة والنسبة.
من يحسب الضريبة
الطرف الآخر للمقارنة فقط.
جلب الاقتراحات
المحصّل
المحصّل والمحدد
ما حصّلته المستندات بجانب ما تقوله القواعد. الفرق يراجعه شخص. لا يتغير شيء.
راجعها
اسم محاسب مؤهل.
منصة البيع
متى تنطبق
اترك الحقل فارغًا إذا لم يكن مهمًا. افصل بين القيم بفواصل. في الأماكن يمكن كتابة home للداخل وabroad للخارج أو رمز الدولة.
عدد الأيام المسموح فيها بالتصحيح
المطروح بالتصحيحات
يوم التسليم
يوم الطلب
أول يوم وآخر يوم
قابل للاسترداد
الجزء القابل للاسترداد بالمئة
للمشتريات والاستيراد. ما دام فارغًا يبقى السطر غير محدد.
مؤرشفة في أودو
شركة أخرى
لم تعد في أودو
طريقة الحساب
هل تُحسب الضريبة التالية فوقها
هل يُقرّب كل سطر أم المستند كله
للبيع أو الشراء
المشتريات
عملة المستند
لغة المستند
مستندات تنتظر
تُحسب الضريبة التالية فوقها
كل النسخ
أين كُتب هذا
المنازل العشرية
الضريبة داخل السعر
الضريبة المحسوبة يدويًا
أمثلة محسوبة يدويًا
احسب الضريبة بنفسك واكتبها هنا. لا تُعتمد القاعدة إلا إذا أعطت الأرقام نفسها.
أين يُباع
العقد
نوع العميل
صنف البضاعة
من يستورد
هل الطرف الآخر مسجل
لمن البضاعة
ما الذي يُباع
إلى دولة
أول يوم
ضريبة الأرباح وإقفال الفترة يبقيان لدى محاسبك في أودو.
القاعدة بعملة أخرى
لم تذكر المنصة كم حصّلت
لم يُحدد من يحصّل الضريبة
لا يُعرف كم يمكن استرداده
هناك معلومة ناقصة عن البيع
المبلغ المرتجع أكبر من البيع
الشركة صاحبة البيع غير معروفة
الدولة غير معروفة
العملة غير معروفة
لا توجد قاعدة تشمله
يوم الضريبة غير معروف
ضريبة البيع الأصلي لم تتحدد
ضريبة أخرى للسطر لم تتحدد
لا يُعرف هل السعر شامل للضريبة
عدد القطع غير معروف
لا يُعرف هل كانت الشركة مسجلة في ذلك اليوم
القاعدة مقترحة فقط أو متوقفة
قاعدتان تشملانه بالتساوي
صنف البضاعة
أصناف البضائع
لبعض البضائع قاعدة خاصة، مثل الأدوية المدرجة. حدّد الصنف لمنتج أو لفئة كاملة.
ما مدى التأكد من هذه المصادر؟
الضريبة في أودو
اختر الضريبة الموجودة هناك. لا يُنشأ ولا يُغيّر شيء في أودو. إذا اختلف الطرفان تنتظر المستندات.
هل ضريبة كل سطر معروفة؟
ضريبة البيع والشراء
الرسوم الجمركية
الضريبة الانتقائية
ضريبة الاستقطاع
آخر مراجعة في
آخر يوم
السطور التي حددتها
سطور لا تذكر ما حُصّل
طريقة الحساب
مبلغ لكل قطعة
بلا مبلغ
ما ينقص قبل الاعتماد
يوم المراجعة واسم من راجعها.
القاعدة لا تخص شركة بعد.
آخر يوم يسبق أول يوم.
أول يوم للقاعدة.
القاعدة التي لا تنطبق تُكتب خارج نطاق الضريبة.
اسم شخص. لا يمكن لبرنامج أن يضمن قاعدة ضريبية.
النسبة.
يجب أن يفتح شخص الصفحة الرسمية ويقرأها.
سبب عدم انطباقها.
عنوان المصدر الرسمي ورقم المادة.
حدّد هل هي موثّقة أم لا تنطبق.
فقط إذا كانت الشركة مسجلة
بدون الضريبة
لم تُحسب ضريبته بعد
لا توجد دفاتر مفتوحة للضرائب في أودو بعد.
لا توجد اقتراحات لهذه الدولة
اجلبها بالزر أعلاه. قد لا تكون لدولة ما أي اقتراحات.
لا توجد قواعد لهذه الشركة بعد
خذ اقتراحًا من المصادر وراجعه مع محاسبك ثم اعتمده.
غير قابل للاسترداد
لم توجد هذه الضريبة أو هذا الوضع في أودو.
لم تتحدد وليست ضمن المجاميع
لم يتحدد شيء في هذه الفترة
رقم الضريبة في أودو
ضريبة مدفوعة يمكن استردادها
ربع سنة
سنة
رقم الوضع الضريبي في أودو
أول يوم وآخر يوم غير صحيحين.
أحد الأمثلة يعطي رقمًا مختلفًا عن القاعدة.
مثالان محسوبان على الأقل: واحد والضريبة داخل السعر وآخر بدونها.
القواعد المقترحة
عملة المبلغ الثابت
اكتبها بنقطة عشرية. اتركها فارغة إذا لم تكن للقاعدة نسبة.
مصدر غير رسمي
تعذّر فتح الصفحة
ظهر في البحث فقط
السبب والشكوك
تحت المراجعة
غير مسجلة
يُحفظ مشفّرًا ولا يُعرض مرة أخرى.
تنزيل كجدول
بيانات لمحاسبك. ليست إقرارًا ضريبيًا ولا تقدّم شيئًا. تُطرح التصحيحات في الفترة التي تمت فيها.
تقدّم الشركة إقرارها كل
التقريب على
المستند كله
كل سطر
معتمدة ومتوقفة
حددت القاعدة سطورًا بعد هذا اليوم، أو أن اليوم يسبق أول يوم لها.
معتمدة ومفعّلة
اعتمد القاعدة أولًا.
هذه القاعدة معتمدة فلا تُعدّل. اكتب نسختها التالية.
اسم القاعدة
القواعد عبر السنوات
إرسال المستندات إلى الهيئة
من سيرسل
لا أحد بعد
أودو
يبدأ الإلزام في
لا يمكن إرسال أي شيء من هنا. تكتب ما هو معروف، والتجربة تعرض ما ينقص.
عنوان الشركة
يوم بدء الإلزام
لغة المستند وعملته
الاسم القانوني للشركة
تسجيل مؤكد مع رقمه
من يرسل المستندات
ترقيم فواتيرها
المصدر الرسمي للإلزام
لا ينقص شيء. لم يُرسل أي شيء.
لم يُرسل أي شيء. آخر تجربة:
هناك ما ينقص. القائمة في الصفحة.
ترتيب الحساب
الرقم الأصغر أولًا.
أودو
المصدر
عنوان الصفحة الرسمية
المادة
اسم المصدر
فتح شخص الصفحة الرسمية وقرأها
كل ما هنا وُجد بالبحث. لم يقرأ أحد الصفحات الرسمية بعد، لذلك لا يحدد شيء هنا أي ضريبة. يراجع محاسبك كل قاعدة قبل أن تعتمدها.
موثّقة
لا تنطبق
مقترحة وتحت المراجعة
اعتمدها شخص
مفعّلة وتحدد الضريبة
اكتمل مصدرها وأمثلتها
مجاميع الفترة
أخذ اقتراح
أخذ الاقتراح
ما الذي أخذناه من الضريبة وما الذي دفعناه؟
ضريبة المبيعات
الطرفان متطابقان
التصحيحات والمرتجعات
الرسوم الجمركية
البيع لعملاء في دول أخرى
الضريبة الانتقائية
المعفى
ضريبة الاستيراد
لغة الفاتورة وعملتها
الطرود الصغيرة من الخارج
المنصات التي تحصّل الضريبة
الشركات الأجنبية
ضريبة الأرباح، للمحاسب
النسب المخفضة
متى يجب أن تسجّل الشركة
دورية الإقرار
الخدمات المشتراة من الخارج
التقريب
الفواتير المرسلة إلى الهيئة
النسبة الأساسية
هل توجد هذه الضريبة
الاستقطاع من المدفوعات للخارج
البضائع المرسلة إلى الخارج
الأدوية بنسبة صفر
المعاملة
حصّلته منصة البيع
معفى
لم تتحدد
الشركة غير مسجلة
بنسبة محددة
خارج نطاق الضريبة
يحتسبها المشتري
بنسبة صفر
قاعدة ستبدأ قريبًا
قاعدة لم تُراجع منذ مدة طويلة
قاعدة تنتهي ولا شيء بعدها
ما عُثر عليه عن هذه الدولة
لم يُحدَّد له دفتر يومية
لم يُحدَّد من يُصدر الفاتورة
هذه العملة غير موجودة في Odoo
الطلب لا يذكر عملته
العميل غير مرتبط بـ Odoo
أحد المنتجات غير مرتبط بـ Odoo
أحد أسطر أمر البيع غير مرتبط بـ Odoo
لم يُحدَّد منتج الشحن في Odoo
لم تُحسم ضريبته
الضريبة ليست ما دفعه العميل
مجموع البنود لا يساوي الإجمالي
لم يُحدَّد من يُصدر فاتورة بضاعة البائع
في Odoo أكثر من مستند له
ما في Odoo يختلف عمّا في المتجر
تاريخه قبل أول يوم للربط
فاتورته لم تُرحَّل بعد
المبلغ أكبر من المتبقي في المستند
عُدِّل الطلب بعد إصدار فاتورته
المبلغ محجوز ولم يُحصَّل بعد
ينتظر كشف حساب البنك
لا يوجد سجل للدفعة في المتجر
دُفع بعملة أخرى
الدفعة في Odoo تغطي مبلغًا آخر
لا يوجد في Odoo رصيد مفتوح يُسوَّى معه
لم يُرَدّ المبلغ بعد
طريقة انتقال المبلغ غير معروفة
يخص شركة أخرى
الشركة التي يخصها غير معروفة
البائع غير مرتبط بـ Odoo
صانع المحتوى غير مرتبط بـ Odoo
لم يُحدَّد منتج الخدمة في Odoo
أُلغي في المتجر بعد إرساله
إشعار دائن
مبلغ مُعاد
محفظة أو بطاقة
يوم صناديق البيع
فاتورة صندوق البيع
مستحقات بائع
مستحقات صانع محتوى
صرف مستحقات
مسودة في Odoo
مُرحَّل في Odoo
غير مطابق
ملغى في Odoo
المستندات في Odoo
الفواتير والإشعارات الدائنة والدفعات والمستحقات، وحالة كل منها
من المتجر إلى الدفاتر
ما الذي يؤخر المستندات
لا يُستكمل أي مستند بالتخمين. عالج السبب، فيُكمل المستند تلقائيًا خلال يوم، أو فورًا عند طلب المحاولة مرة أخرى.
لا توجد مستندات هنا
تظهر المستندات هنا بعد ربط الشركة بـ Odoo وتشغيل الفواتير أو الدفعات لها.
الربط مع Odoo متوقف. لا يُرسل شيء ولا تُعاد أي محاولة.
أعد المحاولة
ستُعاد المحاولة خلال دقائق
لا يمكن إعادة المحاولة لهذا المستند الآن
نسخة الفاتورة
لم يُصدر Odoo نسخة مطبوعة من هذه الفاتورة بعد
لم يستجب Odoo. حاول مرة أخرى بعد دقائق.
في Odoo
المتبقي
كتابة النسخة التالية
كما هي على الورقة. الإجمالي يُحسب بجانب النموذج.
إذا غيّرت المبلغ أو الجهة أو الشركة أو التوزيع سقطت الموافقة ويُقدم من جديد.
تدفعه الشركة
مال الشركة
الورقة
المصروف نفسه، ضُم الورقة إليه
تُفصل الضريبة عند المراجعة.
هما مصروفان مختلفان
هذا الرقم ليس نهائيًا
بهذا المصروف يتجاوز هذا النوع ميزانيته
يُرد إليه المبلغ
إجمالي الورقة
ينتظر الموافقة ولم يُحسب
تنتظر الورقة بين الشركتين
ينتظر شخصًا آخر
كان مستحقًا في
ما يبقى من الربح
ما هو مفعّل
كل قدرة وحدها، وكلها مغلقة حتى تفعّلها.
إلى ماذا يعود
اكتب ما تعرفه فقط. هذه الحقول تساعد في التقارير.
طبيعته المحاسبية
مصروف التشغيل وحده يدخل في مجموع التكاليف. الأصل والتأمين والسلفة والتحويل تظهر بجانبه.
تكلفة تشغيل المتجر
ما يحتاج إلى عمل
ما نوع المصروف؟
ما سيُسجل
مصدر السعر
من يتحمله
بالنسب أو بالمبالغ. ما لا يوزع يظهر واضحًا.
المدير الرئيسي يفعل كل شيء. لغيره اختر الأدوار لكل عمل. من كتب المصروف لا يوافق عليه.
من دفع
من تُطلب موافقته
تُطلب كل قاعدة تنطبق على المصروف. إذا لم تنطبق قاعدة كفت موافقة شخص آخر.
من مال من دُفع؟
تسجيل الورقة
الصفر يلغي الميزانية
رسوم ردّ المبلغ
رسوم النزاع
رسوم التحويل
رسوم تحويل العملة
شركة هذا المصدر هي شركة حسابه أو دولته
العملة التي دفع بها العميل
المبلغ الذي دفعه العميل
سعر الصرف لدى مزود الدفع
ما يحتاجه الملف
ملف كمثال
أرسل هذه الصفحة وملف المثال إلى دعم القناة عندما يختلف شكل تقريرها.
من دون هذه الأعمدة يُرفض الملف
أعمدة مفيدة إن وُجدت في الملف
كيف يُكتب الملف
ملف CSV أو Excel، وأسماء الأعمدة فوق السطور
سطر لكل حركة، وليس مجموعًا واحدًا للفترة
كل السطور بعملة واحدة
رقم الكشف داخل الملف، أو تكتبه عند الرفع
التواريخ بترتيب سنة-شهر-يوم
الرسوم والخصومات بعلامة ناقص
هذا ليس التقرير الذي يمكننا قراءته. العمود الناقص
المستندات والمطابقة
المطابقة مطفأة لهذه الشركة
تجري مطابقة هذه الشركة الآن. أعد المحاولة بعد دقائق
حد التقريب أكبر من الصفر، ولا تزيد كسوره على كسور العملة، ولا يتجاوز
لا يُجمَّد الشهر إلا بعد انتهاء آخر يوم فيه
لا يُعتمد شهر فيه فروقات مفتوحة
لا يُربط سجل غير نهائي بعد
أُرسل الطلب إلى شخص ثانٍ، ولن يتغير شيء قبل موافقته
لأن القراءة لم تكتمل، أو لا يوجد ما يُطابق
المصروفات التي تدخل
تقسيمه على البضاعة
كل ما تمت مطابقته متفق
رؤية الرواتب وتسجيلها
بسعر التكلفة
يُقسم بحسب الكمية
يكتبها المحاسبون وحدهم
يُقسم بحسب قيمة البضاعة
تبقى خارج المصروفات
مبلغ واحد في الشهر
يبقى مصروفًا
بالتكلفة مع هامش
الرواتب
حُفظ الجواب
لا يُقسم على البضاعة إلا مصروف معتمد.
لا قيمة لبضاعة هذا الأمر فلا يمكن التقسيم بها.
اختر أمر شراء استُلمت كل بضاعته وأسطره منتجات معروفة.
جزء من هذا المصروف أو من بضاعة الأمر يخص شركة أخرى.
قُسم على البضاعة
حُسب مبلغ الورقة بين الشركتين
أُلغي التقسيم على البضاعة
اختر المصروفات التي تدخل في تكلفة البضاعة.
لم يُجب أحد بعد، فهو مغلق
هذا مغلق لهذه الشركة في هذا اليوم. يفتحه المالك من القواعد والميزانيات.
حُسب المبلغ
الرواتب لا تُرسل إلى Odoo من هنا.
الرواتب مبلغ واحد للشركة، بلا مورد ولا موظف يُسدد له.
الأوراق بين الشركات
عند توزيع مصروف على شركة أخرى يحسب المتجر المبلغ الواجب كتابته على الورقة. المحاسبون هم من يصدرونها ويضيفون ضريبتها، ولا يُكتب شيء في Odoo.
دخول المصروف في تكلفة البضاعة
يُحفظ سجل بما يتحمله كل سطر من أمر شراء مستلم. لا يتغير به سعر ولا تكلفة منتج، ولا يُكتب شيء في Odoo.
الرواتب بين المصروفات
مبلغ واحد للشركة في الشهر بلا أسماء موظفين. لا يرى أوراقه إلا من سُمّي دوره لذلك، أما المجموع فيظهر في تقارير من يقرأ كل المصروفات. لا يُرسل إلى Odoo.
حدد اليوم الذي يبدأ منه.
اكتب هامشًا أكبر من صفر ولا يزيد على 100.
هذا الجواب لا يخص هذا السؤال.
هذا المصروف ليس مما اختير دخوله في تكلفة البضاعة.
قُسم المصروف على البضاعة
أُلغي التقسيم على البضاعة
يسري من يوم
لأوراق هذا اليوم وما بعده. لا يلزم إن كان الجواب لا يفتح شيئًا.
المبلغ الواجب على الورقة
حفظ الجواب
الهامش بالمئة
لا توجد شركة مربوطة مع أودو بعد
لم يظهر فرق، لكن القراءة لم تكتمل
لم يُجمَّد أي شهر بعد
لا نسبة
لا يوجد أمر شراء مستلم.
لا تقريب مسموحًا بعد: كل فرق يظهر
لم تتم أي مطابقة بعد
لا رقم
تعذرت قراءة أحد التفسيرات، فقد يكون الباقي أكبر من حقيقته
مجموع الفروقات كلها، زيادةً ونقصًا
تساوي المبلغ وحده ليس دليلًا. اذكر الرقم المرجعي أو المستند
بالانتظار
تمت الموافقة
سقط: تغيرت الأرقام
تمت الموافقة، وينفذ يدويًا
اعتماد تقرير المتجر
اطلب موافقة شخص ثانٍ
اعتماد الشهر
تصحيح المستند
السماح بتقريب
ربط سجل
بحد أقصى
تصحيحات لم تظهر بعد
فروقات بلا جواب
عمليات بلا دليل
تحويلات متأخرة
لم تتم مطابقة أي شيء
أطراف لم تُقرأ كاملة
مستندات أُرسلت إلى أودو ولا يُعرف هل وصلت
مقفلة لهذا الشهر
ما زالت مفتوحة لهذا الشهر
غير مربوطة، فحالتها غير معروفة
تعذرت قراءتها، فحالتها غير معروفة
تُرك كما هو بموافقة شخصين
التصحيح جارٍ
ينتظر جوابًا
انتهى: السجلات متفقة
لم يحن موعده
طريقة التوزيع
التقدير
وقت الإثبات
التوقيت
المطابقة تقرأ وتقارن فقط، ولا تغيّر شيئًا في أودو ولا في دفاترنا.
المبلغ عندنا
المبلغ عند الطرف الآخر
عملة الشركة
الفرق بعملة الشركة
تاريخ الاستحقاق
العملية
طابِق وجمِّد
طابِق الآن
تُقرأ سجلات الطرفين من جديد وتُطابق. لا يُكتب شيء في أودو
تصحيح المستند
بعد الموافقة يذهب إلى القسم صاحب المستند ثم يُطابق من جديد
راجعها وقرّر
الفروقات
فروقات تنتظر جوابًا
الربح المقدّر في تقرير المتجر
العملية التي يخصها
نوعها ورقمها كما في الملف، مثل order:1024
عمليات وصلت أو تغيرت بعد الاعتماد. يبقى التقرير المعتمد كما كان
المسلَّم
الرسوم
ضريبة الرسوم
الصافي
ابحث عن سجل
من مستند في أودو أو سجل عندنا إلى كل ما طوبق معه
ابدأ بـ
يُقرأ الشهر كله ويُطابق مرة أخرى ثم يُحفظ كما هو. قد يستغرق ذلك دقائق
من ربح المتجر إلى ربح الدفاتر
قد يختلف الرقمان لأسباب صحيحة. كل سبب في سطر، والباقي لا يُخفى
جُمِّد بكل ما كان معروفًا حتى
بعملة الشركة
يخص عملية أخرى
ربما لم يُطابق بعد
ما الذي يُطابق
تسويات شركات الشحن
تسويات قنوات البيع
تسويات بوابات الدفع
المدفوعات
فواتير الموردين
الضرائب
آخر مطابقة
يبقى الفرق ظاهرًا، وإذا تغيّر رقم فُتح من جديد
التقريب المسموح
لكل نوع وعملة، بموافقة شخص ثانٍ. ولا يغطي أبدًا خطأ في الشركة أو الطرف أو المنتج أو الضريبة، ولا تكرارًا
تكاليف جاءت بغير ما قُدِّر
مقفلة للجميع حتى
مقفلة نهائيًا حتى
مقفلة لغير المستشارين حتى
المشتريات مقفلة حتى
المبيعات مقفلة حتى
الضريبة مقفلة حتى
بانتظار شخص ثانٍ
مجمَّد ولم يُعتمد بعد
حلت محله نسخة أحدث
إقفال الأشهر
يُجمَّد هنا تقرير المتجر عن الشهر ويعتمده شخص ثانٍ. أما دفاتر أودو فتُقفل في أودو
التقريران بعملتين مختلفتين، فلا يُقابل أحدهما بالآخر
عدد المبيعات أكبر مما يقرؤه تقرير المتجر دفعة واحدة
تعذرت قراءة تقرير المتجر
إيراد بعض المبيعات غير معروف
غير نهائي بعد
لا شيء في هذه القائمة
لا شيء مما طوبق يخص هذا السجل
لا شيء يمنع الاعتماد
لا شيء بالانتظار
من العمليات متفقة
ما أتابعه أنا فقط
مفتوح منذ
افتح صفحته
افتحه في أودو
مفتوح منذ
أكبر مبلغ
الأشد أثرًا
ربح الدفاتر في أودو
اقرأه من جديد
غير مربوط
لم يُقرأ
انقطعت القراءة
قُرئ حتى يوم محدد
قُرئ كاملًا
الطرفان متفقان
المبلغان مختلفان
مسجل في شركة أخرى
نوع المستند مختلف
باسم طرف آخر
لمنتج آخر
فئة ضريبية أخرى
بوحدة قياس أخرى
المجموع متفق والتفصيل مختلف
الفرق من سعر الصرف
موجود عندنا وغير موجود في أودو
وصل أقل من المتوقع
وصل مال لا يخص أي عملية بعد
وصل أكثر من المتوقع
لا يُنتظر مستند
سعر الصرف غير موثق
لا يُنتظر تحويل
لا أحد يذكر كمية
لا أحد يذكر ضريبة
لا تسوية لهذا
غير نهائي عندنا بعد
لم يُقرأ الطرف الآخر حتى هذا اليوم
كان موجودًا ولم يعد يظهر
لم تتم تسويته بعد
لم يصل المال بعد
لا شيء نهائي بعد
لم يبق منه شيء مفتوح
لا يوجد ما يُطابق معه
لا يوجد ما يُحوَّل
السجل الواحد يقول شيئين مختلفين
في أودو مسودة فقط
طرف واحد فقط يذكر التفصيل
طرف واحد فقط يذكر الكمية
طرف واحد فقط يذكر الضريبة
طرف واحد فقط يذكر تسويته
تأخر وصول المال
الكمية مختلفة
القراءة لم تكتمل
سُوّي هناك وغير معروف عندنا
طرف مطلوب غير مربوط
طرف مطلوب لم يُقرأ
الضريبة مختلفة
موجود هناك وغير موجود عندنا
سجلان لشيء واحد
رُبط بعملية أخرى
استُخدم السجل بأكثر من مبلغه
الفرق ضمن التقريب المعتمد
السجلات
ما يقوله كل طرف عنها، كما قُرئ آخر مرة
القواعد والموافقات
بعد طرح بعضها من بعض
متطابقة
تُركت كما هي
تحتاج جوابًا
بلا دليل
لم يحن موعدها
شركة الشحن
قناة البيع
مزود الدفع
أودو
المورد
بانتظار التحويل
متطابق
متطابق ضمن التقريب المسموح
ناقص عندنا
ناقص في أودو
لا دليل
جزئي
وافق شخص ثانٍ
تغيرت الأرقام فلم يُنفذ شيء
رفض شخص ثانٍ
تمت الموافقة، ولا قسم ينفذها هنا بعد
طُلب تركه كما هو
طُلب اعتماد الشهر
طُلب تصحيح المستند
طُلب السماح بتقريب
طُلب ربط سجل
عملية وصلت أو تغيرت متأخرة
تعذرت رؤيته هذه المرة
تغيّر المتابع أو السبب أو الموعد
وافق شخصان على تركه
جُمِّد الشهر
سُلِّم التصحيح
تغيرت السجلات
ظهر الفرق
فُتح من جديد
اتفقت السجلات
تغيّر أحد المفاتيح
مطابقة السجلات
المفتاحان الآخران يحتاجان إليه
مطابقة يومية
في الصباح الباكر بتوقيت الشركة، والشهر السابق كاملًا في أول أيام الشهر
الظهور في صفحات السجلات
قسم «المستندات والمطابقة» في صفحة الطلب والشراء والتسوية
مطفأ، لم يُطابَق
ما تفعله المطابقة لهذه الشركة
كل شيء مطفأ حتى يُشغَّل من هنا
كل عمليات هذه الأيام بطرفيها والفرق بينهما. ليوم واحد اختره مرتين
الدفاتر في أودو
تقرير المتجر
اعتماد التقرير لا يقفل الدفاتر، وإقفال الدفاتر لا يعتمد التقرير
عند الطرف الآخر
أودو: سطر كشف بنكي
أودو: قيد أو فاتورة
أودو: دفعة
تسوية قناة بيع
تحويل مستحقات
أمر شراء
فاتورة مورد
تسوية بائع
بانتظار شخص ثانٍ
ما الذي حدث
ما لم يفسره أحد
ما المطلوب
ما الدليل على ذلك
ما يمنع الاعتماد
ما تمت مطابقته
ما تمت قراءته
من يتابعه
سعر الصرف
خلل في الربط
رسوم أو ضريبة
لم يُسجل
سبب آخر
سُجل مرتين
فرق توقيت
مبلغ خاطئ
سجل خاطئ
أنت من طلب هذا، فالجواب لشخص آخر
لا يُربط من السجل إلا المتبقي منه
يلزم عند اختيار التكلفة مع هامش فقط
أمر الشراء المستلم
حساب المبلغ
إلغاء التقسيم
سُجل الجواب
تغيّر رقم في هذه النتيجة بعد تجميدها. جمّد الشهر من جديد
تمت مطابقة الشهر وتجميده
تمت مطابقة السجلات من جديد
العملتان مختلفتان
لا توجد عملية بهذا الرقم في هذه القائمة
يمكن تصحيح هذا، ولا يمكن تركه كما هو
سبق البت في هذا الفرق
هذا الموظف لا يملك صلاحية صفحات المطابقة
لم يعد هذا السجل موجودًا
لا يُقرأ هذا السجل إلا مع مطابقة الفترة كاملة
سبق أن ربط شخصان هذا السجل
سبق البت في هذه النتيجة
سبق إرسال هذا الطلب وهو ينتظر الجواب
ما يقرره المالك وحده
كل سؤال مغلق لكل شركة حتى يُجاب عنه. تبقى الأجوبة السابقة محفوظة بيومها وسببها.
ما تتحمله البضاعة منه
سجل فقط: لا يغير سعرًا ولا تكلفة منتج ولا مجموع المصروفات.
لا يُصحَّح ما لم يُقرأ
البيع والتسليم والمرتجعات
فواتير الطلبات ودفعاتها
أيام نقاط البيع
سطور البيع في أودو لا تُعرف أيها لأي سطر هنا. اكتب مرجع السطر في وصفه هناك
من يبيع ومن يدفع الضريبة
الشركة البائعة، ومن يدفع في كل قناة، وبضاعة البائعين.
فتح الإجابات
من يدفع الضريبة هنا؟
إجابات لم تُحسم بعد
أنت تختار، وتستطيع التغيير لاحقًا. يسري التغيير من يومه ولا يمس المستندات التي حُسمت.
القناة نفسها
شركتنا
مقسومة حسب نوع البيع
حسب تسجيل البائع
لم يُحسم
مثل البقية
تنتظر المستندات حتى تختار.
تأخذ القناة الضريبة من المشتري وتدفعها للدولة.
تدفع شركتنا ضريبة هذه المبيعات للدولة.
يدفع الضريبة البائع صاحب البضاعة.
لكل نوع بيع إجابته، وتختارها في الأسفل.
تنتظر مستندات هذه القناة حتى تختار.
تدفع شركتنا ضريبة ما يبيعه البائعون في متجرنا.
يدفع كل بائع ضريبة بضاعته.
البائع المسجل يدفع، وغير المسجل تدفع عنه شركتنا. وإن لم يُعرف تسجيله ينتظر المستند.
تنتظر مستندات بضاعة البائعين حتى تختار.
لم تعد لهذا البائع إجابة خاصة به.
بضاعتنا
بضاعة بائع
بيع إلى بلد آخر
رسوم القناة
موقعنا
تطبيقنا
أمازون
ترنديول
الشركة التي تبيع
اكتب كل شركة تفكر فيها ثم اختر واحدة منها. لا نكتب أي شركة نيابةً عنك.
مسجلة في الدفاتر.
ليست في الدفاتر بعد، لذلك تنتظر مستنداتها.
الشركة نفسها في الدفاتر
لا يُحسم المستند إلا إذا رُبطت الشركة بشركة في الدفاتر.
لا شيء منها
إضافة شركة
مسجلة في
مسجلة لضريبة
حرفان، مثل SA أو AE.
من يدفع في كل قناة
ما وجدناه معروض مع مصدره. هو اقتراح فقط، ولا يُطبَّق شيء حتى تحفظ.
إذا كانت مقسومة: من يدفع في كل نوع
قناة أخرى
اسم القناة
بأحرف لاتينية صغيرة، كما يسميها المتجر.
بضاعة البائعين عندنا
من يدفع الضريبة حين يبيع بائع في متجرنا، مع التوصيل.
كل المتاجر في هذا البلد
رقم البائع
إجابة مختلفة لبائع واحد
بائعون لا يُعرف تسجيلهم
تنتظر مستنداتهم حتى تكتب هل هم مسجلون ومن أي يوم.
تسجيل بائع
يحسب المتجر الضريبة ويراجعها أودو، وأي فرق يوقف المستند.
يحسب أودو الضريبة، والمتجر يراجعها فقط.
الإجابات عبر الزمن
كل إجابة ويوم بدايتها. لا تُمحى أي إجابة.
الشركة التي تبيع
من يدفع
بضاعة البائعين
أي طرف يحسبها
معروض ولم يُحفظ بعد
وُجد في القانون
إذا كانت شركتنا مسجلة في الضريبة هناك
إذا لم تكن شركتنا مسجلة هناك
لم نجد مصدرًا عن هذا بعد.
ما قاله البحث، ولم تُفتح الصفحة
هذه الإجابة قائمة بالفعل.
يدفعها البائع
لم تُختر الشركة التي تبيع في المتجر
الشركة المختارة ليست هي التي في الدفاتر
لا يُعرف هل البائع مسجل
للموقع والتطبيق إجابتان مختلفتان، والطلب لا يذكر من أيهما جاء
لا يُعرف في أي بلد المشتري
بلد المورّد غير مكتوب. اكتبه في صفحة المورّد أو البائع
بلد المورّد
بلد البائع
حرفان، مثل SA أو AE. به يُعرف هل يُستقطع من المدفوع له ضريبة.
لهذا النوع نسبة، فلا بد له من ضريبة في أودو
بلا بند ضريبة في أودو
إذا لم تكن في هذه الدفاتر في أودو ضريبة 0% لهذا النوع فقل ذلك مرة واحدة. يسري على كل قواعد هذا النوع، فتُرسل المستندات بلا بند ضريبة. اسأل المحاسب إن كان الإقرار الضريبي يحتاج إليه.
لا بند ضريبة له
اطلب ضريبته من جديد
عند ربط شركة تظهر مطابقة سجلاتها هنا
قبل الضريبة التي يضيفها المحاسبون
بضاعة بائع
لم تختر بعد كيف يُسجَّل
لم يُحدَّد له حساب
الدولة التي يخصها غير معروفة
بيع في الصندوق لبائع يبيع عن طريقنا، ولا يدخل في فاتورة اليوم
أعادت بوابة الدفع مبلغًا ولا يُعرف لأي استرداد
اختياراتك للدفاتر
اسأل محاسبك ثم اختر هنا. ما لم تختره ينتظر ولا يُرسل عنه شيء.
حُفظت اختياراتك
قُرئت الأسماء من Odoo
بضاعة البائعين
إذا كانت شركتنا هي التي تبيع، يحصل العميل على فاتورتنا. وإذا كان البائع هو الذي يبيع، فنحن نستلم المبلغ ونسلّمه له، ودخلنا هو العمولة.
من يبيع بضاعة البائعين
لم يُحفظ شيء بعد. مبيعات البائعين تنتظر حتى تحفظ.
شركتنا هي التي تبيع
البائع هو الذي يبيع عن طريقنا
قاعدة أخرى لبائع واحد
اكتب رقم البائع ثم اختر. هذه القاعدة تسبق القاعدة العامة.
رقم البائع
النقاط والهدايا والمناديب وتكلفة البضاعة
يُجاب عن كل سؤال مرة واحدة لهذه الشركة ويمكن تغييره لاحقًا. ما أُرسل من قبل يبقى كما هو.
نقاط العملاء
النقاط وعد للعميل. يُسجَّل عند استخدامها أو عند كسبها.
عند تحويلها إلى رصيد
عند كسبها
قيمة النقطة الواحدة
بعملة هذه الدولة.
مكافأة شحن المحفظة ودعوة صديق
مبلغ يضعه المتجر في محفظة العميل هدية.
مصروف تسويق
خصم على المبيعات
ما يكسبه مناديبنا
إذا كان راتبًا فيُسجَّل مع الرواتب ولا يُرسل من هنا شيء.
خدمة ندفع عنها لكل توصيلة
راتب
من يسجّل تكلفة البضاعة المباعة
واحد منهما فقط، وإلا حُسبت التكلفة مرتين. وما دمت لم تختر، تُرسل تكاليف المتجر كما هي اليوم.
مخزون Odoo
تكاليف المتجر
مستندات البائعين في Odoo
مع كل تسوية معتمدة تُسجَّل للبائع فاتورة بقيمة بضاعته. وتبقى للعمولة فاتورتها.
خدمة للمبالغ المستلمة عن بائع
خدمة للمبالغ المسلَّمة إلى بائع
دفتر المبالغ المسلَّمة إلى بائع
خدمة للبضاعة التي تشتريها شركتنا من بائع
دفتر البضاعة التي تشتريها شركتنا من بائع
ضريبة البضاعة التي تشتريها شركتنا من بائع
اختر ضريبة مشمولة في السعر، وإلا اختلفت الفاتورة عن التسوية.
بلا ضريبة
هذه الضريبة في Odoo
الحسابات في Odoo
تنتقل المبالغ بين هذه الحسابات. حدّد فقط ما تحتاجه اختياراتك.
دفتر هذه القيود
صندوق النقد
النقد الذي مع المناديب
تكلفة التوصيل بمناديبنا
مستحق للمناديب
البنك أو الصندوق الذي يُدفع منه للمناديب
أرصدة محافظ العملاء
مصروف التسويق
خصومات ممنوحة
مستحق للعملاء عن النقاط
فواتير العملاء
من يُصدر الفاتورة، وأين تُحفظ في Odoo.
من يُصدر الفاتورة الرسمية
جهة واحدة فقط تُصدرها. اسأل محاسبك.
المتجر، ويحفظ Odoo رقمها
منصة أخرى، ولا تُنشأ فاتورة في Odoo
دفتر المبيعات
دفتر الإشعارات الدائنة
اتركه فارغًا ليُستخدم دفتر المبيعات.
خدمة رسوم التوصيل
جهة الاتصال للضيوف
تُكتب عليها فواتير من يشتري بلا حساب. لتختارها بالاسم ابحث عنها في الأعلى.
جهة اتصال الضيوف بالاسم
مبيعات الكاشير
لكل عملية بيع فاتورتها
فاتورة واحدة لليوم
فتح نسخة الفاتورة من صفحة المستندات
يستطيع عندها فتحها الموظفون المسموح لهم بتلك الصفحة، ويُسجَّل كل فتح.
غير مسموح
طرق الدفع
لكل طريقة دفتر بنك أو صندوق في Odoo. حدّد فقط الطرق التي تستخدمها.
يدخل إلى
المبالغ المعادة تخرج من
الدفتر نفسه
دفتر:
نقدًا عند الكاشير
بطاقة عند الكاشير
محفظة العميل
إعادة المبلغ بتحويل بنكي
المدفوع للبائعين
المدفوع لصنّاع المحتوى
العمولات
فاتورة عمولتنا على البائع، وفاتورة صانع المحتوى علينا.
دفتر فواتير العمولة
خدمة عمولتنا
دفتر فواتير صنّاع المحتوى
خدمة عمل صنّاع المحتوى
الضريبة على عمولتنا
يجب أن تكون الضريبة المكتوبة في فاتورة العمولة في المتجر.
الضريبة على عمل صنّاع المحتوى
اسأل محاسبك هل صنّاع المحتوى مسجّلون في الضريبة.
ما لم يُحدَّد بعد
حدّد هذه قبل تشغيل أي شيء. إلى ذلك الحين تنتظر المستندات ولا تُرسل.
لا ينقص شيء في هذه الصفحة
الفواتير والإشعارات الدائنة
المدفوعات والمبالغ المعادة
عمولتنا
فواتير صنّاع المحتوى
بضاعة البائعين
المدفوع للبائعين وصنّاع المحتوى
النقاط والهدايا والمناديب
ما الذي تطلبه
للطلب
الأيام التي يكفيها الطلب
أقل كمية للطلب
المتجر يقترح ما تطلبه من المورّدين
يكتب المسودات التي تطلبها فقط، ولا يرسل أي طلب من نفسه.
البائعون يرون ما يطلبونه لمنتجاتهم
فقط ما دام المتجر نفسه يقترح الطلبات.
كم يومًا يجب أن يكفي الطلب من المورّد
كم يومًا يحتاج المورّد للتوصيل
للمورّد الذي لم تكتب أيام توصيله.
كم يومًا من المبيعات يبقى احتياطيًا
كم قطعة يجب أن تُباع قبل اقتراح عدد
كم يومًا يجب أن يتوفر المنتج قبل اقتراح عدد
حتى ذلك الحين يظهر عند المنتج الجديد «المعلومات لا تكفي».
يُباع منه :rate في اليوم، محسوبًا على :days كان فيها متوفرًا.
ما بقي يكفي :days، والتوصيل يحتاج :delivery.
تنتهي صلاحيته قبل أن يُباع ولم نحسبه: :pieces.
وصل إلى الحد المكتوب على المنتج: :pieces.
المطلوب لمدة :cover مع احتياطي :reserve: :wanted. المتوفر والقادم: :have.
المباع خلال :days من توفره: :pieces. هذا لا يكفي لاقتراح عدد.
أقل كمية يرسلها المورّد: :pieces.
يأتي في كراتين، في كل كرتون :pieces.
أكثر ما يُباع قبل أن تنتهي صلاحية الدفعة الجديدة: :pieces.
هذا أقل مما يرسله المورّد، لذلك لا نقترح شيئًا.
كم يومًا حتى يصل الطلب
منتجات تحتاج طلبًا من المورّدين
حدّد أولًا ما تريد طلبه
اختر مورّدًا لكل سطر حدّدته
اكتب عدد القطع في كل سطر حدّدته
تركناها لأن أحدًا طلبها قبلك
كُتبت المسودات
محجوز لطلبات مفتوحة
المباع يوميًا (30 يومًا)
المباع يوميًا (90 يومًا)
العدد المقترح
لماذا هذا العدد
لماذا لا يوجد عدد
في المسودات
آخر تكلفة
المعلومات لا تكفي
تنتهي صلاحيته قبل أن يُباع
ينفد اليوم
يكفي
التوصيل يحتاج
اختر المورّد
الكرتون وأقل كمية
خلال أسبوع
خلال أسبوعين
ما الذي سينفد، وكم تطلب منه وممن
ما الذي سينفد، وكم تطلب منه
المسودات
للطلب الآن
ما لديك لا يكفي مدة التوصيل والاحتياطي.
الطلب يكفي
الاحتياطي
غيّر القاعدة
أي المنتجات
بلا عدد مقترح
بلا مورّد
الاسم أو الرمز
هذه المنتجات موجودة في هذا المستودع. العدد المقترح لكل المستودعات معًا.
لا يوجد شيء بهذا الوصف
لا شيء يحتاج إلى طلب اليوم
كل المنتجات لها عدد مقترح
ما لديك وما في الطريق يكفي حتى يصل طلب جديد.
ما لديك يكفي حتى يصل طلب جديد.
تظهر هنا المنتجات قليلة البيع أو قريبة الانتهاء.
حدّد كل ما في هذه الصفحة
المحدّد
مسودة لكل مورّد، ولا يُرسل شيء.
اكتب المسودات
كيف يرسله المورّد
القطع في الكرتون
يُطلب عادةً من هذا المورّد
لا يظهر هنا ما هو في الطريق إليك من المورّد. اطرحه من العدد بنفسك.
نحسب سرعة بيع المنتجات كل ليلة. قبل أول حساب لا تكون هذه القائمة كاملة.
احسبها الآن
تم الحساب
يحسب سرعة بيع المنتجات
سعر الجملة الخاص بك
أقل طلب بأسعار الجملة الخاصة بك هو :amount
مجموعة جديدة
الصيدلية أو الصالون أو المحل الصغير يشتري هنا بأسعار خاصة به.
الصيدلية أو الصالون يشتري بأسعار خاصة به.
كلمة إلى العميل
وكم تبلغ البضاعة نفسها بسعر الجميع.
اطلب أسعار الجملة
بسعر الجميع
أقل من تكلفته
اشترته المجموعات هذا الشهر
ارفع الجدول
يطلب العملاء ذلك من حساباتهم، ويمكنك أن تضيف أي عميل إلى مجموعة بنفسك.
احذف المجموعة
مجموعات الجهات التي تشتري بأسعار خاصة، وأعضاؤها وطلباتها وأسعارها
كل الأنواع
يدفع الجميع
الجميع يدفع هذا أو أقل
لبضاعة المتجر نفسه فقط. وإذا كان للمنتج سعر خاص أقل، يُحسب السعر الأقل.
لك ولزملائك
ابتداءً من كم قطعة
أعطِ المجموعة سعرًا خاصًا لبضاعتك. لا يراه أحد غيرها.
تظهر هنا البضاعة التي بيعت بسعر مجموعة.
إلى أي مجموعة
يشتري أعضاؤها بأسعارها
النوع، إن كان واحدًا فقط
اتركه فارغًا إن لم يكن هناك حد
أقل مما يدفعه الجميع
تم القبول
أسطر لم تُقبل
تأكد من الرقم قبل أن تقبل الجهة.
أنشئ مجموعة أولًا، ثم اقبل الطلب.
أنشئ المجموعة
أسعار كثيرة دفعة واحدة
اسم الجهة
اسم المجموعة
لم تشترِ أي مجموعة شيئًا في هذه المدة
لا يوجد سعر لهذا المنتج
لا توجد أسعار خاصة بعد
لا توجد طلبات هنا
لا أحد في هذه المجموعة بعد
خصم على كل الأسعار
خصم على كل الأسعار، بالنسبة المئوية
لا يقرؤه إلا أنت والمتاجر التي تبيع هنا.
الطلبات السابقة تبقى بأسعارها التي بيعت بها.
لا تُحسب الطلبات الملغاة أو المرتجعة كلها.
ما دفعته المجموعات
سعر القطعة
أسعار للجهات والمحلات
أسعار خاصة
أسعار أُزيلت
أسعار سُجلت
أضف إلى المجموعة
رقم السجل التجاري أو الرقم الضريبي
نزّل الجدول وعدّله ثم ارفعه. السعر الذي تتركه فارغًا يُزال.
أزل هذا السعر
هل تزيل هذا السعر؟
عرّفنا بنشاطك
تُحذف المجموعة وأسعارها، وتبقى الطلبات بأسعارها. هل تحذفها؟
تشتري المجموعة في بلد واحد وتدفع بعملته.
حُذفت المجموعة
أُنشئت المجموعة. أعطها أسعارها الآن.
يُحسب أقل سعر ينطبق، ولا يُجمع سعران أبدًا.
أُزيل السعر
سُجل السعر
سُجل السعر، لكنه لا يغيّر شيئًا لأن الجميع يدفع هذا أو أقل.
سُجل السعر. انتبه: هو أقل من تكلفة البضاعة.
إدارة المتجر تنشئ المجموعات، وأنت تعطيها أسعارك.
لا توجد مجموعات بعد
يقرؤها العميل في حسابه
سيدفع هذا العميل سعر الجميع. هل تخرجه من المجموعة؟
لم نتمكن من قبول طلبك هذه المرة
نراجع بيانات نشاطك ونجيبك هنا.
ماذا تشتري، وكم تقريبًا؟
إعدادات المجموعة
مشتريات المجموعات
ما كتبوه
طلبات الانضمام
مجموعات الجملة
أسعار الجملة
أسعار الجملة متوقفة. يمكنك تجهيز كل شيء، ولا يشتري بها أحد بعد. زر التشغيل هنا:
اكتب اسمًا أو هاتفًا أو رقمًا
اكتب سعرًا في الأعلى، أو ارفع أسعارًا كثيرة في جدول.
سجّل السعر
أنت تشتري بأسعار الجملة
يمكنك أن تطلب مرة أخرى ببيانات أخرى.
ترى سعرك عند كل منتج له سعر خاص.
نشاطك
أسعارك
وصلنا طلبك
أُرسل طلبك. ستقرأ الجواب هنا.
يجب أن يكون السعر أكبر من صفر.
اختر بلد المجموعة.
لا يوجد عميل بهذه البيانات.
حُفظ. ولا يتغير أي طلب سابق.
سبق أن أجاب أحد عن هذا الطلب.
في هذه المجموعة أعضاء. انقلهم أولًا أو أوقف المجموعة.
يقرأ العميل الجواب في حسابه.
لا يوجد سعر في السطر، ولا سعر سابق ليُزال.
عدد القطع غير صحيح.
الجدول فارغ.
يشتري هذا العميل الآن بأسعار المجموعة.
هذا العميل في مجموعة بلد آخر، ولا يمكنك تغييرها.
عاد هذا العميل يدفع سعر الجميع.
لا يمكن قراءة هذا الملف كجدول.
هذه المجموعة تشتري في بلد غير بلد المنتج.
أسعار الجملة غير متاحة الآن.
أنت تشتري بأسعار الجملة بالفعل.
طلبك ينتظر الجواب.
أسعار الجملة
الصيدلية أو الصالون أو المحل الصغير يشتري بأسعار خاصة. تضع العملاء في مجموعات، ولا يرى هذه الأسعار أحد غيرهم.
سيدفع أعضاء المجموعات سعر الجميع حتى تعيد تشغيلها.
الكوبونات على بضاعة الجملة
يعمل الكوبون أيضًا على البضاعة التي تباع بسعر مجموعة.
أسعار جملة للبائعين
يمكن للبائعين أن يعطوا المجموعات سعرًا خاصًا لبضاعتهم.
جدول أسعار مجموعة الجملة
مفصولان
غير معروض للبيع
منتج واحد لعدة بائعين
حين يبيع عدة بائعين المنتج نفسه يراه العميل مرة واحدة ويختار البائع. ويبقى لكل بائع منتجه وسعره ومخزونه.
منتج واحد لعدة بائعين
يبيعه :sellers
من يبيع هذا المنتج
متوسط تقييمات المنتج عند كل هؤلاء البائعين
السعر مع التوصيل
من :amount
هذا العرض أمامك الآن
اختر هذا البائع
يظهر أولًا ما يمكن شراؤه الآن.
ثم يُحسب
أقل سعر مع التوصيل
أعلى تقييم للبائع
العرض الأقدم
السعر بعد الخصم، ومعه أقل تكلفة توصيل
متوسط ما كتبه العملاء عن منتجات البائع
المنتج الذي أُضيف إلى المتجر أولًا
لا يستطيع أي بائع أن يدفع مقابل ترتيبه.
أي عرض يظهر أولًا؟
يمكن شراؤه الآن
متوفر، ومتجر البائع مفتوح، ويباع في بلد العميل
قدّمه خطوة
يرى العملاء المنتج مرة واحدة ويختارون البائع
ابحث عن الباركود المتطابق الآن
ادمج منتجين
الميزة مطفأة: يرى العملاء كل عرض منتجًا مستقلًا
يمكنك دمج المنتجات الآن وتشغيل الميزة لاحقًا.
الاسم أو الباركود
بانتظار قرارك
غير مدموجة
لا شيء ينتظر قرارك
لا منتجات مدموجة بعد
لم يُرفض أي دمج
تصل إلى هنا تلقائيًا المنتجات التي لها الباركود نفسه والعلامة نفسها. ولا يُدمج شيء دون موافقتك.
تراهما جنبًا إلى جنب قبل الدمج
المنتج الأول
المنتج نفسه عند بائع آخر
قارن بينهما
راجعهما من جديد
اختر منتجين مختلفين
المنتجان الآن بانتظار القرار
لم نجد شيئًا جديدًا
منتجات جديدة للمراجعة: :pairs
دُمج المنتجان، ويراهما العميل منتجًا واحدًا
يبقى المنتجان منفصلين
عاد المنتج مستقلًا كما كان
رُتّبت العروض بالترتيب الجديد
الباركود مختلف
العلامة التجارية مختلفة
القسم مختلف
بطلب من بائع
من البحث أو من الإدارة
مطابقة الخيارات
لأحد المنتجين خيارات وليس للآخر أي خيار. تأكد من أنهما المنتج نفسه.
غير موجود عند هذا البائع
المنتج نفسه، ادمجهما
لا تدمجهما
سيقرأ البائع هذا السبب
يُحفظ السبب في سجل العمليات
باركود مختلف
افصله
فصل المنتج
يبقى المنتج وطلباته وتقييماته كما هي
منتجات يبيعها غيرك أيضًا
حين يتوفر المنتج عند عدة بائعين يراه العميل مرة واحدة ويختار البائع
أبيع هذا المنتج أيضًا
عروضك بجانب عروض غيرك
الترتيب :place من :sellers
عرضك يظهر أولًا
منتجك غير معروض للبيع الآن
نفدت كميتك، وعند غيرك كمية
متجرك مغلق الآن
عند غيرك سعر أقل مع التوصيل
بائع آخر تقييمه أعلى
كل شيء متساوٍ، والعرض الآخر أقدم
افصل منتجي
يرى العملاء منتجك مستقلًا من جديد، ولا يضيع منه شيء
لا منتج لك مدموج مع غيره بعد
أخبرنا أي منتجاتك يبيعها غيرك أيضًا
بانتظار القرار
دُمج
سحبتَ الطلب
فُصل
سحبت طلبك
أي هذه المنتجات هو نفسه؟
اختر منتجك أولًا
منتجك
لا باركود له، فابحث بالاسم
بلا باركود
هو نفسه
لا أحد غيرك يبيع منتجًا بهذا الباركود
ابحث بكلمة أخرى من الاسم
سنراجع طلبك، وتجد الرد هنا
فُصل هذا المنتج من قبل
سبق أن اتُّخذ قرار في هذا الطلب
أحد المنتجين لم يعد موجودًا
المنتجان مدموجان من قبل
كل منهما مدموج مع منتجات أخرى. افصل أحدهما أولًا.
المنتجان يباعان في بلدين مختلفين
المنتجان لبائع واحد
لهذا البائع عرض آخر للمنتج نفسه
منتجك مدموج مع غيره. افصله أولًا.
هذان المنتجان بانتظار القرار من قبل
مدموجة
مجاني
المدفوعات عبر البوابات
الأعمال الجارية والأخيرة
هذا الحساب متوقف
ما لديها لنا
ملفاتها
ما أبلغتنا به الشركة
لا يُطلب من الشركة شيء إلا عندما تضغط زرًا.
لم تعد في قائمتها
يرسله مدير حسابك لدى الشركة بصيغة CSV
اقرأها من الشركة
منتجات تمت مطابقتها
مطابقات للمراجعة
منتجات عدّتها الشركة
اقرأ المخزون
مطابقة منتج يدويًا
عندما يختلف رمز المنتج لديها عن رمزه لدينا
يُنشأ المنتج لديها دون أي كمية
أماكن تمت قراءتها
منتجات في قائمتها
مطابقات جديدة لمراجعتك
زيارة المندوب
مرة واحدة لكل مكان في اليوم
مكان الاستلام
شحنات تنتظر
لا يأتي مندوب بوسطة يوم الجمعة
من يسلّم الشحنات
اطلب المندوب
اقرأ أسماء أماكن الاستلام
تم طلب المندوب
اسأل عن حالتها
بانتظار تأكيد الشركة
مؤكدة
كشوف الشركة ورسومها
أنت تنقل الملفات بنفسك
لا يوجد ربط مع هذه الشركة. نزّل الشحنات المنتظرة، أدخلها لدى الشركة، ثم ارفع هنا ما تعطيك إياه.
نزّل الشحنات المنتظرة
شحنات بلا بوليصة
لتنزيل الملف، اجعل حجز الشحنات «محاكاة» في صفحة ما تفعله الشركة.
نزّل ملف Excel
في الملف أسماء العملاء وهواتفهم وعناوينهم. لا نحتفظ بنسخة منه، فاحذفه بعد استخدامه.
ارفع أرقام البوالص
رقم بوليصة الشركة أمام رقم كل شحنة.
ارفع حالات الشحنات
أين وصلت كل شحنة ومتى.
راجع الملف أولًا
نموذج فارغ
كلمات الحالة المقبولة
الملفات التي رفعتها
لم يُرفع أي ملف بعد
أسطر اعتُمدت
لم يُعتمد بعد
اعتُمد هذا الملف.
لم يتغير شيء بعد. راجع الأسطر ثم اعتمدها.
اعتمد الأسطر الجديدة
رقم الشحنة لدينا
نتيجة السطر
أرقام بوالص أو حالات شحنات تنقلها بنفسك
بانتظار مراجعتك
أُنشئ المنتج لدى الشركة
محتواه
عدد الشحنات
بضاعتها
البضاعة التي توردها
في قائمتها
دخلت المتجر
بانتظار الإدخال
تحتاج مراجعتك
اقرأ قائمتها
العودة إلى بضاعتها
كيف تدخل المتجر
تدخل متجر
لم يُحدَّد للحساب متجر يبيع فيه، لذلك لا يدخل منه شيء.
قراءة القائمة متوقفة
لم يُراجَع رد الشركة بعد
إدخال البضاعة إلى المتجر متوقف
متابعة المخزون متوقفة
القاعدة «:rule» تسأل عن «:fact»، والمتجر لا يسجل ذلك بعد.
المتجر لا يسجل هذا بعد.
لا يوجد ما يثبت أن :account تقبل هذه البضاعة: :kinds.
سجّل ما وافقت الشركة على نقله.
مندوبها
شحنات محجوزة تنتظر المندوب
إلغاء الزيارة لا يلغي أي شحنة.
طلب المندوب مغلق في هذا الحساب. افتحه من
لا توجد شحنات تنتظر. تظهر الشحنة هنا بعد حجزها.
تكون الشحنات جاهزة الساعة
يصل المندوب قبل الساعة
يغلق المكان الساعة
شحنات ارتفع سعرها قبل الإرسال
تنتظر هذه الشحنات موافقتك. لا يدفع العميل أي زيادة.
وافق على السعر الجديد
تغيّر السعر مرة أخرى. راجعه ثم وافق.
تمت الموافقة على السعر. افتح الشحنة وأرسلها.
لم تُطلب أي زيارة بعد
طُلب الإلغاء ولم تؤكده الشركة بعد
لم أجد الزيارة لدى الشركة
اضغط بعد أن تتأكد من حسابك لدى الشركة. إن كانت الزيارة قائمة فقد يأتي المندوب مرتين.
أعد الشحنات إلى الانتظار
تنتظر الشحنات زيارة جديدة
الشركة التي أوصلتها
ترجع البضاعة معها إن لم توجد قاعدة
غير محدد
الأقرب إلى العميل
الذي توجد فيه كل البضاعة
حسب الترتيب الذي أكتبه
هذا السوق غير موجود.
حدد مستودعًا واحدًا على الأقل.
أحد هذه المستودعات غير موجود.
لا يوجد مستودع فيه كل الكمية المطلوبة.
زوّد أحد المستودعات، أو أرسلها على دفعات.
:warehouse هو الوحيد الذي فيه كل الكمية المطلوبة.
لا يُعرف موقع العنوان.
لا يُعرف موقع :warehouse.
اكتب مدينة المستودع.
:warehouse هو الأقرب إلى العميل، على بعد نحو :kilometres كم.
عدة مستودعات على المسافة نفسها.
اكتب ترتيبًا للمستودعات.
كل البضاعة موجودة في :warehouse.
لا يوجد مستودع فيه كل البضاعة.
كل البضاعة موجودة في أكثر من مستودع.
ترتيب المستودعات لا يتضمن مستودعًا توجد فيه هذه البضاعة.
:warehouse هو الأول في ترتيبك الذي توجد فيه هذه البضاعة.
من أي مستودع تخرج البضاعة؟
لا يختار النظام مستودعًا.
يحتاج مدينة المستودع وعنوان العميل. إذا تساوت المسافة لا يختار النظام.
يخرج الطلب من مستودع واحد. إذا كانت البضاعة كلها في أكثر من مستودع لا يختار النظام.
يُؤخذ أول مستودع في ترتيبك فيه الكمية المطلوبة.
لا يوجد مستودع بعد.
اكتب رقم كل مستودع. الرقم 1 هو الأول. اترك الفراغ لما لا تريده.
يخص التغيير الطلبات الجديدة. الطلب السابق يبقى مع مستودعه.
لا يوجد عقد مكتوب مع هذه الشركة.
اكتب العقد وأسعاره.
لا يمكن حساب سعر في العقد: :part (:why).
لا يوجد في العقد سعر لـ: :part.
أسعار العقد مكتوبة بأكثر من عملة.
أكمل العقد أو بيانات البضاعة والعنوان.
لا يذكر العقد إن كانت الضريبة تُضاف إلى السعر.
اكتب ضريبة العقد، أو صفرًا إن لم توجد.
تكلفة تجهيز البضاعة غير معروفة.
تجهيز البضاعة
تقريب العقد
عدد السنتيمترات المكعبة المحسوبة كيلوغرامًا
اكتبه فقط إذا كانت الشركة تحسب الحجم إلى جانب الوزن.
يُقرَّب الوزن إلى الأعلى لأقرب (كغ)
يُقرَّب المبلغ إلى الأعلى لأقرب
الضريبة المضافة إلى الأسعار (%)
الفارغ يعني غير معروف. اكتب صفرًا إذا كانت الأسعار شاملة أو لا توجد ضريبة.
الأيام التي تعد بها الشركة
اتركه فارغًا إذا لم يذكره العقد.
يجب أن يكون هذا الرقم أكبر من صفر.
الضريبة فوق السعر
الوزن المحسوب
السعر صالح حتى
العقد، النسخة :number
التكلفة حسب العقد
ما طلبته الشركة فعلًا
لا شيء بعد
ينقص جزء من التكلفة.
كيف حُسب سعر العقد
أسعار الحساب
هذه أسعار الشركة كلها، وليست لهذا الحساب وحده.
اكتب أسعار هذا الحساب
أكثر من العقد، الفرق
أقل من العقد، الفرق
لا توجد شحنة يمكن وضعها في ملف الآن. سبب الانتظار مكتوب في صفحة كل شحنة.
شحنات في ملف تنتظر رقم البوليصة
ضاع الملف، أعطني إياه مرة أخرى
غير محدد
حسب قيمة البضاعة
حسب الوزن
بالتساوي بين الطرود
كله على الطرد الأول
مبالغ موقوفة
راجع صفحة البوابة واكتب ما يظهر فيها، ثم يوافق عليه شخص آخر.
المبلغ يخص هذا الطلب
المبلغ لا يخص هذا الطلب
ما يثبت ذلك
بانتظار شخص آخر
انسخ الرقم والمبلغ والعملة من صفحة البوابة. يجب أن تطابق الطلب.
يمكن بعدها دفع الطلب مرة أخرى. لا يُعاد أي مبلغ من هنا.
إرسال للموافقة
لا توجد مبالغ موقوفة
تظهر هنا المبالغ التي لا تطابق دفعتها
تم التسجيل. لا يتغير شيء قبل الموافقة.
يمكن دفع الطلب مرة أخرى
تم تأكيد الدفعة وأصبح الطلب مدفوعًا
تم تأكيد الدفعة، لكن لم يكتمل بها طلب. ستجدها في قائمة المدفوعات التي تحتاج مراجعة.
لم تعد هذه الدفعة موقوفة
مبلغ الدفع التجريبي لا يسدد أي طلب
وصل من البوابة جديد بعد الكتابة. راجعها مرة أخرى.
سبق أن كتب أحدهم عن هذه الدفعة، وهي بانتظار الموافقة
هذا الرقم يخص دفعة أخرى
العملة لا تطابق عملة الطلب
المبلغ لا يطابق مبلغ الطلب
اكتب رقم الدفعة لدى البوابة
أعطت البوابة هذه الدفعة رقمًا آخر
أكد شخصان أن المبلغ لا يخص هذه الدفعة
لم تذكر البوابة المبلغ أو العملة التي استلمتها
ذكرت البوابة مبلغًا آخر
ذكرت البوابة عملة أخرى
أحدهما تجريبي: المبلغ أو الدفعة
وصل المبلغ إلى حساب تاجر آخر
ذكرت البوابة دفعة أخرى
عملة هذا الجهاز ووحدته غير مسجلتين كما يتطلب المزوّد
هذه البوابة لا تذكر العملة أبدًا. تنتظر كل دفعة تأكيد شخصين، إلا إذا اخترت أدناه أن المقصود هو عملة هذا العقد الوحيدة.
اعتبار عملة هذا العقد هي المقصودة لدى البوابة
يمكن اختيار ذلك فقط عندما يقبل العقد عملة واحدة، ولهذه العملة
راجعت البوابة وأوافق
حساب العميل
البنك يظهر هذا التحويل بعملة أخرى.
حركات البنك محفوظة في صفحة البنك. حدد هناك أي حركة هي هذا التحويل.
نقد سلّمته شركة الشحن
كشوف هذه الشركة تُرفع في صفحة حسابها، ونقدها يُتابع هناك.
كشوف هذا الحساب تُقرأ في صفحة شركة الشحن نفسها، لذلك لا تُستلم هنا.
طلب من أكثر من مكان
أي مستودع يرسل، وكيف يُوزَّع سعر التوصيل
كيف يُوزَّع سعر التوصيل على الطرود؟
يدفع العميل سعرًا واحدًا، ولا يتغير ما يدفعه. التوزيع لحساباتك فقط. الطلبات السابقة تبقى كما هي.
يبقى سعر كل طرد غير معروف.
الطرد الأغلى يحمل جزءًا أكبر.
الطرد الأثقل يحمل جزءًا أكبر. يحتاج وزن كل منتج.
لكل طرد الجزء نفسه.
الطرود الأخرى بلا سعر توصيل.
حتى لو بقي متجر بلا طريقة دفع
التخزين الذي لا يخص شحنة بعينها
يغيّر ما يعرضه التقرير فقط، ولا يُسجَّل به شيء في الحسابات.
لا يُوزَّع، ويظهر مبلغًا واحدًا
بالتساوي على شحنات الشهر
على البضاعة، بعدد القطع وأيام بقائها في المخزن
لم يُقرَّر بعد كيف يُوزَّع التخزين
لم تخرج أي شحنة في ذلك الشهر
لم تُقرأ كميات البضاعة في ذلك الشهر
نصيب هذه الشحنات من التخزين
اسم المكان
الشخص المسؤول
اسم الشركة على البوليصة
تكملة العنوان
المحافظة أو المنطقة
الرمز البريدي
الطرود جاهزة من الساعة
آخر وقت لوصول المندوب
يغلق المكان الساعة
تخرج منه الطرود الآن
جهة أخرى تغلّف الطرود فيه
ويقبل بوليصتنا
ما تحتاجه منا
كل ما تحتاجه مكتوب
هذا ما ينقص
لا تبدأ الشركة بالشحن حتى تختار عملها والدول التي تشحن إليها.
رموز العقد
اكتبها كما أعطتك الشركة، حرفًا بحرف. اترك الفراغ لما لا تعرفه.
مكان تخرج منه الطرود
من أين تخرج طرودها
يُكتب هذا العنوان على البوليصة، ويأتي المندوب في هذه الساعات.
يُعرف بهذا المكان من أي دولة يخرج الطرد. اتفق مع الشركة على الاستلام بنفسك.
يأتي المندوب بين
مستودعنا فيه
لم يُربط بمستودع من مستودعاتك.
اربطه برمزه
أضف مكانًا
الخدمة والدفع
البوليصة
رقم الحساب
رمز الفرع (Entity)
عنوان نظام التجربة
بداية أرقامنا عندها
مجموعة الخدمة
نوع الخدمة
نوع خدمة الإرجاع
طريقة دفع الشحن
خيارات الدفع
رمز الدفع عند الاستلام
نوع جهة الاتصال
رقم نمط الخدمة
وحدة الوزن
وحدة الطول
وحدة الحجم
القاسم في الوزن الحجمي
نوع الطرود في طلب المندوب
رقم نموذج البوليصة
نوع ملف البوليصة
معنى رموز التتبع عندها
الرمز غير المكتوب هنا لا يغيّر حالة أي طرد. لحذف رمز أفرغ خانته.
رمز الشركة
معناه
ليس هذا عنوان تجربة من أرامكس
لا يمكن طلب المندوب من هنا قبل كتابة ساعات المكان.
الناقص
هذا المبلغ موجود في محفظة العميل، لذلك لا يُرسل مرة أخرى. اسحبه من المحفظة أولًا إن كان يجب أن يعود بطريقة أخرى.
لم يُرسل شيء. سيتجاوز المجموع ما دُفع، لأن جزءًا منه مسجل أنه أُعيد بطريقة أخرى. افتح النموذج مرة أخرى وعلّم على ما لم يُسلَّم.
علّم على المبلغ الذي لم يُسلَّم
مسجل أنه سُلِّم يدويًا
كيف عرفت أنه لم يُسلَّم
يُحفظ اسمك وهذا النص، ويُعلَّم السجل بأنه لم يُسلَّم
لم يثبت بعد أن هذا الحساب يسلّم ما يحصّله من نقد.
أثبت عمل «النقد عند الباب» لهذا الحساب ثم أعطه إياه.
يجيب عنه إثبات «النقد عند الباب» في صفحة عمل الحساب. لا يُكتب هنا.
مندوبنا، برمزه عند الشركة
العقد يقول إن المتجر يرسل شركة التوصيل بنفسه.
رقم بوليصتنا
حجم الطرد
لم يُذكر
متوسط
ضخم وخفيف
ضخم وثقيل
هل يفتحه العميل قبل الاستلام؟
ملاحظة للمندوب
يقرؤها من يوصل الطرد. لا تكتب فيها ما لا يجب أن يعرفه.
أخبر الشركة عن هذا الطرد
يذهب مع الحجز. لا تُسأل أي شركة الآن.
اصنع شحنته وأخبر الشركة عنها
تنتظر الشحنة حتى تطلقها أنت. لا يخرج شيء الآن.
اصنع الشحنة
صُنعت الشحنة وهي تنتظر الإطلاق
لهذا الطرد شحنة بالفعل، أو لا تُصنع شحنته هنا.
رسم التخزين ومن يحمله
لم تحاسب الشركة على تخزين هذا الشهر ولا الماضي.
حُسبت عن الشهر
حُسبت حتى اليوم
أيام العدّ: :count
يظهر مبلغًا واحدًا، والسبب
اختر كيف يُقسم التخزين
ومن يحمله غيرها
حُجز عندها
تابع طردًا حجزته في لوحة الشركة
نسأل الشركة عن الرقم أولًا، ولا نحجز طردًا ثانيًا.
اعرض بضاعته
لا يوجد طلب بهذا الرقم في متجر هذا الحساب.
كل ما في هذا الطلب له طرد.
اكتب كم قطعة في الطرد.
نتابع الطرد من الآن.
طلبات ينقصها رمز الشركة
تجد الرمز في لوحة فلكستوك. لا تُطبع بوليصة ولا يُطلب إرجاع من دونه.
رمزه عند الشركة
تحقق منه واحفظه
الشركة تعرف هذا الرمز، وقد حُفظ.
اختر بيدك من يعيد البضاعة
اختيارك يسبق القواعد. لا نطلب شيئًا من أي شركة الآن.
من يعيد البضاعة؟
مطلوب عندما تختار شركة
إرجاع أم استبدال؟
```

`resources/lang/sa/new-messages.php`

```php
شبكة غير متماثلة، بلاطة كبيرة بجانب أخرى أصغر
حدّ أدنى فوق مدة إرجاع القسم، القيمة صفر تترك مدة الإرجاع كما هي
صف من المنتجات، اختر المصدر (الجديد، الأكثر مبيعًا، قسم)
مهملة، الذاكرة المؤقتة ممتلئة
كل ما هنا مُنقّح قبل عرضه، أثر الاستدعاء مكان شائع لتسرّب المفاتيح
كل تغيير يحمل الرصيد الناتج عنه، يُقرأ السجل دون إعادة تشغيله.
عرض شرائح بعرض الشاشة، أضف شريحة لكل حملة
حجم ما تفحصه المنصة في المرور الواحد، ارفعها مع نمو السوق
صورة في جهة ونص في الأخرى، مظهر تحريري
تغيّر السعر من :from إلى :to، بنسبة :percent%، عبر :source.
المراقبة: تعديل الإعدادات
المراقبة: قراءة السجلات
المراقبة: عرض اللوحات
المراقبة: عرض الأخطاء والتتبّعات
المراقبة: عرض البنية التحتية
المراقبة: عرض الأمان
لا شيء لفعله، قد تكون الحادثة في تلك الحالة أصلًا.
لم تُسوَّ بعد، هذا ما ستكون عليه.
عرض فلاش واحد فقط يمكن تفعيله، اختر عرضًا هنا لإظهار عرض مختلف
في وضع العملة الواحدة لا تُطبَّق أسعار الصرف في أي مكان، حتى حيث تكون مخزّنة
اختياري، تظهر في شريط التصنيفات الفرعية على المتجر
«اطلب خلال كذا ليُشحن اليوم»، عد تنازلي حتى وقت الإغلاق
اختر منتجين على الأقل، تُضاف إلى السلة معًا
البحث غير متاح، أعد المحاولة
أُلغي التحديد، تغيّرت الفلاتر
بعض النقاط لا تُرسَل مهما كانت الإعدادات: المال والهوية والحذف. هذه القائمة غير قابلة للضبط عمدًا
وضع الاختبار، لا ينتقل أي مال
لم تعد هذه المهمة في قائمة الفاشلة، ربما عالجها شخص آخر.
لم تستجب خدمة العمليات. شاشات الطلبات والمخزون غير متأثرة، هذه الصفحة تجمّعها فقط.
حجز المنصة ضد استيلاء الحسابات، مدّته ما يعيد فريق المخاطر ضبطه بعد أي حادثة
سيطابق هذا :matched منتجًا، وهو أكثر من :cap المسموح بها في التشغيلة، لن يُطبَّق أي شيء.
القيمة الدقيقة التي تتوقعها واجهة التنفيذ للدفع عند الاستلام. غير موثّقة، انسخها من LogesTechs. تبقى طلبات الدفع عند الاستلام معلّقة ما دام الحقل فارغًا.
لا توجد مخططات للاستجابات، يجب التحقق من ربط الحقول مقابل استجابات حقيقية
مورّد دروب شيبينغ، تشحنه M5AZN إلى عميلك.
مستودع تورود بوينت، يحتفظ بمخزونك ويجهّز المنتج ويشحنه.
بانتظار تأكيد الحجز
متوقف، لا يوجد أي اتصال خارجي
قراءة فقط، أي تسجيل دخول وقراءات؛ لا يُكتب أي شيء لدى المزوّد
مباشر، الكتابة لدى المزوّدين مسموحة (تحكمها مفاتيح المزوّد)
مورّد دروب شيبينغ، يشحن إلى عميلك من مخزونه.
مستودع تنفيذ، يحتفظ بمخزونك ويجهّز الطلبات ويشحنها.
للعرض فقط، لا يُعلّم الطلب كمُسلَّم أبدًا
تم إنشاء سرّ ويب هوك، انسخ الروابط الآن
لم يُمكن الوصول إلى الكتالوج، فلا شيء معروف في الاتجاهين. لا يعني هذا أنه فارغ
ماي فاتورة: السعودية
غير مربوط، فلا يُرحَّل عنه شيء، والرفض يسمّيه.
محفوظ، اتركه فارغًا للإبقاء عليه
لا يوجد بانر مرتبط، استخدم الصورة بالأسفل
عدم تحديد شيء يعني كل الواجهات، استخدم هذا فقط لإخفاء قسم عن تطبيق واحد
مخفي، الصفحة الرئيسية المركّبة استبدلت موضعه
لم تختر قسم منتجات بعد، اختر واحدًا ليظهر هذا الجزء.
لم تختر بائعًا بعد، اختر واحدًا ليظهر هذا القسم.
غير منشور، لن يظهر
من فعل ماذا، لأي سجلّ، ومتى، إضافة فقط
ماذا يعمل
تأخّر الطابور، لا يجري قياسه
زمن ريديس، لا يجري قياسه
شهادة TLS، لا يجري قياسه
أطفئه
العملة الجديدة أم القديمة
العملة الجديدة تحمل رمز القديمة نفسه. حدّد بأيهما كُتبت الأسعار، وبأيهما تحسب كل شركة دفع وشحن. لا يُحوَّل أي مبلغ.
الجميع يحسب بالعملة نفسها
لا يبدأ البيع هنا حتى يحسب الجميع بالعملة نفسها
الأسعار وتكاليف الشحن والحدود
حُفظ الاختيار، ولم يتغير أي مبلغ.
مطلوب دائمًا
فقط إذا احتاجته وسيلة الدفع
غير مطلوب
يُتحقق منه قبل إرسال الطلب أو بدء الدفع. ولا يُسأل عنه من حُفظ بريده من قبل.
هل هو مطلوب؟
لم يُحدَّد: كما كان من قبل
حُفظت قاعدة البريد الإلكتروني
اكتب بريدك الإلكتروني للمتابعة
البريد الإلكتروني غير صحيح. راجعه وحاول مرة أخرى.
لسوق آخر المسار نفسه
محامٍ في ذلك البلد
مستشار ضريبي في ذلك البلد
من له صلاحية اعتماد النصوص القانونية
المدير المالي
مدير العمليات
مدير المتجر
المدير التقني
يختلف عن المسودة ويبقى كما كُتب
مسودات أسواق جديدة
كل مبلغ بعملة هذا السوق، ولا يُحوَّل من عملة أخرى.
كل ما في المسودات موجود، ولا شيء يُضاف.
محافظات / مدن ستُضاف
جهّزه شخص أو فتحه أو أوقفه، فلا تغيّر المسودة فيه شيئًا.
أُخرج هذا السوق من الخدمة، والمسودة لا تعيده.
يمكن اختيار محافظاته ومدنه من قائمة
أضف المسودات
شحن مجاني ابتداءً من
أكبر شحن للمحفظة
أصغر شحن للمحفظة
أقل طلب
أماكن العنوان
كسور العملة
اللغة الأولى
الأسماء بكل لغة
أرقام الهاتف
الرمز البريدي
المنطقة الزمنية
لا شركة ولا ضريبة ولا سعر ولا سعر صرف ولا تكلفة شحن ولا حساب دفع. يُدخل كلًّا منها صاحب القرار فيه من صفحة إعداد السوق.
لم يُحدَّد بعد، فلا يوجد
راجع ما سيُضاف وما سيبقى قبل الحفظ. لا يُفتح أي سوق من هنا.
رموز الدخول تُرسل من حساب رسائل خاص به
أقل طلب والشحن المجاني والحدود
يبقى كما هو
عنوان استلام المرتجعات متفق عليه
مبلغ الشحن المجاني محدد
حُفظت مبالغ السوق
إعدادات الخادم تعرّفه مسبقًا
شركة الشحن حددت المدن التي تصلها وعدد الأيام
أُضيفت المسودات، ولم يُفتح أي سوق.
سجل الأسواق متوقف. فعّل البيع في عدة دول أولًا.
أقل طلب بعملته محدد
لا يستطيع النظام التحقق منه، فاسأل عنه
ما لا تتضمنه المسودة
سيُملأ الناقص
سيُضاف كمسودة
صاحب القرار
قرارات أخرى مطلوبة
يمكن فتح السوق بدونها، لكن يلزم من يقررها.
سيُملأ
جلب ما تغيّر في Odoo
إبلاغ Odoo بما حدث في المتجر
تحرير القطع التي حجزها Odoo لعمليات دفع انتهت
البحث عن مبيعات لم يُبلَّغ بها Odoo
قراءة الرفوف التي يعدّها Odoo
يُسأل Paymob عن الدفعة بهذا المفتاح. لا يُعرض المفتاح المحفوظ أبدًا، وترك الحقل فارغًا يبقيه كما هو
مفتاح API
مقارنة المتجر مع Odoo لكل شركة
البحث عن مبالغ لم تصل إلى Odoo
تحديد ضريبة ما بيع
كتابة مسودات المصروفات المتكررة
العناوين ومطابقة الشحن
ماذا تسمّي كل شركة شحن مدننا، والحالات القليلة التي تحتاج قرارك
دولة بهذا الحجم تُقارن بالأمر geography:compare
الدولة تبقى دولة
يمكن للعميل اختيار مكان من هذا المستوى
إذا لم يذكر المصدر العالمي أماكن مستوى ما، فملف منك يكمله
رفع ملف
تحدد معنى كل عمود وترى النتيجة قبل أن يتغير أي شيء
الاسم يحتاج إلى حروف، 200 على الأكثر
اكتب اسمًا أو رقم المكان
لا يمكن أن يتبع المكان نفسه
حدد هل المكان مشكوك فيه أم لم يعد مسكونًا
المكان يتبع مكانًا من مستوى أكبر
وجود المكان في الدليل لا يفتح سوقًا ولا شحنًا
أضف مكانًا هنا
أضف منطقة
أضف ترجمة أو اسمًا آخر
أضف الاسم
أضف المكان
رابط المصدر
كل الدول
حسب مستويات الدولة
العودة إلى البداية
العودة إلى المستويات الأصلية
ستُلغى المستويات التي كتبتها لهذه الدولة وتعود الأصلية. هل تتابع؟
استورد الأماكن
أعد المكان
سيعود المكان إلى الاستخدام والعرض. هل تتابع؟
استيراد العالم
ستُنزّل ملفات العالم كله وتدخل كل دولة وحدها. الدولة التي ستفقد أماكن كثيرة تنتظر قرارك. وما عدّلته بيدك يبقى. هل تتابع؟
تحديث الدولة
حسب المستوى
رمز الاتصال
قارن بينهما
استكمال المستويات الناقصة
يجلب الدول التي لم تُستورد، والقديمة التي ينقصها مستوى
تصحيح الاسم
الدول المستوردة
الدول المنتهية
دول ينقصها مستوى
الدول المجهزة
الدول التي تبيع فيها
هذه الأرقام تعني ما يذكره المصدر، لا أن كل أحياء الدولة موجودة
دليل الأماكن
كل دولة حتى قراها وأحيائها
يحتفظ المكان برقمه وعناوينه. وما تحدده ينتقل إلى الجديد.
قسّمه إلى مكانين
نزّل جدولًا فارغًا
الفارغ يعني اليوم
أول أسطر الملف
شكل الرمز البريدي
من أي يوم
استعادة الإصدار السابق
ستعود الدولة إلى الإصدار السابق. أرقام الأماكن تبقى، وما عدّلته بيدك يبقى. هل تتابع؟
راجعته وهو صحيح
الاستيراد والتغطية
ما في الدليل من كل دولة، وكيف يزيد
في العنوان
مشكوك فيه
هو نفسه مكان آخر
الترخيص يسمح لمتاجر أخرى باستخدامه
عناوينه تذهب إلى
احفظ المستوى
احفظ المستويات
ستتغير فورًا الأماكن التي يختارها العملاء في هذه الدولة. هل تتابع؟
احفظ الاسم
احفظ الموقع
انقله هناك
انقله تحت مكان آخر
المستوى والموقع على الخريطة
المستوى
مستويات العنوان
ماذا يسمّي الناس كل مستوى، وأيها يُطلب في العنوان
تغيّر شيء هنا في هذه الأثناء. راجع ما يرتبط بالمكان ثم أعد المحاولة.
راجعه شخص
أنشئ المكان الجديد
هل يختاره العميل
اختر مكانًا آخر مستخدمًا في الدولة نفسها
يبقى هذا الرقم للطلبات القديمة ويقود إلى المكان الباقي
لن يُعرض هذا المكان بعد الآن، وستقود عناوينه إلى الآخر. يمكنك إعادته. هل تتابع؟
ادمج المكانين
اسم المكان الجديد
لا يستخدمه أي عنوان محفوظ ولا شركة شحن بعد
كما يُكتب محليًا
لم يعد المصدر يذكره
لا يوجد مكان بهذا الاسم
جرّب كتابة أخرى، أو ابحث في الدولة كلها
لم يُقرأ أي سطر في الملف كمكان
لم يغيّره أحد بعد
لم يعد أحد يسكنه
لا مصدر موثوق يذكر كم عددها
لم تُستورد بعد
ليس في الملف
لا يُعرض للعملاء
غير مستخدم
يُقرأ الملف أولًا. لا يتغير شيء حتى تنشره.
لا شيء تحت هذا المكان بعد
أضف مكانًا هنا أو ارفع ملفًا بالأماكن
عن الملف كله
أقدم من نصف سنة
بأي شروط تستخدمه، مثل CC BY 4.0
حدد العمود الذي فيه الاسم
العمود الواحد له معنى واحد
يُقسّم المكان المستخدم فقط
افتح المكان
عدد السكان
المكان الذي يتبعه
الأماكن
مكان في الدليل
لم يعد مذكورًا
مُستبعد
أماكن تحته
الرموز البريدية
انشر
ستدخل الأماكن المعروضة هنا إلى الدليل. يمكنك استعادة الإصدار السابق. هل تتابع؟
أوقف المكان
لن يُعرض بعد الآن. العناوين والطلبات القديمة تحتفظ به، ويمكنك إعادته.
لن يستطيع العملاء اختيار هذا المكان. هل تتابع؟
اقرأ الملف
الإصدارات
ابحث عن دولة
ابحث بأي اسم
ابحث في
اعرض التالي
ملف JSON بهذا الحجم يحتاج كائنًا واحدًا في كل سطر
يتوقف العمل بعد الدولة الحالية. يمكنك استئنافه. هل تتابع؟
أوقف استخدام هذا الاسم
تعذّرت قراءة الملف المضغوط
يجب أن يحتوي الملف المضغوط على جدول واحد فقط
الملف المضغوط يحتوي على ملفات كثيرة جدًا
لا يمكن أن يكون يوم الدمج في المستقبل
الدليل ما زال فارغًا
استورد العالم مرة واحدة لتظهر الدول هنا
تعذّر حفظ الملف. حاول مرة أخرى.
يجب أن يكون ملف JSON قائمة كائنات
الملف فارغ
الملف كبير جدًا
الملف كبير جدًا بعد فك الضغط
هذه أولها
يجب أن يسمّي السطر الأول الأعمدة
احفظ الملف بترميز UTF-8 ثم ارفعه مرة أخرى
حُفظت مستويات الدولة
الاسم الذي يستخدمه أهله
يجب أن يكون المكان الأعلى مستخدمًا وفي الدولة نفسها
المكان الذي يبقى
أُضيف المكان
تغيّر المكان
استخدم الاسم نفسه في المرة القادمة لتُحدَّث الأماكن نفسها
تعذّرت قراءة الجدول
المصدر لا يذكر أيًا منها
في الجدول أعمدة كثيرة جدًا
في الجدول أسطر كثيرة جدًا. قسّم الملف.
يبدأ العمل خلال دقيقة
تُستورد هذه الدولة الآن. حاول بعد دقائق.
لم يعد هذا الملف هنا. ارفعه مرة أخرى.
اكتب اللغة بحرفين، مثل ar
هذا النوع من الملفات لا يُقرأ هنا
لن يُعثر على المكان بهذا الاسم، حتى بعد الاستيراد القادم. هل تتابع؟
لم يعد هذا الاسم موجودًا
لا يمكن دمج هذا المكان مع ذاك
لا يمكن إيقاف هذا المكان
هذا المكان ليس في الدليل
هذه الإحداثيات غير ممكنة
ملف هذا الإصدار لم يعد على الخادم
تقدّم هذا العمل في هذه الأثناء. راجعه مرة أخرى.
حرفان، مثل ar أو en
ارفع الملف
شاهد أماكنها
ينتقل فقط ما يتبع هذا المكان مباشرة
ما ينتقل إلى المكان الجديد
ما يرتبط به
ما هو موجود من الدولة
نوع الاسم
يتبعه
ينتقل معه كل ما يتبعه
معنى الأعمدة
الفرق بين الإصدارين
مُستبعد من هذا الإصدار
يُستخدم حين لا يذكره السطر
مصدره
من أعدّ الملف
ماذا يقول كل عمود
كتبه المتجر
باسم عربي
باسم إنجليزي
برمز بريدي
معروض للعملاء
اسم مكرر في المكان نفسه
بلا إحداثيات
محافظة
مركز
مركز أصغر
أصغر تقسيم
نطاق
مدينة أو قرية
اختياري
لا يُطلب
ترجمة
بحروف أخرى
كتابة أخرى
اسم قديم
الاسم الدارج
مستخدم
لم يعد مسكونًا
مدموج
أُضيف اسم
أوقف اسم
صُحح الاسم
نُقل تحت مكان آخر
تغيّر المستوى
تغيّرت الإحداثيات
دُمج في مكان آخر
ضمّ مكانًا آخر
قُسّم
راجعه شخص
حدّثه استيراد
لم يعد المصدر يذكره
استيراد العالم
تحديث دولة
استكمال المستويات الناقصة
ملف مرفوع
استعادة الإصدار السابق
يبدأ بعد قليل
تنزيل وترتيب
قيد الإدخال
مقروء وغير منشور
مستخدم
استُبدل
ستختفي أماكن كثيرة. راجع الأرقام قبل النشر.
لا يوجد في الملف أماكن لهذه الدولة، فلن يتغير شيء
لم تدخل هذه الدولة. وما كان قبلها باقٍ. استأنف العمل.
دول لم تدخل:
لم يكتمل العمل. وما كان قبله باقٍ. استأنفه.
لا توجد دولة تحتاج إلى استكمال الآن
بلا اسم
دولة غير معروفة
مستوى غير معروف
إحداثيات غير ممكنة
المكان الأعلى غير موجود
أكثر من مكان أعلى يطابق
لم يُذكر المكان الأعلى
رقمنا غير معروف
الدولة ليست في الدليل بعد
السجل نفسه موجود في دولة أخرى
نقله المصدر وهو مستخدم
المكان المرتبط به لم يعد موجودًا
ليس مكانًا
أماكن يتبع بعضها بعضًا
الاطلاع على دليل الأماكن
تعديل الأماكن وأسمائها
استيراد الدول واستعادتها
ينفذ عمليات الاستيراد المطلوبة في دليل الأماكن
يبحث كل شهر عن أماكن أحدث
دليل الأماكن
كل الدول حتى القرى والأحياء، على خادمك. لا يفتح سوقًا ولا شحنًا.
أماكن أحدث كل شهر
ينزّل أماكن العالم مرة كل شهر ويُدخل ما تغيّر. الدولة التي ستفقد أماكن كثيرة تنتظر قرارك.
الرقم في المصدر
رقم المكان الأعلى
الرقم في هذا الدليل
رقم الأعلى في هذا الدليل
المستوى
الاسم العربي
الاسم الإنجليزي
أسماء أخرى
خط العرض
خط الطول
عدد السكان
الرموز البريدية
دليل العالم
الاستيراد والتغطية
شركات الشحن
المطابقة
تحتاج قراري
طلبات متأثرة
محاكاة
سجل القرارات
ينطبق هذا على
حساب حقيقي
حساب تجريبي
لم تُضف أي شركة شحن هنا بعد
اختر شركة شحن مربوطة ودولة، ثم تُقرأ قائمة مدنها في الخلفية.
اختر شركة شحن
أماكن تحتاج قرارًا
طلبات متوقفة بسببها
لا يوجد طلب ولا عنوان محفوظ يحتاج مكانًا هنا بعد، فلا يوجد ما يُقاس.
حُسم تلقائيًا
الأماكن المطلوبة
القراءة الأخيرة للقائمة لم تكتمل.
لم يُربط شيء ولم يُحذف شيء بسببها، وما زالت آخر قائمة كاملة مستخدمة. ستُعاد القراءة تلقائيًا.
عرض القراءة
لا شيء يحتاج قرارك
كل مكان يحتاجه طلب أو عنوان محفوظ تم حسمه.
قائمة هذه الشركة لم تكتمل بعد
لا تظهر الأسئلة إلا بعد قراءة قائمة كاملة مرة واحدة.
اتخذ القرار
قد يُقصد أكثر من مكان
غير موجود في قائمة الشركة
لا يوجد في قائمة الشركة شيء بهذا الاسم. ابحث فيها عن كتابة أخرى، أو حدّد أنها لا تخدم هذا المكان.
يتعارض مع رابط قائم أو مع منطقته
أُوقف الرابط لأن شيئًا تغيّر
رقمه لديهم
رقمه لدينا
لا يوجد، يُستخدم الاسم
يتبع
يوصلون إليه
نعم
لم يُذكر
آخر ظهور في القائمة
الاسم نفسه
الاسم مشابه فقط
المنطقة نفسها
المنطقة غير مذكورة
المنطقة غير معروفة
منطقة أخرى
الشركة لا تسمح باختيار هذا المكان
مربوط بمكان آخر لدينا
رُفض سابقًا
لكل طلب إلى هذا المكان، الآن ولاحقًا.
أسماء أخرى
غير مربوط بعد
القرار لا يرسل أي شحنة. الطلبات المنتظرة تعود إلى مسارها المعتاد بموافقاته.
تراجع عن آخر قرار
هل تريد التراجع عن آخر قرار لهذا المكان؟ سيعود ما كان قبله.
لا يوصلون إليه
هل تؤكد أن هذه الشركة لا توصل إلى هذا المكان؟
اسم آخر تستخدمه هذه الشركة له
احفظ الاسم
أماكننا
أماكن
ابحث في قائمة الشركة
الاسم أو الرقم
القائمة كاملة
افتح ما يتبعه
عرض المزيد
لا يوجد طلب متوقف بسبب مكان
إذا توقف طلب لأن الشركة لا تعرف مدينته، فسيظهر هنا.
بعد القرار تكمل هذه الطلبات طريقها وحدها، بالفحوص والموافقات المعتادة نفسها. لا تُرسل أي شحنة من هذه الصفحة.
طلبات يحلها قرار واحد
لم نتعرف على المدينة
المكتوب لا يطابق أي مدينة لدينا، أو يطابق أكثر من مدينة. صحّحه في عنوان الطلب.
يوصل إليه
لا يوصل إليه
يحتاج قرارًا
التغطية غير معروفة
غير مستخدم
تأخذ الاسم كما هو، فلا حاجة إلى ربط
أماكن مختلفة قُرئت
العدد الذي تعلنه الشركة
رُبطت يدويًا
تحتاج قرارًا
روابط موقوفة
متعارضة
لا يوصل إليها
تغطيتها غير معروفة
طلبات منتظرة
اقرأ القائمة الآن
أوقف الاستخدام
هل تريد إيقاف استخدام هذه القائمة؟ تبقى روابطها محفوظة إلى أن تعيد تشغيلها.
هل تريد استخدام هذه القائمة مجددًا بروابطها السابقة؟
استخدمها
لا توجد شركة مربوطة تقدّم قائمة أماكن
اربط شركة شحن أولًا. الشركة التي تأخذ اسم المدينة لا تحتاج شيئًا هنا.
يمكن إضافتها
الإضافة تقرأ قائمة الأماكن فقط. لا تفتح دولة ولا ترسل شيئًا.
إلى دولة
حرفان، إن كان ذلك مهمًا
كما يكتبها العميل
يعرض ما سيُرسل إلى كل شركة. لا يُرسل شيء ولا تُسأل أي شركة.
حسب الجدول الرسمي
الوحيد بهذا الاسم والمنطقة
حسب اسم آخر معتمد
الخاصية متوقفة
هذه الشركة غير مستخدمة هنا
تأخذ الاسم، فلا حاجة إلى ربط
ليس من أماكن هذه الدولة في قائمتنا
الشركة تحتاج المدينة لا المنطقة فقط
غير مربوط بعد
ينتظر قرارًا
قررتم أنهم لا يوصلون إليه
الشركة تقول إنها لا توصل إليه
لا تذكر الشركة إن كانت توصل إليه
لم تعد الشركة تذكره في قائمتها
لم تعد الشركة تسمح باختياره
أعطته الشركة رقمًا آخر
الرقم صار لمكان آخر
نُقل إلى منطقة أخرى
استُبدل الحساب بحساب آخر
لم يُتخذ أي قرار بعد
شركة الشحن
أُضيف اسم آخر
تغيّر الحساب فأُوقفت روابطه
أُضيفت شركة
أُوقف استخدام شركة
رُبط تلقائيًا
أُوقف رابط
تم التراجع عن قرار
اعتُمد رابط
رُفض رابط
أُلغي استخدام رابط
حُدد أنه لا يوصل إليه
أُضيفت، وستُقرأ قائمتها في الخلفية.
أُوقف استخدامها، وروابطها محفوظة.
تُقرأ القائمة في الخلفية، عادةً خلال دقائق.
حُفظ قرارك
اتخذ شخص آخر قرارًا لهذا المكان بعد أن فتحت الصفحة. راجعه مجددًا قبل أن تقرر.
لا يوجد قرار للتراجع عنه
لا يوصل إليه
هذه الشركة لا توصل إلى هناك
توقفت في المنتصف
لا تذكر الشركة شيئًا
تُقرأ الآن
لم تتأكد نهاية القائمة
القائمة أطول من الحد المسموح لقراءتها
وصلت الصفحة نفسها مرتين
لم تنتهِ القراءة في الوقت المحدد
تغيّر العدد المعلن أثناء القراءة
وصلت أماكن أقل من العدد المعلن
رقم واحد لمكانين
القائمة أقصر بكثير من السابق
العناوين ومطابقة الشحن
تُربط مدن كل شركة شحن بمدننا تلقائيًا حيث يكون الأمر مؤكدًا، ولا تُسأل إلا عن الباقي، مرة واحدة لكل مكان
قراءة مدن شركات الشحن
الإمارة
المحافظة
البلدية
الولاية
المنطقة السكنية
المركز أو المدينة
المنطقة أو المدينة
تعذّر تحميل القائمة. تحقق من اتصالك.
لم نجد مكانًا بهذا الاسم.
قائمة هذا المكان ليست جاهزة بعد. اكتب الاسم بنفسك.
لا يوجد ما تختاره هنا بعد هذا.
عرض أماكن أخرى
اختر الخانة التي قبلها أولًا
لم يعد هذا المكان متاحًا. اختر مكانًا آخر.
اختر المدينة التي تتبعها منطقتك، واكتب اسم المنطقة في خانة الحي.
اكتب اسم مدينتك أو منطقتك في خانتها.
الرمز البريدي في هذا البلد له شكل آخر. تأكد منه.
ابحث عن مدينتك أو منطقتك
اكتب اسمها بالعربية أو الإنجليزية
منطقتي ليست في القائمة
اسم المنطقة الناقصة
أخبر المتجر أنها ناقصة
شكرًا لك. سجّلنا الاسم وسنراجعه.
اكتب اسم المكان فقط، بلا أرقام ولا شارع.
هذا المكان ليس في البلد المختار. اختره من جديد.
لا نستطيع تأكيد التوصيل إلى هذه المنطقة بعد. لم يُخصم منك أي مبلغ. اختر عنوانًا آخر أو تواصل معنا.
لا نعرف هل يوصّل الناقل إلى هذا العنوان. لم يُخصم منك أي مبلغ. راجع المدينة أو اختر عنوانًا آخر أو تواصل معنا.
هذا الطلب أثقل مما يقبله الناقل في شحنة واحدة. لم يُخصم منك أي مبلغ. اطلب عددًا أقل أو تواصل معنا.
بلدان ليس لنا فيها متجر
البلد الذي لا متجر لنا فيه يُسعَّر بعملة المتجر المرسِل
ما يستطيعه العنوان
لكل قدرة مفتاحها الخاص، وكلها تبدأ مغلقة.
المتجر الذي مفتاحه مغلق يعمل كما كان من قبل.
اطلب العنوان كما هو في بلده
يختار العميل البلد أولًا ثم مناطقه ومدنه، مع بحث سريع.
التوصيل إلى بلد ليس لنا فيه متجر
يتيح لك فتح مسار إلى بلد كهذا من صفحات الشحن. تشغيله وحده لا يفتح أي مسار.
اسمح للعملاء بذكر منطقة ناقصة
يُحفظ اسم المكان فقط، ولا يُحفظ من كتبه.
تأكد أن شركة الشحن تصل إلى العنوان قبل الدفع
لا يُخصم شيء إن تعذر تأكيد التوصيل إلى المكان، ويُعاد التأكد قبل إرسال الطرد.
ينتظر تشغيل وضع العنوان
ينتظر تشغيل نموذج عنوان البلد
حُفظت المفاتيح.
أماكن لم يجدها العملاء
انظر إلى الاسم ثم أضفه إلى القوائم أو ارفضه. وضع العلامة هنا لا يغيّر أي قائمة.
بانتظار النظر
أُضيف إلى القوائم
أعد النظر فيه
أضفته
حُفظ قرارك.
لا أسماء هنا
عندما لا يجد عميل منطقته ويذكرها، تظهر هنا.
يقع في
مرات ذكره
يجري تجديد الاتصال مع أوتو. حاول بعد دقيقة
لم يُحفظ رمز التجديد لحساب أوتو هذا بعد
لم تقبل أوتو رمز التجديد لهذا الحساب
تغيّر الحساب أثناء تسجيل الدخول. حاول مرة أخرى
باقة هذا الحساب في أوتو لا تشمل هذه الخدمة
طلبت أوتو تقليل عدد الطلبات. سنسألها مرة أخرى بعد قليل
هذه الخدمة مغلقة في حساب أوتو
أوتو لا ترد الآن
أوتو تعرف هذا الحساب وترد عليه
فعلي
قراءة بيانات الحساب
قراءة المستودعات والعلامات وشركات التوصيل والطلبات من أوتو
ربط المدن
قراءة مدن أوتو والأماكن التي توصل إليها شركاتها
طلب الأسعار
السؤال عن تكلفة كل شركة وموعد توصيلها
إرسال الطلبات
تسجيل طلب المتجر لدى أوتو
حجز الشحنات
طلب شركة توصيل لتستلم وتوصل. لهذا تكلفة
طباعة البوالص
جلب بوليصة شحنة محجوزة من قبل
متابعة الشحنات
السؤال عن مكان الشحنة وقراءة إشعارات أوتو
الإلغاء
طلب إلغاء شحنة أو طلب من أوتو
طلب استلام البضاعة من العميل
بضاعة محفوظة في مستودع تديره أوتو
كتابة المخزون
تغيير الكميات المسجلة لدى أوتو
قراءة المبالغ المحصلة
قراءة ما حُصّل وما خُصم وما حُوّل
ما زالت هناك شحنة قائمة لهذا الطلب في OTO، لذلك لم تُحجز شحنة ثانية
مدينة هذا العنوان غير مربوطة بمدينة في OTO. اخترها من القائمة
بلد صنع هذا المنتج غير مسجل
الشحنة إلى بلد آخر تحتاج إلى وصف البضاعة وقيمتها وعملة القيمة
لم يعطِ OTO سعرًا لهذه الشحنة
لا توجد شركة توصيل من الشركات المسموحة تستطيع أخذ هذه الشحنة
الدفع عند الاستلام غير ممكن لشحنة إلى بلد آخر
لا يوجد سعر متغير ينتظر موافقتك هنا
لا توجد قاعدة تسمح بشركة توصيل لهذه الشحنة بعد
لم يبق في هذه الشحنة ما يمكن إرجاعه
كل ما ترسله أنت من هذا الطلب موجود بالفعل في شحنة
لا يمكن إرجاع شحنة قبل تسليمها
لا يمكن استبدال شحنة إلا إذا سُلّمت أو عادت أو كانت تحتاج إلى متابعة
هذا الحساب في وضع التجربة فقط، لذلك لم يُرسل شيء إلى OTO
تغيّر الطلب في هذه الأثناء. راجعه مرة أخرى قبل الإرسال
هذا الطلب غير جاهز للإرسال: راجع حالته ودفعته
مكان الاستلام هذا غير مستخدم
ارتفع سعر شركة التوصيل قبل إرسال الشحنة. اقبل السعر الجديد أو اختر شركة أخرى. لا يدفع العميل شيئًا إضافيًا
هذا الطلب منتهٍ بالفعل
البيع من نقطة البيع لا يُشحن
هذا الطلب عند شركة توصيل أخرى بالفعل
هذا الطلب جاء من قناة بيع ويُشحن بالطريقة التي تطلبها القناة
يظهر الطلب في OTO ولا تظهر له شحنة بعد
عقدك الخاص يقدم الخدمة نفسها
لا تبقى هذه الكمية من هذا الصنف
قواعدك لا تسمح بشركة التوصيل هذه
لم يؤكد أحد أن شركة التوصيل هذه تقبل هذا النوع من البضائع
أنت تشحن مع هذه الشركة مباشرة وليس عبر OTO
شركة التوصيل هذه لا تحصّل هذا المبلغ نقدًا
قيمة هذه الشحنة أعلى مما تقبله شركة التوصيل
هذا الرقم يخص طلبًا آخر في OTO. ضع لهذا المتجر بادئة خاصة به
لم يعد هذا العرض متاحًا لهذه الشحنة. اختر من جديد
لا توجد خطة لهذه الشحنة في OTO
هذا السعر بعملة غير عملة الطلب
طُلب هذا من قبل ويجري التحقق منه
لم ترد شركة التوصيل بعد. ستُعاد محاولة الإلغاء تلقائيًا
وزن هذا المنتج غير مسجل. اكتبه في المنتج أو أدخل وزن الشحنة
منصة شحن، ترسل بضاعتك أنت مع شركات التوصيل المربوطة بها.
مدة صلاحية السعر
توقيع رسالة الطلب الجديد
ما يشمله توقيع رسالة خطأ الشحنة
شكل الرد الذي يعرض عدة مرتجعات
حُفظت الإعدادات
حسابات OTO
لا يوجد حساب OTO بعد
أضف حسابًا في الأسفل. يبقى مغلقًا حتى تفتحه بنفسك
إضافة حساب
إضافة الحساب لا تتصل بـ OTO ولا ترسل شيئًا
تجريبي أو فعلي
لا يمكن تغيير هذا لاحقًا. الحساب التجريبي لا يرسل طردًا حقيقيًا أبدًا
حرفان: البلد الذي فُتح فيه الحساب
الباقة غير معروفة بعد
الربط
شركات الشحن
المدن
البوالص والمرتجعات
الرسائل والأخطاء
لم يُفحص هذا الحساب بعد
ما دام مغلقًا لا يُطلب من OTO أي شيء لهذا الحساب
رمز التجديد
من صفحة الربط البرمجي في حساب OTO. يُحفظ مشفّرًا ولا يظهر مرة أخرى
مفتاح توقيع الرسائل
المفتاح نفسه الذي تعطيه لـ OTO. تُرفض كل رسالة بلا توقيعه
كلمة إضافية في ترويسة الرسالة
فقط إن وضعت واحدة في OTO
حذف هذا المفتاح
ما المسموح له
كل خيار مستقل، وكلها تبدأ مغلقة
طريقة الحجز
طريقة واحدة فقط حتى لا يُحجز الطرد مرتين
الطلب أولًا ثم الشحنة
الشحنة مع الطلب في خطوة واحدة
حروف قبل رقم الطلب
تميّز أرقام متجرين في حساب OTO واحد
عقود من
أسعار OTO نفسها، أو عقدك مع شركة الشحن
العقد
عقد OTO
عقدك الخاص
دقائق الاحتفاظ بالسعر
بعدها يُطلب السعر من جديد قبل إنشاء الطرد
معامل الحجم
الطول × العرض × الارتفاع بالسنتيمتر مقسومًا على هذا الرقم هو الوزن الحجمي
من يستخدم هذا الحساب
اترك السطر فارغًا إن لم يكن مهمًا
الشركات
رموز أماكن الاستلام
العلامات التجارية
الفروع
الخدمات
ضع فاصلة بين القيم
يحتاج إعدادًا
يحتاج باقة أعلى
لم يُجرَّب بعد
لا يُستخدم هنا
بدءًا من باقة
عناوين استقبال رسائل OTO
انسخ كل عنوان إلى حسابك في OTO
جلب المستودعات من OTO
عدد المستودعات التي جُلبت:
لا يوجد مستودع للإرسال منه بعد
اجلبها من OTO ثم اختر ما ترسل منه
افتح مستودعات الحساب وفعّل ما ترسل منه
لم يعد في قائمة OTO
الإرسال من هنا
مستودعنا
غير مربوط
كيف تخرج البضاعة
من مستودعنا
يرسله الفرع
يستلمه العميل من الفرع
من مستودع خارجي متعاقد معه
عبر نظام إدارة المستودع
ساعات العمل
شركات الشحن المسموحة
تُطبَّق أدق قاعدة تناسب الطرد. وبدون قاعدة لا تُعرض أي شركة
لا توجد قاعدة بعد
أضف قاعدة تحدد من يحمل طرودك
تنطبق على
كل الطرود
رقم المتجر
اتركه فارغًا لكل المتاجر
الإرسال من
الإرسال إلى
حرفا البلد، أو فارغ للكل
إضافة قاعدة
شركة الشحن
شركات الشحن
كما تكتبها OTO، بترتيب تفضيلك
ما عُرض حتى الآن
شركات تتعامل معها مباشرة
لا تُعرض مرة ثانية عبر OTO
أيها أولًا
الأرخص
الأسرع
ترتيبي الخاص
العطور
السوائل
البخاخات
مستحضرات التجميل
لا تُعطى هذه البضائع إلا لشركة تذكرها هنا
الفئات من هذا النوع
الشركات التي تنقلها
اسأل شركة الشحن أولًا. الفراغ يعني أن لا أحد ينقلها
وجود المدينة في القائمة لا يعني أن التوصيل إليها متاح
عدد المدن التي جُلبت:
لم تُجلب أي مدن بعد
البوالص
اختر حتى 25 طردًا. الطباعة لا تنشئ شحنة جديدة
تعمل هذه الروابط لوقت قصير. اطلبها من جديد إذا انتهت
لا توجد طرود محجوزة للطباعة
جلب البوالص
لا توجد مرتجعات بعد
طُلب ولم يصل رد بعد
حُجز الإرجاع
رُفض الإرجاع
تحققت في OTO: لم يُنشأ
رسائل OTO
لا توجد رسائل بعد
بانتظار المعالجة
حُفظت لصفحات الأموال
حُدّث الإرجاع
ليس من طلباتنا
الطلب غير موجود هنا
طلبنا نحن، لا جديد
ما زال الإرسال قيد التحقق
حالة غير معروفة هنا
حُدّثت الحالة
لم تؤكد OTO الرفض
رفضت شركة الشحن الطرد
طرود لم يتأكد إرسالها
طرود رفضتها شركة الشحن
طرود ارتفع سعرها
طرود تنتظر أن ترسلها
مرتجعات بلا رد
رسائل تعذرت معالجتها
حسابات فيها خطأ
تجهيز طرد عبر OTO
تجهيز طرد بديل
من أين
الإرسال من
ما الذي في الطرد
ما يبقى يكون لطرد آخر
المتبقي للإرسال
الوزن بالكيلوغرام
اتركه فارغًا لاستخدام أوزان المنتجات
المقاس بالسنتيمتر
الثلاثة معًا أو لا شيء
الطول
الارتفاع
عدد الصناديق
إلى أين
المدينة لدى OTO
اختر فقط إذا كانت المدينة المربوطة ناقصة أو خاطئة
المدينة المربوطة
للإرسال إلى بلد آخر فقط
تقرؤه الجمارك. اكتب الحقيقة
وصف المحتوى
عرض الأسعار
تحديث العرض
تظهر العروض هنا
عرضها لا يحجز شيئًا
هذا ما سيُرسل
السعر صالح حتى
هذا الحساب في وضع التجربة. لا يصل شيء إلى OTO
الموعد المتوقع
آخر وقت للاستلام
التكلفة
هذا ما تدفعه أنت لشركة الشحن. ما يدفعه العميل لا يتغير
إنشاء هذا الطرد
المستبعدة
الطرد جاهز. راجعه ثم أرسله من هذه الصفحة
ارتفع السعر أثناء المراجعة. اعرض الأسعار من جديد
عبر OTO
رقم الطلب في OTO
رقم الشحنة
بديل عن طرد آخر. افتحه
قبول هذا السعر
رفضت شركة الشحن هذا الطرد. اختر عرضًا آخر
الحجز بهذا العرض
إرجاع البضاعة
تستلمها شركة الشحن من العميل. لهذا تكلفة ولا يعيد المبلغ تلقائيًا
الإرجاع إلى
الوصول إلى OTO
قراءة بيانات الحساب
عرض الطلبات
البحث عن طلب
قراءة حالة الطرد
قراءة سجل الطرد
قراءة المستودعات
قراءة العلامات التجارية
قراءة شركات الشحن
قراءة فروع شركات الشحن
قراءة المدن
قراءة مدن التوصيل
قراءة مدن الاستلام
التحقق من عنوان محدد
أسعار عقود OTO
أسعار عقودك الخاصة
أسعار طلب موجود هناك
عرض خيارات التوصيل
أوقات توصيل للاختيار
إرسال طلب
تعديل طلب
حجز شحنة
إلغاء شحنة
طباعة بوليصة
طلب إرجاع
البحث عن إرجاع
قراءة حركات الرصيد
قراءة رسوم الشحنات
قراءة المبالغ المحصلة
شراء رصيد
سحب المبالغ المحصلة
تفعيل عقد شركة شحن
البحث بالعنوان الوطني المختصر
طرود لم تؤكدها شركة الشحن منذ ساعات
يوجد صندوق بهذا الاسم من قبل.
يحتاج الكرتون إلى باركود خاص به، غير باركود القطعة.
آخر تعديل لهذه الكمية لم يصل رده بعد. اقرأ المخزون أولًا.
يُبرم العقد مع الشركة الأخرى خارج هذه الصفحة، وهنا تُكتب بياناته فقط.
لا تكون الكمية أقل من صفر.
تظهر قائمة الأسعار للمقارنة فقط، ولا تُسجَّل تكلفة.
رقم قديم
يوجد منتج آخر بنفس رمز SKU.
حسب إعداد الحساب
لم يصل رد بعد
اسأل قائمة الأسعار
أخبر المستودع بقدومها
اعرض ما ينتظر
الطلب لا يعني الوصول. عدّ البضاعة عند وصولها.
التشغيلات المستلمة، الأقرب انتهاءً أولًا
صناديق الشحن
الفروع التي يتوفر فيها المنتج
مرتجع لم يُفحص
طُلب ولم يصل رد
غير مطابق
بحاجة إلى مراجعة
الكراتين والعبوات
نقد الدفع عند الاستلام
نقد تقول إنها حصّلته
نُقل إلى رصيدك لديها
تحويل إلى حسابك البنكي
خُصم
رمزه لدى شركة الشحن
قارن بإجمالي الحساب
مكتوب ولم يُثبت
مُثبت
رقم العقد
العقد مع المستودع
عدد شركة الشحن
عددنا نحن
تعديلات لم يصل ردها
(العملة غير مذكورة)
لمن البضاعة في المستودع المتعاقد معه
للدفاتر المحاسبية. يُحفظ اختيارك ويظهر، ولا يُسجَّل به أي مخزون.
شركتنا
شركة المستودع
الضريبة في رسوم المحفظة
تُكتب بجانب كل تكلفة تُسجَّل من الآن. ويبقى المبلغ كما خُصم.
شاملة الضريبة
غير شاملة الضريبة
لا ضريبة عليها
من يُدخل فواتير التخزين والتغليف الشهرية
لا تصل عبر الربط. تُدخل من التكاليف التشغيلية، ثم الفواتير.
المحاسب
موظف المستودع
لا توجد فواتير كهذه
عملة الحساب
تسجيل ما خُصم كتكلفة
إنشاء المنتجات والصناديق لديها
مطابقة المنتجات
الاستلام من الفرع
قراءة الرسوم والتحويلات
قراءة المخزون
إرسال بضاعة إلى مستودعها
تعديل المخزون لديها
كل شيء متوقف حتى تشغّله.
اليوم المتوقع
توقعها
ضع لهذا المنتج رمز SKU خاصًا به أولًا.
خارجة
لا تُرسل البضاعة إليه إلا بعد هذا.
الأماكن والمنتجات والمخزون والمال
الارتفاع (سم)
في الأماكن
موجود في القائمة من قبل. طابقه بدلًا من إنشائه.
تمت مطابقته أو طلبه من قبل.
جُمع
تنقل شحناتك فقط، ومخزونك يبقى كما هو.
تم التعديل لديها
لم يتم التعديل لديها
قائمة شحناتها تقول
لم تُقرأ قائمتها بعد
الأماكن
تُحجز قطعها مرة واحدة، وفقط إذا توفرت كلها.
محفوظة هنا ولا تُرسل إلى شركة الشحن.
الطول (سم)
سطر كشف البنك
إنشاء منتج لديها
أنشئه لديها
أضف هذا الصندوق لديها
طابق هذا المنتج بقائمة شركة الشحن أولًا.
المطابقة متوقفة لهذا الحساب.
اسمه لديها
لا يتوفر في أي من فروعك هناك.
لا توجد بيانات تحصيل بعد
لا توجد رسوم لهذه الأيام
لا يوجد مكان بعد
لا يوجد مكان في هذا الحساب يخزّن بضاعتك
لم يُطابَق أي منتج بعد
لا يوجد منتج واحد محدد في المتجر بهذا الرمز SKU.
غير صالح للبيع
رقم الشحنة
منها غير صالح
في الطريق إليه
منتج له وضع مختلف
سطر البنك للتحويلات البنكية فقط.
تتم المطابقة تلقائيًا عند تطابق SKU فقط، ولا يكفي تشابه الاسم أبدًا.
فقط ما لا يوجد في قائمتها
فقط حيث تخزّن شركة الشحن بضاعتك
طلبات تنتظر التغليف هناك
منتجاتنا مقابل قائمتها
مستودعنا
عدد القطع فيه
مستودع شركة أخرى بعقد
مستودعنا، للشحن فقط
فرع يستلم منه العميل
فرع يرسل الشحنات
مستودع على نظام شركة الشحن
أماكن خروج البضاعة
قائمة الأسعار
السعر المُرسل إليها
احجز قطعها
محجوز للطلبات
شحن رصيد محفظتها (ليس تكلفة)
اقرأ قائمتها وطابق
اقرأ مخزونها
اقرأ قائمتها أولًا، فقد يكون المنتج موجودًا.
اقرأ هذه الأيام
قراءة الرسوم متوقفة لهذا الحساب.
متاح للبيع
المرجع في البنك
أرسل شحنة من هنا
رمز SKU لديها
رمز SKU في متجرنا
ما زال لدى الشركة حسب أرقامها
تحصيل النقد من العميل لا يعني أنه حُوّل إليك.
الضريبة المُرسلة إليها
عدّلها لديها
البنك يقول
لم يصل رد صالح من شركة الشحن
لا تخزّن بضاعتك هنا
لا تُبلَّغ شركة الشحن بالتشغيلة التي تُرسل أولًا.
بلا مكان محدد حسب أرقامها
الشركة تقول
الشركة تقول إنه غير متوفر
الشركة تقول إنه متوفر
غير معروف بعد. اقرأ مخزونًا لتعرف.
لم تؤكد شركة الشحن أن هذا الحساب لديه نظام مستودعات.
عقد هذا المكان لا يشمل اليوم.
عقد هذا المكان مكتوب ولم يُثبت بعد.
عدد شركة الشحن هو المعتمد هنا، لذلك لا يُرسل عددنا.
العدد في هذا المكان
غير موجود في القائمة.
القائمة أطول من أن تُقرأ دفعة واحدة. اختر أيامًا أقل.
لا يوجد هذا الرمز SKU في قائمتها.
المنتجات في قائمتها
السطور المقروءة
الشركة الأخرى
المنتجات المقروءة
القطع غير الصالحة جزء مما وصل، فلا يمكن أن تزيد عليه.
أُخرجت القطع غير الصالحة
حُجزت قطع هذه الشحنة هنا.
إجمالي الحساب مقابل الأماكن
لا يوجد فرق لإغلاقه.
ليسا المنتج نفسه
لا تُرسل مرة أخرى تلقائيًا. اقرأ المخزون أو اكتب ما حدث.
الرقمان متطابقان.
شركة الشحن هذه لا تعرض رسومها هنا.
شركة الشحن هذه لا تخزّن بضاعة.
شركة الشحن هذه غير معرّفة هنا.
تمت تسوية هذا من قبل.
هذا متوقف لهذا الحساب.
احفظ العدد
سطر البنك هذا مرتبط بتحويل آخر.
هذا الطلب لا ينتظر التغليف هنا.
هذا النوع من الأماكن لا عقد له.
لا يتوفر في هذا المكان ما يكفي من كل المنتجات، لذلك لم يُحجز شيء.
هذا المكان لا يخزّن بضاعتك.
لا يمكن تخزين هذا المنتج لدى شركة شحن.
هذا الرمز SKU مطابق لمنتج آخر.
القطع التي وصلت
نظام المستودعات لهذا الحساب
رقم البوليصة
الوزن (كجم)
تكلفة كل شحنة
نوع كل مكان، وعدد مَن هو المعتمد فيه
ما الذي يثبت سبب الفرق
فيمَ يُستخدم هذا الحساب
نوع المكان
أين يُحفظ العقد الموقّع
الحساب كله
عدد مَن هو المعتمد
العرض (سم)
لا توجد شحنة مطابقة لدينا
بدونها تظهر الرسوم التي لا عملة لها ولا تُسجَّل.
أضف مكانًا
اكتب منتجًا واحدًا على الأقل وعدد قطعه.
اكتب إثباته
اكتب الرموز التي أعطتها شركة الشحن لأماكنك.
اكتب ما عُدّ من كل منتج.
اكتب مع مَن عقد هذا المستودع ورقمه.
لا يوجد هذا الحساب في المتجر.
الدفع عند الاستلام غير متاح لهذه المنتجات. اختر طريقة دفع أخرى.
سعر الشحن إلى هذا العنوان مختلف. راجع المجموع الجديد ثم ادفع.
سطور لا توضّح الشركة معناها
قراءة قائمة منتجاتها
إنشاء منتج لديها
إضافة مقاس صندوق لديها
قراءة مخزون مستودع
قراءة إجمالي المخزون
تعديل المخزون لديها
إبلاغ المستودع ببضاعة قادمة
عرض الطلبات المطلوب تغليفها
الإبلاغ عن تغليف طلب
البحث عن فروع يتوفر فيها منتج
قراءة السعر المتوقع لشحنة
الناقص
آخر استيراد
الأسماء بلغات أخرى
كل الدول الأخرى
لا تُنفّذ المعادلات الموجودة في الملف
جدول أماكن لدليل العالم
العميل يختار شركة التوصيل
عرض ثلاث طرق مسموحة على الأكثر عند الدفع. ما يدفعه العميل لا يتغير. يحتاج أيضا إلى حساب فعلي وقاعدة ترتيبها اختيار العميل
العميل يحدد وقتا مناسبا
عرض الأوقات التي تذكرها OTO. الوقت رغبة وليس وعدا، ويرسل مع الطلب
العميل يستلم من فرع شركة التوصيل
عرض الخدمات التي تنتهي في فرع أو خزانة استلام، مع أماكنها في المدينة. شركة التوصيل هي التي تحدد المكان
اختيار العميل
ما اختاره العميل غير متاح الآن. اختر شركة التوصيل بنفسك
اختار العميل
طريقة التوصيل هذه لم تعد متاحة. اختر من جديد
كيف تحب أن يصلك طلبك؟
سعر التوصيل لا يتغير
المتجر يختار لي
نختار الأنسب لطلبك
من :from إلى :to أيام عمل
تستلمه من فرع شركة التوصيل
عند الدفع الآن فقط
فروع شركة التوصيل في مدينتك
شركة التوصيل تخبرك بالفرع الذي تستلم منه
الوقت الذي يناسبك
ننقله إلى شركة التوصيل. هو رغبة وليس وعدا
قُرئت قوائم الأموال
رسائل عن الأموال بانتظار قراءة قوائمها
إدارة حسابات شركات الشحن
رؤية المفاتيح المحفوظة محجوبةً وكتابة مفاتيح جديدة
كتابة قواعد «من يشحن لمن»
اعتماد قواعد الشحن والرجوع إلى نسخة أقدم
حجز طرد لدى شركة شحن
إلغاء طرد محجوز
طلب إرجاع بضاعة
تسوية النقد الذي حصّلته شركات الشحن
هذه الخطوة مع شركات الشحن غير ممنوحة لدورك. اطلبها ممن يدير الأدوار
صلاحيات الشحن منفصلة
تغيير حساب شركة الشحن والحجز والإلغاء والإرجاع وتسوية النقد: كل واحد منها يحتاج إذنًا باسمه في الدور. ما دام مغلقًا يبقى باب الربط كافيًا كما هو اليوم
طرود هذا الطلب
بانتظار تأكيد الحجز
تأكّد الحجز
يرى البائع طرود طلباته
يرى البائع في لوحته وفي تطبيقه حال كل طرد ترسله المنصة من بضاعته، وما يوقفه، ورقم تتبّعه. لا يرى الكلفة ولا حساب الشركة ولا اسم المخزن ولا طرود غيره.
من يشحن لمن
شركاتك وحساباتها، وما الذي أُسند إلى كل حساب
افتح حسابًا
حسابات تعمل الآن
الشركات مرتبة بالاسم، وليس هذا ترتيب استخدامها.
غير مسندة
تعمل كما كانت
متوقفة عن الحجز
خارج مدة العقد
لا حساب لك عند هذه الشركة بعد.
غير مرتبط بمتجر واحد
يعمل بإعداداته السابقة
لم يُسند إليه أي عمل
إلى أين يشحن
يبدأ الحساب الجديد مطفأً بلا عمل ولا طرق، ولا يُنشأ شيء عند الشركة.
الشركة وفرعها
ليس لهذه الشركة فرع بهذا الاسم.
اسم الحساب
اسم تعرفه أنت، مثل: بوسطة القاهرة.
المتجر الذي يخدمه
لا يمكن اختيار هذا
لم يُبنَ الربط مع هذه الشركة بعد.
الخدمة
الحساب كله
لا ينقصه شيء
الخطوة التالية
آخر فحص
حفظ المفاتيح
إثبات العقد
فحص الحساب بنجاح
إسناد عمل إليه
فتح طريق
افحص الحساب الآن
يقرأ فقط ولا ينشئ شيئًا عند الشركة.
استأنف الحجز
أوقف الحجوزات الجديدة فورًا
لا يخرج حجز جديد من هذه اللحظة. الطرود التي في الطريق يستمر تتبّعها ويمكن إلغاؤها.
لمن هذا الحساب
شركتك صاحبة العقد
غير مسجل
رقمك لدى الشركة
إذا غيّرت رقم العقد أو إصداره يُطلب إثباته من جديد.
إصدار العقد
الباقة
العملات
قد تكون أربع عملات مختلفة. اتركها فارغة إلى أن تقرأها في العقد.
عملة أسعار البضاعة
عملة الطرد
عملة التحصيل
عملة التسوية
احذف هذا المفتاح
احفظ المفاتيح
لم تُمنح صلاحية المفاتيح.
إثبات العقد
مكان الإثبات
مثل: ملف العقد، الصفحة 4. لا تكتب مفتاحًا ولا كلمة سر.
تاريخ الاطلاع
اطّلعتُ على العقد
لم يُثبت بعد.
عند الشركة
الوثيقة
المطلوب من الشركة
المستودعات ونقاط الاستلام
آخر ما قُرئ من الشركة
الحساب يعمل.
الحساب مطفأ.
التشغيل وحده لا يفتح طريقًا ولا عملية.
ماذا يعمل هذا الحساب لمتجرك؟
يمكن اختيار ما تقدمه الشركة فقط، وما عداه مكتوب سببه.
مثبت في العقد
موجود في وثائق الشركة، ولم يُثبت لهذا الحساب.
احفظ عمله
سجّل ما في العقد
التسجيل لا يسند عملًا. الاختيار لك بعده.
هل يشمله العقد؟
إلى أين تصل كل عملية
كل مجموعة تُفتح وتُغلق وحدها، ولا يُرسل شيء بمجرد الحفظ.
المفتوح منها
أغلقها كلها
القراءة
أسئلة للشركة لا تغيّر شيئًا عندها.
الإرسال والحجز
ما ينشئ طلبًا أو طردًا عند الشركة وقد يكلّفك.
الإلغاء
اتركه مفتوحًا عند إيقاف الإرسال لتتمكن من إلغاء الطرود القديمة.
قراءة كشوف الشركة لمطابقة النقد والرسوم.
مغلقة
بعد موافقة
اختره
البضاعة تخرج من
الطرد يذهب إلى
ما تقوله الشروط العامة
ما ثبت على الحساب
النقد عند الباب في الشروط العامة
النقد عند الباب على الحساب
إصدار الوثيقة
أعلى مبلغ للطرد
يُفتح الطريق إذا كانت الإجابات الثلاث: نعم.
الطرق المفتوحة
سجّل طريقًا
لا طرق بعد
سجّل من أين تخرج البضاعة وإلى أين تذهب، وما تقوله الشركة عن هذا الطريق.
الطرق
النقد عند الباب
طريق مفتوح لا يعني أن الشركة تحصّل النقد عليه. لكل طريق قراره.
من وإلى
سجّل ما تعرفه
التسجيل لا يفتح الطريق. الفتح قرارك بعده.
الشركات وحساباتها وما يعمله كل حساب
نقل هذه البضائع مع هذه الشركة على هذا الطريق لم يُثبت بعد
تغيّر العنوان بعد اختيار الشركة. يلزم قرار جديد لهذه الشحنة
عطور
سوائل
بخاخات
مستحضرات تجميل
هذه الشركة لا تنقل بضائع المتجر من هنا
بيع نقطة البيع لا يُشحن
هذا الطلب منتهٍ فلا يُرسل له شيء آخر
هذا الطلب من قناة بيع لها طريقتها في الشحن
الطلب لدى مندوب آخر بالفعل
هذا الطلب غير جاهز للإرسال بعد
هذه القطع في شحنة أخرى أو ليست من بضائع المتجر
لم يبقَ من هذا الطلب ما يُرسل
قد تكون هذه الشحنة محجوزة، لذلك تبقى شركتها وحسابها وخدمتها وسعرها كما هي
لا يُستبدل إلا ما انتهت رحلته من الشحنات
جرد هذا المكان أقدم من أن يُحجز منه. حدّث المخزون أولًا
استلام من المستودع
تغيير موعد الاستلام
تحصيل مبلغ باقٍ
غيّر العميل رأيه
وصل تالفًا
منتج غير المطلوب
المقاس غير مناسب
اللون أو الشكل غير مناسب
وصل متأخرًا
الجودة ضعيفة
أجزاء ناقصة
سبب آخر
مضى يوم هذه الزيارة والطرد ما زال هنا
أُلغيت هذه الزيارة
إثبات التسليم
محاولة تسليم لم تنجح
مغلق وصالح للبيع
منتهي الصلاحية
هذه الشركة تستقبل هذه الخطوة على صفحتها. رتّبها هناك ثم اكتب رقمها هنا
هذا تبلغ به الشركة من نفسها
أُرسل الطلب نفسه ولم يُعرف جوابه بعد. راجع صفحة الشركة وسجّل ما حدث
لا يُرجع إلا ما تم تسليمه
الاستلام لشحنة محجوزة لم تغادر بعد
موعد الاستلام محدد بالفعل. يمكن تغييره فقط
لا يوجد موعد استلام لتغييره
هذه القطع ليست لدى العميل أو في طريق العودة
لم يبقَ من هذه الشحنة ما يُرجع
حدّد حالة كل قطعة عادت
الشركة ترد والمفاتيح صحيحة
تغيّر الحساب أثناء تسجيل الدخول. حاول مرة أخرى.
هذا الحساب لدولة غير دولة الطلب
العنوان قصير ولا يكفي المندوب للوصول إلى الباب
العميل لا يدين بهذا المبلغ
المبلغ المطلوب تحصيله أكبر مما تقبله الشركة للشحنة الواحدة
الشركة لا ترد الآن
الشركة لا تعرف هذا الرقم لهذه الشحنة
لم تعطِ الشركة بوليصة لهذه الشحنة
هذه الشركة لا تقدم هذه الخدمة من هنا
الشركة تطبع البوليصة بنفسها في مستودعها
رفضت الشركة
تعذر الدخول إلى الشركة. راجع المفاتيح.
طُلب مندوب لهذا المكان في ذلك اليوم من قبل
العملة ليست عملة هذا الحساب
اختر اليوم أو يومًا بعده
ابحث عن هذا الطلب في لوحة الشركة ثم اكتب رقمه هنا
لا يُدفع ولا يُستلم مال عند الباب في هذه العملية
لم يُرسل شيء إلى الشركة
لا يمكن قراءة هذا الملف. استخدم ملف CSV بترميز UTF-8 حتى 5 ميجابايت.
ينقص الملف عمود
سطر في الملف ناقص أو غير صحيح
الحساب يسجّل الدخول الآن. حاول بعد لحظات.
مفاتيح هذا الحساب غير مكتملة
لا توجد بضاعة للمتجر لدى هذه الخدمة
لا توجد بوليصة لشحنة انتهت
لا يوجد هذا المنتج أو هذا النوع منه
لا توجد شحنة محجوزة تنتظر في هذا المكان
هذا الرقم ناقص أو تتم متابعته من قبل
لم تُجهَّز هذه الشحنة لهذه الشركة
اختر المكان الذي يأتي إليه المندوب
لم يُحدَّد بعد أي مكان لدى الشركة يطابق هذا العنوان
لم يصل رد واضح. اقرأ قائمة منتجات الشركة قبل المحاولة مرة أخرى.
اختر السبب
العنوان بدون اسم مستلم
طلبت الشركة الانتظار. لم يُرسل شيء، حاول بعد دقيقة.
الشركة لا تعرف هذا الحجم
هذا الرمز لمنتج آخر أو تمت مطابقته من قبل
المخزون الذي أبلغت به الشركة قديم أو لا يكفي
بانتظار تأكيد الشركة. لا يُطلب مرة ثانية.
تحتاج بوسطة إلى تكلفة أكبر من صفر وأقل من السعر
لا تسمح بوسطة بفتح الشحنة إلا مع صور للمنتجات، ولا يمكن إرسالها من هنا بعد
اكتب أولًا رمز فليكستوك لهذا الطلب. تجده في بوابة فليكستوك ويبدأ بـ FTT.
حدّد أولًا من يوصل حسب العقد مع فليكستوك: فليكستوك أو المتجر
فليكستوك توصل هذا بنفسها، فلا يُذكر ناقل آخر
لم تُقرأ بعد قائمة المدن والمناطق من فليكستوك
اكتب رمز الناقل ورقم بوليصة المتجر، أحرف إنجليزية وأرقام فقط
تحتاج فليكستوك إلى رمز من 3 إلى 100 حرف واسم من 3 إلى 200 حرف وصورة
ما أرسله المتجر مع ناقله يسترجعه المتجر بنفسه
التخزين والتجهيز
تتبع الطلب
رصيد المحفظة
استجابة التتبع
استجابة المحفظة
هذا العنوان لفرع آخر من M5AZN. لم يُرسل شيء: مفاتيح هذا الحساب لا تذهب إلا إلى فرعه.
لا يوجد بعد طلب لهذا الحساب برقم من M5AZN، فلا تتبع يُقرأ.
أرامكس لا تتيح إلغاء الشحنة بطلب من هنا. تواصل معهم لإلغائها
لا يمكن سؤال أرامكس عن الشحنة بدون رقمها، فابحث عنها عندهم
أرامكس لم تعطِ رقمًا للشحنة
الحساب يعمل ويرد
تغيرت بيانات الحساب بعد تجهيز الشحنة، فجهّزها من جديد
بيانات الحساب ناقصة
شركة الشحن لا ترد الآن
شركة الشحن لا تصل إلى هذا العنوان
شركة الشحن لم تعطِ سعرًا لهذه الشحنة
رفضت شركة الشحن الطلب
الدفع عند الاستلام مغلق في هذا الحساب
مدينة العنوان غير مربوطة بمدينة عند شركة الشحن
اكتب قيمة البضاعة للجمارك
تعذرت قراءة الملف
الملف غير موجود أو كبير جدًا
أعمدة ناقصة في الملف
تم اعتماد هذا الملف من قبل
لا يوجد دفع عند الاستلام في الشحن الدولي
تغير الطلب أثناء التجهيز، فأعد المحاولة
ارتفع سعر الشحن، فوافق عليه قبل الإرسال
القواعد تعطي هذا الإرجاع لشركة :company ولم تكن هي من سلّم الشحنة. رتّبه عندها، وهو ينتظر هنا.
لا توجد هذه الخدمة في هذا الحساب
لم يُطلب حضور المندوب
اكتب عند المكان متى تكون الطرود جاهزة ومتى يغلق
الطرد في ملف لدى شخص يحجزه عند الشركة، وهو ينتظر رقم البوليصة.
هذا الطلب منتهٍ ولا يُرسل
هذا بيع من الكاشير ولا يُشحن
الطلب مع مندوب أو شركة أخرى
هذا الطلب من منصة بيع وهي التي تشحنه
أوقات الاستلام غير صحيحة
هذه الشحنات لا يمكن طلب مندوب لها معًا
هذه الخدمة مغلقة في الحساب
هذا الرقم لشحنة أخرى
لم يتم تجهيز هذه الشحنة لشركة الشحن
مكان الاستلام هذا غير مستخدم
هذا المكان يصدر بوليصته بنفسه ولا يقبل بوليصتنا
الشحن بين هذين البلدين مغلق في الحساب
لا يمكن إلغاء زيارة المندوب هذه
تم إرسال هذا الطلب من قبل وننتظر الرد
بانتظار التأكد من حجز الشحنة، ولن تُرسل مرة أخرى
وزن المنتج غير معروف
مايلرز غير مربوطة، والعمل معها يدوي بالملفات
الإرجاع مع مايلرز ينتظر الاتفاق معهم
عقد للتاجر في مصر والخدمات المتفق عليها
عنوان بيئة تجريبية وحساب تجريبي
مستند الربط وعنوان كل طلب
طريقة الدخول ومدة صلاحيتها
بيانات الشحنة المطلوبة وحدودها
البحث عن الشحنة برقمنا ومنع التكرار
قائمة الأخطاء ومعنى كل خطأ
قائمة حالات الشحنة ومعنى كل حالة
كيف تصل إشعاراتهم وكيف نتأكد أنها منهم
قائمة المحافظات والمدن والمناطق بأرقامها
أنواع الخدمة ورمز كل خدمة
شكل البوليصة وطريقة طباعتها
طلب المندوب ومواعيده وإلغاؤه
إلغاء الشحنة وحتى أي مرحلة
الإرجاع والاستبدال والتسليم الجزئي
الأسعار والضريبة والوزن الحجمي
عدد الطلبات المسموح في الدقيقة
كشف التحصيل: أعمدته ومواعيده ورسومه
نموذج الملف المعتمد عندهم لرفع الشحنات
أرقام البوالص
حالات الشحنات
كشف التحصيل
شحنة غير معروفة
يتعارض مع بيانات الشحنة
بيانات غير واضحة
المبلغ مختلف عن المطلوب تحصيله
قراءة المدن
أسعار الشحن
إصدار البوالص
طباعة البوالص
طلب المندوب للاستلام
متابعة الشحنات
إرجاع الشحنات
إلغاء الشحنة
الإشعارات التلقائية
كشف التحصيل
لا يوجد طلب لإلغاء الشحنة
لا يمكن البحث عن الشحنة برقمنا
لا توجد إشعارات تلقائية
لا يوجد طلب لقراءة كشف التحصيل
معاني رموز المتابعة غير مذكورة
عنوان البيئة التجريبية غير مذكور
لا توجد طريقة ربط منشورة للتجار
شحن وتجهيز. توصل طرودك، وتخزن بضاعتك وتجهزها إذا نص عقدها على ذلك.
مركز تجهيز، يخزن بضاعتك ويجهز طلباتك.
شركة شحن، توصل طرودك داخل البلد أو خارجه.
توريد البضاعة
تخزين البضاعة
استلام البضاعة في المستودع
جرد المخزون
حجز البضاعة للطلب
التجهيز والتغليف
التوصيل داخل البلد
التوصيل إلى بلد آخر
استلام الطرود منك
تتبع الطرد
طباعة البوليصة
إرجاع الطرود
استبدال طرد بآخر
تحصيل النقد عند الباب
قراءة كشوف الحساب
فحص الحساب
قراءة قائمة المنتجات
قراءة المخزون
قراءة الأماكن
قراءة الأسعار
تتبع الطرد
جلب بوليصة طرد محجوز
قراءة الكشوف
استقبال رسائل الشركة
إرسال بيانات البضاعة
الإبلاغ عن بضاعة في الطريق إلى المستودع
طلب تجهيز البضاعة
حجز طرد
تعديل طرد محجوز
إلغاء طرد
طلب استلام
إلغاء الاستلام
حجز إرجاع
حجز استبدال
تجربة: لا يُرسل شيء
بعد موافقة شخص
موجود في وثائق الشركة
ينتظر وثائق الشركة
لا تقدمه الشركة
حساب تجريبي
حساب حقيقي
توصيل إلى العميل
إرجاع من العميل
استبدال عند العميل
كما كان: لا توجد قاعدة لهذا الطرد
تم اختيار الشركة
لا توجد شركة يمكنها حمله
لم يُحسم: أكثر من شركة متساوية
محجوز من قبل، أو يجري التأكد من حجزه
يُحجز تلقائيًا
يُحجز بعد موافقة شخص
تجربة: لا يُحجز شيء
حسب الترتيب الذي وضعته
الأرخص أولًا
الأسرع أولًا
مدفوع جزئيًا
مدفوع عبر شركة تقسيط
الدفع عند الباب
اطلب من الشركة عقدًا يشمل هذا الدور.
اطلب من الشركة وثائقها.
اختر حسابًا آخر.
اختر شركة أخرى لهذا الدور.
اختر وضعًا آخر.
أكمل العنوان.
أعط الحساب هذا الدور.
:account: طريقة عمل «:role» غير موجودة في الوثائق التي لدينا.
غير معروف من أي بلد تخرج البضاعة.
غير معروف إلى أي بلد يذهب الطرد.
أعد تشغيل الحساب.
الحجوزات الجديدة في :account متوقفة.
لا توجد وثيقة من الشركة تصف «:operation».
:account: لا توجد وثيقة من الشركة تذكر الطريق :road.
افتح التحصيل النقدي على هذا الطريق، أو اعرض طريقة دفع أخرى.
افتح العملية للحساب.
افتح الطريق للحساب.
سجل ما يثبت أن الحساب لديه هذا الطريق.
شغّل الحساب.
عقد :account لا يشمل اليوم.
عقد :account لا يشمل «:role».
:account: أيام الاتفاق على الطريق :road انتهت أو لم تبدأ.
:account: أغلقتَ الطريق :road.
لم يُعطَ :account دور «:role».
:account: الطريق :road لم يُفتح.
:account: شروط الشركة لا تشمل الطريق :road.
:account لا يحصّل نقدًا على الطريق :road.
:account لا يخدم الطريق :road.
الحساب :account لم يعد موجودًا.
:account متوقف.
:account: الشركة لا تقدم «:role».
لا يمكن ضبط «:operation» على هذا الوضع.
«:operation» مغلقة في :account.
«:operation» تجربة فقط في :account؛ لا يُرسل شيء.
«:operation» في :account تنتظر موافقة شخص.
:account: لا يوجد إثبات بعد أن الحساب لديه الطريق :road.
:account: الطريق :road مرفوض في هذا الحساب.
سجل الوثيقة التي تذكر الطريق.
سجل العقد الجديد.
سجل أيام الطريق الجديدة.
سجل مكان وجود البضاعة.
لم يتم بعد
لا توفر هذه الشركة قائمة تُقرأ تلقائيًا. ارفع الملف الذي أرسلته لك.
قائمة الشركة
قائمة أحدث
عدد المدن الذي تذكره الشركة
اتركه فارغًا إن لم تذكره الشركة. وإن اختلف عدد المدن في الملف عنه فلن يُربط منه شيء.
هذه قائمة الشركة الكاملة لهذه الدولة
لا تُربط الأماكن إلا من قائمة كاملة. والمكان الذي لم يعد فيها يتوقف استخدامه.
تُقرأ القائمة الآن. حاول مرة أخرى بعد دقيقة.
لا يوجد في الملف مكان من هذه الدولة
توجد دولة في الملف غير مكتوبة برمزها من حرفين مثل SA
في عمود المستوى كلمة غير معروفة. اترك هذا العمود أو صححه.
قائمة أماكن من شركة شحن
رُفع ملف شركة
توجد صفوف بلا اسم مكان
شركة تختارها بيدك
المسودة لا تشحن شيئًا ولا تغيّر شيئًا حتى تضعها موضع العمل.
توجد مسودة تنتظر
أضف شركة أخرى
بعد التغيير
نسخة سابقة
يُنظر في الممنوع أولًا، ثم في ترتيبك.
بحسب القاعدة
صافي النقد بعد الشركة
تعديل قاعدة
عدّل شيئًا
الشركة وحسابها وخدمتها
كل طرد يمضي كما كان يمضي دائمًا.
ما عدا
من يبيع ولمن
من أين وإلى أين
ما في الطرد
كيف ومتى
اكتب ما تعرفه عن الطرد
ابحث بالاسم
من يحمل أحد هذه الأدوار يستطيع أن يتجاوز المنع لطرد واحد بيده.
من :from إلى :to
الطرود الجديدة تتبع هذه القواعد من الآن. ما حُجز من قبل يبقى مع شركته.
ارجع إلى هذه النسخة
البضاعة موجودة عند
مليمتر
طرود متخيَّلة لا تخص أي عميل، ولا تُسأل عنها أي شركة.
أقصى عدد في اليوم
اسم القاعدة
لا توجد مسودة تنتظر.
لا يقل عن
لم تُنشأ أدوار للموظفين بعد.
لا توجد قواعد موضع العمل بعد
لم تُكتب أي قاعدة بعد
اكتب قاعدة تقول لمن تشحن كل شركة، أو من لا تشحن له. اقرأها وجرّبها قبل أن تعمل.
بلا اسم
لا أختار، القواعد تختار
إن لم تختر أحدًا فالمنع يشمل كل الشركات.
يبقى كما هو
لأي طرود
أولوية القاعدة
ضعها موضع العمل
احفظها في المسودة
اقرأها قبل الحفظ
أدوار يُسمح لها بالتجاوز
قواعد الشحن
من يشحن لمن، بكلماتك وبترتيبك.
انظر ماذا سيتغيّر
سريع
عادي
في موعد محدد
سرعة التوصيل
احذفها
رجوع إلى النسخة :number
تكلفة الشركة
ما يدفعه العميل للتوصيل
يرى العميل اسمها
تُسأل الشركات بترتيبها، وتؤخذ أول شركة يُسمح لها بهذا الطرد.
القاعدة ناقصة:
القاعدة تعمل
القواعد محفوظة لكنها مطفأة
قواعدك تختار الشركة
من عنده البضاعة
الرقم الأصغر يُسأل أولًا.
طلب متخيَّل: لا يُحجز شيء، ولا تُسأل أي شركة.
اكتب ثم اضغط إدخال
قيمة البضاعة
وزن القطعة بالغرام
ما تتركه فارغًا يبقى غير معروف، ونقول لك إن منع ذلك الجواب.
الممنوع أولًا
ما يعمل الآن
ماذا تفعل بالطرد
ماذا ستغيّر
ماذا ستغيّر المسودة
إن صلح أكثر من شركة
من يستطيع، بترتيبهم
من لا يشحنها
من يجهّز البضاعة
من يشحن، بترتيبك
من يشحنها
كيف يُحجز
من استُبعد ولماذا
من سيشحنه؟
لماذا تغيّرها؟
اكتب قاعدة
أنت تنظر إليها فقط، ولا تعمل الآن.
الرسوم المدفوعة عبر منصة تُحسب هناك ولا تُحسب هنا مرة ثانية
يُعرض الملف أولًا ولا يُحتسب إلا بموافقتك
كشف لاحق يكرر سطورًا من هذا الكشف. تراجع عن اللاحق أولًا
المكان الذي لا قاعدة له يعمل كما كان
اختر مكانًا يُجرد بنفسه، لا صورة أخرى
صورة المكان تُعرض ولا تُضاف إلى المجموع
الجرد القديم يوقف البيع
كل سطر يحتاج رقم طلب أو بوليصة ومبلغًا واحدًا على الأقل
إضافة كشف حساب
الأعمدة التي تُقرأ
الشركة التي توصل
ملف CSV أو Excel، سطر لكل شحنة
كل قطعة تُحسب في مكان واحد وحالة واحدة
اتركه فارغًا إذا كانت البضاعة للمتجر
رسوم تشملها الباقة أصلًا
تُدفع الرسوم
ملف الشركة
كشوف حساب الشركة
نقد كل شحنة
ساعات الثقة بالجرد
مدى الثقة بجرد كل مكان
طريقة كتابة التاريخ في الملف
الرف نفسه في مكان آخر
هل تطابق؟
عادت: افحصها
شحنة بديلة عن هذه
صحيح، احتسبه
تحوّل النقد كاملًا وتطالب برسومها منفصلة
تخصم رسومها من النقد قبل تحويله
تم هناك
لم يتم هناك
جرد قديم
تُلغى مبالغه ونقده وتكاليفه من الحساب
الرقم، إن رتبته هناك بالفعل
الرقم لدى الشركة
كشوف الحساب
لا الملف ولا الحساب يذكر العملة
لا يوجد جرد لهذا المنتج في أي مكان
لا توجد كشوف حساب بعد
التسليم والتحصيل والاستلام والمطابقة يُفحص كل منها وحده
مرجع الحجز
لا يعود للبيع إلا المغلق
الطلب أو البوليصة
السعر المتوقع
سجّل ما حدث
حدّد هل يأتي اليوم أم الشهر أولًا في هذا الملف
سطور مستبعدة
أقل صلاحية للبيع بالأيام
مباشرة لهذه الشركة
وصل إلى البنك
حصّلته الشركة
اليوم أولًا
الشهر أولًا
واضح من الملف
اختر المكان إذا كان هذا هو الرف نفسه في نظام آخر
تم احتساب الكشف
تم التراجع عن الكشف
لا يمكن قراءة هذا بشكل مؤكد
لا توجد مبالغ في هذا الملف
يحتاج الملف عمودًا للطلب أو البوليصة وعمودًا لمبلغ
احتُسب هذا الملف من قبل
القطع بلا تاريخ صلاحية لا تُوقف
في انتظار الفحص
التاريخ المطلوب
هل سُلّمت؟
ماذا راجعت؟
ماذا تُظهر صفحة الشركة؟
قرار الشحن
أين توجد البضاعة
مالك البضاعة
سبب التراجع
مع الرقم لا يُرسل الطلب إلى الشركة
إرسال بضاعتنا مع هذه الشركة
طلب الاستلام والإرجاع والاستبدال
قراءة كشوف حسابها من ملف
محتسب
متراجَع عنه
لم يُحتسب منه شيء بعد
محتسب في المبالغ والنقد والتكاليف
لم يعد محتسبًا
النقد المحصّل
رسوم
مسترد
الصافي
احتُسب من قبل
بلا رقم طلب
التحصيل
استلام البضاعة
رسوم أخرى
مرتجع تحت الفحص
توصيل داخل الدولة
توصيل إلى دولة أخرى
بضاعة يرسلها المورد
الطرود :parcels، والطلبات :orders
تقرير الشركات
ماذا كلّفت كل شركة وماذا أوصلت، في السوق نفسه والأيام نفسها.
طرد حُجز في هذه الأيام
نوع الخدمة
لا توجد طرود في هذه الأيام
اختر أيامًا أخرى أو نوع خدمة آخر.
ما زال في الطريق
عاد بعد التسليم
عاد دون تسليم
متوسط تكلفة الطلب
بعضها تقدير لم يؤكده كشف بعد
متوسط الوقت حتى الباب
:number ساعة
:number يوم
تأخر عن موعده
لم يوعد بيوم
:number من :all
نقد لم تسلّمه بعد
لم تخبر الشركة بعد عن :number من الطرود التي سلّمتها
فروق لم تُفسَّر
عدد الطرود: :number
رسوم لا تخص طردًا
لم تُعرف بعد تكلفة :number من هذه الطرود، فهي خارج المتوسط.
الشركات بترتيب أسمائها. هذا التقرير لا يغيّر قاعدة ولا يفضّل شركة: القرار لك.
من غيّر ماذا
تشغيل الحساب
فُتح الحساب
تغيّر الحساب
أُثبت العقد
أُوقفت الحجوزات الجديدة
عادت الحجوزات الجديدة
أُسند إليه عمل
سُحب منه عمل
سُجّل ما يقوله العقد عن عمله
تغيّر وضع عملية
سُجّل ما يُعرف عن طريق
فُتح طريق
أُغلق طريق
فُتح الدفع عند الباب على طريق
أُغلق الدفع عند الباب على طريق
شغّل القواعد
أطفئ القواعد
من الآن تختار قواعدك شركة كل طرد جديد. ما حُجز من قبل يبقى مع شركته.
كل طرد جديد يمضي كما كان يمضي قبل القواعد. القواعد تبقى محفوظة، وما حُجز من قبل يبقى مع شركته.
القواعد مطفأة الآن. تُحفظ هذه النسخة ولا تغيّر شيئًا حتى تشغّلها.
خذ هذه الدفعات أولًا
كشف حساب
بضائع تقبلها هذه الشركة
العطور والبخاخات والسوائل ومستحضرات التجميل تنتظر حتى يُكتب هنا أن الشركة تقبلها
أين قالت الشركة ذلك
فارغ يعني الكل
حرفا الدولة، مثل SA
لم تختر شيئا في «:fact». اختر قيمة أو احذف الشرط.
«:fact» يحتاج رقما، والأصغر أولا.
مكان تابع للمتجر
القاعدة تسأل عن «:fact» وهو غير معروف هنا.
القاعدة «:rule» لا تذكر أي شركة.
حدد لماذا القاعدة «:rule»: توصيل أو إرجاع أو استبدال.
قد تخص القاعدة «:rule» هذا الطرد، لكن هذا غير معروف: :facts.
القاعدة «:rule» تذكر حسابا أو خدمة غير موجودة: :account.
القاعدة تذكر حسابا غير موجود.
القاعدة «:rule» تذكر الشركة نفسها مرتين.
سم القاعدة باسم لا يزيد على 120 حرفا.
«:fact» مبلغ مالي. حدد عملته.
هذه بضاعة مورد وهو من يرسلها. لا يمكن لـ :account حملها.
غير المنع أو اختر شركة أخرى.
اختر خدمة من خدمات هذه الشركة.
اختر شركة أخرى لهذا المكان.
اترك الطرد لمورده.
اختر الحساب الذي توجد البضاعة عنده.
من يأتي أولا: :how. أولوية القاعدة: :priority.
صحح القاعدة ثم احفظها.
أدخل الأسعار، أو رتب الشركات بترتيبك.
أدخل أسعار هذا الحساب.
أكمل الناقص في المنتج أو الطلب.
أعط إحدى هذه القواعد أولوية مختلفة.
قدم إحداها على الأخرى.
لا يعرف هل حجز هذا الطرد أم لا.
لا يعرف أي مورد لديه هذه البضاعة.
اربط هذا المكان بقائمة الشركة.
تحقق من الحجز عند الشركة أولا.
لا يسمح لأي شركة بحملها.
لا توجد قاعدة تسند هذا الطرد إلى شركة.
لا يعرف هل يصل :account إلى هذا المكان.
لا يسمح لأحد بتجاوز هذا المنع يدويا.
لا يمكن لأي شركة حددتها أن تحمل هذا الطرد.
:number طرد في اليوم كحد أقصى.
لا توجد وثيقة تقول إن البضاعة تخرج من مخزن :account مع شركة أخرى.
اعرض طريقة دفع أخرى أو شركة أخرى.
افتح القواعد من جديد وأعد تعديلك.
:place. :company، الحجز: :booking.
ارفع الحد الأقصى لليوم أو انتظر إلى الغد.
اقرأ قائمة الأماكن لهذا الحساب.
عالج أحد الأسباب أدناه أو حدد شركة أخرى.
الأدوار التي حددتها تستطيع تجاوز هذا المنع يدويا، لطرد واحد في كل مرة.
منطقة الخدمة
فرع المتجر
المبلغ عند الاستلام
عملة المبلغ عند الاستلام
المركز
قناة البيع
عملة الطلب
فئة العملاء
سياسة التوصيل
بلد خروج البضاعة
نوع البضاعة
المحافظة أو المنطقة
من يخزن البضاعة
متجر المؤثر
شحن إلى خارج البلد
السلة تخرج في أكثر من طرد
الكيان القانوني البائع
أطول ضلع
حالة الدفع
الرمز البريدي
رمز الصنف
سرعة التوصيل
نوع المخزون
بلد التوريد
المورد
الوقت من اليوم
بلد التوصيل
قيمة البضاعة
القرية
الوزن
من أين إلى أين
كيف ومتى
ماذا يرسل
من يبيع
تسند الطرود إلى شركة
تمنع شركات
قواعد بالأولوية نفسها تحدد شركات مختلفة: :rules.
حدد في القاعدة من يجهز البضاعة.
هذه الشركات متساوية في القاعدة «:rule»: :accounts.
:number غرام
:number مم
حفظ شخص آخر القواعد في هذه الأثناء. لم يحفظ تعديلك.
المبلغ عند الاستلام وسعر الشركة بعملتين مختلفتين، لذلك لا يظهر الصافي.
المبلغ أكبر مما يحصله :account عند الباب.
مدينة العنوان غير معروفة، لذلك لا يمكن التحقق من :account.
لا يرى العميل اسم الشركة.
يرى العميل اسم الشركة.
القاعدة «:rule» تريد الأسرع، ولا يعرف كم يوما يستغرق: :account.
:fact: :min أو أكثر
:fact: حتى :max
:fact: الكل ما عدا :exceptions
:fact: :choices ما عدا :exceptions
:fact: من :min إلى :max
يجهز البضاعة :company.
البضاعة ليست عند :account.
البضاعة عند شركة أخرى ولم يحدد من يجهزها لـ :account.
سعر :account لهذا الطرد غير معروف.
القاعدة «:rule» تريد الأرخص، والأسعار بعملات مختلفة.
لكل الطرود (:jobs).
للطرود (:jobs) إذا كان: :conditions.
لا يسمح لهذه الشركات بحملها: :companies.
يحصل :account عملة أخرى عند الباب في هذا المسار.
لا يصل :account إلى هذا المكان.
وصل :account إلى أقصى عدد طرود سمحت به اليوم.
لا توجد هذه الخدمة عند :account.
لم يربط هذا المكان بقائمة :account بعد.
هذه النسخة من القواعد غير موجودة.
حساب تجريبي
لا يعرف ما يدفعه العميل للتوصيل.
اكتب قاعدة له أو اختر شركة يدويا.
اكتب ما يدفعه العميل للتوصيل.
قد يخص المنع «:rule» هذا الطرد، لكن هذا غير معروف: :facts.
المنع «:rule» يشمل هذا الطرد.
لا توجد شركة تستطيع توصيل هذا الطلب إلى هذا العنوان الآن. اختر عنوانا آخر أو تواصل مع المتجر.
من يشحن لمن
قواعدك تختار شركة الشحن لكل طرد، ولا يدفع العميل لطلب لا تستطيع أي شركة توصيله.
اكتب قواعدك وجربها على بعض الطلبات أولا.
بانتظار القرار: لم يتحدد من يشحن هذا الطرد، أو اختيرت له شركة أخرى.
اختيرت «:account» لهذا الطرد، لا هذه الشركة.
«:account» في وضع التجربة لهذا الطرد، فلا يتم حجز حقيقي.
«من يشحن لمن» غير مفعل.
فعله أولا.
هذا الطرد ليس في الطلب.
افتح الطلب من جديد.
هذا الطرد محجوز ويبقى مع شركته.
ألغ الحجز أولا وانتظر حتى تؤكده الشركة.
بضاعة هذه الشحنة في أماكن مختلفة.
أنشئ شحنة لكل مكان.
بضاعة المتجر
بضاعة بائع
بضاعة في مستودع شركة
بضاعة مورد
أسعارها وعملتها وتقريبها ومدة صلاحيتها غير موجودة في وثائقها
طريقة قراءة الكشوف غير موجودة في وثائقها. تُقرأ من ملف.
لا تذكر بيئة تجربة
طريقة حساب الحجم كوزن غير موجودة في وثائقها. اكتبها من العقد.
لا تصف رسائل تنبيه، لذلك نسأل عن الحالة
ردها عند البحث عن رقم غير موجود ليس في وثائقها
إبلاغها بأن البضاعة في الطريق لم يُبنَ بعد
طريقة طلب الاستبدال غير موجودة في وثائقها
طريقة طلب حضور المندوب غير موجودة في وثائقها
لا تذكر البضاعة المحجوزة أو قيد الفحص
وثائقها لا تذكر كل الحالات التي ترد بها
وثائقها تذكر أمرين مختلفين عن حق المفتاح في طلب الاستلام
قائمة المدن والمناطق تأتي من مدير الحساب لديهم وتُقرأ من ملف
أكواد شركات التوصيل تأتي من مدير الحساب لديهم
لا ترسل رقمها الخاص للطلب. ينسخه شخص من لوحتها.
قراءة الملفات غير مفتوحة لهذا الحساب
لهذا الحساب خدمتان. حدد لأي منهما هذه القائمة.
السعودية (m5azn.com)
الإمارات (m5azn.ae)
عُمان (m5azn.om)
بضاعة من مخزون الفرع
بضاعة تأتي من الخارج مثل الصين
ذكر المالك هذه الاتفاقية. لم يستطع نظامنا قراءتها، فيجب أن يراجعها شخص.
مثال على رد الطلب الجديد وقائمة الطلبات والتتبع والمحفظة
ماذا يحدث إذا أُرسل رقم الطلب مرتين، وكم أقصى طول له
عملة التكلفة والنقد والمحفظة
متى يُحوَّل النقد المحصَّل، وكشف به
أي قوائم المنتجات تأتي من الصين
بيئة للتجربة
الدول التي يوصل إليها هذا الفرع، وهل يوصل داخل عُمان، وهل يحصّل نقدًا
كيف يُلغى الطلب أو يُرجَع، ومن يدفع
هل يمكنه إرسال رسائل لنا عن الطلب
لا يمكن جمع بضاعة من الخارج وبضاعة من مخزون الفرع في شحنة واحدة. لم يُرسل شيء.
لا يحصّل M5AZN نقدًا عند الباب لهذه البضاعة.
يحصّل هذا الحساب النقد بعملة غير عملة الطلب، أو لم تُكتب عملته.
نقد هذه الشحنة أكثر مما يحصّله هذا الحساب على هذا الطريق.
هذا الحساب لمتجر آخر
عقد شحن لمصر، فيه رقم الحساب ورمز الكيان
عنوان نظام التجربة وحساب للتجربة
الخدمات المتاحة في حسابنا ورمز كل منها، وطريقة كتابة الدفع
الدول التي يشحن منها وإليها حسابنا
عدد الطلبات المسموح بها في الدقيقة وحدود كل خانة
ما تطلبه الجمارك للشحنة الدولية
رموز أنواع الطرود والوحدات في طلب الاستلام
قائمة رموز التتبع ومعنى كل رمز
رقم نموذج بوليصتنا
رمز الدفع عند الاستلام وحدوده ورسومه
رمز شحنة الإرجاع ومن يدفع ثمنها
كشف التحصيل: كيف يصل وأعمدته ومواعيده
هل يمكن الاستبدال في زيارة واحدة، وكيف يُطلب
عقد منفصل للتخزين والتجهيز مع وثيقته
الأرقام المستخدمة عند السؤال هل العنوان مخدوم
مدة صلاحية السعر
كيف يُحسب الوزن من حجم الطرد
كيف تُلغى الشحنة أو تُعدّل، وحتى أي مرحلة
هل يرسلون إشعارات، وكيف نتأكد أنها منهم
لا يوجد ما يبين البضاعة التي في هذه الشحنة.
ألغها وأنشئها من جديد.
لا يُعرف أي شركة أوصلت هذا الطرد.
بدون قاعدة ترجع البضاعة مع الشركة التي أوصلتها. وإن كان حسابها لا يسمح بذلك ينتظر المرتجع موظفًا ويظهر السبب.
لا يُطلب من :account إلا بعد موافقة موظف.
وافق على المرتجع.
اختر البضاعة التي سترجع.
طُلب هذا المرتجع من قبل ويبقى مع شركته.
ألغِ المرتجع أولًا.
من يشحن هذا الطلب
طرد لكل مكان توجد فيه البضاعة.
اسأل القواعد من جديد
اسأل القواعد
لم تُسأل القواعد عن هذا الطلب بعد
جاء الطلب قبل تشغيل القواعد، أو ليس فيه ما يُشحن.
محجوز، ويبقى مع شركته.
اختارها بيده: :name
من يشحن هذا الطرد؟
ما قبل ذلك
زنديت
أمازون باي
إيزيكو
هايبر باي
فلوسي
سي سي أفينيو
بي فيت
مون كاش
ثواني
تاب للمدفوعات
فيفا واليت
هابتل
ماكسي كاش
إي سيوا
سويش
إم تي إن مومو
باي فاست
وورلد باي
سيكس كاش
فون بي
كاش فري
إنستاموجو
ميركادو باغو بيكس
سينت باي
تمارا
مستخدم الواجهة البرمجية
مفتاح الاشتراك
رمز الوصول
عبارة المرور
معرّف التاجر
رقم التاجر
معرّف الوحدة التنظيمية
جهة إصدار JWT
مفتاح MAC
رمز التاجر
كلمة مرور XML
المفتاح المؤمَّن
كلمة مرور التاجر
معرّف الواجهة البرمجية
رمز مصدر صفحة الدفع
رقم هاتف التاجر للدفع بالجوال
رمز التاجر للدفع بالجوال
الرقم التسلسلي
عنوان الواجهة البرمجية
رمز التفعيل
عملة نقطة البيع
يُعاد المال من موقع مزود الدفع، وليس من هنا.
لا يستطيع المتجر أن يسأله عن مصير الدفعة، ولا يُعرف ذلك إلا من رده الموقَّع. ويُعاد المال من موقع مزود الدفع.
لا يعمل إلا بإضافة غير مثبتة في هذا المتجر.
لا يوجد منه هنا إلا الاسم، ولا توجد صفحة تبدأ الدفع به.
يؤكد شخص تنفيذ الاسترداد من موقع مزود الدفع.
بوابة أو حساب
السوق الذي لا تختار له شيئًا يتبع سطر «كل الأسواق».
الحساب الجديد يبدأ متوقفًا ولا يخدم أي سوق.
الدفع يعمل من دونها، وتُسجَّل التسويات بعد تفعيلها.
أضف إلى المسودة
عنوان الإشعارات
عنوان التوصيل
عنوان العودة بعد الدفع
افتح حسابًا أولًا، ثم اختر أسواقه.
حساب محفوظ بمفاتيحه
الحد الذي تتركه فارغًا لا يُطبَّق.
كما في كل الأسواق
كما هو الآن
كما سيصبح
بدأت من النسخة
غيّرتما هذا معًا، وبقيت القيمة المنشورة.
انقل تغييراتي
انقل تغييراتك إلى النسخة الجديدة وراجعها من جديد.
حسب أي إعدادات
غيّر الاسم أو المفاتيح
تغييرات في مسودتك لم تُطبَّق بعد
افحص الاتصال
اختر أسواق الحساب أولًا.
مختارة مسبقًا
الشركة صاحبة الحساب
الشركة البائعة
انسخ إلى سوق آخر
يمكن أن يخدمه
اسحب الطريقة إلى مكانها أو اكتب رقمها. الرقم الأصغر يظهر أولًا.
كل العملات
الرسوم (تقدير)
لأي قناة
لأي عملة
من سوق
إلغاء دفعة
تحصيل مبلغ محجوز
فحص الحساب دون تغيير شيء
الإبلاغ عن الاعتراضات
إيجاد الدفعة برقمنا
إرسال الإشعارات
إعادة جزء من المبلغ
معرفة حالة الاسترداد
معرفة حالة الدفعة
إعادة المال
التسوية بعملة أخرى
العمل بعدة حسابات
استلام دفعة
تقديم كشف حساب
طرق الدفع والقنوات
العملات والحدود
الاختبار والسجل
التشغيل والأسماء
يدوية
غير مربوطة
على إعداداتها القديمة
أخفاها
أعرف أن لا بوابة تستقبل الدفع هناك حتى يتغير هذا.
داخل السوق نفسه
ينتهي قبل أن يبدأ.
يُحفظ في مسودتك ويُطبَّق عند النشر.
محفوظ. اتركه فارغًا ليبقى كما هو.
تم الإيقاف.
تحل محل مسودتك وتُطبَّق عند النشر.
تخدم سوقًا
يتوقف فورًا عن استقبال دفعات جديدة.
تغيير مفاتيحه أو إيقافه يؤثر فيها كلها.
لا يغيّر مفاتيحه إلا من يكون مسؤولًا عن كل الأسواق التي يخدمها.
إعداداتها القديمة
مكانها مأخوذ من
مكانها هنا
مكانها في كل سوق
احفظ في المسودة
حُفظ في مسودتك، ولم يُطبَّق شيء بعد.
آخر فحص
آخر إشعار
آخر دفعة تجريبية
الحد الأدنى
ما لم يظهر، ولماذا
تغيّر شيء هنا. راجع الصفحة قبل الإيقاف.
الأسواق التي تشترك في هذا الحساب
اعتماد تسويات البوابات
فتح حسابات التاجر وتغيير مفاتيحها
تنزيل الدفعات والتسويات
إعادة المال عبر البوابة
ترتيب البوابات وتشغيلها وإيقافها
رؤية حسابات التاجر
ربط الحساب بسوق أو شركة أو بنك
الاسم بالعربية
الاسم بالإنجليزية
الصافي للمتجر (تقدير)
لم يُفحص بعد
لا يخدم أي حساب سوقًا بعد
لا حساب لها هناك، فلن تظهر بعد
بلا شركة
لا توجد شركة تبيع في هذا السوق بعد.
لا توجد بوابة مطابقة
لا يوجد حساب تاجر بعد
لا يُتصل بأي مزود ولا يُدفع شيء.
لا قاعدة هنا
لا توجد طريقة دفع في هذا السوق بعد
لم يتغير شيء في أسواقك.
لا شيء مختار مسبقًا
لا فرق عمّا هو مطبَّق الآن.
لم يُستبعد شيء.
لا شيء يمنعها
لم يُنشر شيء عنها بعد.
لم يُنشر شيء بعد
حساب سوق آخر
أقدم تسوية غير مطابقة
عملة إضافية في سوق
فُحصت الحقول فقط
فُحص شكل المفاتيح فقط
تظهر هنا فقط الطرق التي تنفذها هذه البوابة فعلًا.
افتح حسابًا بالمفاتيح التي أعطاك إياها المزود.
دفعات لم تُحسم بعد
ترتيب طرق الدفع
تطبيق أندرويد
تطبيق آيفون
رابط الدفع
آبل باي
تحويل بنكي
نقدًا عند الاستلام
جوجل باي
صفحة المزود
تحويل يدوي
محفظة الهاتف
ادفع لاحقًا
محفظة المتجر
الدفعات التي بدأت تكتمل، والاسترداد يستمر.
معاينة الدفع
انشر هذه التغييرات
المنطقة عند المزود
احفظ الآن
غير محدد
راجع الفرق وانشر
يخدمه
الوضع
مختارة مسبقًا
الطرق
الحد الأدنى
الاسم بالعربية
الاسم بالإنجليزية
الأولوية
حتى يوم
عملة التسوية
أظهر كيف سيصبح
أصغر خطوة
بعض الأسطر لا يمكن نشرها كما هي
نشر شخص آخر بعد أن بدأت
إيقاف حساب
أوقفه في هذا السوق
أوقفه الآن
أوقف هذا الحساب في كل الأسواق
متوقف هنا
شغّله في المسودة
أوقف هذه الصفحات
شغّل هذه الصفحات
غيّر البحث أو أزل أحد الشروط.
إذا أزلت سوقًا تزول معه حدوده وقنواته وطرقه.
حُفظ الحساب وهو متوقف. اختر أسواقه الآن.
الربط جاهز في النظام
لا توجد طريقة يدفع بها العميل.
تغيّرت المسودة بعد أن راجعتها. راجعها من جديد.
الحد الأعلى أقل من الحد الأدنى.
صفحات البوابات الجديدة متوقفة
صفحات البوابات الجديدة تعمل
النسخة القديمة في مسودتك. راجعها وانشرها.
الخاصة بالسوق
الحساب الوحيد المناسب
يُنسخ الترتيب والأسماء وما هو مخفي، ولا يُنسخ أي حساب أو شركة أو مفتاح.
الترتيب كاملًا
أسواق أخرى لهذا الحساب تستمر
التسويات غير مفعّلة بعد
الجزء الذي يختار الحساب غير مركّب بعد، فلا يوجد ما تعمل عليه هذه الصفحات.
المزود يعرف هذا الحساب
المزود لا يذكر قائمة عملات
سُئل المزود
سُئل المزود ويعرف الحساب
لم يُسأل المزود
لا توجد مسودة
يمكنك إيقاف هذه الصفحات، ويبقى ما نُشر.
هذا الحساب يعمل بالطريقة القديمة ويُعدَّل من صفحته القديمة.
لا توجد في هذه العملة قطعة بهذا الصغر.
لا يمكن فتح حساب لهذه البوابة هنا.
هذا السوق ليس من أسواقك.
هذه القاعدة أدق، وهي التي تُطبَّق
هذا يزيل آخر بوابة دفع
اختر هذا السوق لأحد الحسابات أولًا.
إلى سوق
النسخة المطبَّقة
الطرق التي تقبلها
ما يحدث في الخلفية
المطبَّق الآن
المطبَّق الآن يبقى كما هو.
ما أصبح جاهزًا
ما يراه العميل
ما تستطيع هذه البوابة فعله
ما غيّرته هذه النسخة
ما الذي سيتغير
ما تغيّره ينتظر هنا حتى تنشره.
حيث يخدم أحد الحسابات
إذا ناسب حسابان، يُستخدم صاحب الرقم الأصغر.
ما دامت متوقفة يعمل الدفع بإعداداته الحالية ولا يتغير شيء.
أي حساب يستلم المال، وفي أي سوق، وبأي ترتيب.
السبب في كلمات قليلة
الحساب لم يُتحقق منه بعد
الحساب متوقف
المبلغ أعلى من حدها
المبلغ أقل من حدها
لا تستطيع استلام هذا المبلغ بدقته
الحساب لشركة أخرى
الحساب لا يخدم هذه القناة
الدفع متوقف في هذه القناة
الحساب لا يقبل هذه العملة
وضع الاختبار والوضع المباشر غير متطابقين
البوابة متوقفة
هناك قاعدة تخفيها
الدفع متوقف في هذا السوق
لا تقبل طريقة الدفع هذه
هناك مفاتيح ناقصة
لا حساب يخدم هذا السوق بهذه العملة
الربط غير جاهز بعد
الشركة البائعة غير معروفة
متوقفة هنا أو خارج أيامها
حساب آخر للبوابة نفسها له الأولوية
منطقة الحساب غير معروفة
أُوقفت للحماية
حسابان مناسبان بالدرجة نفسها
لماذا هذا الحساب
اكتب مبلغًا لترى أثر الحدود والرسوم.
لا يحق لك تغيير هذا في كل سوق يتأثر به
مسودتك
زينة تحتفظ بعنوان واحد فقط للإشعارات، والعنوان الجديد يحل محل القديم.
يدوية وبلا حساب
يمكنك الاطلاع هنا دون تغيير شيء.
ما زلنا نتأكد من دفعتك الأولى. لا تدفع مرة أخرى.
تغيّر المبلغ أو المتجر. راجع طلبك ثم اختر طريقة الدفع.
دفعة سابقة ما زالت قيد التأكيد
لا تدفعها مرة أخرى.
تابع حالتها
لم تصلنا نتيجة الدفع بعد. لا تدفع مرة أخرى، وستظهر النتيجة هنا فور وصولها.
تحقق الآن
لكل متجر أسعاره وسلته. ما وضعته في هذا المتجر يبقى فيه.
تم دفع هذا المبلغ من قبل. لا تدفع مرة أخرى.
ما زلنا نتحقق من دفعتك الأخيرة. انتظر قليلًا ولا تدفع مرة أخرى.
دُفع ثمن السلة نفسها أو الطلب نفسه من قبل. تحقق هل يجب رد إحدى الدفعتين.
أُلغي الطلب قبل وصول المبلغ. لا يُشحن شيء تلقائيًا.
انتهى حجز المنتجات قبل وصول المبلغ. راجع المخزون قبل شحن أي شيء.
تنقص هذا الحساب مفاتيح يحتاجها الدفع.
تاريخ النهاية قبل تاريخ البداية.
لا يمكن بدء أي دفعة بهذه البوابة.
اكتب سبب الإيقاف.
اكتب اسم المستند الذي يُبنى عليه هذا.
لم يؤكد مزود الدفع أن هذه المفاتيح تخص هذا التاجر.
اكتب أين وافق مزود الدفع على ذلك قبل الاعتماد.
إعدادات الدفع غير جاهزة بعد. شغّل تحديث قاعدة البيانات أولًا.
هذا الحساب يخص دولة واحدة فقط. عدّله من صفحته.
استلم هذا الحساب دفعات في منطقته. أضف حسابًا جديدًا لمنطقة أخرى.
لا توجد هذه المنطقة لدى بوابة الدفع.
لهذا التاجر حساب مسجل. استخدمه للسوق الآخر أيضًا.
توجد شركة أخرى تبيع في هذا السوق في بعض هذه الأيام.
رمز الوصول
أنشئه في ziina.com/business/connect من خيار "Other builder or custom". تعرضه Ziina مرة واحدة، وهو يفتح الحساب كله، فاحفظه هنا فقط.
سر الإشعارات
نص طويل عشوائي تختاره أنت وتعطيه لـ Ziina مع عنوان الإشعارات. وما دام فارغًا فلن يُقبل أي إشعار.
رقم الحساب لدى Ziina
يمكن تركه فارغًا. وعند كتابته، تُوقَف للمراجعة أي دفعة تذكر Ziina أنها لحساب آخر.
أقل دفعة بالدرهم هي 2. الدنانير والريال العُماني تُقبل بمضاعفات 0.010. يمكن رد المبلغ خلال 60 يومًا. تحوّل Ziina المستحقات بالدرهم. والدفعة التي ضاع ردّها يُبحث عنها في تطبيق Ziina.
رمز الوصول ناقص أو فيه مسافة. انسخه من جديد.
لم تردّ Ziina. حاول بعد قليل.
الحقول مكتملة، لكن Ziina لم تؤكد الرمز. فهي لا تجيب عن هذا السؤال إلا لبعض الرموز، والتأكد يكون بدفعة تجريبية صغيرة.
هذا الرمز لحساب آخر في Ziina غير المكتوب هنا.
هذا الحساب ليس حساب أعمال لدى Ziina.
تقول Ziina إن هذا الحساب غير مفعّل.
ردّت Ziina والحساب مفعّل.
تُضبط هذه البوابة من حساب دفع خاص بشركة، وليس من هذه الصفحة.
عنوان الإشعارات
تخبر Ziina هذا العنوان بما آلت إليه الدفعة، وتحتفظ بعنوان واحد لكل حساب.
العنوان المطلوب نسخه
الحفظ والاختبار هنا لا يرسلان هذا العنوان إلى Ziina أبدًا، فأنت من يسجّله.
تسجيل عنوان جديد يلغي العنوان الموجود في الحساب، وما كان يعتمد على القديم لن تصله أخبار الدفعات.
لا تتيح Ziina معرفة العنوان المسجّل حاليًا. إن كان موقع أو نظام آخر يستخدم هذا الحساب، فاسأل صاحبه أولًا.
سجّله مع سر الإشعارات نفسه المحفوظ هنا.
المبالغ التي تُرسل إلى Paymera
التوصيل ورسوم أخرى
كل المبالغ، بعد تقريبها إلى رقم صحيح
المبالغ الصحيحة فقط
عند اختيار «المبالغ الصحيحة فقط» لا يُرسل مبلغ فيه كسور، ويختار العميل طريقة دفع أخرى
طريقة الدفع هذه تقبل المبالغ الصحيحة فقط. اختر طريقة أخرى.
رقم الطرفية
الرقم التسلسلي للطرفية
عنوان خدمة MTN
المفتاح الخاص للطرفية
عدد أصغر الأجزاء في الليرة الواحدة
تعطيك إياه MTN مع العقد
تعطيك MTN عنوانًا للتجربة وعنوانًا آخر للدفع الحقيقي
المفتاح الذي جرى به تفعيل الطرفية
تذكره MTN باسم Currency.Fractional في ردها على التفعيل
يكتب العميل رمزًا يصله برسالة. وتُعاد الأموال يدويًا.
ردّت MTN. ولا يثبت أن الطرفية تستلم الأموال إلا دفعة تجريبية أولى.
لم يصل من MTN رد يمكن قراءته
رقم الطرفية أو مفتاحها الخاص غير مكتوب
عنوان خدمة MTN غير مكتوب أو لا يبدأ بـ https
اكتب عدد أصغر الأجزاء في الليرة كما ذكرته MTN
MTN Cash غير متاح الآن. اختر طريقة دفع أخرى.
لم ترد MTN. انتظر قليلًا ثم حاول مرة أخرى.
الرمز غير صحيح. حاول مرة أخرى.
انتهت مدة الرمز. اطلب رمزًا جديدًا.
كُتب الرمز خطأ مرات كثيرة. ابدأ الدفع من جديد.
لم يتم الدفع. ولم يُخصم أي مبلغ.
انتهى وقت هذه الدفعة. ابدأ الدفع من جديد.
هذا الرقم ليس له محفظة MTN Cash
هذه المحفظة موقوفة مؤقتًا. اسأل MTN.
نتحقق من دفعتك. لا تدفع مرة أخرى.
اكتب رقم MTN يبدأ بـ 09
رقم الطرفية
الرمز المميز
اسم المستخدم
اسم المنصة
الوحدة التي تعد بها الطرفية
ما الذي أثبت الوحدة
تعطيك إياه Paymera مع العقد
مطلوب إذا لم تعطك Paymera مفتاحًا سريًا
فقط إذا أعطتك Paymera واحدًا
تذكره Paymera مع المفتاح السري
يجب أن تكون SYP قبل بدء أي دفع
اكتب whole بعد أن تُظهر دفعة تجريبية أن 1500 تعني 1500 ليرة
رقم تلك الدفعة التجريبية لدى Paymera
تقبل الليرات السورية الصحيحة فقط. وتُعاد الأموال يدويًا.
الحقول مكتملة. ولم تُسأل Paymera لأن سؤالها لا يكون إلا بإنشاء دفعة.
رقم الطرفية أو الرمز المميز غير مكتوب، أو لا يوجد اسم مستخدم ولا مفتاح سري
عملة الطرفية غير مكتوبة على أنها SYP
لم تثبت وحدة الطرفية بدفعة تجريبية بعد
سر HMAC
رقم التكامل للبطاقات
رقم التكامل للمحافظ الإلكترونية
رقم التكامل لـ Apple Pay
رقم التكامل لـ Google Pay
في لوحة Paymob: Settings ثم Developers ثم API Keys. ولكل من التجربة والتشغيل الحقيقي مفاتيحه.
من الصفحة نفسها. وهو لازم لسؤال Paymob عن مصير الدفعة.
من لوحة Paymob. وهو يثبت أن الإشعار من Paymob فعلًا.
في لوحة Paymob: Settings ثم Payment Integrations. ويجب أن يكون الرقم للعملة والبيئة نفسيهما.
تحتاج Paymob إلى اسم العميل وبريده وهاتفه. وإن نقص أحدها فلا نخترع بديلًا.
هذه المفاتيح لحساب تاجر آخر
لم تقبل Paymob مفتاح API في هذه المنطقة
لم يصل من Paymob رد يمكن قراءته
قبلت Paymob مفتاح API. أما أرقام التكامل فتثبتها أول دفعة.
اختر منطقة حساب Paymob هذا
أحد المفاتيح الأربعة غير مكتوب
المفاتيح من منطقة غير التي اخترتها
اختلطت مفاتيح التجربة بمفاتيح التشغيل الحقيقي
اكتب رقم تكامل واحدًا على الأقل
فوري باي
كود التاجر
المفتاح السري للتوقيع
مدة صلاحية رقم الدفع بالدقائق
تعطيه فوري عند إعداد الحساب
يوقّع كل طلب وكل إشعار بين المتجر وفوري
لا يبقى الرقم صالحًا بعد انتهاء حجز البضاعة. إذا تُرك فارغًا ولا حجز للبضاعة، فالمدة هي التي حددتها فوري للتاجر.
صفحة البطاقات عند فوري لا يمكن حصرها ببنك واحد أو شبكة بطاقات واحدة
كود التاجر أو المفتاح السري غير مكتوب
كود التاجر يخص حسابًا آخر غير هذا الحساب
قبلت فوري كود التاجر والمفتاح. طرق الدفع تثبت بأول دفعة لكل منها.
لم تقبل فوري كود التاجر أو المفتاح السري
لم تصل من فوري إجابة يمكن قراءتها
غيّر شخص آخر إعدادات الدفع في هذه الأثناء. راجع التغييرات ثم احفظ مرة أخرى.
اختر حسابًا يمكنه خدمة أكثر من متجر.
هذا الحساب تابع لبوابة دفع أخرى.
اختر المتجر والعملة.
أقل مبلغ وأعلى مبلغ غير صحيحين.
اختر أين تظهر: الموقع أم التطبيقات.
اختر طريقة دفع توفرها هذه البوابة.
هذه البوابة لا تقبل هذه العملة.
لا يشترك متجران مستقلان في حساب واحد إلا إذا كانت البوابة تبيّن لمن كل دفعة.
اختر تجريبي أو حقيقي.
السطر نفسه مكتوب مرتين.
حسابان سيستقبلان الدفعة نفسها. غيّر أولوية أحدهما أو مبلغه أو مكان ظهوره.
يمكن الرجوع فقط إلى نسخة سبق نشرها.
هذه المسودة نُشرت أو حُذفت من قبل.
هذه البوابة لا تستطيع خدمة أكثر من متجر بعد.
حدد أولًا الشركة التي تبيع في هذا المتجر.
ليس لهذا المتجر عملة واحدة. أضف حساباته يدويًا.
لم تُنقل هذه البوابة في هذا المتجر.
هذا الحساب يخدم متاجر أخرى الآن. أرجع تلك المتاجر أولًا.
حلّ حساب آخر محل هذا الحساب.
هذا الحساب لشركة أخرى، ولم يوافق أحد على أن تحصّل المال عن البائع.
حدد الشركة صاحبة حساب التاجر هذا.
حدد منطقة هذا الحساب.
الإعدادات المشتركة لا تحتوي على كل المفاتيح التي يحتاجها الدفع.
تغيّرت المفاتيح المشتركة بعد إنشاء حساب منها.
من الإعدادات المشتركة
أُعيد إلى الإعدادات السابقة
نُقل من الإعدادات السابقة
هذه البوابة ترد المال من موقعها فقط. نفّذ الرد هناك ثم سجّله هنا.
نتيجة هذا الرد معروفة من قبل.
طُلب هذا الرد من قبل بمبلغ آخر.
لا يُرد إلا المال الذي تم تحصيله.
اكتب مبلغًا أكبر من صفر.
هذا أكبر من المبلغ المتبقي للرد.
هذه البوابة ترد الدفعة كاملة فقط.
اكتب المرجع الذي يثبت أن المال رُدّ.
رمز التاجر
المفتاح السري لهذا الحساب. لدى Tabby منصتان منفصلتان للسعودية والإمارات، ولا يعمل المفتاح إلا في منصته. تبدأ مفاتيح التجربة بـ sk_test.
الرمز الذي أعطته Tabby لهذا المتجر في هذا البلد، وهو ليس المفتاح.
هذا المفتاح يمكن أن يراه العملاء. وما دام فارغًا فلن تظهر خطة المزود تحت الأسعار.
سر الإشعارات
ما دام فارغًا فلن يُقبل أي إشعار لهذا الحساب، ويسأل المتجر المزود بنفسه.
يتعهد المزود بكامل المبلغ، ويُحصَّل عند الشحن أو التسليم. وتُعاد الأموال من صفحة الطلب.
رمز الاتصال (API)
رمز الإشعارات
رمز هذا الحساب. تعطي Tamara بيئة التجربة والبيئة الفعلية رمزين مختلفين، ولا يعمل كل منهما إلا في بيئته.
اختر منطقة هذا الحساب أولًا. لم يُسأل المزود عن شيء.
مفاتيح هذا الحساب ناقصة. لم يُسأل المزود عن شيء.
مفتاح تجربة محفوظ في حساب فعلي، أو مفتاح فعلي في حساب تجربة. لم يُسأل المزود عن شيء.
لم يرد المزود. حاول مرة أخرى لاحقًا.
لا يقبل المزود هذه المفاتيح.
يقبل المزود هذه المفاتيح. أما أنها للمتجر الصحيح فتثبته أول عملية دفع.
انسخه من بوابة التجار لدى ديمة. والمفتاح نفسه يثبت أن الإشعار من ديمة.
اسم ترويسة التوقيع
الاسم الذي كتبته في خانة «Secret Header Key» ضمن إعدادات الإشعارات في بوابة ديمة. وما دام فارغًا فلن يُقبل أي إشعار، ويسأل المتجر ديمة بنفسه.
بالدينار الكويتي فقط. ولا تصبح العملية الموافق عليها طلبًا إلا حين تقول ديمة إن المبلغ حُصِّل.
رمز التطبيق
رقم المنصة (PlatformTypeId)
قيمة التفويض (Authorization)
اسم مستخدم التاجر
كلمة مرور التاجر
ترسل مدفوع هذه القيم عند قبول المتجر: مجموعة للتجربة وأخرى للدفع الفعلي.
تقول مدفوع إن الطلب دُفع من دون ذكر المبلغ، لذلك تنتظر كل عملية مراجعة شخص. وتُعاد الأموال من بوابة مدفوع.
اسم العميل التقني (client)
سر العميل التقني (client)
اسم مستخدم التاجر
كلمة مرور التاجر
عدد الدفعات
3 أو 4 كما في عقدك مع تالي. وما دام فارغًا فلن تظهر خطة تحت الأسعار.
ترسل تالي هذه القيم بالبريد الإلكتروني عند قبول المتجر.
ترسل تالي هذا المفتاح بالبريد الإلكتروني. ولا يُعد الطلب مدفوعًا إلا بإشعار من تالي موقَّع به.
بالدينار الكويتي فقط، وفي بيئة التجربة وحدها حاليًا: فوثائق تالي لا تذكر خادمها الفعلي.
لا تذكر وثائق المزود خادمه الفعلي، لذلك لا يمكن استخدام حساب فعلي بعد. ولم يُسأل عن شيء.
رد بوابة الدفع لا يطابق هذه الدفعة، ولا يُعرف هل أُخذ المبلغ. راجع الدفعة في موقع البوابة نفسها.
وصل المبلغ بعد أن أنهى أحد الموظفين هذه الدفعة يدويًا. تأكد هل دفع العميل بطريقة أخرى، ثم أعد المبلغ أو أنشئ الطلب.
لا يمكن إنهاء دفعة يدويًا إلا إذا لم ترد البوابة عليها ردًا واضحًا.
انتظر نصف ساعة من بدء الدفعة، فقد يكون العميل ما زال يدفع.
اكتب ما رأيته في موقع بوابة الدفع.
جاهز لاستقبال المدفوعات
جاهز للاختبار
بانتظار اعتماد الشركة
عملة غير مشمولة بالعقد
السوق غير مصرح به في العقد
منطقة المزوّد غير محددة
تعارض حسابين
يتطلب تحديث الموصل
مفاتيح هذا الحساب ناقصة
العقد غير سارٍ اليوم
لا يوجد إثبات أن المزوّد يخدم هذا البلد
لا يوجد ما يسمح به العقد وإعدادات هذا المتجر معًا
هذا الحساب غير مرتبط بأي متجر بعد
اكتب رمز كل بلد بحرفين، مثل AE
المنطقة اسم قصير وليست عنوان موقع
راجع العملات وأقل مبلغ وأعلى مبلغ لكل منها
اكتب إصدار واجهة المزوّد الذي ينطبق عليه هذا
اكتب المصدر الذي ذكر فيه المزوّد ذلك
تاريخ الإثبات غير صحيح
غيّر شخص آخر بيانات هذا البلد الآن. راجعها ثم احفظ.
اكتب من أكد هذه العملة وفي أي يوم
حل محله حساب تاجر آخر، ويكمل فقط المدفوعات التي استقبلها.
لا تمر أي دفعة عبر هذا الحساب اليوم
سيختلف الاختيار عما هو عليه اليوم، لذلك لم يتغير شيء
سيجد العميل نفس ما يجده اليوم.
يوافق شخص آخر على ما كتبته.
الموافقة على هذه الورقة
اختر سوقًا.
شركة الحساب
أكّده بنفسك
افعل هذا فقط بعد أن ترى هذا التاجر في صفحة مزود الدفع.
يتغير على العميل
تبيع في هذا السوق شركة أخرى. لا يحصّل هذا الحساب لها إلا بورقة تسمح بذلك.
عاد يعمل بإعداداته القديمة.
يعمل بإعداداته القديمة في هذا السوق
يعمل بالإعدادات الجديدة
أصبح يعمل بالإعدادات الجديدة في هذا السوق.
لا يستقبل أي دفعة حتى يؤكد المزود أو شخص أن هذه المفاتيح تخص هذا التاجر.
حساباته وترتيبه تُختار من هذه الصفحات
مكانه في الترتيب
المفاتيح التي يأخذها معه
اتركه فارغًا إذا كان المزود يخبرنا به بنفسه.
اطّلع على نقله
مسموح له بالتحصيل
انقله في هذا السوق
النقل إلى الإعدادات الجديدة
الإعدادات الجديدة
لا توجد ورقة بعد
رقم التاجر عند المزود
رقم المستند أو اسمه
الإعدادات القديمة والجديدة
يُنشأ حساب من المفاتيح التي يستخدمها الآن
مثل رقم رسالته التي تسمح بذلك.
أعده إلى إعداداته القديمة
إذا أعدته عمل كما كان من قبل، وتبقى كل دفعة استقبلها على حسابها.
الحساب الذي يستقبل المال
تمت الموافقة على الورقة.
سُحبت الورقة. لم يعد الحساب يحصّل لتلك الشركة.
كُتبت الورقة، وتنتظر موافقة شخص آخر.
هذه المفاتيح تخص هذا التاجر
يستقبل هذا الحساب أيضًا دفعات متجر أو برنامج آخر
يمكن لهذا الحساب استقبال الدفعات حيث هو مفعّل.
لا يمكن سؤال هذه البوابة من هنا.
سبق البتّ في هذه الورقة.
ما يحمله الحساب
ينتظر الفحص
تنتظر شخصًا آخر
ما قاله المزود
لا يسري عليه ما تكتبه في هذه الصفحات إلا بعد نقله.
ظهوره للعميل
الحساب الوحيد المناسب
اختير لهذه القناة تحديدًا
اختير لطريقة الدفع هذه تحديدًا
حدوده أقرب إلى هذا المبلغ
يأتي أولًا بين ما يساويه
يعمل بإعداداته القديمة
اكتب بيانات الورقة
لا يُعرض على العملاء هناك اليوم، فلا يوجد حساب يُنقل معه.
هذه ما زالت تعمل بإعداداتها القديمة. لن يرى العملاء شيئًا من هذا حتى تُنقل.
إعداداتها القديمة تحدد مكانها هنا.
اسحب هذه الورقة
لا تظهر هنا أي بوابة دفع. الدفع عند الاستلام والتحويل البنكي والمحفظة تتبع إعداداتها الخاصة.
لا يوجد عنوان إشعارات لهذا الحساب بعد.
رسم بلا رقم:
الفترة المقفلة لا تُفتح من هنا.
فرق حتى هذا الحد هو تقريب
تظهر الدفعة هنا بعد أن يدفع العميل عبر بوابة دفع.
حساب تجريبي
الحسابات وقواعدها
بعد الحفظ يظهر مكان لرسمين آخرين.
وافق عليه شخص أو انتهى
هناك رسم آخر لبعض البطاقات أو طرق الدفع، ولم يذكر مزود الدفع نوع هذه الدفعة.
يجب أن يوافق عليه شخص آخر.
تم الحفظ. سيراجعه الآن شخص آخر.
توجد قواعد أخرى للشيء نفسه تبدأ في اليوم نفسه.
قبل الرسوم
الدفاتر مقفلة حتى
بطاقات أجنبية
بطاقات محلية
تغييرها من يوم لاحق
الرسم على
تحويل العملة
اعتراض على دفعة
تحويل إلى البنك
مبلغ ثابت
نسبة ومبلغ ثابت
شرائح بحسب المبلغ
مركز التكلفة
عملة الدفاتر
عملة التسوية
العملة التي يدفع بها العميل
أيام التأخير
أيام إضافية قبل التنبيه
أيام حتى الوصول
هل يعود هذا الرسم عند الاسترداد؟
تُقارن كل دفعة بكشف المزود والتحويل والبنك. لا يتحرك أي مال ولا ينتظر أي عميل بسببها.
اتركه فارغًا لكل العملات.
تسوية بوابة الدفع
المتوقع بعد الرسوم
غير مربوط
ليس بعد
جزئيًا
نعم
رسم مزود الدفع
من مبلغ
رصيد مرحّل
رسم تحويل العملة
اعتراض
رسم الاعتراض
اعتراض كسبه المتجر
ضريبة الرسم
رسم الاسترداد
أُفرج عنه
تحويل إلى البنك
رسم التحويل
سطر لم يُحدد نوعه بعد
محجوز لدى مزود الدفع
لكل ما ليست له قواعد خاصة
في الدفاتر
بعملة التسوية.
يمكن أن تنتهي اليوم أو بعده، وليس قبل أول يوم لها.
الفترة المقفلة لا تُفتح مرة أخرى.
ليس هذا هو السبب
رقمه في قائمة مصادر الكشوف.
نوع المال
آخر يوم لسريانها
اترك المجهول فارغًا. لا نعدّه صفرًا أبدًا.
الباقي للمتجر
يتابعه
إعادتها إلى مسودة
حساب التاجر
لم يعتمد أحد رسوم هذه البوابة بعد
لا يوجد رسم
لا يوجد حساب تاجر بعد
لن تُطبق هذه القواعد على أي دفعة بعد ذلك اليوم.
لا توجد دفعات هنا
لم تكن هناك قواعد لهذه الدفعة، لذلك لا يوجد مبلغ متوقع لها بعد.
لا توجد قواعد سارية بعد
لم يذكرها أي كشف بعد.
لم يُقرأ أي كشف لهذا الحساب بعد
لم يُعلن عن أي تحويل لها بعد.
رقم المحاولة
رقم العقد
رقمها لدى مزود الدفع
مسجلة في Odoo
من الأسبوع بدءًا من 0 للأحد، أو من الشهر.
شخص يكتب السبب وآخر يوافق. لا يُسجل أي قيد لموازنة الفرق.
يمكن تغيير المسودة فقط.
هذه البطاقات فقط
طريقة الدفع هذه فقط
مستحق ولم يصل إلى البنك
تطبيق أندرويد
تطبيق آيفون
رابط دفع
صندوق البيع
اعتراض
دفعات تجريبية
اقتراح هذه القواعد
سعر الصرف
الفعلي
وصل إلى البنك
القواعد سارية
قواعد تنتظر موافقة شخص ثانٍ
احفظ ما غيّرته قبل الاقتراح.
كتابة السبب
دفتر يومية البنك
الحساب الوسيط
الاعتراضات
فرق العملة
الرسوم
ضريبة الرسوم
المال المحجوز
المقبوضات
المبالغ المستردة
محفظة مزود الدفع
كل يوم
مرتين في الشهر
عند طلب المتجر
تمت الموافقة
انتهى بوصول الدليل
ينتظر الموافقة
ينتظر الدليل
ضمن التقريب
تعديل غير متوقع
مبلغ الدفعة
الرسم
ضريبة الرسم
لم يصل الكشف في موعده
ذكر المزود دفعة غير معروفة هنا
سطر لا يخص أي دفعة
سعر الصرف
التحويل أقل من الكشف
الدفعة نفسها ذُكرت مرتين
لم يصل التحويل في موعده
وصل إلى البنك أقل مما حُوّل
وصل إلى البنك أكثر مما حُوّل
تنتظر الموافقة
خصم البنك رسمًا
طالبنا به مزود الدفع
لم يُرد الرسم عند الاسترداد
سبب آخر
خطأ من المتجر
استخدم المزود سعر صرف آخر
غيّر المزود رسومه
هما حركتان مختلفتان
وصلت إلى البنك
فيها فرق
في الكشف ولم تصل إلى البنك
تنتظر الكشف
تسويات بوابات الدفع
يجب أن يصل إلى البنك
سبقك شخص آخر. راجعه مرة أخرى.
بحسب كشف المزود
شرائح بحسب المبلغ
ما زال مال المتجر وليس رسمًا
ضريبة الرسم
نسبة ضريبة الرسم
يحددها المحاسب. لا يُسجل أي قيد من هنا.
أُقفلت دفاتر هذه الأيام.
ينتهي اليوم عند
تمت الموافقة على الفرق وما زال ظاهرًا.
الفرق مفتوح من جديد.
الدليل ومكانه.
رسم الدفعة يُؤخذ من تسويتها
رقم دفعة أو كشف أو تحويل.
رقم طلب أو دفعة أو كشف أو تحويل.
الدفعة الأصلية
المستحق على مزود الدفع
حوّل مزود الدفع
عادت القواعد مسودة.
حُفظت القواعد كمسودة.
تسري القواعد من أول يوم لها.
القواعد التي طُبقت عليها
عندها تأخذ تكاليف التشغيل الرسم الفعلي للبوابة بدل الرسم المقدّر.
حصة هذه الدفعة
مصدر كشوفه
كشف المزود
التحويل والبنك
وصل التحويل ناقصًا، ولا يُعرف من أي دفعة نقص.
هذه تجربة. لم يتحرك أي مال.
المنطقة الزمنية لمزود الدفع
إلى مبلغ
ذُكر مرة ثانية
هناك رسمان للشيء نفسه.
تقسيط بطاقات البنوك
تحويل بنكي
صفحة مزود الدفع
إنستا باي
تحويل يدوي
محفظة الهاتف
كود دفع نقدي
الدفع لاحقًا
تطبيق مزود الدفع
محفظة المتجر
الفروقات
متابعة المستحق على كل بوابة، دفعة بدفعة
المبلغ المتوقع من كل دفعة وما وصل منه فعلًا.
ما يأخذه مزود الدفع
مجموع الكشوف
على ماذا تسري
المتوقع
متى يصل المال
موعد وصول مال كل حساب وما يأخذه مزود الدفع.
أين يُسجل
مكان الدفع
كتابة قواعد جديدة
سعر مزود الدفع
أين وصل المال
قواعد هذا الحساب
موعد التحويل
في أي يوم
أقل رسم
أعلى رسم
ضمن تحويلات وصلت ناقصة، ولم يُحسب هنا في ما وصل
ينتظر من يراجعه
كشف مزود الدفع
في Odoo
رقم التكامل للدفع نقدًا في المنافذ (Kiosk)
رقم التكامل لتقسيط بطاقات البنوك
رقم التكامل لتقسيط valU
رقم التكامل لتقسيط Souhoola
رقم التكامل لتقسيط Forsa
رقم التكامل لتقسيط Aman
رقم التكامل لتقسيط Contact
رقم التكامل لتقسيط MOGO (MID Takseet)
رقم التكامل لتقسيط TRU
رقم التكامل لتقسيط Sympl
رقم التكامل لتقسيط Seven
رقم التكامل لتقسيط KLIVVR
رقم التكامل لتقسيط Halan
رقم التكامل لتقسيط Premium
رقم التكامل لتقسيط Mylo
لحساب في مصر فقط. في لوحة Paymob: Settings ثم Payment Integrations. اترك ما لا تعرضه فارغًا. إذا اختلف الرقم بين عملة وأخرى فاكتب: EGP 123, USD 456
أحد أرقام التكامل غير مفهوم. اكتب الرقم وحده، أو: EGP 123, USD 456
أُلغي الطلب، لكن العميل ما زال يستطيع الدفع له، لأن إنهاء الدفعة لدى بوابة الدفع لم ينجح. أنهِ الدفعة في موقع البوابة
لم تُنهِ بوابة الدفع هذه الدفعة، وما زال العميل يستطيع دفعها هناك. أنهِها هنا فقط إن أردت أن يدفع العميل بطريقة أخرى رغم ذلك
اكتب عدد ساعات حجز البضاعة رقمًا صحيحًا من 1 إلى 720، أو اتركه فارغًا
ساعات حجز البضاعة لرمز الدفع
لا يستطيع أحد غير العميل شراء هذه البضاعة إلى أن يدفع، وقد يبدو المنتج نافدًا إن كثرت الرموز غير المدفوعة. لا تُحجز البضاعة أطول من مدة صلاحية الرمز. اتركه فارغًا لتُحجز بالدقائق المحددة للمتجر كله
لا تُحجز البضاعة بالساعات إلا لطريقة يمكن للعميل أن يدفع بها لاحقًا، مثل رمز الدفع
يستطيع إنهاء دفعة لم ترد البوابة عليها بوضوح
انتهت هذه الدفعة ويستطيع العميل الدفع من جديد
دفعات بلا رد
لا يمكن دفع السلة نفسها مرة أخرى حتى ترد البوابة أو تنهي أنت الدفعة
ماذا قالت البوابة
رد يحتاج أن يقرأه شخص
الرقم لدى البوابة
رقم هذه الدفعة
أنهِ هذه الدفعة
ابحث عن هذه الدفعة في صفحة البوابة أولًا. إذا وصل مالها لاحقًا نسجله ولا ننشئ طلبًا.
كل دفعة لها رد
تظهر هنا كل دفعة لا ترد عليها البوابة
ردّت البوابة الآن ولم نحتج إلى إنهاء شيء
لم يُكتب طلب بعد
دفعة|دفعات|دفعة
الدفع لاحقًا
كيف يعمل؟
قارن بين الخطط
تقرر الشركة بشأن طلبك عند الدفع. ما تراه هنا لا يبدأ شيئًا.
تدفع اليوم
عدد الدفعات
مجموع ما تدفعه
رسوم الشركة
اقرأ الشروط
لم تذكره الشركة
تعرض هذه الشركة خطتها بنفسها.
لم تذكر الشركة شيئًا عن الرسوم.
بلا رسوم
المجموع يشمل رسومًا قدرها :amount
المجموع أعلى من السعر بمقدار :amount
كل يوم
:payments، كل دفعة :amount
تدفع اليوم :amount
تدفع اليوم :first، ثم :payments، كل دفعة :amount
تدفع اليوم :first، ثم :payments
اكتب 0 فقط إذا ذكرت الورقة أنه لا رسوم. الفارغ يعني أنها لم تذكر.
كل البضائع
بلا ترتيب محدد
يوم أو أسبوع أو شهر
اتركه فارغًا إذا كانت الدفعات متساوية.
الدفعة الأولى بالنسبة المئوية
من مبلغ
حتى مبلغ
البضائع المخفضة
المخفضة فقط
غير المخفضة فقط
إخفاء الخطة لا يغيّر الدفع بهذه الشركة.
تحت سعر المنتج
يلزم عقدها بعرض أداتها، ولم يقرر أحد بعد.
يلزم عقدها بعرض أداتها هنا، فلا يمكن إخفاؤها ما دامت الشركة تستقبل الدفع.
يلزم عقدها بعرض أداتها مع كل سعر هنا، فلا يجوز أي شرط يضيّقها.
احفظ الشعار
احفظ الورقة
اتركها مخفية
رابط الشروط
اسم الخطة
هذه الأقسام فقط
هذه المنتجات فقط
هؤلاء البائعون فقط
ما عدا هذه الأقسام
ما عدا هذه المنتجات
ما عدا هؤلاء البائعين
لا توجد في هذا المتجر شركة للدفع لاحقًا.
لم يقرر أحد بعد
لا يُدفع شيء ولا يبدأ أي طلب.
رقم المنتج
على الحاسوب
على خلفية داكنة
على خلفية فاتحة
فقط الملف الذي تعطيه الشركة لتجارها. إلى أن يُرفع يظهر اسمها نصًا.
ترتيب الشركات
الخطة تحت السعر
الخطط تحت السعر
خطط مؤكدة كتابيًا
معاينة
جرّب سعرًا مخفضًا للقطعة
اضبطها
اعرضها
هل تعرض خطتها تحت سعر المنتج؟
شغّل الدفع أو أوقفه
لا تستقبل الدفع هنا، فلا يظهر شيء
تستقبل الدفع هنا
يلزم عقد هذه الشركة بعرض أداتها.
الدفعة الأولى
الدفعة الأخيرة
حُفظ الشعار.
شعار الشركة
أرقامها وبينها فاصلة
أرقامهم وبينها فاصلة، و0 هو المتجر نفسه
هذه الشروط تضيّق ما يسمح به العقد ولا توسّعه أبدًا.
هذه الأرقام غير موجودة:
ليس لهذا الاختيار سعر.
تعرض هذه الشركة خطتها بنفسها. تُستعمل الورقة فقط حيث لا تذكر خطة.
لا تعرض هذه الشركة خطة بنفسها. لا يظهر شيء بلا ورقة معتمدة.
تستقبل هذه الشركة الدفع هنا ولم يقرر أحد بعد. إخفاء الخطة يُبقي الدفع كما هو.
لا يُباع هذا المنتج في هذا السوق.
ما يمكن للعميل دفعه لاحقًا يظهر تحت السعر. رؤيته لا تبدأ أي طلب.
ما تسمح به الشركة عند استعماله
متى تظهر
أين كُتب ذلك
مصدر الملف
أي دفعة تحمل باقي القسمة
بدونه لا تظهر خطة لمبلغ لا يقبل القسمة بالتساوي.
يُكتب المفتاح مرة واحدة ولا يُعرض بعدها.
إثبات البلد وحده لا يفتح شيئًا. يلزم معه عقد وسوق وتشغيل.
إضافة بلد للمزود
معلن ولم يثبت بعد
يستقبل هذه الدفعة حساب آخر
اكتب ما ينص عليه العقد. توسيع الحد هنا لا يوسّع العقد.
كما في العقد
حسابات الشركة المحاسبية
الفرع عند المزود
بأسمائها عند المزود، وبينها مسافة.
أقسام لا يقبلها
أغلق هذا البلد الآن
يبدأ العقد في
ينتهي العقد في
عقود هذه البوابة الموجودة من قبل
البلدان التي يُشحن إليها الطلب
بلدان المزود
بلد العقد
بلد عمل التاجر عند المزود
عملة عرض السعر
ألغه
خطط التقسيط في العقد
حالته في كل متجر
قرأت المصدر وأوافق
معرّفات التطبيقات
يسري فورًا على المدفوعات الجديدة، وما بدأ من قبل يكمل كما كان.
لا يسري إلا بعد موافقة شخص آخر.
كُتب وينتظر موافقة شخص آخر.
أُلغي ولم يتغير شيء.
تخدم عقوده عندئذ البلد الذي وُقّعت فيه.
صفحته، أو رقم رسالته.
اتركه فارغًا إذا لم يكن للعقد نهاية.
اتركه فارغًا إذا لم يعطك المزود رقمًا.
المتبقي للدفع قبل التوصيل والضريبة
العملات والحدود في العقد
مطلوب متى اخترت عملة.
لا يوجد بلد مسجل لهذا المزود
الرقم والمفاتيح
تاريخ قراءة المصدر
تعطل حساب لا يغلق غيره.
العقد الذي يشمل عدة متاجر يُربط بكل منها. لا تكتب مفاتيحه مرتين.
فقط إذا نص العقد على أكثر من ذلك
تقسيط ببطاقة البنك
إنستاباي
رمز يُدفع في منفذ
تطبيق المزود
السعر بعد الخصم
المنتج (رقمه أو رمزه)
مثبت
يُسجل في حسابات
سجّل الشركة أولًا ثم عد إلى هنا.
احفظ وانتقل إلى الاختبار
احفظ العقد
خادم المنطقة
أقسام لا يقبلها
بلدان الطلبات
خطط التقسيط
المتاجر التي يسمح بها العقد
اختبر التوافق
اختر المنطقة. عنوانها معروف ولا يُكتب.
الاتصال بالمزود
العقد واختباره
يخصم الكوبون
تتغير المفاتيح من صفحة الحسابات.
اعتماد التاجر
البلدان مقترحة حسب المتجر. راجعها قبل الحفظ.
يعمل هذا الحساب على إعداداته القديمة
دفع هذه السلة
أصبح هذا البلد مثبتًا.
أُغلق هذا البلد.
هذا الكوبون للتوصيل لا للمنتجات.
لا يباع في هذا السوق منتج بهذا الرقم أو الرمز.
اتُّخذ القرار في هذا من قبل.
ثلاثة أحرف لكل عملة، مثل AED SAR.
اربطه بالأسواق
حرفان لكل بلد، مثل AE SA.
إصدار واجهة المزود
المواقع
ما يسمح به العقد
ما تتركه فارغًا لا يقيّد شيئًا.
مصدر الإثبات عند المزود
الطلبات التي يقبلها
الشركة والبلد
من أكد هذه العملات
الشركة التي تقبض
يلزم تحديث الموصل لهذا البلد
العقد غير سارٍ اليوم
العملة غير مشمولة بالعقد
لا يقبل منتجًا في هذه السلة
السوق غير مصرح به في العقد
لا يوجد إثبات أن المزود يخدم هذا البلد
لا يقبل الطلبات المرسلة إلى هذا البلد
خطة التقسيط غير مفتوحة هنا
العقد لا يذكر هذا الموقع أو التطبيق
اختير لبلد هذا الطلب تحديدًا
يمكن بدء الدفع بهذه الصورة.
لا يمكن بدء الدفع بهذه الصورة.
لا يوجد سوق مناسب لهذا الحساب. لم يُنشأ شيء.
قد تعرض صفحة المزوّد طريقة أخفيتها هنا. أغلقها عنده أيضًا.
لكل حساب قواعده للرسوم والتسوية.
عرض تسوياته
نراسلك بخصوص هذه الدفعة على
نرسل إليه الإيصال وأي جديد عن الدفعة.
اطّلعت على هذه الطريقة بجانب السعر
انتهت مهلة الدفع، ونتحقق الآن إن كنت قد دفعت
انتهت صلاحية هذا الرقم
انتهت مهلة الدفع
رُفضت الدفعة
أُلغيت الدفعة
نراجع دفعتك
امسح الرمز للدفع
ادفع بهذا الرقم
أرسلنا إليك طلب دفع
إن كنت قد دفعت فستظهر النتيجة هنا وحدها. لا تدفع مرة أخرى قبل ذلك.
لم يُخصم أي مبلغ. ما اخترته ما زال محفوظًا، ويمكنك الدفع من جديد.
لم تتم الدفعة ولم يُخصم المبلغ. اختر طريقة أخرى أو حاول من جديد.
نحتاج إلى مراجعتها بأنفسنا. لا تدفع مرة أخرى، وسنتواصل معك.
افتح تطبيق الدفع على هاتفك
امسح هذا الرمز وتأكد من المبلغ
وافق من تطبيقك، ثم عد إلى هنا
توجّه إلى أقرب منفذ أو افتح تطبيقه
أعطهم هذا الرقم وادفع المبلغ كاملًا
احتفظ بالإيصال، وسيكتمل الأمر وحده بعد الدفع
افتح تطبيق البنك أو تطبيق الدفع
تأكد من الاسم والمبلغ، ثم وافق
عد إلى هنا، وستظهر النتيجة وحدها
لديك جهاز آخر؟ امسح الرمز منه
افتح صفحة الدفع
ادفع قبل
بتوقيت
ادفع من هاتفك بطلب دفع
عنوان الدفع الخاص بك
أوافق على إرسال طلب دفع بهذا المبلغ إلى هذا العنوان
أرسل الطلب
تتم الموافقة من تطبيقك وحده. لا نطلب رقمك السري ولا أي رمز وصلك.
لم يصلك الطلب؟
ألغِ الطلب واعرض رمزًا للمسح
لم تصلنا الدفعة بعد. يمكنك إغلاق الصفحة، وستجد الرقم نفسه عند عودتك.
ننتظر تأكيد الدفع. يمكنك إغلاق الصفحة والعودة إليها من سلتك.
دفعت، تحقق الآن
اختر طريقة الدفع
لم نتمكن من التغيير. ما تراه هنا ما زال ساريًا.
اكتب العنوان كاملًا مثل name@instapay، فرقم الهاتف وحده لا يكفي.
وافق أولًا على إرسال الطلب.
لديك دفعة لم تكتمل
المحافظ الإلكترونية
اختر محفظتك
إنستا باي
فوري
بساطة
أمان ومصاري
الوقت المتبقي:
تحصل على رقم وتدفع به في أقرب منفذ أو من التطبيق
تمسح رمزًا أو توافق على طلب دفع من تطبيقك
توافق على الدفع من محفظتك
تدفع على أقساط بعد موافقة الشركة
ادفع من تطبيقك
رقم محفظتك
اكتب رقم محفظتك كاملًا
أُرسل الطلب إلى
كي كارد
اسم المستخدم
رقم الجهاز (Terminal ID)
المفتاح العام من كي كارد
عنوان الدفع الحقيقي
تعطيك إياه كي كارد مع العقد. للتجربة واحد وللدفع الحقيقي آخر
اطلبه من كي كارد. يثبت أن الإشعار منها فعلًا. ومن دونه يسأل المتجر كي كارد بنفسه كل بضع دقائق
تجده في عقدك مع كي كارد، وينتهي بـ qi.iq. اتركه فارغًا لحساب التجربة
بالدينار العراقي فقط ومن دون كسور. كي كارد هي من تحدد الطرق الظاهرة في صفحتها، فاطلب منها إبقاء التقسيط (أقساطي) مغلقًا
اكتب اسم المستخدم وكلمة المرور ورقم الجهاز
الحساب الحقيقي يحتاج إلى العنوان المذكور في عقدك. ينتهي بـ qi.iq وليس عنوان التجربة
كي كارد تعرف هذا الجهاز. لم تُجرَ أي عملية دفع
رفضت كي كارد اسم المستخدم أو كلمة المرور أو رقم الجهاز
لم يصل رد واضح من كي كارد. حاول مجددًا بعد دقائق
زين كاش
رقم العميل (Client ID)
الرمز السري (Client Secret)
مفتاح API
عنوان الدفع الحقيقي
تعطيك إياه زين كاش مع العقد. للتجربة واحد وللدفع الحقيقي آخر
يثبت أن الإشعار من زين كاش فعلًا، وهي ترسل الإشعارات للدفع الحقيقي فقط. أعطِ زين كاش عنوان الإشعارات لهذا الحساب كي تسجّله
تعطيك إياه زين كاش عند فتح الحساب الحقيقي، وينتهي بـ zaincash.iq. اتركه فارغًا لحساب التجربة
بالدينار العراقي فقط ومن دون كسور. صفحة الدفع التي لم تُدفع تُغلق وحدها ولا يمكن إلغاؤها من هنا
اكتب رقم العميل والرمز السري
الحساب الحقيقي يحتاج إلى العنوان الذي أعطتك إياه زين كاش. ينتهي بـ zaincash.iq وليس عنوان التجربة
تعرف زين كاش هذه المفاتيح لكنها لا تسمح لها باستلام المدفوعات وقراءتها وردّها معًا. اطلب من زين كاش السماح بالثلاثة
قبلت زين كاش هذه المفاتيح. لم تُجرَ أي عملية دفع
رفضت زين كاش رقم العميل أو الرمز السري
لم يصل رد واضح من زين كاش. حاول مجددًا بعد دقائق
رقم التاجر (MID)
تجده تحت اسم المستخدم في لوحة Kashier ويبدأ بـ MID
أنشئه من Developers ثم Integrations ثم Secret Keys، مع هذه الصلاحيات: كتابة Payment sessions، وقراءة وكتابة Transactions
مفتاح الدفع (Payment API Key)
يثبت أن الإشعار من Kashier فعلًا. تجده في لوحتها ضمن Integrations
مدة صلاحية طلب InstaPay
اكتب القيمة المذكورة في عقدك مع Kashier، مثل 30. لا تنشر Kashier إن كانت بالدقائق. ومن دونها لا يظهر InstaPay لأحد
حقل رمز QR في InstaPay
اسأل Kashier في أي حقل من ردّها يأتي رمز QR واكتب مساره هنا. ومن دونه لا يُطلب رمز QR، وتعمل الطلبات المرسلة إلى عنوان InstaPay فقط
أسماء شركات التقسيط في صفحة الدفع
كما يسمّيها عقدك، مثل: forsa=forsa, mogo=mogo. اسم valU معروف مسبقًا. والشركة التي لا اسم لها هنا لا تظهر
يعمل InstaPay ومحافظ الهاتف وبساطة والتقسيط بالجنيه المصري فقط. ويجب أن تكون كل طريقة مفعّلة في عقدك مع Kashier.
اكتب رقم التاجر
أحد المفتاحين ناقص أو فيه مسافة. انسخه من جديد
رقم التاجر يختلف عن الرقم الذي فُتح به هذا الحساب
هذا المفتاح السري للبيئة الأخرى. للتجربة مفاتيح وللدفع الفعلي مفاتيح غيرها
قبلت Kashier المفتاح السري. أما رقم التاجر ومفتاح الدفع فتثبتهما أول دفعة.
رفضت Kashier المفتاح السري. تأكد أنه مفعّل، وأن له صلاحية قراءة العمليات، وأن عنوان هذا الخادم مسموح
لم تردّ Kashier. حاول بعد قليل
الدفع عبر AsiaPay
رمز التاجر
رقم التطبيق (App ID)
مفتاح التطبيق (App Key)
سر التطبيق (App Secret)
المفتاح الخاص (Private Key)
يوقّع كل طلب إلى AsiaPay ويتأكد من كل إشعار يصل منها
عنوان الدفع الفعلي
تعطيه AsiaPay مع العقد. يبدأ بـ https وينتهي بـ asiapay.iq. حساب التجربة لا يحتاجه
بالدينار العراقي فقط. ترد AsiaPay المبلغ كاملًا ولا ترد جزءًا منه. وما دامت صفحتها تقبل الدفع فلا تفتح طريقة دفع أخرى للطلب نفسه.
واحدة من القيم الخمس التي أعطتها لك AsiaPay ناقصة
رمز التاجر غير الرمز الذي فُتح به هذا الحساب
اكتب عنوان الدفع الفعلي الذي أعطته لك AsiaPay. عنوان التجربة لا يُقبل هنا
قبلت AsiaPay مفتاح التطبيق وسره. أول دفعة تثبت رمز التاجر ورقم التطبيق والمفتاح الخاص.
رفضت AsiaPay مفتاح التطبيق أو سره
لم ترد AsiaPay. أعد المحاولة بعد قليل
الدفع عبر ويل
مفتاح الربط (API)
تنشئه من لوحة ويل ويُرسل مع كل طلب
سر الإشعارات
أنت تختاره: من 10 إلى 255 حرفًا لا يمكن تخمينها. توقّع به ويل كل إشعار
بالدينار العراقي فقط، دون كسور، وأقل مبلغ 1,000. ويل هي التي تختار طرق الدفع الظاهرة في صفحتها، ولا يستطيع المتجر إخفاء أي منها. إذا كانت إحداها ممنوعة في هذا المتجر فاترك ويل مغلقة.
يعيد المتجر هذا المبلغ إلى العميل عن دفعة تمت عبر ويل، بعد أن وافق المتجر على الاسترداد. رقم هذا الاسترداد هو
مفتاح الربط ناقص
اكتب سرًا للإشعارات من 10 إلى 255 حرفًا
قبلت ويل مفتاح الربط. لكنها لا تذكر هل المفتاح للتجربة أم للدفع الفعلي، وأول دفعة تثبت ذلك.
رفضت ويل مفتاح الربط
لم ترد ويل. أعد المحاولة بعد قليل
لا يوجد في حساب Paymob رقم تكامل لطريقة الدفع هذه بهذه العملة. اكتبه في الحساب أولًا.
الرقم المكتوب هنا لطريقة الدفع هذه يختلف عن الرقم الموجود في حساب Paymob.
لا تقدّم Paymob طريقة الدفع هذه في منطقة هذا الحساب.
ستعرض صفحة Paymob طريقة دفع أغلقها هذا المتجر. افتح طرق الدفع واحدة واحدة بدلًا من الصفحة.
ڤاليو
سهولة
فرصة
تقسيط أمان
كونتكت
موجو (ميد تقسيط)
سيمبل
سيفن
كليفر
حالا
بريميوم
مايلو
أوكتو
ماي فوري تقسيط
إرادة للتمويل
قبل تشغيل المتجر تتأكد تابي من أن سطرها ظاهر تحت كل سعر، في صفحة المنتج وفي السلة، مهما كان المبلغ.
اختر طريقة الدفع، واكتب اسم البرنامج بحروف إنجليزية صغيرة وبدون مسافات
طريقة الدفع هذه لا تتبع أي حساب في هذا المتجر
افتح طريقة الدفع هذه للحساب أولًا
صفحة بوابة الدفع هذه تعرض أيضًا طريقة دفع أغلقها هذا المتجر. اطلب من مزود الخدمة رقم ربط لا يتضمنها
المبلغ المدفوع بهذه الطريقة لا يرجع عن طريق بوابة الدفع. افتح مطالبة ليتابعها موظف
إرجاع المبالغ متوقف لطريقة الدفع هذه
طريقة الدفع هذه متوقفة لهذا الحساب
هذا البرنامج متوقف لهذا الحساب
خطة التقسيط هذه غير متاحة من هذا الحساب لهذا المبلغ
عنوان طلب الدفع أو موافقة العميل غير موجودة
خطة
البنوك وشركات التقسيط
مدفوعات جديدة
الظهور في المنتج والسلة
رقم هذه الطريقة عند المزوّد
طرق الدفع والشركات في هذا السوق
رقم السطر هو مكان الطريقة أمام العميل. ورقم الحساب يحدد من يأخذ الدفعة أولًا: الأصغر قبل الأكبر.
بلا رقم تظهر في مكان بوابتها
لكل سطر ثلاثة مفاتيح مستقلة. إذا أوقفت المدفوعات الجديدة، نستمر في متابعة ما بدأ منها حتى ينتهي.
لم تُضف بنوك أو شركات لهذا الحساب. يفتح الطرق المختارة في «طرق الدفع والقنوات».
الحدود والرقم عند المزوّد
فقط إذا أعطى المزوّد هذه الطريقة رقمًا خاصًا بها
إضافة بنك أو شركة أو خطة
البنك أو الشركة
بحروف إنجليزية صغيرة مثل valu. اكتب البنك برمزه عند المزوّد.
فقط للتحكم في خطة واحدة وحدها
أضفه إلى المسودة متوقفًا
بعد أول سطر هنا لا يفتح الحساب إلا السطور المشغّلة. نضيف سطرًا لكل طريقة مفتوحة الآن حتى لا تُغلق طريقة دون علمك. وإذا حذفت كل السطور، يفتح كل طرقه المختارة من جديد.
لا تظهر في صفحة المنتج ولا في السلة
محفظة بنكية
منفذ Paymob
أمان
بساطة
كونتكت
إي آند موني
إرادة
فوري
فرصة
حالًا
كليفر
تقسيط ماي فوري
مايلو
أوكتو
أورنج كاش
بريميوم
سڤن
سهولة
سمبل
ڤاليو
فودافون كاش
وي باي
الشركة تقرر بعد الطلب.
تدفع اليوم :first، ثم :payments، كل دفعة :amount، والأخيرة :last
تعرف على الخطط عند الدفع
هذه الخطة تختلف عن التي اخترتها قبل ذلك. راجعها قبل أن تدفع.
اطلعت على الخطة الجديدة
ببطاقة بنك. يظهر بعد شركات التقسيط.
الأولى اليوم
حصة المتجر من تكلفة التقسيط
حصة المتجر من تكلفة التقسيط
حصة المتجر من تكلفة التقسيط
دفع العميل مرتين
وصل الدفع بعد إلغاء الطلب
وصل الدفع بعد انتهاء حجز المنتجات
رفضت بوابة الدفع رد المبلغ
مبلغ مستحق للعميل
يجب أن يكون المبلغ أكبر من صفر ولا يزيد على الدفعة.
يوجد مبلغ مستحق مسجل على هذه الدفعة.
أنت تتابع هذا الأمر الآن.
سأتابع هذا الأمر
تم التسجيل، ولم ينتقل أي مبلغ.
بوابة الدفع لا تستطيع رد هذا المبلغ
سجل المبلغ المستحق للعميل. يبقى مفتوحا حتى يتفق شخصان، ولا ينتقل أي مبلغ من هنا.
سجل المبلغ
البنك أو شركة التقسيط
هذا البنك أو شركة التقسيط فقط
الاسم المختصر بحروف إنجليزية، مثل valu
منها حصة المتجر من التقسيط
تقرير بوابات الدفع
ما دفعه العملاء وما رد إليهم وما أخذته البوابات وما وصل فعلا
عرض حسب
حسب المتجر
حسب الشركة
حسب حساب التاجر
حسب بوابة الدفع
حسب طريقة الدفع
حسب البنك أو شركة التقسيط
حسب الشهر
المحاولات
المدفوعة
الرسوم وضريبتها
غير متطابقة
دفعات لم تعرف رسومها أو مبلغها بعد
الرسوم هي رقم بوابة الدفع إن ورد في كشفها، وإلا فالرقم المتوقع.
المحصل
التقرير
رد للعملاء
لم يصل بعد
رقم المتجر (Store ID)
يعطيك إياه FastPay مع كلمة مرور المتجر
كلمة مرور المتجر
تبقى على الخادم، ولا تصل إلى التطبيق أو المتصفح أبدًا
عنوان الخدمة
اكتب العنوان المذكور في عقدك مع FastPay. عنوان التجربة غير عنوان الدفع الحقيقي
المفتاح السري لإعادة المال
تجده في Store Details في لوحة التاجر لدى FastPay. من دونه لا يُعاد أي مبلغ من هنا
بالدينار العراقي فقط، ومن دون كسور. يُعاد مال الدفعة من هنا مرة واحدة، كله أو جزء منه، وما بعد ذلك يتم من لوحة FastPay.
رقم المتجر أو كلمة مروره غير مكتوب
رقم المتجر يختلف عن الرقم الذي فُتح به هذا الحساب
هذا ليس عنوان https تابعًا لـ FastPay
هذا العنوان للبيئة الأخرى: للتجربة عنوان وللدفع الحقيقي عنوان آخر
قبل FastPay رقم المتجر وكلمة مروره. وأول دفعة تثبت الباقي.
رفض FastPay رقم المتجر أو كلمة مروره. انسخهما من جديد
لم يرد FastPay. حاول مرة أخرى بعد قليل
المصرف العراقي الأول (FIB)
المصرف العراقي الأول (FIB)
معرّف العميل (Client ID)
يعطيك إياه المصرف مع المفتاح السري
المفتاح السري (Client secret)
يبقى على الخادم، ولا يصل إلى التطبيق أو المتصفح أبدًا
عنوان الخدمة
يلزم للدفع الحقيقي فقط: اكتب العنوان المذكور في عقدك مع المصرف. وللتجربة اتركه فارغًا
المدة التي يمكن فيها إعادة الدفعة
كما في عقدك: P7D تعني سبعة أيام، وPT48H تعني 48 ساعة. يُبلَّغ المصرف بها عند إنشاء الدفعة، فالدفعة التي أُنشئت من دونها لا يمكن إعادتها من هنا
بالدينار العراقي فقط، ومن دون كسور. تُعاد الدفعة كاملة، وفقط إذا كان عقدك مع المصرف يسمح بذلك.
معرّف العميل أو المفتاح السري غير مكتوب
معرّف العميل يختلف عن الذي فُتح به هذا الحساب
اكتب عنوان الخدمة للدفع الحقيقي
هذا ليس عنوان https تابعًا للمصرف العراقي الأول
هذا العنوان للبيئة الأخرى: للتجربة عنوان وللدفع الحقيقي عنوان آخر
مدة إعادة الدفعة مكتوبة بشكل خاطئ. اكتبها مثل P7D أو PT48H
قبل المصرف المفاتيح. وأول دفعة تثبت الباقي.
رفض المصرف معرّف العميل أو المفتاح السري. انسخهما من جديد
لم يرد المصرف. حاول مرة أخرى بعد قليل
كي كارد
زين كاش
فاست باي
المصرف العراقي الأول
آسيا باي
افتح تطبيق FIB
افتح تطبيق FIB للأعمال
افتح تطبيق FIB للشركات
أو اكتب هذا الرمز في التطبيق
لا يمكن إلغاء هذا الرقم. إذا اخترته، فلن تستطيع الدفع بطريقة أخرى حتى تنتهي مدته
لا أحد يستطيع إلغاء هذا الرقم لدى بوابة الدفع. إذا سمحت للعميل بالدفع بطريقة أخرى، فقد يدفع مرتين. اكتب السبب
مبالغ تُرد يدويًا
لا يُرسل شيء من هنا. أعد المال أولًا، ثم سجّل ذلك.
سبب الانتظار
البوابة لا تستطيع رد هذا المبلغ
لم تخبرنا البوابة هل ردّت المبلغ
سجّل ما حدث
هل استلم العميل هذا المبلغ؟
نعم، وصل المبلغ إلى العميل
لا، وأغلق هذا الطلب
اختر هل استلم العميل المبلغ.
ما يثبت ذلك، مثل رقم التحويل
لا توجد مبالغ تنتظر الرد
يظهر هنا كل مبلغ لا تستطيع البوابة إتمام رده.
أُغلق هذا الطلب وسُجّل.
ردّت البوابة الآن، فلم نحتج إلى تسجيل شيء.
ينتظر الموافقة
سُجّلت الورقة وهي تنتظر الموافقة.
المزوّد هو من يختار طرق الدفع داخل صفحته.
إن أراد العميل طريقة أخرى
ينتظر حتى تنتهي صلاحية هذا الرقم، لأن لا أحد يستطيع إلغاءه
بلا رد من البوابة
أرقام لم يدفعها العملاء بعد
ينتظر العميل
يمكن دفعه حتى
اسمح للعميل بالدفع بطريقة أخرى
لا يوجد رقم دفع لم يُدفع بعد
يظهر هنا كل رمز أو طلب دفع ما زال العميل يستطيع دفعه
كلمة مرور الواجهة البرمجية
عنوان عقد المزوّد ناقص
عنوان MTN من العقد ناقص. يُضاف إلى قائمة المتجر قبل فحص الحساب.
هذا ليس عنوانًا لـ MTN يعرفه المتجر
اختر خطة السداد
نسأل الشركة عن خططها
الخطة التي اخترتها لم تعد متاحة. راجع الخطط واختر من جديد.
اطّلعت على هذه الخطة بجانب السعر
الخطة التي اطّلعت عليها بجانب السعر غير متاحة لهذا المبلغ. اختر واحدة من هذه الخطط.
أعادت بوابة الدفع هذا المبلغ
لا تستطيع بوابة الدفع إعادة هذا المبلغ بنفسها، فصار مهمة لموظف في قائمة المبالغ التي تُعاد يدويًا. لم يُرسل شيء بعد
رفضت بوابة الدفع إعادة هذا المبلغ، ولم يُرسل شيء. يمكن المحاولة مرة أخرى
استلمت بوابة الدفع طلب إعادة المبلغ ولم تنهه بعد. اضغط لاحقًا لمعرفة النتيجة، ولن يُرسل مرتين
لا يُعرف بعد هل أعادت بوابة الدفع هذا المبلغ، ولن يُرسل مرتين. إن لم يصل جوابها، يؤكد موظف ما حدث من قائمة المبالغ التي تُعاد يدويًا
تعذر تحديد ما يقابل هذا المبلغ من الدفعة الأصلية، فلم يُرسل شيء
أُعيد هذا المبلغ من قبل
هذا المبلغ في طريقه إلى العميل عبر بوابة الدفع، فلا يمكن اختيار طريقة أخرى أو رفض الطلب
دُفع هذا الطلب عبر المنصة، لذلك تعيد المنصة وحدها مبلغه
إذا اخترت الإعادة بطريقة الدفع نفسها، تُرسل بوابة الدفع المبلغ إلى العميل عند الضغط على الزر
إذا اخترت الدفع الرقمي، تُرسل البوابة التي استلمت المبلغ المال إلى العميل عند الضغط على الزر
حسابات الموردين
ما علينا لكل مورد، وما لنا عنده، وما نطالبه به. لا يُخصم أحدها من الآخر.
أضف فاتورة
احفظها كما كتبها المورد. لا تُحسب في التكاليف حتى تُعتمد.
أضف إشعارهم الدائن
اعتُمدت الاتفاقية
حُفظت الاتفاقية مسودةً
أُلغيت الاتفاقية
الاتفاقيات مع الموردين
هل يشتري المتجر البضاعة ويبيعها، أم يكون وسيطًا بعمولة فقط.
كل ما بقي
المبلغ غير معروف
الاعتماد يُدخل السطور الموزعة في التكاليف، ولا يدفع شيئًا.
طالِب به
الفاتورة التي يرسلها المورد
الفاتورة التي يصححها
للإشعار الدائن فقط: رقم تلك الفاتورة في هذه اللوحة.
رسوم
وُزّع السطر
فاتورة المورد
النوع يجب أن يكون goods أو shipping أو fee
يجب أن يحمل الصف الأول أسماء الأعمدة، ومنها amount أو unit_price
لا مبلغ فيه ولا سعر
رقم غير مكتوب بصيغة بسيطة مثل 1234.50
الملف غير محفوظ بترميز UTF-8
نص أطول من اللازم
السطور أكثر من 500
الضريبة تكلفة علينا
الضريبة ليست تكلفة علينا
لم يُقرَّر بعد
اعتُمدت الفاتورة
حُفظت الفاتورة
فواتير الموردين
فواتير الموردين الذين يرسلون البضاعة إلى العملاء مباشرة، وإشعاراتهم الدائنة.
أُقفلت الدفاتر حتى هذا اليوم
ألغِ الطلب
بعد إرسال الطلب إلى المورد، لا تُلغى القطع إلا بموافقته.
مطالبة على المورد
حُسب ثم أُلغي
سعر خاطئ
أرجعه العميل
وصل أقل مما حُسب
تنازلنا عنها
سُدّد بعضها
سُوّيت
تنازلنا عن المطالبة
فُتحت المطالبة
مطالبات بلا مبلغ
أقفل الدفاتر
الدفاتر المقفلة
تكاليف الأيام المقفلة لا تتغير. والفاتورة التي تصل بعدها تُسجل في الأيام المفتوحة.
مقفلة حتى
قناة البيع
المورد
ما حُصّل من العميل
منفصل عما علينا للمورد.
أُخذ من العميل
سُلّم إلينا
حُفظ التحصيل
تكلفة القطعة
حُفظت التكلفة
بلد المتجر
عمولة صانع المحتوى
سُلّم إلى العميل
رجع إلى المورد
أرسله المورد
حُفظ. لم يتغير مخزوننا.
قبله المورد
لم يُرسل بعد
أُرسل إلى المورد
في الطريق إلى العميل
ينتظر أن يرسله Odoo
حسابات الموردين
سجّل ما دُفع للموردين، وما استُعمل منه، وما عليهم لنا. لا يدفع لأحد.
فواتير الموردين
فاتورة المورد بعد اعتمادها تصير تكلفة السطور التي تخصها.
قراءة شحنات خدمات الموردين
الشحنة التي تستلمها خدمة المورد تكتب الطلب ورقمه ورقم تتبعه بنفسها.
يجوز أن يرسل Odoo الطلب
يمكن عندها أن تنص الاتفاقية على أن Odoo هو من يطلب من المورد لا المتجر. الطلب من جهة واحدة فقط.
بضاعة يرسلها الموردون
حدد لكل سطر من البيع مصدر بضاعته، مع طلب واحد لكل مورد. المفاتيح الأخرى تحتاج هذا المفتاح.
وزّع
حدد الطلب الذي يخصه كل سطر. لا يمكن أن تزيد الأجزاء على السطر.
وزّع بحسب تكلفة البضاعة
فاتورة المورد الذي أرسل البضاعة
تكلفة تقديرية بانتظار فاتورة المورد
كل القنوات
كل الشركات
كل الحالات
كل الموردين
في كل مكان
ملف الفاتورة
يُحفظ بشكل خاص مع الفاتورة. وتُقرأ السطور من ملف CSV.
الصف الأول يحمل أسماء الأعمدة
من وإلى
تنازل عنها
بضاعة يرسلها الموردون
البضاعة التي تذهب من المورد إلى العميل مباشرة لا تدخل مخزوننا أبدًا.
بضاعتنا في مستودع القناة
بضاعتنا، تجهزها وترسلها شركة أخرى
بضاعتنا في مخزن شركة أخرى
مستودعنا
من المورد مباشرة
لم يُحدَّد بعد
بائع في السوق
يرسل Odoo هذا الطلب، أو تنطبق اتفاقيتان معًا
ضمن التكاليف
إشعار دائن من مورد يرسل إلى العملاء
فاتورة مورد يرسل إلى العملاء
احفظ الفاتورة
نوع البيع
سطر من طلب
مصدر بضاعة كل سطر، وما يبقى منه ربحًا.
سطور رُبطت برقمها:
انظر وقرر
أبطلها
الهامش، ما زال تقديريًا
الهامش غير معروف بعد
سجّله مرسلًا
لا يوجد سعر صرف معروف لذلك اليوم
لم يُطلب من المورد بعد
ما دُفع لهم
اكتب ما دُفع فعلًا. هذه الصفحة لا تدفع شيئًا. تعبئة المحفظة ليست تكلفة، واستعمالها لفاتورة هو السداد.
استُعمل للفاتورة
اتفاقية جديدة
تبقى مسودة حتى يعتمدها شخص آخر، ولا تُعدَّل بعد ذلك.
لا حركة في حسابات الموردين بعد
يظهر الحساب مع أول فاتورة معتمدة أو دفعة أو مطالبة.
لا اتفاقيات بعد
لا يأتي سطر من المورد مباشرة إلا بعد اعتماد اتفاقية معه.
لا فواتير موردين هنا
حتى تصل الفاتورة تبقى تكلفة البضاعة تقديرية.
لا طلبات للموردين هنا
افتح بيعًا، وحدد السطور التي يرسلها المورد، ثم جهّز الطلبات.
لا يوجد بيع بهذا الرقم
بلا مورد
لم يوزَّع بعد
لم يُستخدم بعد
لم يُرسل شيء بعد
الرقم عند المورد
رقم المستند
فقط حين يكون المتجر وسيطًا
افتح بيعًا
افتح حساب مورد
افتح البيع
طلب من قناة بيع
طلب من المتجر
عمولتنا
رقمنا أو رقمهم أو رقم التتبع
يُدفع قبل
جهّز الطلبات
سجّل مبلغًا مدفوعًا
يرسل Odoo الطلب
يرسل المتجر الطلب
حُفظ قبول المورد
سُجّل الطلب مرسلًا
طلبات الموردين
طلب واحد لكل مورد في البيع، من الطلب حتى التسليم.
الطلبات جاهزة
احفظها مسودة
خدمة الشحن التي ترسل عنهم
حُفظ مصدر البضاعة
فاتورة مورد
إشعار دائن من مورد
دفعة مقدمة
تعبئة محفظة عندهم
موردون لم يُطلب منهم بعد
اترك التكلفة فارغة إن لم تُعرف: تبقى غير معروفة ولا تُحسب صفرًا.
أُلغيت هذه الاتفاقية. اكتب اتفاقية جديدة.
توجد اتفاقية معتمدة أخرى تنص على غير ذلك للمكان والأيام نفسها.
هذا الطلب مرتبط بشحنة أخرى.
يجب أن يعتمد شخص آخر ما كتبته.
مجموع السطور لا يساوي إجمالي الفاتورة.
تحتاج الفاتورة إلى سطر واحد على الأقل.
هذه الفاتورة مبطلة.
السعر والكمية والخصم لا تعطي مبلغ السطر.
السطر بضاعة أو شحن أو رسوم.
سطر بلا مبلغ ولا سعر.
فواتير الموردين متوقفة.
الدفاتر مقفلة أصلًا حتى يوم أبعد.
هذه المطالبة مغلقة.
الوساطة تحتاج عمولة بين 0 و100 بالمئة.
لا توجد لهذا المورد فاتورة كهذه لتصحيحها.
اذكر ما حدث وعدد القطع ورقم المستند.
تنتهي الاتفاقية قبل أن تبدأ.
لا يمكن أن يكون الرقم هنا أقل من صفر.
المتجر وسيط في هذه البضاعة فقط، ففاتورتها ليست علينا.
اذكر عدد قطع البضاعة في هذا الجزء.
ذلك السطر يخص شركة أخرى من شركاتنا.
ذلك السطر طُلب من مورد آخر.
هذا السطر لم يعد موجودًا.
اذكر سبب المبلغ، وقيمة أكبر من صفر، ورقم المستند.
هذا المبلغ وهذه الفاتورة من حسابين مختلفين.
سيُحسب عدد قطع أكبر مما طُلب.
سيُرد أكثر مما حُسب.
هذا أكثر مما بقي.
هذا أكثر مما بقي للسداد.
ستزيد الأجزاء على سطر الفاتورة.
ما لنا عند المورد أقل من ذلك.
سيُسلَّم أكثر مما حُصّل.
لا توجد قطع بهذا العدد في هذا السطر.
لا توجد اتفاقية معتمدة مع هذا المورد تشمل هذا البيع.
الطلب ليس في هذه المرحلة.
لا يجوز أن يرسل Odoo الطلبات ومفتاحه متوقف.
يرسل Odoo هذا الطلب، فلا يرسله المتجر أيضًا.
هذا الجزء ضمن التكاليف أصلًا. يُصحَّح بإشعار دائن.
اذكر السبب.
رقم المستند هذا محفوظ بمبلغ آخر.
هذه الحوالة محفوظة لهذا المورّد بنوع آخر. الحوالة الواحدة تُحسب مرة واحدة.
حدد هل يشتري المتجر ويبيع، أم هو وسيط فقط.
أُلغي هذا البيع.
طُلب من المورد بالفعل. لا تُلغِ إلا بعد موافقته.
اكتب الرقم الذي أعطاه المورد.
اختر أحد موردينا.
طُلب هذا السطر من المورد بالفعل.
حدد ما تعنيه ضريبة هذه الفاتورة لنا.
تنطبق اتفاقيتان على هذا البيع بالتساوي. ألغِ إحداهما.
المتجر يشتري ويبيع
المتجر وسيط فقط
هذا متوقف
حُفظت المفاتيح
حُفظ قرار الضريبة
وصلت الفاتورة
قبِل المورد
وافق المورد
هذه التكلفة من المورد
طُلب من المورد
اضغط بعد أن ترسل الطلب. هذه الصفحة لا ترسل رسالة.
ضريبة هذه الفاتورة
حتى يقرر شخص هل الضريبة تكلفة علينا، تبقى التكلفة تقديرية.
لنا عندهم
لا شيء عليهم لنا
هذا السطر غير مرتبط بطلب بعد
كما كُتب في الفاتورة. يجب أن يساويه مجموع السطور.
حرفان، أو اتركه فارغًا لكل البلدان
استعمله لفاتورة
نطالبهم به
علينا لهم
سبب المبلغ
دور المتجر
ما عليهم لنا
تبقى مفتوحة حتى يصل إشعارهم الدائن، وليست مالًا قبل ذلك.
أين تسري
مصدر البضاعة
من يرسل الطلب
من أخذ المال
سبب المطالبة
أودو يحسب مخزون هذا المنتج. غيّره هناك.
بيع مؤكد في أودو أُلغي هنا
بيع مؤكد في أودو تغيّر هنا
يُعمل بالرقم لمدة
يؤكده موظف في أودو
يقرر موظف
بيع لم تُسجل ضريبته
الأسواق تعطي مبلغ الضريبة ولا تذكر نوعها. اسأل المحاسب.
متاجر أخرى تبيع هذه القطع أيضًا. اجعل أودو يحجز القطع لمن يدفع، واختر نوع التسليم ومكان العملاء.
مبالغ البيع
يجب أن يساوي المجموع في أودو ما يدفعه العميل هنا. البيع المختلف لا يُؤكد.
أُنشئ طلب من هذا البيع.
رف آخر يبيع من هذا المكان في أودو. يجب أن يسأل كلاهما أودو قبل أن يدفع العميل.
فور تقديم الطلب
في متاجر أخرى أيضًا
في هذا المتجر فقط
يُلغى في أودو ويُكتب من جديد
يُلغى في أودو أيضًا
أعد الحساب إلى المتجر أولًا، ثم غيّر الرف.
الربط مع أودو
جهة اتصال للضيوف
رقم جهة الاتصال في أودو التي تُكتب عليها الطلبات بلا حساب.
جهة اتصال للأسواق
تالف أو لم يُفحص
الأيام الباقية قبل انتهاء الصلاحية
لا تُباع دفعة بقي لها أقل من ذلك.
التسليمات في أودو
ما قاله أودو عن البضاعة الخارجة والراجعة. حالة الطلب لا تتغير بذلك.
الحقل الذي فيه العلامة
الاسم التقني لحقل في بيع أودو يقول من أي متجر هو.
أرقام قديمة
متاح للبيع
إعادة الحساب إلى المتجر
تعود لهذا الرف أرقام ما قبل الفتح. عُدّ البضاعة بعد ذلك.
بضاعة رجعت
بضاعة خارجة
وصل الرقم في
الفرق المقبول بين المجموعين
للتقريب فقط، مثل 0.005. الفارغ يعني لا فرق.
كيف يُبلَّغ أودو بالمبيعات
ما لا يُقرَّر هنا يبقى بيد الموظف. الحفظ لا يشغّل شيئًا.
في أودو
تُرك كما هو.
محجوز لعملاء يدفعون الآن
نوع التسليم في أودو
نوع الاستلام في أودو
اجعل أودو يحسب هذا الرف
من الآن لا يكتب أحد مخزون هذه المنتجات هنا. تأكد أولًا أن أرقام أودو صحيحة.
مخزون المنتجات المربوطة بأودو يأتي منه. والباقي يبقى كما هو.
أطول عمر للرقم
لا يُباع من رقم أقدم من ذلك.
صار طلبًا
أنشئ طلبًا منه
إنشاء الطلبات من المبيعات المعلَّمة تلقائيًا
عند الإيقاف ينتظر كل بيع في «الموضوع جانبًا» حتى يقرر موظف.
علامة هذا المتجر
حدد أولًا من يقوم بكل خطوة.
لا يوجد ربط مع أودو بعد
اربط أودو واختر شركته أولًا.
لم يصل خبر أي تسليم
تظهر التسليمات هنا عندما يبلغنا أودو بها.
لا يوجد منتج في هذا الرف مربوط بأودو بعد.
لا يوجد رف للمتجر بعد
رفوف شركات الشحن والأسواق تحسبها هي ولا تظهر هنا.
لم يُقرَّر
لم يصل بعد
لا يُباع
لم يصل خبر عن هذا الرف بعد
تُقرأ أرقام أودو كل عشر دقائق.
لا يوجد شيء موضوع جانبًا
ما لا يتفق بين المتجر وأودو يظهر هنا مع سببه.
الرقم في أودو
رقم طلب أو تسليم أو شحنة
رقم الضريبة في أودو
أودو
أودو يحسب من الآن
أودو يحسب هذا الرف
أودو يحسب هذا الرف الآن.
ملغى
ينتظر البضاعة
لم يجب أودو كما يلزم. لم يتغير شيء.
لا توجد في أودو جهة اتصال بهذا الرقم في هذه الشركة.
البيع بدأ في أودو وينتظر قرارًا
أُلغي هنا بعد خروج البضاعة
ملغى هنا وما زال مؤكدًا في أودو
ملغى في أودو وما زال مفتوحًا هنا
تغيّر هنا بعد خروج البضاعة
تغيّر هنا بعد إصدار الفاتورة
تغيّر هنا بعد تأكيده في أودو
العملة مختلفة
العميل غير مربوط بأودو
تم البت في هذا من قبل
خرجت البضاعة هنا، وفي أودو كمية أقل
خرجت البضاعة في أودو، والطلب ملغى هنا
سطر بلا منتج
لم تُختر خدمة الخصومات
البيع بلا بضاعة
لم يُختر نوع الاستلام لهذا الرف
لم يُختر مكان العملاء لهذا الرف
الربط لا يذكر أي بلد
لم تُختر جهة الاتصال لهذا النوع من البيع
لم يُختر مكان البضاعة التالفة
لم تُختر خدمة التوصيل
لم يستطع أودو حجز كل القطع
لم يعد البيع مؤكدًا بعلامة هذا المتجر
منتج ليس على رف يحسبه أودو
كمية ليست بقطع كاملة
لا يعرف أودو تسليمًا يمكن أن ترجع منه هذه البضاعة
البيع يحمل رقمنا وغير مربوط بطلب
منتج غير مربوط بأودو
استُلم في أودو مع أن المتجر هو من يستلم المرتجعات
تعذر استلام المرتجع هنا
رجعت البضاعة إلى مكان ليس من رفوفنا
رجعت بضاعة في أودو ولا يوجد مرتجع مفتوح هنا
أُرسل هنا وفي أودو معًا
لم تُسجل ضريبة البيع
الضريبة غير مربوطة بأودو
المجموعان مختلفان
أوقفه الربط
بعد الدفع
مسؤول واحد لكل خطوة
ما يفعله طرف يسمع به الآخر فقط. لا يُحسب شيء ولا يُرسل مرتين.
فُتح في
مكان العملاء في أودو
مكان البضاعة التالفة في أودو
البضاعة هناك لا تُباع أبدًا، حتى لو كان المكان داخل الرف.
مكان البضاعة في أودو
مُجهَّز وغير مفتوح
قائمة الأسعار في أودو
اقرأ الأسماء من أودو
قراءة المخزون من أودو غير مشغّلة.
مبيعات الصندوق
لا يوجد هذا الحقل في مبيعات أودو.
مبيعات البائعين
مبيعات الأسواق الإلكترونية
فريق المبيعات في أودو
مبيعات تبدأ في أودو
لا يُنظر إلا في بيع عليه علامة هذا المتجر. وبلا علامة لا يُنظر في أي بيع.
حدد أولًا أطول عمر للرقم.
حدد أولًا أن أودو هو من يحسب قطع هذا الرف.
نبيع ونترك بعض القطع
خدمة التوصيل
خدمة الخصومات
خدمة في أودو يُكتب الخصم في سطرها، فيبقى سعر البضاعة كما كان.
موضوع جانبًا
ما لا يتفق عليه المتجر وأودو. لا يحدث له شيء حتى يقرر موظف.
غيّر شخص آخر هذا في الأثناء. راجعه ثم احفظ.
بقي أن يُقرَّر
المخزون والطلبات مع أودو
من يحسب كل رف، ومن يقوم بكل خطوة من بيعه.
يُكتب بضريبة من أودو
يُكتب بلا ضريبة
هذا الربط مع أودو غير معروف.
لا يدفع العميل حتى يجيب
مراحل البيع
التأكيد يحجز البضاعة في أودو.
قُرئت الأسماء من أودو.
الباقي يُرسل لاحقًا
حُفظت إعدادات المبيعات.
الرف في أودو
اضغط «اقرأ الأسماء من أودو» لتختار بالاسم.
يُحسب الرف كما كان من قبل.
حُفظ الرف.
المتجر يحسب من جديد
المتجر يحسب هذا الرف
تُباع هذه القطع
هذا القسم غير مثبت بعد
جداوله غير موجودة. اطلب ممن يدير الخادم تشغيل التحديثات.
شركة شحن أو سوق يحسب هذا الرف بالفعل.
هذا الرف يتبع بلدًا غير بلد الربط.
قديم، لا يُباع
القطع التي تُترك
ينتظر قرارًا
المستودع في أودو
ما على الرف
متى يُؤكد البيع في أودو
قبل التأكيد تستطيع المتاجر الأخرى بيع القطع نفسها.
عندما لا يجيب أودو
يخص القطع التي تبيعها متاجر أخرى أيضًا فقط.
أين يُكتب البيع
أي مبيعات أخرى يُبلَّغ بها
طلبات المتجر نفسه يُبلَّغ بها دائمًا بعد تشغيل المبيعات.
من يحسب القطع
من يبيع هذه القطع أيضًا
إذا باعتها متاجر أخرى أيضًا، يُطلب من أودو حجزها قبل أن يدفع العميل.
من يحجز القطع لعميل يدفع
من يستلم البضاعة الراجعة
من يرسل البضاعة
طلبات هذا البلد لا تُسجَّل هنا بعد
سطور جديدة
سطور موجودة من قبل
سطور صار لها اسم
اعتُمد هذا الكشف
لا توجد دفعة بهذا المرجع
اكتب العملة بحروفها الثلاثة
هذه السطور نفسها أُخذت من قبل من ملف باسم
هذا الحساب البنكي لشركة أو دولة أخرى
أُلغيت هذه الدفعة أو فشلت
لم يبقَ في هذا السطر هذا المبلغ
في العملة الواحدة، المسدَّد هو ما وصل مع ما أخذه البنك
هذا أكثر مما بقي مفتوحًا من الدفعة
لا يوجد سعر صرف بين العملتين. اكتبه.
لا يوجد ما يُقرَّر في هذا السطر
هذان السطران لا يلغي أحدهما الآخر
لا يوجد في الملف سطر بأسماء الأعمدة المطلوبة. اكتب أسماءها كما يسميها المصدر.
هذه السطور ليست بعملة هذا الحساب
لم يعد هذا الملف محفوظًا. اختره من جديد.
تحتاج الدفعة إلى مرجعها ومبلغ أكبر من الصفر
هذه الدفعة مسجلة من قبل
هذه الدفعة لا تخص ذلك الكشف
لم يبقَ في الدفعة هذا المبلغ
المستحق في الكشف أقل من هذا المبلغ
وصل إلى البنك مال من هذه الدفعة
هذا النوع من الكشوف لا يصدر عن ذلك الحساب
هذا المصدر موجود من قبل
كل سطور هذا الملف أُخذت من قبل
يوجد كشف بهذا الرقم. تراجع عنه أولًا.
هذا الكشف معتمد ويبقى كما هو
سمِّ أولًا ما وُضع جانبًا، وراجع الفرق مع الورقة
وصل إلى البنك مال من هذا الكشف
لا يُظهر الملف هل تُكتب الرسوم بإشارة سالبة أم بدونها. حدّد ذلك في إعدادات هذا المصدر.
ليس واضحًا أي يوم تقصده هذه السطور
لا يذكر الملف رقم الكشف. اكتب رقمه.
من القناة نفسها
فقط إذا لم يذكره الملف
الإجمالي في الورقة
تُقارن السطور به
مرجع الدفعة
أسماء الأعمدة عند هذا المصدر
كل مبلغ يُستخدم مرة واحدة
سطور البنك
أحضر ملف البنك
ملف البنك
الأيام التي يغطيها الملف، حتى التي بلا سطور
خذ السطور
لم يُقرأ منه أي سطر بعد
ما كتبه البنك
سدّد
قد يكون مكررًا
استرده البنك
رسوم البنك
فرق الصرف
ماذا سدّد هذا السطر؟
وصل اليوم والمبلغ نفسهما من طريق آخر أيضًا. هل هو سطر واحد أم اثنان؟
هو نفسه مكرر
لا توجد دفعة مفتوحة توافق نصه أو مبلغه
السطر يذكرها
المبلغ وحده متطابق. راجعها أولًا.
ما أخذه البنك
فقط ما يذكره البنك نفسه
المسدَّد من الدفعة بعملتها
تركه فارغًا يعني كل المتبقي
سعر الصرف
تركه فارغًا يأخذ سعر المتجر اليوم ويثبّته
يوم السعر
سدّد هذه
رسم يخص أي كشف؟
الرسم
كان هذا الرسم
أو أنه يلغي سطرًا سابقًا
أحدهما يلغي الآخر
الملفات المأخوذة
هي وحدها تثبت وصول المال
ما على القنوات
أضف حسابًا بنكيًا
آخر أربع خانات منه
لا تكتب الرقم كاملًا هنا
أضف الحساب
مقروء حتى
لا يوجد حساب بنكي بعد
من كل كشف إلى سطره في البنك
أضف مصدرًا
نوع الكشف
حساب القناة
يأتي معه بدولته وشركته
يدفع إلى حساب
لم يُحدد بعد
أيام وصول الدفعة
كيف يكتب ما يخصمه
يظهر من الملف
بإشارة سالبة
بدون إشارة سالبة
أضف المصدر
لا يوجد كشف بعد، فلا يُعرف شيء
مستحق ولم يظهر في البنك
محتجز
الكشوف حتى
كشوف تنتظر قرارًا
لا يوجد مصدر للكشوف بعد
أضف سوقًا أو بوابة دفع أو شركة شحن، وأحضر أول ملف لها
لم يُسجَّل شيء بعد
خذ هذا الكشف
جانبًا حتى يُسمّى
المستحق في الكشف
بنود لم تُسمَّ بعد
بعد أخذ الملف تحدد معناها، ويُحفظ جوابك للملفات القادمة.
أي عمود أُخذ لأي شيء
أعمدة لم يُقرأ منها شيء
صحّح ثم اقرأ الملف من جديد
ملف الكشف
ترى ما فيه قبل تسجيل أي شيء
عاينه أولًا
لم تُقارن أعمدة هذا القالب بملف حقيقي بعد. راجعها في المعاينة.
تسويات أرسلتها القناة بنفسها
أنشئ كشفها
دفعات أعلن عنها
لم تُسجَّل أي دفعة بعد
الرصيد في البداية
اعتمد هذا الكشف
الدفعة لعدة كشوف ووصل بعضها فقط، فلا يُعرف نصيب هذا الكشف
اعتُمد في
من البيع إلى البنك
الورقة تذكر إجماليًا آخر
ما هذه البنود؟
لا تدخل تحت أي بند حتى تسمّيها، ويُحفظ جوابك لهذا المصدر.
هل هذه هي نفسها في كشف آخر؟
كل رسم ومن يذكره
قد يذكر الرسم الواحد أكثر من جهة، ويُحسب مرة واحدة.
يُحسب مرة
عن الفترة
بينها فرق
دفعات هذا الكشف
سجّل دفعة
منه لهذا الكشف
تركه فارغًا يعني كله
يوم الإعلان عنها
الدفعة مسجلة من قبل: اجعل هذا المبلغ منها هنا
المستندات في Odoo
العمل مع Odoo غير مفعّل للتسويات
لا يوجد مستند مرتبط به
سطور الكشف
من يشحن
لم يُذكر من يتحمله
ضريبة البيع
شحن دفعه العميل
نقد محصَّل عند الباب
مبالغ مردودة للعملاء
رسوم تحصيل
رسوم تقسيط
رسوم شحن
تجهيز وشحن من القناة
رسوم تغليف
رسوم تخزين
سحب المخزون أو إتلافه
رسوم المرتجعات
اشتراك
إعلانات
غرامة
ضريبة الرسوم
ضريبة مستقطعة
تعويض
دفعة متنازع عليها
رصيد سابق
مبلغ محتجز
إفراج عن محتجز
حوالة إلى المتجر
الرسوم
ضرائب الكشف
تصحيحات
بوابات الدفع
شركات الشحن
تقرير تسوية أمازون
كشف حساب ترينديول
تقرير تفاصيل كشف نون
كشف بوابة دفع
كشف شركة شحن
كشف سوق آخر
بيان السطر
بيان السطر، عمود ثانٍ
بيان السطر، عمود ثالث
صافي السطر
أول يوم في الفترة
آخر يوم في الفترة
يوم الدفعة
إجمالي الكشف
مرجع الدفعة
يوم السطر
رقم الشحنة أو التتبع
رقم الصنف أو العملية
من يشحنه
من يتحمل الخصم
دائن
ضريبة داخل المبلغ
خصم تتحمله القناة
يوم القيد
تاريخ الاستحقاق
بيان البنك
رسوم أخذها البنك
عملة الإرسال
المبلغ المرسل
حالة السطر
وصل كله
السطور متوافقة والبنك يُظهر المبلغ كله.
وصل بفرق أقل من أصغر وحدة
الفرق أصغر من أصغر وحدة في العملة.
وصل بعضه
يبقى الباقي مفتوحًا حتى يظهر في البنك.
بانتظار الحوالة
المبلغ مستحق ولم يصل بعد.
غير موجود هنا
موجود عند الطرف الآخر وليس في المتجر.
غير موجود في Odoo
موجود في المتجر وليس في Odoo.
سجلان لشيء واحد.
يحتاج إلى قرار
يوجد سطر بلا اسم أو قد يكون مكررًا، أو يختلف الإجمالي عن الورقة.
لا دليل على وصوله
لم تُقرأ سطور البنك لهذه الأيام، فلا يمكن القول إنه وصل أو لم يصل.
لا شيء للمقارنة
لا تتحرك أموال هنا.
متصل
أجابت القناة، ونجحت آخر قراءة لأموالها.
جاهز للتجربة
الطريق جاهز، لكن لم تنجح قراءة هذا الحساب بعد.
بالملفات
تأتي كشوفه ملفاتٍ يحضرها موظف.
القناة نفسها
فاتورة الرسوم
تتحمله القناة
يتحمله المتجر
القناة
أُعلن دفعه
وصل إلى البنك
باقٍ عند القناة
كشف سوق أو بوابة دفع أو شركة شحن
سطور يعطيها البنك لحساب واحد
حفظ كشوف الأسواق وبوابات الدفع وشركات الشحن
صفحة بجانب المحاسبة تأخذ ملفاتها وتعرض المستحق والمحتجز والمدفوع. لا تحرّك أي مال.
مقارنة سطور البنك بالدفعات
سطر البنك وحده يثبت وصول الدفعة. يعمل مع المفتاح السابق.
احتساب رسوم الكشف المعتمد ضمن التكاليف
فقط عندما لا ترسل القناة رسومها بنفسها، حتى لا يُحسب رسم مرتين
سمِّه
حصة شركة أخرى تنتظر فاتورة بين الشركتين بعد الموافقة، ولا ينتقل شيء قبلها.
صورة أو ملف PDF
إضافة عقد
إضافة ورقة
إضافة حصة
إضافة مصروف
اكتب ما تقوله الورقة، ثم حدد من يتحمل المبلغ.
كل المصروفات
محسوب من قبل في تكلفة المبيعات
دفعه موظف من ماله ويُرد إليه
ملف فارغ للتعبئة
شركة أخرى
أي شخص له حق الموافقة
بجانب المجموع
مبالغ معروفة لكنها لا تدخل في المجموع، أو تحتاج إلى نظرة.
فاتورة المصروف أو إيصاله
الميزانيات
مبلغ لكل نوع في شهر أو في سنة. إذا تجاوزه مصروف ظهر ذلك قبل الموافقة.
إلغاء هذا المصروف
تعديل المصروف
تاريخ الورقة
مهلة الدفع بالأيام
تاريخ الاستحقاق
إذا تُرك فارغًا فهي عملة الشركة
ترحيل إلى الدفاتر
مرحّل في الدفاتر
كل الأنواع
الجهة نفسها مذكورة مرتين في التوزيع.
كل حصة يجب أن تكون أكبر من صفر.
اكتب من يتحمل كل حصة.
اكتب مصدر سعر الصرف مع السعر.
اكتب السبب.
الموافقة على المصروفات
تسجيل المصروفات
تنزيل المصروفات في ملف
تسجيل الدفعات
الترحيل إلى الدفاتر
رؤية كل المصروفات
الإرسال إلى Odoo والأوراق بين الشركات
القواعد والميزانيات والصلاحيات
هذا المصروف محسوب بنفسه وعليه موافقة أو دفعة.
لا يكون المبلغ أقل من صفر. استخدم الإشعار الدائن للتخفيض.
أحد المبالغ ليس رقمًا.
حُفظت الميزانية
لا يمكن ضم هذه الورقة إلى ذلك المصروف.
نوع المصروف
الإعلانات
رسوم البنوك
التخليص الجمركي
الرسوم الجمركية
البضاعة التالفة
مطالبات الموظفين
بضاعة ومواد
المصروفات النثرية
الإيجار
الخدمات
البرامج
الاشتراكات
الاتصالات
تغيّر المصروف بعد أن فتحته. راجعه من جديد.
حُفظ العقد
حُفظ القرار
اكتب لكل حصة نسبة أو مبلغًا، لا الاثنين.
وزّع كل الحصص بالنسب أو كلها بالمبالغ.
خصم من البنك
فاتورة مورد
إيصال بطاقة
مطالبة
إشعار دائن
كشف من منصة
إيصال
هذا المصروف لا ينتظر موافقة.
كل ثلاثة أشهر
كل سنة
الحملة
قناة البيع
مركز التكلفة
رقم فاتورة التكاليف
إذا كانت هذه الفاتورة مسجلة في فواتير التكاليف فاكتب رقمها هناك، حتى لا تُحسب مرتين.
دفتر اليومية
نهاية الفترة
بداية الفترة
المشروع
تاريخ الخدمة
رقم التسوية
رقم الشحنة
الملف طويل. قسّمه إلى ملفات أصغر.
أعمدة ناقصة في الملف: :columns
نوع المصروف أو نوع الورقة غير معروف.
تاريخ غير صحيح. اكتبه هكذا: 2027-01-31
هذا المصروف مغلق ولا يتغير.
هذا المصروف ليس مسودة.
هذا المصروف غير موجود.
تُسجل الدفعة بعد الموافقة.
يُرحّل بعد أن يصل إلى Odoo.
يُرسل بعد الموافقة.
أنت كتبت هذا المصروف أو عدّلته أو ستسترد مبلغه، فيوافق عليه شخص آخر.
الجهة نفسها والمبلغ نفسه في أيام متقاربة:
العقد نفسه والفترة نفسها:
الملف نفسه مرفق بمصروف آخر:
الجهة نفسها ورقم الورقة نفسه في السنة نفسها:
رقم التسوية نفسه:
يوجد فرق
لم يُطابق بعد
قد يكون هذا المصروف مكررًا مع :expense. افتحه وحدد أولًا.
سقطت الموافقة بسبب تعديل
تمت الموافقة
موافقة أولى، وتبقى أخرى
طُلب ترحيله
طُلب إرساله إلى Odoo
ضُمت إليه ورقة أخرى
انتقلت حصة إلى شركة أخرى
توقف قبل Odoo
حُفظ كورقة لمصروف آخر
دُفع في Odoo
أُضيفت ورقة
ورقة لم نجد ملفها فلم تُرسل
قُرئ من Odoo
رُد المبلغ إلى الموظف
أُعيد للتصحيح
تأكد أنه ليس مكررًا
وصل إلى Odoo
قُدم للموافقة
رُبط بمستند في Odoo
المدفوع أكبر من هذا المبلغ.
اكتب لمن هذا المصروف.
حدد الموظف الذي دفع.
سلفة
تأمين مسترد
مدفوع مقدمًا
مصروف تشغيل
تحويل بين حسابات
المبلغ أكبر من المتبقي.
المورد غير موجود.
لم يجب أودو الآن. حاول بعد قليل.
المبلغ في Odoo مختلف. راجع الفرق أولًا.
لا يوجد اتصال مع Odoo. المصروفات تعمل من دونه.
لا يوجد حساب محدد في Odoo لـ :kind.
لا يوجد مركز في Odoo لـ :part.
العملة :currency غير مفعلة في Odoo.
الموظف غير مربوط بموظف في Odoo.
وحدة مصروفات الموظفين غير مثبتة في Odoo.
لا يوجد دفتر يومية محدد في Odoo.
المورد غير مربوط بمورد في Odoo.
هذه الشركة غير مربوطة بشركة في Odoo، أو الإرسال مغلق لها.
لا يوجد منتج محدد في Odoo لمصروفات الموظفين.
لا توجد ضريبة مشتريات محددة في Odoo.
ضريبة هذا المصروف لم تُحسم بعد: :why
لم تُحسم ضريبة هذا المصروف. شغّل حسم الضرائب للشركة أولًا.
الضريبة على الورقة تختلف عما تنتهي إليه قواعد الشركة. راجع الفرق أولًا.
ضريبة هذا المصروف غير مربوطة بعد بضريبة واحدة في Odoo. راجع ملف ضرائب الشركة.
للبنود ضرائب مختلفة، ومصروف الموظف في Odoo يحمل واحدة. اكتب مصروفًا لكل منها.
اختر فئة تبيّن هل اشتُريت بضاعة أم خدمة، فالضريبة تتوقف على ذلك.
ضريبة الإشعار الدائن تتبع فاتورته الأصلية. أنشئه في Odoo من تلك الفاتورة ثم اربطه هنا.
الدفاتر في Odoo مغلقة ليوم :day، وسيقيّد Odoo الفاتورة في شهر لاحق. راجع المحاسب.
الضريبة المختارة في أودو تُسجَّل ضمن التكلفة ولا تُسترد. اختر ضريبة لها حساب خاص.
هذا مستند آخر: النوع أو الشركة أو العملة أو المبلغ مختلف، أو هو مربوط من قبل.
في Odoo فاتورة لهذا المورد بالرقم :number. اربط المصروف بها، فلا تُنشأ فاتورة ثانية.
تكاليف هذه الفاتورة مسجّلة في Odoo كقيود بالفعل، وإضافة فاتورة إلى جانبها تحسبها مرتين.
هذا يُربط بحركة البنك الموجودة في Odoo، ولا يُنشأ له مستند جديد.
تُكتب الورقة بين الشركتين مرة واحدة وبعد الموافقة.
الورقة صورة أو ملف PDF حتى 10 ميجابايت.
ورقة أخرى
إيصال
إثبات تحويل
مبلغ الورقة لا يساوي الحصة.
أُضيفت الورقة
مدفوع جزئيًا
غير مدفوع
سُجلت الدفعة
أُلغي في الدفاتر
غير مرحّل
مرحّل
ينتظر الترحيل
بعض المصروفات قد تكون محسوبة من قبل في تكلفة المبيعات، فلم تُخصم هنا.
بعض المصروفات لم توزع على أحد.
بعض المصروفات تنتظر الموافقة.
سعر الصرف غير معروف لبعض المبالغ.
بعض المبيعات تنقصها فواتير التكلفة.
المبيعات في هذه الأيام كثيرة ولم تُقرأ كلها. اختر أيامًا أقل.
رقم التحويل هذا مسجل بمبلغ آخر.
تقرير المصروفات
حُذفت القاعدة
حُفظت القاعدة
بدأ في Odoo
لم يُرسل
لا يُعرف هل وصل
ينتظر الإرسال
حُفظت الإعدادات
قناة بيع
عقد متكرر
كُتب باليد
هذا المصروف موجود في Odoo أو قد يكون هناك. صححه بإشعار دائن.
تمت الموافقة
ملغى
أُعيد للتصحيح
ينتظر الموافقة
العقود المتكررة
تُكتب مسودة واحدة لكل فترة، ويراجعها شخص.
صفحة المصروفات
إذا أُغلقت اختفت الصفحة وكل ما تحتها.
قراءة المصروفات من Odoo
يظهر هنا ما سُجل هناك في الدفاتر المحددة لهذه الشركة.
تطبيق الإدارة على الهاتف
تصوير الفاتورة والموافقة من التطبيق بالصلاحيات نفسها.
أثر المصروفات على الربح
يظهر في التقرير لمن يرى كل الشركات فقط.
الإرسال إلى Odoo
تصل كمسودة بعد الموافقة، والترحيل خطوة مستقلة.
ضريبة لا تُسترد
تبقى جزءًا من تكلفة المصروف.
ضريبة تُسترد
تستردها الشركة من الجهة الضريبية، فلا تدخل في التكلفة.
مجموع البنود :lines ولا يساوي الصافي.
مجموع الحصص أكبر من المبلغ.
يجب أن يكون الإجمالي أكبر من صفر.
عملة :currency لها :decimals منازل عشرية على الأكثر.
قد يكون مكررًا
مستحق الدفع
فوق الميزانية
من عقد
غير مطابق مع Odoo
ينتظر الموافقة
بلا ورقة
الموافقة المطلوبة الآن من دور آخر.
ينتظر الترحيل
ينتظر الإرسال إلى Odoo
أُلغي المصروف
حُفظ التعديل
قُدم المصروف للموافقة
بقي مسودة
تم الربط
سُجل المصروف
سبق أن قررت في هذا المصروف.
ليست لديك صلاحية لهذا.
مصروفات الشهر
العقود المتكررة
الإيجار والاشتراكات وما يشبهها: مسودة لكل فترة تنتظر الفاتورة.
كانت موجودة من قبل
مصروفات بلا سعر صرف معروف
مصروفات كُتبت من الملف
أول يوم
ابتداءً من مبلغ
أوراق أخرى للمصروف نفسه
تقديم للموافقة
انتقل إلى شركات أخرى
عدد الأشخاص
كم المبلغ على الورقة؟
رقم معرّف الفاتورة في Odoo
بعملة الشركة
مصدر التسجيل
لا يُحسب بنفسه.
موجود هناك من قبل
اكتب معرّف الفاتورة. لا يتم الربط إلا إذا تطابقت الشركة والعملة والمبلغ.
الاسم أو الرقم
حفظ الميزانية
محفوظ كورقة أخرى للمصروف
نوع الورقة
آخر يوم
المتبقي حتى الآن
بنود الورقة
المطابقة مع Odoo
قد يكون مكررًا
قد يكون محسوبًا في تكلفة المبيعات
الشهر أو السنة
مالي الخاص ويُرد إليّ
الصافي قبل الضريبة
أضف الإيجار أو الاشتراك مرة واحدة، فتُكتب مسودته في كل فترة وتنتظر الفاتورة.
لا توجد مصروفات بعد
صوّر فاتورة من هاتفك أو اكتب المصروف هنا.
هذا تسجيل فقط، ولا يُحوّل أي مبلغ من هنا.
لا توجد أدوار أخرى بعد
بلا ورقة
أضف صورة الفاتورة أو الإيصال.
لا يوجد سعر صرف بعد
غير موزع
لا يوجد موعد قادم
ليس في القائمة
لم يوزع شيء بعد
رقم التحويل أو الإيصال
رقم الورقة
في Odoo
منه تكلفة
تُكتب مسودة واحدة لكل فترة مهما تكرر التشغيل.
أو مبلغ
أو اختر صورة أو ملف PDF
أو اكتب ما يحتاج إلى تصحيح
دُفع من
البنك أو البطاقة أو الصندوق
مدفوع جزئيًا والباقي
الورقة بين الشركتين
اكتب الفاتورة التي صدرت بين الشركتين. المبلغ بعملة الشركة التي تتحمل الحصة.
الأوراق محفوظة في المتجر ولا تُرسل إلى أي خدمة خارجية لقراءتها.
إذا لم يكن المورد في القائمة
جهة أو رقم أو كلمة
الموافقة على مصروف أو رفضه
تصوير فاتورة وتسجيل مصروف
تسجيل دفعة لمصروف
قراءة المصروفات وأوراقها
تصوير فاتورة
صورة ومبلغ ونوع، والباقي عند المراجعة.
ربح المبيعات
إذا تُرك فارغًا أُخذ سعر المتجر إن وُجد
سعر المتجر
سعر الصرف إلى عملة الشركة
قراءة من ملف
كل سطر يصبح مسودة. إذا قُرئ الملف مرة أخرى لا يتكرر شيء.
المراجع والفترة والحسابات
رد المبلغ
القواعد والميزانيات
ما هو مفعّل، ومن يفعل ماذا، ومتى تُطلب الموافقة.
مصروفات كل الشركات
تكلفة تشغيل المتجر في
حفظ وتقديم للموافقة
إعادة للتصحيح
إرسال إلى Odoo كمسودة
الإرسال إلى Odoo
ملف المصروفات المراد إدخالها
تكاليف تشغيل المتجر، من الورقة إلى الدفع.
كشف حساب هذه الجهة
لم يُدفع بعد
صوّر الورقة
حصص من شركات أخرى
إضافة التسجيل
موجود في ملفك
من يحصّل الضريبة من العميل
السلع والأسعار مع أودو
ما ينتظر قرارك. لا يُربط شيء ولا يُغيّر قبل أن تجيب.
الأسئلة
لا يوجد ربط مفتوح
بعد فتح ربط للسلع أو الأسعار أو العملاء مع أودو يظهر هنا ما يحتاج إلى قرار.
لا شيء ينتظرك
كل ما وصل من أودو أو ذهب إليه واضح.
هل هما واحد؟
قيمتان مختلفتان
يحتاج إلى إصلاح
في أودو
اعتمد هذه
اعتمد الاختيار
اربطهما
يُكتب الربط وحده. وما يختلف بينهما يُسأل عنه بعد ذلك.
أيّها هو؟
رقمه في المتجر
أضفه إلى المتجر مخفيًا
أنشئه جديدًا في أودو
أضفه موردًا
أكواد الأنواع لا تتطابق. اختر لكل نوع في أودو ما يقابله في المتجر.
لا شيء منها
اربط المتطابق بالأكواد
تم ربط
تم حفظ قرارك
حدد ما يقابل كل وحدة في المتجر بين وحدات أودو. لا يُرسل منتج قبل ربط وحدته.
اقرأ الوحدات من أودو
تمت قراءة الوحدات
مربوطة
غير مربوطة
لم نتمكن من القراءة من أودو. حاول بعد قليل.
مربوط بأودو
غير مربوط بأودو
ينتظر قرارًا
رقمه في أودو
آخر تطابق
الوزن بالكيلو
الرمز الجمركي
الكود
يبدأ العرض
ينتهي العرض
الرمز البريدي
الجوال
الرقم الضريبي
يوجد قسم في المتجر بالاسم نفسه.
لا يوجد قسم في المتجر بهذا الاسم.
يوجد مورد يشبهه في المتجر.
لا يوجد مورد يشبهه في المتجر.
منتج واحد في المتجر يحمل الأكواد نفسها.
أكثر من منتج قد يكون هو، أو بعض الأنواع لا يتطابق.
لا يوجد منتج في المتجر بهذا الكود.
كود المنتج موجود في أودو على صنف آخر.
المنتج مربوط، وهذا النوع غير موجود فيه.
تغيّر في المكانين. اختر الصحيح لكل سطر.
عليه خصم في المتجر، فلم يُؤخذ السعر القادم.
السعر القادم صفر.
سعر يُحسب في أودو بنسبة أو معادلة، ولا يُنقل.
قاعدة سعر لأصناف كثيرة، ولا تُنقل.
خدمة وليست سلعة.
أنواع المنتج غير واضحة. راجع الألوان والخيارات.
منتج آخر في المتجر يحمل هذا الكود.
السعر فيه كسور أدق من عملة السوق.
لا يوجد منه نوع مستخدم في أودو.
عرض مركب من عدة أصناف في أودو.
طقم من عدة قطع في أودو.
لم يعد موجودًا في أودو.
يُباع في أودو بوحدة أخرى.
قسمه في أودو غير مربوط بقسم في المتجر.
الكود مستخدم أكثر من مرة.
الاسم فارغ أو أطول من المسموح.
وحدته غير مربوطة. اربطها من صفحة الوحدات.
لم يُحدد هل الأسعار شاملة الضريبة.
أودو يقرّب السعر لأنه يحفظ منازل عشرية أقل.
للعنوان عنوان وطني، ولا يُغيّر من أودو.
العنوان القادم ناقص.
سطر السعر حُذف من أودو.
لا توجد عملة محددة لهذا السوق.
مقدار الوحدة غير واضح في أودو.
انتهى العرض ولا يوجد سعر أصلي في أودو.
العبوة ليست عددًا صحيحًا من القطع.
السعر بعملة غير عملة السوق.
لم يُحدد السوق لهذا الربط.
سبب آخر
هذا الجواب لا يناسب السؤال.
اختر قيمة لكل سطر.
لم نجد ما اخترته في هذا السوق.
لا يمكن ربط نوعين بنوع واحد. اختر لكل نوع مقابلًا مختلفًا.
تغيّر السؤال أو أجاب عنه غيرك. راجعه من جديد.
أحدهما مربوط بشيء آخر.
يطبق أسعار أودو التي حان يومها
يراجع ما لم يصل إلى أودو من السلع والأسعار والعملاء
كل قنوات البيع
كل الأسواق
اتجاه
نوع من البيانات
اكتب اسم الحقل فقط إذا كانت له قاعدة خاصة به. ولا يمكنه أن يفعل أكثر مما يسمح به الإعداد أعلاه.
نظرة أولى
هذه النظرة تقرأ فقط، ولا تغيّر شيئًا في Odoo.
الربط الخاص بقناة واحدة يتقدّم على الربط الذي يشمل كل القنوات.
ربط جديد
يستطيع Odoo أن ينبّهنا على عنوان خاص. لا نأخذ بما يرسله، بل نقرأ السجل من جديد في وقت أقرب.
يقرّر شخص
أوقف أحدهم كل شيء. ما ينتظر محفوظ، ويكمل عند رفع الإيقاف.
الربط
كل ربط يصل جزءًا من المتجر بشركة واحدة في Odoo، ويبدأ مغلقًا.
ما زال هناك ربط يستعمل هذا الاتصال، فلم يُحذف.
الربط يحفظ فقط أن الاثنين شيء واحد، ولا يغيّر أيًّا منهما.
أعمال تحتاج إلى إذن خاص بها
أضف الربط
العنوان والمفتاح
اسمح بالكتابة
الموافقة لهذه القيم وحدها. إذا تغيّرت طُلبت من جديد.
يردّ هذا العنوان الآن من قاعدة بيانات أخرى. أوقفنا كل ما يمرّ به حتى لا يُكتب شيء في المكان الخطأ.
آخر ردّ
كتابات تنتظر الموافقة
كما في الإعداد أعلاه
كانت القيمة عند الاثنين
في الاتجاهين
أغلق العنوان
الشركات والمستودعات
الشركة والسوق
اربط نظام Odoo
انسخ هذا العنوان الآن، فلن يظهر مرة أخرى.
العمولات
الشحن من المورّد
التكاليف والمصاريف
التجهيز والتسليم
العملاء والمورّدون
المدفوعات
المشتريات
المرتجعات والمبالغ المعادة
الضرائب
لكل اتصال مفتاحه الخاص. وإذا تعطّل واحد أكملت البقية عملها.
هذا وحده لا يكتب شيئًا. كل نوع من البيانات يُفتح في صفحة الربط الخاص به.
أمور لم تصل إلى Odoo
يُكتب هنا كل تغيير في هذه الإعدادات مع يومه وصاحبه وسببه.
اختر الشركة
يمكن أن تشترك كل الأسواق في شركة واحدة في Odoo، أو أن يكون لكل سوق شركته.
كل عمليات الربط
كل شيء متوقف
كل القراءة من Odoo
كل الكتابة إلى Odoo
حقول لها قاعدة خاصة
أولًا، أين نظام Odoo لديك؟
من Odoo إلى المتجر
من المتجر إلى Odoo
من أي يوم
اطّلعت عليها، ابدأ
محدَّث
غير مثبّت هناك
ردّ Odoo
تم الاطلاع والقبول. تبدأ القراءة في الدورة القادمة.
مكانه هنا
لم يتم الأمر
عاد إلى العمل
تم الاتصال
نعم، المقصود قاعدة أخرى
تم الإيقاف
هو المتجر نفسه
هذا هو
يمكن إرساله مرة أخرى
الكتابة مسموحة
كتابة أعمال المتاجر في أودو
يسمح للمتاجر بالكتابة في أودو عبر هذا الاتصال. وهذا وحده لا يكتب شيئًا: لكل نوع من البيانات مفتاحه الخاص.
يقرأ فقط. الكتابة إلى Odoo مغلقة على هذا الخادم.
تغيّر الأمر في هذه الأثناء. راجعه من جديد.
دعه يكمل
دع Odoo ينبّهنا عند أي تغيير
انظر مرة أخرى
تغيّرت الإعدادات بعد المعاينة. اطّلع على معاينة جديدة أولًا.
ألقِ نظرة
ضاع الردّ في الطريق. انظر في Odoo وأخبرنا بما وجدت، حتى لا يُكتب شيء مرتين.
وقت النظر
أنشئ عنوانًا جديدًا
أنشئ عنوانًا
اسم الحقل
مطلوب حتى الإصدار 18.
مطلوب حتى الإصدار 18، أو إذا كان للعنوان أكثر من قاعدة بيانات.
لم يردّ بعد
لا يوجد اتصال مع Odoo بعد
تحتاج إلى عنوان Odoo ومفتاح لمستخدم مخصّص للمتجر.
لا يوجد ما يُربط بعد
لا يقدّم أي قسم من المتجر سجلات لربطها.
لا يعمل أي قسم من المتجر بهذا بعد.
لا يناسبه أي ربط
لا يوجد ربط بعد
اربط نظام Odoo وحدّد أي شركة تتبع أي سوق.
لم يغيّر أحد شيئًا بعد
لم يُنظر فيه بعد
لم يُنظر فيه بعد
لم يُربط
لم نجد ما يناسبه
لم يبقَ هنا ما يُربط
لا يدخل شيء إلى المتجر قبل أن يرى أحدكم ما الذي سيتغيّر.
لم يُربط شيء بعد.
لا شيء يتحرك الآن بين المتاجر وOdoo
لا شيء ينتظرك
لا شيء ينتظر هنا
يظهر هنا ما لا يجوز للنظام أن يقرّره وحده.
لم يُحدَّد شيء له رقم.
الآن ألقِ نظرة عليه
الآن حدّد ما ينتقل وفي أي اتجاه
الآن حدّد أي شركة تتبع أي سوق
الرقم في Odoo
القرار لنظام Odoo
في Odoo
لا يُقرأ شيء ولا يُكتب ولا يُحفظ لوقت لاحق حتى يُشغَّل من جديد.
هذا لا يفتح أي ربط وحده. كل ربط يُفتح من صفحته.
اقرأ فقط من الآن
لا ينتقل إلا ما فُتح في الأسفل.
الاسم وحده متطابق
افتح الربط
أو جزءًا فقط
افتح أي ربط لترى ما ينقله.
اقتراحات مؤكدة
القراءة كل
اقرأه مرة أخرى
آخر قراءة
القراءة تعمل
عدد السجلات في المرة
السجلات التي قُرئت
سجلات من Odoo لم تجد مكانها
احذف الاتصال
أصلح السبب أولًا ثم أرسلها من جديد.
احفظ العنوان والمفتاح أولًا، ثم ألقِ نظرة على ما هناك.
جهّزه في الأسفل أولًا، وافتحه في النهاية.
أكثر من واحد يناسبه
أرني
أغلق الربط
تم الدخول ولم يُجرَّب
قناة البيع
غيّره شخص آخر في هذه الأثناء. هذا وضعه الآن.
أوقف كل شيء الآن
أوقفه
أوقفه الآن
عمليات الربط عليه
أوقف التشغيل
ليست هذه كلها بعد.
لم يُنظر فيه لأن هذا الإصدار من أودو لا يحتويه
الدفاتر المحاسبية
تم إيقاف التشغيل
تم التشغيل
التشغيل متوقف. لا يُقرأ شيء ولا يُكتب.
حُذف الاتصال
هو مغلق على هذا الخادم. يمكنك تجهيز كل شيء هنا في هذه الأثناء.
الاتصالات
الرمز نفسه
المرجع نفسه
الرقم الضريبي نفسه
القرار للمتجر
المتاجر وOdoo
الربط مفتوح
الربط مغلق
أُلغي الربط بينهما
لا يملك المستخدم كل الصلاحيات عليه
هذه لم تُربط بعد
هذه هي الصحيحة
هذا الاتصال يخدم المحاسبة أيضًا، لذلك يُعدَّل من صفحتها.
تغيّر عنوان هذا المتجر. لن يُكتب شيء حتى يؤكد أحدكم أنه المتجر نفسه وليس نسخة منه.
اربطها بشيء في المتجر، أو اطلب قراءتها من جديد.
اربط المحدَّد
تم الربط
إلى صفحة المحاسبة
آخر إبلاغ
قبِل قاعدة بيانات أخرى
وافق على كتابة
رفض كتابة
اختار بين قيمتين
أضاف اتصالًا
عدّل اتصالًا
ألقى نظرة على اتصال
سحب إذن الكتابة
سمح بالكتابة
حذف اتصالًا
أوقف التشغيل كله
شغّل النظام كله
أعاد إرسال خبر
ترك خبرًا دون إرسال
وضع خبرًا في ربط
طلب قراءة سجل من جديد
أغلق عنوان التنبيهات
أنشأ عنوانًا للتنبيهات
غيّر ما ينتقل واتجاهه
وافق على القراءة الأولى
أضاف ربطًا
أغلق ربطًا
فتح ربطًا
أكد أنه المتجر نفسه
رفع الإيقاف
ربط سجلات
حدّد كيف انتهت كتابة
ألغى ربط سجلين
ألغِ الربط
استعمل مستخدمًا في Odoo مخصّصًا للمتجر، وبالصلاحيات اللازمة فقط.
قيم تغيّرت في الجهتين
ينتظر اطلاعك
ينتظر الموافقة
ماذا ستفعل القراءة الأولى
ما ينتقل واتجاهه
ما ينقص هناك
ما تمت تجربته
المتوقف الآن
ما تم ربطه
مطابقة السجلات
قبل وبعد
هذه تحتاج إلى قرارك
ما ينتقل بين المتاجر وOdoo
ما ينتظر محفوظ، ويكمل عند رفع الإيقاف.
ما حدث قبل هذا اليوم لا يُمسّ.
ما وجدناه هناك
إذا تغيّر في الجهتين
أين بحثت
حدّد أيهما الصحيح، فتُعدَّل الجهة الأخرى لتطابقه.
الاتجاه
من غيّر ماذا
لماذا يمكن أن يكمل
لماذا يجب إيقافه
لماذا لا يلزم إبلاغ Odoo
ستتغيّر
فيها تعارض
تتبع ربطًا آخر
تحتاج إلى مطابقة أولًا
كتابات ضاع ردّها
الكتابة تعمل
تردّ قاعدة بيانات أخرى على هذا العنوان.
يُرسل الآن.
يطرح Odoo سؤالًا أولًا. أجب عنه داخل Odoo.
السجل يتبع شركة أخرى.
تغيّر بعد الموافقة، فيحتاج إلى موافقة جديدة.
لا يوجد المطلوب في هذا النظام. قد ينقصه تطبيق.
تعذّر الوصول إلى Odoo.
رفض Odoo القيم المرسلة.
ينتظر الموافقة.
لم يُجرَّب بعد.
لم يوجد في Odoo.
يلزم إلقاء نظرة على الاتصال أولًا.
يناسبه أكثر من واحد، ويلزم أن يختار شخص.
مستنداته أُرسلت عبر ربط آخر، ويلزم أن يقرر شخص ما يُفعل به.
الضريبة التي حمّلتها القناة على رسومها لا تساوي ما تحسبه الضريبة المختارة في Odoo.
فُتح هذا الربط قبل أن تكون للمتجر عدة شركات. حدّد الشركة التي يخصها، وحتى ذلك الحين لا يمر عبره شيء يخص أي شركة.
حُدّدت شركة الربط
أحدهما مربوط من قبل.
أوقفه أحدهم.
هناك شيء آخر في Odoo يحمل هذا المرجع.
ضاع الردّ في الطريق.
رفضه أحدهم.
الكتابة غير مسموحة على هذا الاتصال.
الاتصال في وضع التجربة، ولا يُرسل شيء.
يحتاج هذا الإصدار إلى اسم قاعدة البيانات واسم الدخول.
الموظف الذي طلبه لم يعد يملك الصلاحية.
الكتابة إلى Odoo مغلقة على هذا الخادم.
رفض Odoo المفتاح.
إعدادات هذا الربط لا تسمح بذلك.
لم يستطع المتجر إكماله. أخبر المطوّر بالاسم الذي يظهر عند الوقوف على هذا السطر.
تعثّر Odoo عدة مرات، فننتظر قليلًا قبل المحاولة من جديد.
تغيّر عنوان هذا المتجر.
هو متوقف من جهتنا.
الربط مغلق.
يوجد ربط كهذا من قبل.
لا يملك المستخدم في Odoo صلاحية لهذا.
نظرة عامة
غير مفعَّل
موجود في Odoo
غير موجود في Odoo
الضرائب وأودو
ملف الضرائب
المصادر
تقرير الضرائب
تم الحفظ.
لا شيء هنا يغيّر ما يدفعه العميل. هذه الصفحة تحدد ضريبة كل سطر وتحفظها للدفاتر فقط.
لا توجد شركة مسجلة بعد
ملف الضرائب يخص شركة واحدة في دولة واحدة. أضف الشركة أولًا.
جداول الضرائب غير مثبتة بعد
المتجر يعمل كما كان. تفتح هذه الصفحة بعد تثبيت تحديثها.
ينتظر قرار شخص
ما هو مفعّل
كل شيء متوقف حتى تشغّله لهذه الشركة.
تحديد ضريبة كل سطر
يحفظ القرار مع قاعدته ومصدره. لا يتغير أي سعر.
إيقاف المستندات التي لم تتحدد ضريبتها
ينتظر هذا المستند وحده قبل إرساله إلى أودو، ويستمر غيره.
المقارنة مع الضرائب في أودو
يقرأ الطرفين ويعرض الفروق. لا يغيّر شيئًا.
تجربة الإرسال إلى الهيئة
يعرض ما ينقص فقط. لا يُرسل أي شيء.
هذه الخاصية متوقفة لهذه الشركة.
ما لا تجيب عنه إلا الشركة
اسأل محاسبك. إلى أن تختار يُحسب يوم الطلب.
لا توجد إجابة
في أي يوم تُستحق ضريبة البيع
هذا اليوم يحدد القاعدة والنسبة.
من يحسب الضريبة
الطرف الآخر للمقارنة فقط.
جلب الاقتراحات
المحصّل
المحصّل والمحدد
ما حصّلته المستندات بجانب ما تقوله القواعد. الفرق يراجعه شخص. لا يتغير شيء.
راجعها
اسم محاسب مؤهل.
منصة البيع
متى تنطبق
اترك الحقل فارغًا إذا لم يكن مهمًا. افصل بين القيم بفواصل. في الأماكن يمكن كتابة home للداخل وabroad للخارج أو رمز الدولة.
عدد الأيام المسموح فيها بالتصحيح
المطروح بالتصحيحات
يوم التسليم
يوم الطلب
أول يوم وآخر يوم
قابل للاسترداد
الجزء القابل للاسترداد بالمئة
للمشتريات والاستيراد. ما دام فارغًا يبقى السطر غير محدد.
مؤرشفة في أودو
شركة أخرى
لم تعد في أودو
طريقة الحساب
هل تُحسب الضريبة التالية فوقها
هل يُقرّب كل سطر أم المستند كله
للبيع أو الشراء
المشتريات
عملة المستند
لغة المستند
مستندات تنتظر
تُحسب الضريبة التالية فوقها
كل النسخ
أين كُتب هذا
المنازل العشرية
الضريبة داخل السعر
الضريبة المحسوبة يدويًا
أمثلة محسوبة يدويًا
احسب الضريبة بنفسك واكتبها هنا. لا تُعتمد القاعدة إلا إذا أعطت الأرقام نفسها.
أين يُباع
العقد
نوع العميل
صنف البضاعة
من يستورد
هل الطرف الآخر مسجل
لمن البضاعة
ما الذي يُباع
إلى دولة
أول يوم
ضريبة الأرباح وإقفال الفترة يبقيان لدى محاسبك في أودو.
القاعدة بعملة أخرى
لم تذكر المنصة كم حصّلت
لم يُحدد من يحصّل الضريبة
لا يُعرف كم يمكن استرداده
هناك معلومة ناقصة عن البيع
المبلغ المرتجع أكبر من البيع
الشركة صاحبة البيع غير معروفة
الدولة غير معروفة
العملة غير معروفة
لا توجد قاعدة تشمله
يوم الضريبة غير معروف
ضريبة البيع الأصلي لم تتحدد
ضريبة أخرى للسطر لم تتحدد
لا يُعرف هل السعر شامل للضريبة
عدد القطع غير معروف
لا يُعرف هل كانت الشركة مسجلة في ذلك اليوم
القاعدة مقترحة فقط أو متوقفة
قاعدتان تشملانه بالتساوي
صنف البضاعة
أصناف البضائع
لبعض البضائع قاعدة خاصة، مثل الأدوية المدرجة. حدّد الصنف لمنتج أو لفئة كاملة.
ما مدى التأكد من هذه المصادر؟
الضريبة في أودو
اختر الضريبة الموجودة هناك. لا يُنشأ ولا يُغيّر شيء في أودو. إذا اختلف الطرفان تنتظر المستندات.
هل ضريبة كل سطر معروفة؟
ضريبة البيع والشراء
الرسوم الجمركية
الضريبة الانتقائية
ضريبة الاستقطاع
آخر مراجعة في
آخر يوم
السطور التي حددتها
سطور لا تذكر ما حُصّل
طريقة الحساب
مبلغ لكل قطعة
بلا مبلغ
ما ينقص قبل الاعتماد
يوم المراجعة واسم من راجعها.
القاعدة لا تخص شركة بعد.
آخر يوم يسبق أول يوم.
أول يوم للقاعدة.
القاعدة التي لا تنطبق تُكتب خارج نطاق الضريبة.
اسم شخص. لا يمكن لبرنامج أن يضمن قاعدة ضريبية.
النسبة.
يجب أن يفتح شخص الصفحة الرسمية ويقرأها.
سبب عدم انطباقها.
عنوان المصدر الرسمي ورقم المادة.
حدّد هل هي موثّقة أم لا تنطبق.
فقط إذا كانت الشركة مسجلة
بدون الضريبة
لم تُحسب ضريبته بعد
لا توجد دفاتر مفتوحة للضرائب في أودو بعد.
لا توجد اقتراحات لهذه الدولة
اجلبها بالزر أعلاه. قد لا تكون لدولة ما أي اقتراحات.
لا توجد قواعد لهذه الشركة بعد
خذ اقتراحًا من المصادر وراجعه مع محاسبك ثم اعتمده.
غير قابل للاسترداد
لم توجد هذه الضريبة أو هذا الوضع في أودو.
لم تتحدد وليست ضمن المجاميع
لم يتحدد شيء في هذه الفترة
رقم الضريبة في أودو
ضريبة مدفوعة يمكن استردادها
ربع سنة
سنة
رقم الوضع الضريبي في أودو
أول يوم وآخر يوم غير صحيحين.
أحد الأمثلة يعطي رقمًا مختلفًا عن القاعدة.
مثالان محسوبان على الأقل: واحد والضريبة داخل السعر وآخر بدونها.
القواعد المقترحة
عملة المبلغ الثابت
اكتبها بنقطة عشرية. اتركها فارغة إذا لم تكن للقاعدة نسبة.
مصدر غير رسمي
تعذّر فتح الصفحة
ظهر في البحث فقط
السبب والشكوك
تحت المراجعة
غير مسجلة
يُحفظ مشفّرًا ولا يُعرض مرة أخرى.
تنزيل كجدول
بيانات لمحاسبك. ليست إقرارًا ضريبيًا ولا تقدّم شيئًا. تُطرح التصحيحات في الفترة التي تمت فيها.
تقدّم الشركة إقرارها كل
التقريب على
المستند كله
كل سطر
معتمدة ومتوقفة
حددت القاعدة سطورًا بعد هذا اليوم، أو أن اليوم يسبق أول يوم لها.
معتمدة ومفعّلة
اعتمد القاعدة أولًا.
هذه القاعدة معتمدة فلا تُعدّل. اكتب نسختها التالية.
اسم القاعدة
القواعد عبر السنوات
إرسال المستندات إلى الهيئة
من سيرسل
لا أحد بعد
أودو
يبدأ الإلزام في
لا يمكن إرسال أي شيء من هنا. تكتب ما هو معروف، والتجربة تعرض ما ينقص.
عنوان الشركة
يوم بدء الإلزام
لغة المستند وعملته
الاسم القانوني للشركة
تسجيل مؤكد مع رقمه
من يرسل المستندات
ترقيم فواتيرها
المصدر الرسمي للإلزام
لا ينقص شيء. لم يُرسل أي شيء.
لم يُرسل أي شيء. آخر تجربة:
هناك ما ينقص. القائمة في الصفحة.
ترتيب الحساب
الرقم الأصغر أولًا.
أودو
المصدر
عنوان الصفحة الرسمية
المادة
اسم المصدر
فتح شخص الصفحة الرسمية وقرأها
كل ما هنا وُجد بالبحث. لم يقرأ أحد الصفحات الرسمية بعد، لذلك لا يحدد شيء هنا أي ضريبة. يراجع محاسبك كل قاعدة قبل أن تعتمدها.
موثّقة
لا تنطبق
مقترحة وتحت المراجعة
اعتمدها شخص
مفعّلة وتحدد الضريبة
اكتمل مصدرها وأمثلتها
مجاميع الفترة
أخذ اقتراح
أخذ الاقتراح
ما الذي أخذناه من الضريبة وما الذي دفعناه؟
ضريبة المبيعات
الطرفان متطابقان
التصحيحات والمرتجعات
الرسوم الجمركية
البيع لعملاء في دول أخرى
الضريبة الانتقائية
المعفى
ضريبة الاستيراد
لغة الفاتورة وعملتها
الطرود الصغيرة من الخارج
المنصات التي تحصّل الضريبة
الشركات الأجنبية
ضريبة الأرباح، للمحاسب
النسب المخفضة
متى يجب أن تسجّل الشركة
دورية الإقرار
الخدمات المشتراة من الخارج
التقريب
الفواتير المرسلة إلى الهيئة
النسبة الأساسية
هل توجد هذه الضريبة
الاستقطاع من المدفوعات للخارج
البضائع المرسلة إلى الخارج
الأدوية بنسبة صفر
المعاملة
حصّلته منصة البيع
معفى
لم تتحدد
الشركة غير مسجلة
بنسبة محددة
خارج نطاق الضريبة
يحتسبها المشتري
بنسبة صفر
قاعدة ستبدأ قريبًا
قاعدة لم تُراجع منذ مدة طويلة
قاعدة تنتهي ولا شيء بعدها
ما عُثر عليه عن هذه الدولة
لم يُحدَّد له دفتر يومية
لم يُحدَّد من يُصدر الفاتورة
هذه العملة غير موجودة في Odoo
الطلب لا يذكر عملته
العميل غير مرتبط بـ Odoo
أحد المنتجات غير مرتبط بـ Odoo
أحد أسطر أمر البيع غير مرتبط بـ Odoo
لم يُحدَّد منتج الشحن في Odoo
لم تُحسم ضريبته
الضريبة ليست ما دفعه العميل
مجموع البنود لا يساوي الإجمالي
لم يُحدَّد من يُصدر فاتورة بضاعة البائع
في Odoo أكثر من مستند له
ما في Odoo يختلف عمّا في المتجر
تاريخه قبل أول يوم للربط
فاتورته لم تُرحَّل بعد
المبلغ أكبر من المتبقي في المستند
عُدِّل الطلب بعد إصدار فاتورته
المبلغ محجوز ولم يُحصَّل بعد
ينتظر كشف حساب البنك
لا يوجد سجل للدفعة في المتجر
دُفع بعملة أخرى
الدفعة في Odoo تغطي مبلغًا آخر
لا يوجد في Odoo رصيد مفتوح يُسوَّى معه
لم يُرَدّ المبلغ بعد
طريقة انتقال المبلغ غير معروفة
يخص شركة أخرى
الشركة التي يخصها غير معروفة
البائع غير مرتبط بـ Odoo
صانع المحتوى غير مرتبط بـ Odoo
لم يُحدَّد منتج الخدمة في Odoo
أُلغي في المتجر بعد إرساله
إشعار دائن
مبلغ مُعاد
محفظة أو بطاقة
يوم صناديق البيع
فاتورة صندوق البيع
مستحقات بائع
مستحقات صانع محتوى
صرف مستحقات
مسودة في Odoo
مُرحَّل في Odoo
غير مطابق
ملغى في Odoo
المستندات في Odoo
الفواتير والإشعارات الدائنة والدفعات والمستحقات، وحالة كل منها
من المتجر إلى الدفاتر
ما الذي يؤخر المستندات
لا يُستكمل أي مستند بالتخمين. عالج السبب، فيُكمل المستند تلقائيًا خلال يوم، أو فورًا عند طلب المحاولة مرة أخرى.
لا توجد مستندات هنا
تظهر المستندات هنا بعد ربط الشركة بـ Odoo وتشغيل الفواتير أو الدفعات لها.
الربط مع Odoo متوقف. لا يُرسل شيء ولا تُعاد أي محاولة.
أعد المحاولة
ستُعاد المحاولة خلال دقائق
لا يمكن إعادة المحاولة لهذا المستند الآن
نسخة الفاتورة
لم يُصدر Odoo نسخة مطبوعة من هذه الفاتورة بعد
لم يستجب Odoo. حاول مرة أخرى بعد دقائق.
في Odoo
المتبقي
كتابة النسخة التالية
كما هي على الورقة. الإجمالي يُحسب بجانب النموذج.
إذا غيّرت المبلغ أو الجهة أو الشركة أو التوزيع سقطت الموافقة ويُقدم من جديد.
تدفعه الشركة
مال الشركة
الورقة
المصروف نفسه، ضُم الورقة إليه
تُفصل الضريبة عند المراجعة.
هما مصروفان مختلفان
هذا الرقم ليس نهائيًا
بهذا المصروف يتجاوز هذا النوع ميزانيته
يُرد إليه المبلغ
إجمالي الورقة
ينتظر الموافقة ولم يُحسب
تنتظر الورقة بين الشركتين
ينتظر شخصًا آخر
كان مستحقًا في
ما يبقى من الربح
ما هو مفعّل
كل قدرة وحدها، وكلها مغلقة حتى تفعّلها.
إلى ماذا يعود
اكتب ما تعرفه فقط. هذه الحقول تساعد في التقارير.
طبيعته المحاسبية
مصروف التشغيل وحده يدخل في مجموع التكاليف. الأصل والتأمين والسلفة والتحويل تظهر بجانبه.
تكلفة تشغيل المتجر
ما يحتاج إلى عمل
ما نوع المصروف؟
ما سيُسجل
مصدر السعر
من يتحمله
بالنسب أو بالمبالغ. ما لا يوزع يظهر واضحًا.
المدير الرئيسي يفعل كل شيء. لغيره اختر الأدوار لكل عمل. من كتب المصروف لا يوافق عليه.
من دفع
من تُطلب موافقته
تُطلب كل قاعدة تنطبق على المصروف. إذا لم تنطبق قاعدة كفت موافقة شخص آخر.
من مال من دُفع؟
تسجيل الورقة
الصفر يلغي الميزانية
رسوم ردّ المبلغ
رسوم النزاع
رسوم التحويل
رسوم تحويل العملة
شركة هذا المصدر هي شركة حسابه أو دولته
العملة التي دفع بها العميل
المبلغ الذي دفعه العميل
سعر الصرف لدى مزود الدفع
ما يحتاجه الملف
ملف كمثال
أرسل هذه الصفحة وملف المثال إلى دعم القناة عندما يختلف شكل تقريرها.
من دون هذه الأعمدة يُرفض الملف
أعمدة مفيدة إن وُجدت في الملف
كيف يُكتب الملف
ملف CSV أو Excel، وأسماء الأعمدة فوق السطور
سطر لكل حركة، وليس مجموعًا واحدًا للفترة
كل السطور بعملة واحدة
رقم الكشف داخل الملف، أو تكتبه عند الرفع
التواريخ بترتيب سنة-شهر-يوم
الرسوم والخصومات بعلامة ناقص
هذا ليس التقرير الذي يمكننا قراءته. العمود الناقص
المستندات والمطابقة
المطابقة مطفأة لهذه الشركة
تجري مطابقة هذه الشركة الآن. أعد المحاولة بعد دقائق
حد التقريب أكبر من الصفر، ولا تزيد كسوره على كسور العملة، ولا يتجاوز
لا يُجمَّد الشهر إلا بعد انتهاء آخر يوم فيه
لا يُعتمد شهر فيه فروقات مفتوحة
لا يُربط سجل غير نهائي بعد
أُرسل الطلب إلى شخص ثانٍ، ولن يتغير شيء قبل موافقته
لأن القراءة لم تكتمل، أو لا يوجد ما يُطابق
المصروفات التي تدخل
تقسيمه على البضاعة
كل ما تمت مطابقته متفق
رؤية الرواتب وتسجيلها
بسعر التكلفة
يُقسم بحسب الكمية
يكتبها المحاسبون وحدهم
يُقسم بحسب قيمة البضاعة
تبقى خارج المصروفات
مبلغ واحد في الشهر
يبقى مصروفًا
بالتكلفة مع هامش
الرواتب
حُفظ الجواب
لا يُقسم على البضاعة إلا مصروف معتمد.
لا قيمة لبضاعة هذا الأمر فلا يمكن التقسيم بها.
اختر أمر شراء استُلمت كل بضاعته وأسطره منتجات معروفة.
جزء من هذا المصروف أو من بضاعة الأمر يخص شركة أخرى.
قُسم على البضاعة
حُسب مبلغ الورقة بين الشركتين
أُلغي التقسيم على البضاعة
اختر المصروفات التي تدخل في تكلفة البضاعة.
لم يُجب أحد بعد، فهو مغلق
هذا مغلق لهذه الشركة في هذا اليوم. يفتحه المالك من القواعد والميزانيات.
حُسب المبلغ
الرواتب لا تُرسل إلى Odoo من هنا.
الرواتب مبلغ واحد للشركة، بلا مورد ولا موظف يُسدد له.
الأوراق بين الشركات
عند توزيع مصروف على شركة أخرى يحسب المتجر المبلغ الواجب كتابته على الورقة. المحاسبون هم من يصدرونها ويضيفون ضريبتها، ولا يُكتب شيء في Odoo.
دخول المصروف في تكلفة البضاعة
يُحفظ سجل بما يتحمله كل سطر من أمر شراء مستلم. لا يتغير به سعر ولا تكلفة منتج، ولا يُكتب شيء في Odoo.
الرواتب بين المصروفات
مبلغ واحد للشركة في الشهر بلا أسماء موظفين. لا يرى أوراقه إلا من سُمّي دوره لذلك، أما المجموع فيظهر في تقارير من يقرأ كل المصروفات. لا يُرسل إلى Odoo.
حدد اليوم الذي يبدأ منه.
اكتب هامشًا أكبر من صفر ولا يزيد على 100.
هذا الجواب لا يخص هذا السؤال.
هذا المصروف ليس مما اختير دخوله في تكلفة البضاعة.
قُسم المصروف على البضاعة
أُلغي التقسيم على البضاعة
يسري من يوم
لأوراق هذا اليوم وما بعده. لا يلزم إن كان الجواب لا يفتح شيئًا.
المبلغ الواجب على الورقة
حفظ الجواب
الهامش بالمئة
لا توجد شركة مربوطة مع أودو بعد
لم يظهر فرق، لكن القراءة لم تكتمل
لم يُجمَّد أي شهر بعد
لا نسبة
لا يوجد أمر شراء مستلم.
لا تقريب مسموحًا بعد: كل فرق يظهر
لم تتم أي مطابقة بعد
لا رقم
تعذرت قراءة أحد التفسيرات، فقد يكون الباقي أكبر من حقيقته
مجموع الفروقات كلها، زيادةً ونقصًا
تساوي المبلغ وحده ليس دليلًا. اذكر الرقم المرجعي أو المستند
بالانتظار
تمت الموافقة
سقط: تغيرت الأرقام
تمت الموافقة، وينفذ يدويًا
اعتماد تقرير المتجر
اطلب موافقة شخص ثانٍ
اعتماد الشهر
تصحيح المستند
السماح بتقريب
ربط سجل
بحد أقصى
تصحيحات لم تظهر بعد
فروقات بلا جواب
عمليات بلا دليل
تحويلات متأخرة
لم تتم مطابقة أي شيء
أطراف لم تُقرأ كاملة
مستندات أُرسلت إلى أودو ولا يُعرف هل وصلت
مقفلة لهذا الشهر
ما زالت مفتوحة لهذا الشهر
غير مربوطة، فحالتها غير معروفة
تعذرت قراءتها، فحالتها غير معروفة
تُرك كما هو بموافقة شخصين
التصحيح جارٍ
ينتظر جوابًا
انتهى: السجلات متفقة
لم يحن موعده
طريقة التوزيع
التقدير
وقت الإثبات
التوقيت
المطابقة تقرأ وتقارن فقط، ولا تغيّر شيئًا في أودو ولا في دفاترنا.
المبلغ عندنا
المبلغ عند الطرف الآخر
عملة الشركة
الفرق بعملة الشركة
تاريخ الاستحقاق
العملية
طابِق وجمِّد
طابِق الآن
تُقرأ سجلات الطرفين من جديد وتُطابق. لا يُكتب شيء في أودو
تصحيح المستند
بعد الموافقة يذهب إلى القسم صاحب المستند ثم يُطابق من جديد
راجعها وقرّر
الفروقات
فروقات تنتظر جوابًا
الربح المقدّر في تقرير المتجر
العملية التي يخصها
نوعها ورقمها كما في الملف، مثل order:1024
عمليات وصلت أو تغيرت بعد الاعتماد. يبقى التقرير المعتمد كما كان
المسلَّم
الرسوم
ضريبة الرسوم
الصافي
ابحث عن سجل
من مستند في أودو أو سجل عندنا إلى كل ما طوبق معه
ابدأ بـ
يُقرأ الشهر كله ويُطابق مرة أخرى ثم يُحفظ كما هو. قد يستغرق ذلك دقائق
من ربح المتجر إلى ربح الدفاتر
قد يختلف الرقمان لأسباب صحيحة. كل سبب في سطر، والباقي لا يُخفى
جُمِّد بكل ما كان معروفًا حتى
بعملة الشركة
يخص عملية أخرى
ربما لم يُطابق بعد
ما الذي يُطابق
تسويات شركات الشحن
تسويات قنوات البيع
تسويات بوابات الدفع
المدفوعات
فواتير الموردين
الضرائب
آخر مطابقة
يبقى الفرق ظاهرًا، وإذا تغيّر رقم فُتح من جديد
التقريب المسموح
لكل نوع وعملة، بموافقة شخص ثانٍ. ولا يغطي أبدًا خطأ في الشركة أو الطرف أو المنتج أو الضريبة، ولا تكرارًا
تكاليف جاءت بغير ما قُدِّر
مقفلة للجميع حتى
مقفلة نهائيًا حتى
مقفلة لغير المستشارين حتى
المشتريات مقفلة حتى
المبيعات مقفلة حتى
الضريبة مقفلة حتى
بانتظار شخص ثانٍ
مجمَّد ولم يُعتمد بعد
حلت محله نسخة أحدث
إقفال الأشهر
يُجمَّد هنا تقرير المتجر عن الشهر ويعتمده شخص ثانٍ. أما دفاتر أودو فتُقفل في أودو
التقريران بعملتين مختلفتين، فلا يُقابل أحدهما بالآخر
عدد المبيعات أكبر مما يقرؤه تقرير المتجر دفعة واحدة
تعذرت قراءة تقرير المتجر
إيراد بعض المبيعات غير معروف
غير نهائي بعد
لا شيء في هذه القائمة
لا شيء مما طوبق يخص هذا السجل
لا شيء يمنع الاعتماد
لا شيء بالانتظار
من العمليات متفقة
ما أتابعه أنا فقط
مفتوح منذ
افتح صفحته
افتحه في أودو
مفتوح منذ
أكبر مبلغ
الأشد أثرًا
ربح الدفاتر في أودو
اقرأه من جديد
غير مربوط
لم يُقرأ
انقطعت القراءة
قُرئ حتى يوم محدد
قُرئ كاملًا
الطرفان متفقان
المبلغان مختلفان
مسجل في شركة أخرى
نوع المستند مختلف
باسم طرف آخر
لمنتج آخر
فئة ضريبية أخرى
بوحدة قياس أخرى
المجموع متفق والتفصيل مختلف
الفرق من سعر الصرف
موجود عندنا وغير موجود في أودو
وصل أقل من المتوقع
وصل مال لا يخص أي عملية بعد
وصل أكثر من المتوقع
لا يُنتظر مستند
سعر الصرف غير موثق
لا يُنتظر تحويل
لا أحد يذكر كمية
لا أحد يذكر ضريبة
لا تسوية لهذا
غير نهائي عندنا بعد
لم يُقرأ الطرف الآخر حتى هذا اليوم
كان موجودًا ولم يعد يظهر
لم تتم تسويته بعد
لم يصل المال بعد
لا شيء نهائي بعد
لم يبق منه شيء مفتوح
لا يوجد ما يُطابق معه
لا يوجد ما يُحوَّل
السجل الواحد يقول شيئين مختلفين
في أودو مسودة فقط
طرف واحد فقط يذكر التفصيل
طرف واحد فقط يذكر الكمية
طرف واحد فقط يذكر الضريبة
طرف واحد فقط يذكر تسويته
تأخر وصول المال
الكمية مختلفة
القراءة لم تكتمل
سُوّي هناك وغير معروف عندنا
طرف مطلوب غير مربوط
طرف مطلوب لم يُقرأ
الضريبة مختلفة
موجود هناك وغير موجود عندنا
سجلان لشيء واحد
رُبط بعملية أخرى
استُخدم السجل بأكثر من مبلغه
الفرق ضمن التقريب المعتمد
السجلات
ما يقوله كل طرف عنها، كما قُرئ آخر مرة
القواعد والموافقات
بعد طرح بعضها من بعض
متطابقة
تُركت كما هي
تحتاج جوابًا
بلا دليل
لم يحن موعدها
شركة الشحن
قناة البيع
مزود الدفع
أودو
المورد
بانتظار التحويل
متطابق
متطابق ضمن التقريب المسموح
ناقص عندنا
ناقص في أودو
لا دليل
جزئي
وافق شخص ثانٍ
تغيرت الأرقام فلم يُنفذ شيء
رفض شخص ثانٍ
تمت الموافقة، ولا قسم ينفذها هنا بعد
طُلب تركه كما هو
طُلب اعتماد الشهر
طُلب تصحيح المستند
طُلب السماح بتقريب
طُلب ربط سجل
عملية وصلت أو تغيرت متأخرة
تعذرت رؤيته هذه المرة
تغيّر المتابع أو السبب أو الموعد
وافق شخصان على تركه
جُمِّد الشهر
سُلِّم التصحيح
تغيرت السجلات
ظهر الفرق
فُتح من جديد
اتفقت السجلات
تغيّر أحد المفاتيح
مطابقة السجلات
المفتاحان الآخران يحتاجان إليه
مطابقة يومية
في الصباح الباكر بتوقيت الشركة، والشهر السابق كاملًا في أول أيام الشهر
الظهور في صفحات السجلات
قسم «المستندات والمطابقة» في صفحة الطلب والشراء والتسوية
مطفأ، لم يُطابَق
ما تفعله المطابقة لهذه الشركة
كل شيء مطفأ حتى يُشغَّل من هنا
كل عمليات هذه الأيام بطرفيها والفرق بينهما. ليوم واحد اختره مرتين
الدفاتر في أودو
تقرير المتجر
اعتماد التقرير لا يقفل الدفاتر، وإقفال الدفاتر لا يعتمد التقرير
عند الطرف الآخر
أودو: سطر كشف بنكي
أودو: قيد أو فاتورة
أودو: دفعة
تسوية قناة بيع
تحويل مستحقات
أمر شراء
فاتورة مورد
تسوية بائع
بانتظار شخص ثانٍ
ما الذي حدث
ما لم يفسره أحد
ما المطلوب
ما الدليل على ذلك
ما يمنع الاعتماد
ما تمت مطابقته
ما تمت قراءته
من يتابعه
سعر الصرف
خلل في الربط
رسوم أو ضريبة
لم يُسجل
سبب آخر
سُجل مرتين
فرق توقيت
مبلغ خاطئ
سجل خاطئ
أنت من طلب هذا، فالجواب لشخص آخر
لا يُربط من السجل إلا المتبقي منه
يلزم عند اختيار التكلفة مع هامش فقط
أمر الشراء المستلم
حساب المبلغ
إلغاء التقسيم
سُجل الجواب
تغيّر رقم في هذه النتيجة بعد تجميدها. جمّد الشهر من جديد
تمت مطابقة الشهر وتجميده
تمت مطابقة السجلات من جديد
العملتان مختلفتان
لا توجد عملية بهذا الرقم في هذه القائمة
يمكن تصحيح هذا، ولا يمكن تركه كما هو
سبق البت في هذا الفرق
هذا الموظف لا يملك صلاحية صفحات المطابقة
لم يعد هذا السجل موجودًا
لا يُقرأ هذا السجل إلا مع مطابقة الفترة كاملة
سبق أن ربط شخصان هذا السجل
سبق البت في هذه النتيجة
سبق إرسال هذا الطلب وهو ينتظر الجواب
ما يقرره المالك وحده
كل سؤال مغلق لكل شركة حتى يُجاب عنه. تبقى الأجوبة السابقة محفوظة بيومها وسببها.
ما تتحمله البضاعة منه
سجل فقط: لا يغير سعرًا ولا تكلفة منتج ولا مجموع المصروفات.
لا يُصحَّح ما لم يُقرأ
البيع والتسليم والمرتجعات
فواتير الطلبات ودفعاتها
أيام نقاط البيع
سطور البيع في أودو لا تُعرف أيها لأي سطر هنا. اكتب مرجع السطر في وصفه هناك
من يبيع ومن يدفع الضريبة
الشركة البائعة، ومن يدفع في كل قناة، وبضاعة البائعين.
فتح الإجابات
من يدفع الضريبة هنا؟
إجابات لم تُحسم بعد
أنت تختار، وتستطيع التغيير لاحقًا. يسري التغيير من يومه ولا يمس المستندات التي حُسمت.
القناة نفسها
شركتنا
مقسومة حسب نوع البيع
حسب تسجيل البائع
لم يُحسم
مثل البقية
تنتظر المستندات حتى تختار.
تأخذ القناة الضريبة من المشتري وتدفعها للدولة.
تدفع شركتنا ضريبة هذه المبيعات للدولة.
يدفع الضريبة البائع صاحب البضاعة.
لكل نوع بيع إجابته، وتختارها في الأسفل.
تنتظر مستندات هذه القناة حتى تختار.
تدفع شركتنا ضريبة ما يبيعه البائعون في متجرنا.
يدفع كل بائع ضريبة بضاعته.
البائع المسجل يدفع، وغير المسجل تدفع عنه شركتنا. وإن لم يُعرف تسجيله ينتظر المستند.
تنتظر مستندات بضاعة البائعين حتى تختار.
لم تعد لهذا البائع إجابة خاصة به.
بضاعتنا
بضاعة بائع
بيع إلى بلد آخر
رسوم القناة
موقعنا
تطبيقنا
أمازون
ترنديول
الشركة التي تبيع
اكتب كل شركة تفكر فيها ثم اختر واحدة منها. لا نكتب أي شركة نيابةً عنك.
مسجلة في الدفاتر.
ليست في الدفاتر بعد، لذلك تنتظر مستنداتها.
الشركة نفسها في الدفاتر
لا يُحسم المستند إلا إذا رُبطت الشركة بشركة في الدفاتر.
لا شيء منها
إضافة شركة
مسجلة في
مسجلة لضريبة
حرفان، مثل SA أو AE.
من يدفع في كل قناة
ما وجدناه معروض مع مصدره. هو اقتراح فقط، ولا يُطبَّق شيء حتى تحفظ.
إذا كانت مقسومة: من يدفع في كل نوع
قناة أخرى
اسم القناة
بأحرف لاتينية صغيرة، كما يسميها المتجر.
بضاعة البائعين عندنا
من يدفع الضريبة حين يبيع بائع في متجرنا، مع التوصيل.
كل المتاجر في هذا البلد
رقم البائع
إجابة مختلفة لبائع واحد
بائعون لا يُعرف تسجيلهم
تنتظر مستنداتهم حتى تكتب هل هم مسجلون ومن أي يوم.
تسجيل بائع
يحسب المتجر الضريبة ويراجعها أودو، وأي فرق يوقف المستند.
يحسب أودو الضريبة، والمتجر يراجعها فقط.
الإجابات عبر الزمن
كل إجابة ويوم بدايتها. لا تُمحى أي إجابة.
الشركة التي تبيع
من يدفع
بضاعة البائعين
أي طرف يحسبها
معروض ولم يُحفظ بعد
وُجد في القانون
إذا كانت شركتنا مسجلة في الضريبة هناك
إذا لم تكن شركتنا مسجلة هناك
لم نجد مصدرًا عن هذا بعد.
ما قاله البحث، ولم تُفتح الصفحة
هذه الإجابة قائمة بالفعل.
يدفعها البائع
لم تُختر الشركة التي تبيع في المتجر
الشركة المختارة ليست هي التي في الدفاتر
لا يُعرف هل البائع مسجل
للموقع والتطبيق إجابتان مختلفتان، والطلب لا يذكر من أيهما جاء
لا يُعرف في أي بلد المشتري
بلد المورّد غير مكتوب. اكتبه في صفحة المورّد أو البائع
بلد المورّد
بلد البائع
حرفان، مثل SA أو AE. به يُعرف هل يُستقطع من المدفوع له ضريبة.
لهذا النوع نسبة، فلا بد له من ضريبة في أودو
بلا بند ضريبة في أودو
إذا لم تكن في هذه الدفاتر في أودو ضريبة 0% لهذا النوع فقل ذلك مرة واحدة. يسري على كل قواعد هذا النوع، فتُرسل المستندات بلا بند ضريبة. اسأل المحاسب إن كان الإقرار الضريبي يحتاج إليه.
لا بند ضريبة له
اطلب ضريبته من جديد
عند ربط شركة تظهر مطابقة سجلاتها هنا
قبل الضريبة التي يضيفها المحاسبون
بضاعة بائع
لم تختر بعد كيف يُسجَّل
لم يُحدَّد له حساب
الدولة التي يخصها غير معروفة
بيع في الصندوق لبائع يبيع عن طريقنا، ولا يدخل في فاتورة اليوم
أعادت بوابة الدفع مبلغًا ولا يُعرف لأي استرداد
اختياراتك للدفاتر
اسأل محاسبك ثم اختر هنا. ما لم تختره ينتظر ولا يُرسل عنه شيء.
حُفظت اختياراتك
قُرئت الأسماء من Odoo
بضاعة البائعين
إذا كانت شركتنا هي التي تبيع، يحصل العميل على فاتورتنا. وإذا كان البائع هو الذي يبيع، فنحن نستلم المبلغ ونسلّمه له، ودخلنا هو العمولة.
من يبيع بضاعة البائعين
لم يُحفظ شيء بعد. مبيعات البائعين تنتظر حتى تحفظ.
شركتنا هي التي تبيع
البائع هو الذي يبيع عن طريقنا
قاعدة أخرى لبائع واحد
اكتب رقم البائع ثم اختر. هذه القاعدة تسبق القاعدة العامة.
رقم البائع
النقاط والهدايا والمناديب وتكلفة البضاعة
يُجاب عن كل سؤال مرة واحدة لهذه الشركة ويمكن تغييره لاحقًا. ما أُرسل من قبل يبقى كما هو.
نقاط العملاء
النقاط وعد للعميل. يُسجَّل عند استخدامها أو عند كسبها.
عند تحويلها إلى رصيد
عند كسبها
قيمة النقطة الواحدة
بعملة هذه الدولة.
مكافأة شحن المحفظة ودعوة صديق
مبلغ يضعه المتجر في محفظة العميل هدية.
مصروف تسويق
خصم على المبيعات
ما يكسبه مناديبنا
إذا كان راتبًا فيُسجَّل مع الرواتب ولا يُرسل من هنا شيء.
خدمة ندفع عنها لكل توصيلة
راتب
من يسجّل تكلفة البضاعة المباعة
واحد منهما فقط، وإلا حُسبت التكلفة مرتين. وما دمت لم تختر، تُرسل تكاليف المتجر كما هي اليوم.
مخزون Odoo
تكاليف المتجر
مستندات البائعين في Odoo
مع كل تسوية معتمدة تُسجَّل للبائع فاتورة بقيمة بضاعته. وتبقى للعمولة فاتورتها.
خدمة للمبالغ المستلمة عن بائع
خدمة للمبالغ المسلَّمة إلى بائع
دفتر المبالغ المسلَّمة إلى بائع
خدمة للبضاعة التي تشتريها شركتنا من بائع
دفتر البضاعة التي تشتريها شركتنا من بائع
ضريبة البضاعة التي تشتريها شركتنا من بائع
اختر ضريبة مشمولة في السعر، وإلا اختلفت الفاتورة عن التسوية.
بلا ضريبة
هذه الضريبة في Odoo
الحسابات في Odoo
تنتقل المبالغ بين هذه الحسابات. حدّد فقط ما تحتاجه اختياراتك.
دفتر هذه القيود
صندوق النقد
النقد الذي مع المناديب
تكلفة التوصيل بمناديبنا
مستحق للمناديب
البنك أو الصندوق الذي يُدفع منه للمناديب
أرصدة محافظ العملاء
مصروف التسويق
خصومات ممنوحة
مستحق للعملاء عن النقاط
فواتير العملاء
من يُصدر الفاتورة، وأين تُحفظ في Odoo.
من يُصدر الفاتورة الرسمية
جهة واحدة فقط تُصدرها. اسأل محاسبك.
المتجر، ويحفظ Odoo رقمها
منصة أخرى، ولا تُنشأ فاتورة في Odoo
دفتر المبيعات
دفتر الإشعارات الدائنة
اتركه فارغًا ليُستخدم دفتر المبيعات.
خدمة رسوم التوصيل
جهة الاتصال للضيوف
تُكتب عليها فواتير من يشتري بلا حساب. لتختارها بالاسم ابحث عنها في الأعلى.
جهة اتصال الضيوف بالاسم
مبيعات الكاشير
لكل عملية بيع فاتورتها
فاتورة واحدة لليوم
فتح نسخة الفاتورة من صفحة المستندات
يستطيع عندها فتحها الموظفون المسموح لهم بتلك الصفحة، ويُسجَّل كل فتح.
غير مسموح
طرق الدفع
لكل طريقة دفتر بنك أو صندوق في Odoo. حدّد فقط الطرق التي تستخدمها.
يدخل إلى
المبالغ المعادة تخرج من
الدفتر نفسه
دفتر:
نقدًا عند الكاشير
بطاقة عند الكاشير
محفظة العميل
إعادة المبلغ بتحويل بنكي
المدفوع للبائعين
المدفوع لصنّاع المحتوى
العمولات
فاتورة عمولتنا على البائع، وفاتورة صانع المحتوى علينا.
دفتر فواتير العمولة
خدمة عمولتنا
دفتر فواتير صنّاع المحتوى
خدمة عمل صنّاع المحتوى
الضريبة على عمولتنا
يجب أن تكون الضريبة المكتوبة في فاتورة العمولة في المتجر.
الضريبة على عمل صنّاع المحتوى
اسأل محاسبك هل صنّاع المحتوى مسجّلون في الضريبة.
ما لم يُحدَّد بعد
حدّد هذه قبل تشغيل أي شيء. إلى ذلك الحين تنتظر المستندات ولا تُرسل.
لا ينقص شيء في هذه الصفحة
الفواتير والإشعارات الدائنة
المدفوعات والمبالغ المعادة
عمولتنا
فواتير صنّاع المحتوى
بضاعة البائعين
المدفوع للبائعين وصنّاع المحتوى
النقاط والهدايا والمناديب
ما الذي تطلبه
للطلب
الأيام التي يكفيها الطلب
أقل كمية للطلب
المتجر يقترح ما تطلبه من المورّدين
يكتب المسودات التي تطلبها فقط، ولا يرسل أي طلب من نفسه.
البائعون يرون ما يطلبونه لمنتجاتهم
فقط ما دام المتجر نفسه يقترح الطلبات.
كم يومًا يجب أن يكفي الطلب من المورّد
كم يومًا يحتاج المورّد للتوصيل
للمورّد الذي لم تكتب أيام توصيله.
كم يومًا من المبيعات يبقى احتياطيًا
كم قطعة يجب أن تُباع قبل اقتراح عدد
كم يومًا يجب أن يتوفر المنتج قبل اقتراح عدد
حتى ذلك الحين يظهر عند المنتج الجديد «المعلومات لا تكفي».
يُباع منه :rate في اليوم، محسوبًا على :days كان فيها متوفرًا.
ما بقي يكفي :days، والتوصيل يحتاج :delivery.
تنتهي صلاحيته قبل أن يُباع ولم نحسبه: :pieces.
وصل إلى الحد المكتوب على المنتج: :pieces.
المطلوب لمدة :cover مع احتياطي :reserve: :wanted. المتوفر والقادم: :have.
المباع خلال :days من توفره: :pieces. هذا لا يكفي لاقتراح عدد.
أقل كمية يرسلها المورّد: :pieces.
يأتي في كراتين، في كل كرتون :pieces.
أكثر ما يُباع قبل أن تنتهي صلاحية الدفعة الجديدة: :pieces.
هذا أقل مما يرسله المورّد، لذلك لا نقترح شيئًا.
كم يومًا حتى يصل الطلب
منتجات تحتاج طلبًا من المورّدين
حدّد أولًا ما تريد طلبه
اختر مورّدًا لكل سطر حدّدته
اكتب عدد القطع في كل سطر حدّدته
تركناها لأن أحدًا طلبها قبلك
كُتبت المسودات
محجوز لطلبات مفتوحة
المباع يوميًا (30 يومًا)
المباع يوميًا (90 يومًا)
العدد المقترح
لماذا هذا العدد
لماذا لا يوجد عدد
في المسودات
آخر تكلفة
المعلومات لا تكفي
تنتهي صلاحيته قبل أن يُباع
ينفد اليوم
يكفي
التوصيل يحتاج
اختر المورّد
الكرتون وأقل كمية
خلال أسبوع
خلال أسبوعين
ما الذي سينفد، وكم تطلب منه وممن
ما الذي سينفد، وكم تطلب منه
المسودات
للطلب الآن
ما لديك لا يكفي مدة التوصيل والاحتياطي.
الطلب يكفي
الاحتياطي
غيّر القاعدة
أي المنتجات
بلا عدد مقترح
بلا مورّد
الاسم أو الرمز
هذه المنتجات موجودة في هذا المستودع. العدد المقترح لكل المستودعات معًا.
لا يوجد شيء بهذا الوصف
لا شيء يحتاج إلى طلب اليوم
كل المنتجات لها عدد مقترح
ما لديك وما في الطريق يكفي حتى يصل طلب جديد.
ما لديك يكفي حتى يصل طلب جديد.
تظهر هنا المنتجات قليلة البيع أو قريبة الانتهاء.
حدّد كل ما في هذه الصفحة
المحدّد
مسودة لكل مورّد، ولا يُرسل شيء.
اكتب المسودات
كيف يرسله المورّد
القطع في الكرتون
يُطلب عادةً من هذا المورّد
لا يظهر هنا ما هو في الطريق إليك من المورّد. اطرحه من العدد بنفسك.
نحسب سرعة بيع المنتجات كل ليلة. قبل أول حساب لا تكون هذه القائمة كاملة.
احسبها الآن
تم الحساب
يحسب سرعة بيع المنتجات
سعر الجملة الخاص بك
أقل طلب بأسعار الجملة الخاصة بك هو :amount
مجموعة جديدة
الصيدلية أو الصالون أو المحل الصغير يشتري هنا بأسعار خاصة به.
الصيدلية أو الصالون يشتري بأسعار خاصة به.
كلمة إلى العميل
وكم تبلغ البضاعة نفسها بسعر الجميع.
اطلب أسعار الجملة
بسعر الجميع
أقل من تكلفته
اشترته المجموعات هذا الشهر
ارفع الجدول
يطلب العملاء ذلك من حساباتهم، ويمكنك أن تضيف أي عميل إلى مجموعة بنفسك.
احذف المجموعة
مجموعات الجهات التي تشتري بأسعار خاصة، وأعضاؤها وطلباتها وأسعارها
كل الأنواع
يدفع الجميع
الجميع يدفع هذا أو أقل
لبضاعة المتجر نفسه فقط. وإذا كان للمنتج سعر خاص أقل، يُحسب السعر الأقل.
لك ولزملائك
ابتداءً من كم قطعة
أعطِ المجموعة سعرًا خاصًا لبضاعتك. لا يراه أحد غيرها.
تظهر هنا البضاعة التي بيعت بسعر مجموعة.
إلى أي مجموعة
يشتري أعضاؤها بأسعارها
النوع، إن كان واحدًا فقط
اتركه فارغًا إن لم يكن هناك حد
أقل مما يدفعه الجميع
تم القبول
أسطر لم تُقبل
تأكد من الرقم قبل أن تقبل الجهة.
أنشئ مجموعة أولًا، ثم اقبل الطلب.
أنشئ المجموعة
أسعار كثيرة دفعة واحدة
اسم الجهة
اسم المجموعة
لم تشترِ أي مجموعة شيئًا في هذه المدة
لا يوجد سعر لهذا المنتج
لا توجد أسعار خاصة بعد
لا توجد طلبات هنا
لا أحد في هذه المجموعة بعد
خصم على كل الأسعار
خصم على كل الأسعار، بالنسبة المئوية
لا يقرؤه إلا أنت والمتاجر التي تبيع هنا.
الطلبات السابقة تبقى بأسعارها التي بيعت بها.
لا تُحسب الطلبات الملغاة أو المرتجعة كلها.
ما دفعته المجموعات
سعر القطعة
أسعار للجهات والمحلات
أسعار خاصة
أسعار أُزيلت
أسعار سُجلت
أضف إلى المجموعة
رقم السجل التجاري أو الرقم الضريبي
نزّل الجدول وعدّله ثم ارفعه. السعر الذي تتركه فارغًا يُزال.
أزل هذا السعر
هل تزيل هذا السعر؟
عرّفنا بنشاطك
تُحذف المجموعة وأسعارها، وتبقى الطلبات بأسعارها. هل تحذفها؟
تشتري المجموعة في بلد واحد وتدفع بعملته.
حُذفت المجموعة
أُنشئت المجموعة. أعطها أسعارها الآن.
يُحسب أقل سعر ينطبق، ولا يُجمع سعران أبدًا.
أُزيل السعر
سُجل السعر
سُجل السعر، لكنه لا يغيّر شيئًا لأن الجميع يدفع هذا أو أقل.
سُجل السعر. انتبه: هو أقل من تكلفة البضاعة.
إدارة المتجر تنشئ المجموعات، وأنت تعطيها أسعارك.
لا توجد مجموعات بعد
يقرؤها العميل في حسابه
سيدفع هذا العميل سعر الجميع. هل تخرجه من المجموعة؟
لم نتمكن من قبول طلبك هذه المرة
نراجع بيانات نشاطك ونجيبك هنا.
ماذا تشتري، وكم تقريبًا؟
إعدادات المجموعة
مشتريات المجموعات
ما كتبوه
طلبات الانضمام
مجموعات الجملة
أسعار الجملة
أسعار الجملة متوقفة. يمكنك تجهيز كل شيء، ولا يشتري بها أحد بعد. زر التشغيل هنا:
اكتب اسمًا أو هاتفًا أو رقمًا
اكتب سعرًا في الأعلى، أو ارفع أسعارًا كثيرة في جدول.
سجّل السعر
أنت تشتري بأسعار الجملة
يمكنك أن تطلب مرة أخرى ببيانات أخرى.
ترى سعرك عند كل منتج له سعر خاص.
نشاطك
أسعارك
وصلنا طلبك
أُرسل طلبك. ستقرأ الجواب هنا.
يجب أن يكون السعر أكبر من صفر.
اختر بلد المجموعة.
لا يوجد عميل بهذه البيانات.
حُفظ. ولا يتغير أي طلب سابق.
سبق أن أجاب أحد عن هذا الطلب.
في هذه المجموعة أعضاء. انقلهم أولًا أو أوقف المجموعة.
يقرأ العميل الجواب في حسابه.
لا يوجد سعر في السطر، ولا سعر سابق ليُزال.
عدد القطع غير صحيح.
الجدول فارغ.
يشتري هذا العميل الآن بأسعار المجموعة.
هذا العميل في مجموعة بلد آخر، ولا يمكنك تغييرها.
عاد هذا العميل يدفع سعر الجميع.
لا يمكن قراءة هذا الملف كجدول.
هذه المجموعة تشتري في بلد غير بلد المنتج.
أسعار الجملة غير متاحة الآن.
أنت تشتري بأسعار الجملة بالفعل.
طلبك ينتظر الجواب.
أسعار الجملة
الصيدلية أو الصالون أو المحل الصغير يشتري بأسعار خاصة. تضع العملاء في مجموعات، ولا يرى هذه الأسعار أحد غيرهم.
سيدفع أعضاء المجموعات سعر الجميع حتى تعيد تشغيلها.
الكوبونات على بضاعة الجملة
يعمل الكوبون أيضًا على البضاعة التي تباع بسعر مجموعة.
أسعار جملة للبائعين
يمكن للبائعين أن يعطوا المجموعات سعرًا خاصًا لبضاعتهم.
جدول أسعار مجموعة الجملة
مفصولان
غير معروض للبيع
منتج واحد لعدة بائعين
حين يبيع عدة بائعين المنتج نفسه يراه العميل مرة واحدة ويختار البائع. ويبقى لكل بائع منتجه وسعره ومخزونه.
منتج واحد لعدة بائعين
يبيعه :sellers
من يبيع هذا المنتج
متوسط تقييمات المنتج عند كل هؤلاء البائعين
السعر مع التوصيل
من :amount
هذا العرض أمامك الآن
اختر هذا البائع
يظهر أولًا ما يمكن شراؤه الآن.
ثم يُحسب
أقل سعر مع التوصيل
أعلى تقييم للبائع
العرض الأقدم
السعر بعد الخصم، ومعه أقل تكلفة توصيل
متوسط ما كتبه العملاء عن منتجات البائع
المنتج الذي أُضيف إلى المتجر أولًا
لا يستطيع أي بائع أن يدفع مقابل ترتيبه.
أي عرض يظهر أولًا؟
يمكن شراؤه الآن
متوفر، ومتجر البائع مفتوح، ويباع في بلد العميل
قدّمه خطوة
يرى العملاء المنتج مرة واحدة ويختارون البائع
ابحث عن الباركود المتطابق الآن
ادمج منتجين
الميزة مطفأة: يرى العملاء كل عرض منتجًا مستقلًا
يمكنك دمج المنتجات الآن وتشغيل الميزة لاحقًا.
الاسم أو الباركود
بانتظار قرارك
غير مدموجة
لا شيء ينتظر قرارك
لا منتجات مدموجة بعد
لم يُرفض أي دمج
تصل إلى هنا تلقائيًا المنتجات التي لها الباركود نفسه والعلامة نفسها. ولا يُدمج شيء دون موافقتك.
تراهما جنبًا إلى جنب قبل الدمج
المنتج الأول
المنتج نفسه عند بائع آخر
قارن بينهما
راجعهما من جديد
اختر منتجين مختلفين
المنتجان الآن بانتظار القرار
لم نجد شيئًا جديدًا
منتجات جديدة للمراجعة: :pairs
دُمج المنتجان، ويراهما العميل منتجًا واحدًا
يبقى المنتجان منفصلين
عاد المنتج مستقلًا كما كان
رُتّبت العروض بالترتيب الجديد
الباركود مختلف
العلامة التجارية مختلفة
القسم مختلف
بطلب من بائع
من البحث أو من الإدارة
مطابقة الخيارات
لأحد المنتجين خيارات وليس للآخر أي خيار. تأكد من أنهما المنتج نفسه.
غير موجود عند هذا البائع
المنتج نفسه، ادمجهما
لا تدمجهما
سيقرأ البائع هذا السبب
يُحفظ السبب في سجل العمليات
باركود مختلف
افصله
فصل المنتج
يبقى المنتج وطلباته وتقييماته كما هي
منتجات يبيعها غيرك أيضًا
حين يتوفر المنتج عند عدة بائعين يراه العميل مرة واحدة ويختار البائع
أبيع هذا المنتج أيضًا
عروضك بجانب عروض غيرك
الترتيب :place من :sellers
عرضك يظهر أولًا
منتجك غير معروض للبيع الآن
نفدت كميتك، وعند غيرك كمية
متجرك مغلق الآن
عند غيرك سعر أقل مع التوصيل
بائع آخر تقييمه أعلى
كل شيء متساوٍ، والعرض الآخر أقدم
افصل منتجي
يرى العملاء منتجك مستقلًا من جديد، ولا يضيع منه شيء
لا منتج لك مدموج مع غيره بعد
أخبرنا أي منتجاتك يبيعها غيرك أيضًا
بانتظار القرار
دُمج
سحبتَ الطلب
فُصل
سحبت طلبك
أي هذه المنتجات هو نفسه؟
اختر منتجك أولًا
منتجك
لا باركود له، فابحث بالاسم
بلا باركود
هو نفسه
لا أحد غيرك يبيع منتجًا بهذا الباركود
ابحث بكلمة أخرى من الاسم
سنراجع طلبك، وتجد الرد هنا
فُصل هذا المنتج من قبل
سبق أن اتُّخذ قرار في هذا الطلب
أحد المنتجين لم يعد موجودًا
المنتجان مدموجان من قبل
كل منهما مدموج مع منتجات أخرى. افصل أحدهما أولًا.
المنتجان يباعان في بلدين مختلفين
المنتجان لبائع واحد
لهذا البائع عرض آخر للمنتج نفسه
منتجك مدموج مع غيره. افصله أولًا.
هذان المنتجان بانتظار القرار من قبل
مدموجة
مجاني
المدفوعات عبر البوابات
الأعمال الجارية والأخيرة
هذا الحساب متوقف
ما لديها لنا
ملفاتها
ما أبلغتنا به الشركة
لا يُطلب من الشركة شيء إلا عندما تضغط زرًا.
لم تعد في قائمتها
يرسله مدير حسابك لدى الشركة بصيغة CSV
اقرأها من الشركة
منتجات تمت مطابقتها
مطابقات للمراجعة
منتجات عدّتها الشركة
اقرأ المخزون
مطابقة منتج يدويًا
عندما يختلف رمز المنتج لديها عن رمزه لدينا
يُنشأ المنتج لديها دون أي كمية
أماكن تمت قراءتها
منتجات في قائمتها
مطابقات جديدة لمراجعتك
زيارة المندوب
مرة واحدة لكل مكان في اليوم
مكان الاستلام
شحنات تنتظر
لا يأتي مندوب بوسطة يوم الجمعة
من يسلّم الشحنات
اطلب المندوب
اقرأ أسماء أماكن الاستلام
تم طلب المندوب
اسأل عن حالتها
بانتظار تأكيد الشركة
مؤكدة
كشوف الشركة ورسومها
أنت تنقل الملفات بنفسك
لا يوجد ربط مع هذه الشركة. نزّل الشحنات المنتظرة، أدخلها لدى الشركة، ثم ارفع هنا ما تعطيك إياه.
نزّل الشحنات المنتظرة
شحنات بلا بوليصة
لتنزيل الملف، اجعل حجز الشحنات «محاكاة» في صفحة ما تفعله الشركة.
نزّل ملف Excel
في الملف أسماء العملاء وهواتفهم وعناوينهم. لا نحتفظ بنسخة منه، فاحذفه بعد استخدامه.
ارفع أرقام البوالص
رقم بوليصة الشركة أمام رقم كل شحنة.
ارفع حالات الشحنات
أين وصلت كل شحنة ومتى.
راجع الملف أولًا
نموذج فارغ
كلمات الحالة المقبولة
الملفات التي رفعتها
لم يُرفع أي ملف بعد
أسطر اعتُمدت
لم يُعتمد بعد
اعتُمد هذا الملف.
لم يتغير شيء بعد. راجع الأسطر ثم اعتمدها.
اعتمد الأسطر الجديدة
رقم الشحنة لدينا
نتيجة السطر
أرقام بوالص أو حالات شحنات تنقلها بنفسك
بانتظار مراجعتك
أُنشئ المنتج لدى الشركة
محتواه
عدد الشحنات
بضاعتها
البضاعة التي توردها
في قائمتها
دخلت المتجر
بانتظار الإدخال
تحتاج مراجعتك
اقرأ قائمتها
العودة إلى بضاعتها
كيف تدخل المتجر
تدخل متجر
لم يُحدَّد للحساب متجر يبيع فيه، لذلك لا يدخل منه شيء.
قراءة القائمة متوقفة
لم يُراجَع رد الشركة بعد
إدخال البضاعة إلى المتجر متوقف
متابعة المخزون متوقفة
القاعدة «:rule» تسأل عن «:fact»، والمتجر لا يسجل ذلك بعد.
المتجر لا يسجل هذا بعد.
لا يوجد ما يثبت أن :account تقبل هذه البضاعة: :kinds.
سجّل ما وافقت الشركة على نقله.
مندوبها
شحنات محجوزة تنتظر المندوب
إلغاء الزيارة لا يلغي أي شحنة.
طلب المندوب مغلق في هذا الحساب. افتحه من
لا توجد شحنات تنتظر. تظهر الشحنة هنا بعد حجزها.
تكون الشحنات جاهزة الساعة
يصل المندوب قبل الساعة
يغلق المكان الساعة
شحنات ارتفع سعرها قبل الإرسال
تنتظر هذه الشحنات موافقتك. لا يدفع العميل أي زيادة.
وافق على السعر الجديد
تغيّر السعر مرة أخرى. راجعه ثم وافق.
تمت الموافقة على السعر. افتح الشحنة وأرسلها.
لم تُطلب أي زيارة بعد
طُلب الإلغاء ولم تؤكده الشركة بعد
لم أجد الزيارة لدى الشركة
اضغط بعد أن تتأكد من حسابك لدى الشركة. إن كانت الزيارة قائمة فقد يأتي المندوب مرتين.
أعد الشحنات إلى الانتظار
تنتظر الشحنات زيارة جديدة
الشركة التي أوصلتها
ترجع البضاعة معها إن لم توجد قاعدة
غير محدد
الأقرب إلى العميل
الذي توجد فيه كل البضاعة
حسب الترتيب الذي أكتبه
هذا السوق غير موجود.
حدد مستودعًا واحدًا على الأقل.
أحد هذه المستودعات غير موجود.
لا يوجد مستودع فيه كل الكمية المطلوبة.
زوّد أحد المستودعات، أو أرسلها على دفعات.
:warehouse هو الوحيد الذي فيه كل الكمية المطلوبة.
لا يُعرف موقع العنوان.
لا يُعرف موقع :warehouse.
اكتب مدينة المستودع.
:warehouse هو الأقرب إلى العميل، على بعد نحو :kilometres كم.
عدة مستودعات على المسافة نفسها.
اكتب ترتيبًا للمستودعات.
كل البضاعة موجودة في :warehouse.
لا يوجد مستودع فيه كل البضاعة.
كل البضاعة موجودة في أكثر من مستودع.
ترتيب المستودعات لا يتضمن مستودعًا توجد فيه هذه البضاعة.
:warehouse هو الأول في ترتيبك الذي توجد فيه هذه البضاعة.
من أي مستودع تخرج البضاعة؟
لا يختار النظام مستودعًا.
يحتاج مدينة المستودع وعنوان العميل. إذا تساوت المسافة لا يختار النظام.
يخرج الطلب من مستودع واحد. إذا كانت البضاعة كلها في أكثر من مستودع لا يختار النظام.
يُؤخذ أول مستودع في ترتيبك فيه الكمية المطلوبة.
لا يوجد مستودع بعد.
اكتب رقم كل مستودع. الرقم 1 هو الأول. اترك الفراغ لما لا تريده.
يخص التغيير الطلبات الجديدة. الطلب السابق يبقى مع مستودعه.
لا يوجد عقد مكتوب مع هذه الشركة.
اكتب العقد وأسعاره.
لا يمكن حساب سعر في العقد: :part (:why).
لا يوجد في العقد سعر لـ: :part.
أسعار العقد مكتوبة بأكثر من عملة.
أكمل العقد أو بيانات البضاعة والعنوان.
لا يذكر العقد إن كانت الضريبة تُضاف إلى السعر.
اكتب ضريبة العقد، أو صفرًا إن لم توجد.
تكلفة تجهيز البضاعة غير معروفة.
تجهيز البضاعة
تقريب العقد
عدد السنتيمترات المكعبة المحسوبة كيلوغرامًا
اكتبه فقط إذا كانت الشركة تحسب الحجم إلى جانب الوزن.
يُقرَّب الوزن إلى الأعلى لأقرب (كغ)
يُقرَّب المبلغ إلى الأعلى لأقرب
الضريبة المضافة إلى الأسعار (%)
الفارغ يعني غير معروف. اكتب صفرًا إذا كانت الأسعار شاملة أو لا توجد ضريبة.
الأيام التي تعد بها الشركة
اتركه فارغًا إذا لم يذكره العقد.
يجب أن يكون هذا الرقم أكبر من صفر.
الضريبة فوق السعر
الوزن المحسوب
السعر صالح حتى
العقد، النسخة :number
التكلفة حسب العقد
ما طلبته الشركة فعلًا
لا شيء بعد
ينقص جزء من التكلفة.
كيف حُسب سعر العقد
أسعار الحساب
هذه أسعار الشركة كلها، وليست لهذا الحساب وحده.
اكتب أسعار هذا الحساب
أكثر من العقد، الفرق
أقل من العقد، الفرق
لا توجد شحنة يمكن وضعها في ملف الآن. سبب الانتظار مكتوب في صفحة كل شحنة.
شحنات في ملف تنتظر رقم البوليصة
ضاع الملف، أعطني إياه مرة أخرى
غير محدد
حسب قيمة البضاعة
حسب الوزن
بالتساوي بين الطرود
كله على الطرد الأول
مبالغ موقوفة
راجع صفحة البوابة واكتب ما يظهر فيها، ثم يوافق عليه شخص آخر.
المبلغ يخص هذا الطلب
المبلغ لا يخص هذا الطلب
ما يثبت ذلك
بانتظار شخص آخر
انسخ الرقم والمبلغ والعملة من صفحة البوابة. يجب أن تطابق الطلب.
يمكن بعدها دفع الطلب مرة أخرى. لا يُعاد أي مبلغ من هنا.
إرسال للموافقة
لا توجد مبالغ موقوفة
تظهر هنا المبالغ التي لا تطابق دفعتها
تم التسجيل. لا يتغير شيء قبل الموافقة.
يمكن دفع الطلب مرة أخرى
تم تأكيد الدفعة وأصبح الطلب مدفوعًا
تم تأكيد الدفعة، لكن لم يكتمل بها طلب. ستجدها في قائمة المدفوعات التي تحتاج مراجعة.
لم تعد هذه الدفعة موقوفة
مبلغ الدفع التجريبي لا يسدد أي طلب
وصل من البوابة جديد بعد الكتابة. راجعها مرة أخرى.
سبق أن كتب أحدهم عن هذه الدفعة، وهي بانتظار الموافقة
هذا الرقم يخص دفعة أخرى
العملة لا تطابق عملة الطلب
المبلغ لا يطابق مبلغ الطلب
اكتب رقم الدفعة لدى البوابة
أعطت البوابة هذه الدفعة رقمًا آخر
أكد شخصان أن المبلغ لا يخص هذه الدفعة
لم تذكر البوابة المبلغ أو العملة التي استلمتها
ذكرت البوابة مبلغًا آخر
ذكرت البوابة عملة أخرى
أحدهما تجريبي: المبلغ أو الدفعة
وصل المبلغ إلى حساب تاجر آخر
ذكرت البوابة دفعة أخرى
عملة هذا الجهاز ووحدته غير مسجلتين كما يتطلب المزوّد
هذه البوابة لا تذكر العملة أبدًا. تنتظر كل دفعة تأكيد شخصين، إلا إذا اخترت أدناه أن المقصود هو عملة هذا العقد الوحيدة.
اعتبار عملة هذا العقد هي المقصودة لدى البوابة
يمكن اختيار ذلك فقط عندما يقبل العقد عملة واحدة، ولهذه العملة
راجعت البوابة وأوافق
حساب العميل
البنك يظهر هذا التحويل بعملة أخرى.
حركات البنك محفوظة في صفحة البنك. حدد هناك أي حركة هي هذا التحويل.
نقد سلّمته شركة الشحن
كشوف هذه الشركة تُرفع في صفحة حسابها، ونقدها يُتابع هناك.
كشوف هذا الحساب تُقرأ في صفحة شركة الشحن نفسها، لذلك لا تُستلم هنا.
طلب من أكثر من مكان
أي مستودع يرسل، وكيف يُوزَّع سعر التوصيل
كيف يُوزَّع سعر التوصيل على الطرود؟
يدفع العميل سعرًا واحدًا، ولا يتغير ما يدفعه. التوزيع لحساباتك فقط. الطلبات السابقة تبقى كما هي.
يبقى سعر كل طرد غير معروف.
الطرد الأغلى يحمل جزءًا أكبر.
الطرد الأثقل يحمل جزءًا أكبر. يحتاج وزن كل منتج.
لكل طرد الجزء نفسه.
الطرود الأخرى بلا سعر توصيل.
حتى لو بقي متجر بلا طريقة دفع
التخزين الذي لا يخص شحنة بعينها
يغيّر ما يعرضه التقرير فقط، ولا يُسجَّل به شيء في الحسابات.
لا يُوزَّع، ويظهر مبلغًا واحدًا
بالتساوي على شحنات الشهر
على البضاعة، بعدد القطع وأيام بقائها في المخزن
لم يُقرَّر بعد كيف يُوزَّع التخزين
لم تخرج أي شحنة في ذلك الشهر
لم تُقرأ كميات البضاعة في ذلك الشهر
نصيب هذه الشحنات من التخزين
اسم المكان
الشخص المسؤول
اسم الشركة على البوليصة
تكملة العنوان
المحافظة أو المنطقة
الرمز البريدي
الطرود جاهزة من الساعة
آخر وقت لوصول المندوب
يغلق المكان الساعة
تخرج منه الطرود الآن
جهة أخرى تغلّف الطرود فيه
ويقبل بوليصتنا
ما تحتاجه منا
كل ما تحتاجه مكتوب
هذا ما ينقص
لا تبدأ الشركة بالشحن حتى تختار عملها والدول التي تشحن إليها.
رموز العقد
اكتبها كما أعطتك الشركة، حرفًا بحرف. اترك الفراغ لما لا تعرفه.
مكان تخرج منه الطرود
من أين تخرج طرودها
يُكتب هذا العنوان على البوليصة، ويأتي المندوب في هذه الساعات.
يُعرف بهذا المكان من أي دولة يخرج الطرد. اتفق مع الشركة على الاستلام بنفسك.
يأتي المندوب بين
مستودعنا فيه
لم يُربط بمستودع من مستودعاتك.
اربطه برمزه
أضف مكانًا
الخدمة والدفع
البوليصة
رقم الحساب
رمز الفرع (Entity)
عنوان نظام التجربة
بداية أرقامنا عندها
مجموعة الخدمة
نوع الخدمة
نوع خدمة الإرجاع
طريقة دفع الشحن
خيارات الدفع
رمز الدفع عند الاستلام
نوع جهة الاتصال
رقم نمط الخدمة
وحدة الوزن
وحدة الطول
وحدة الحجم
القاسم في الوزن الحجمي
نوع الطرود في طلب المندوب
رقم نموذج البوليصة
نوع ملف البوليصة
معنى رموز التتبع عندها
الرمز غير المكتوب هنا لا يغيّر حالة أي طرد. لحذف رمز أفرغ خانته.
رمز الشركة
معناه
ليس هذا عنوان تجربة من أرامكس
لا يمكن طلب المندوب من هنا قبل كتابة ساعات المكان.
الناقص
هذا المبلغ موجود في محفظة العميل، لذلك لا يُرسل مرة أخرى. اسحبه من المحفظة أولًا إن كان يجب أن يعود بطريقة أخرى.
لم يُرسل شيء. سيتجاوز المجموع ما دُفع، لأن جزءًا منه مسجل أنه أُعيد بطريقة أخرى. افتح النموذج مرة أخرى وعلّم على ما لم يُسلَّم.
علّم على المبلغ الذي لم يُسلَّم
مسجل أنه سُلِّم يدويًا
كيف عرفت أنه لم يُسلَّم
يُحفظ اسمك وهذا النص، ويُعلَّم السجل بأنه لم يُسلَّم
لم يثبت بعد أن هذا الحساب يسلّم ما يحصّله من نقد.
أثبت عمل «النقد عند الباب» لهذا الحساب ثم أعطه إياه.
يجيب عنه إثبات «النقد عند الباب» في صفحة عمل الحساب. لا يُكتب هنا.
مندوبنا، برمزه عند الشركة
العقد يقول إن المتجر يرسل شركة التوصيل بنفسه.
رقم بوليصتنا
حجم الطرد
لم يُذكر
متوسط
ضخم وخفيف
ضخم وثقيل
هل يفتحه العميل قبل الاستلام؟
ملاحظة للمندوب
يقرؤها من يوصل الطرد. لا تكتب فيها ما لا يجب أن يعرفه.
أخبر الشركة عن هذا الطرد
يذهب مع الحجز. لا تُسأل أي شركة الآن.
اصنع شحنته وأخبر الشركة عنها
تنتظر الشحنة حتى تطلقها أنت. لا يخرج شيء الآن.
اصنع الشحنة
صُنعت الشحنة وهي تنتظر الإطلاق
لهذا الطرد شحنة بالفعل، أو لا تُصنع شحنته هنا.
رسم التخزين ومن يحمله
لم تحاسب الشركة على تخزين هذا الشهر ولا الماضي.
حُسبت عن الشهر
حُسبت حتى اليوم
أيام العدّ: :count
يظهر مبلغًا واحدًا، والسبب
اختر كيف يُقسم التخزين
ومن يحمله غيرها
حُجز عندها
تابع طردًا حجزته في لوحة الشركة
نسأل الشركة عن الرقم أولًا، ولا نحجز طردًا ثانيًا.
اعرض بضاعته
لا يوجد طلب بهذا الرقم في متجر هذا الحساب.
كل ما في هذا الطلب له طرد.
اكتب كم قطعة في الطرد.
نتابع الطرد من الآن.
طلبات ينقصها رمز الشركة
تجد الرمز في لوحة فلكستوك. لا تُطبع بوليصة ولا يُطلب إرجاع من دونه.
رمزه عند الشركة
تحقق منه واحفظه
الشركة تعرف هذا الرمز، وقد حُفظ.
اختر بيدك من يعيد البضاعة
اختيارك يسبق القواعد. لا نطلب شيئًا من أي شركة الآن.
من يعيد البضاعة؟
مطلوب عندما تختار شركة
إرجاع أم استبدال؟
```

`resources/lang/sy/new-messages.php`

```php
شبكة غير متماثلة، بلاطة كبيرة بجانب أخرى أصغر
حدّ أدنى فوق مدة إرجاع القسم، القيمة صفر تترك مدة الإرجاع كما هي
صف من المنتجات، اختر المصدر (الجديد، الأكثر مبيعًا، قسم)
مهملة، الذاكرة المؤقتة ممتلئة
كل ما هنا مُنقّح قبل عرضه، أثر الاستدعاء مكان شائع لتسرّب المفاتيح
كل تغيير يحمل الرصيد الناتج عنه، يُقرأ السجل دون إعادة تشغيله.
عرض شرائح بعرض الشاشة، أضف شريحة لكل حملة
حجم ما تفحصه المنصة في المرور الواحد، ارفعها مع نمو السوق
صورة في جهة ونص في الأخرى، مظهر تحريري
تغيّر السعر من :from إلى :to، بنسبة :percent%، عبر :source.
المراقبة: تعديل الإعدادات
المراقبة: قراءة السجلات
المراقبة: عرض اللوحات
المراقبة: عرض الأخطاء والتتبّعات
المراقبة: عرض البنية التحتية
المراقبة: عرض الأمان
لا شيء لفعله، قد تكون الحادثة في تلك الحالة أصلًا.
لم تُسوَّ بعد، هذا ما ستكون عليه.
عرض فلاش واحد فقط يمكن تفعيله، اختر عرضًا هنا لإظهار عرض مختلف
في وضع العملة الواحدة لا تُطبَّق أسعار الصرف في أي مكان، حتى حيث تكون مخزّنة
اختياري، تظهر في شريط التصنيفات الفرعية على المتجر
«اطلب خلال كذا ليُشحن اليوم»، عد تنازلي حتى وقت الإغلاق
اختر منتجين على الأقل، تُضاف إلى السلة معًا
البحث غير متاح، أعد المحاولة
أُلغي التحديد، تغيّرت الفلاتر
بعض النقاط لا تُرسَل مهما كانت الإعدادات: المال والهوية والحذف. هذه القائمة غير قابلة للضبط عمدًا
وضع الاختبار، لا ينتقل أي مال
لم تعد هذه المهمة في قائمة الفاشلة، ربما عالجها شخص آخر.
لم تستجب خدمة العمليات. شاشات الطلبات والمخزون غير متأثرة، هذه الصفحة تجمّعها فقط.
حجز المنصة ضد استيلاء الحسابات، مدّته ما يعيد فريق المخاطر ضبطه بعد أي حادثة
سيطابق هذا :matched منتجًا، وهو أكثر من :cap المسموح بها في التشغيلة، لن يُطبَّق أي شيء.
القيمة الدقيقة التي تتوقعها واجهة التنفيذ للدفع عند الاستلام. غير موثّقة، انسخها من LogesTechs. تبقى طلبات الدفع عند الاستلام معلّقة ما دام الحقل فارغًا.
لا توجد مخططات للاستجابات، يجب التحقق من ربط الحقول مقابل استجابات حقيقية
مورّد دروب شيبينغ، تشحنه M5AZN إلى عميلك.
مستودع تورود بوينت، يحتفظ بمخزونك ويجهّز المنتج ويشحنه.
بانتظار تأكيد الحجز
متوقف، لا يوجد أي اتصال خارجي
قراءة فقط، أي تسجيل دخول وقراءات؛ لا يُكتب أي شيء لدى المزوّد
مباشر، الكتابة لدى المزوّدين مسموحة (تحكمها مفاتيح المزوّد)
مورّد دروب شيبينغ، يشحن إلى عميلك من مخزونه.
مستودع تنفيذ، يحتفظ بمخزونك ويجهّز الطلبات ويشحنها.
للعرض فقط، لا يُعلّم الطلب كمُسلَّم أبدًا
تم إنشاء سرّ ويب هوك، انسخ الروابط الآن
لم يُمكن الوصول إلى الكتالوج، فلا شيء معروف في الاتجاهين. لا يعني هذا أنه فارغ
ماي فاتورة: السعودية
غير مربوط، فلا يُرحَّل عنه شيء، والرفض يسمّيه.
محفوظ، اتركه فارغًا للإبقاء عليه
لا يوجد بانر مرتبط، استخدم الصورة بالأسفل
عدم تحديد شيء يعني كل الواجهات، استخدم هذا فقط لإخفاء قسم عن تطبيق واحد
مخفي، الصفحة الرئيسية المركّبة استبدلت موضعه
لم تختر قسم منتجات بعد، اختر واحدًا ليظهر هذا الجزء.
لم تختر بائعًا بعد، اختر واحدًا ليظهر هذا القسم.
غير منشور، لن يظهر
من فعل ماذا، لأي سجلّ، ومتى، إضافة فقط
ماذا يعمل
تأخّر الطابور، لا يجري قياسه
زمن ريديس، لا يجري قياسه
شهادة TLS، لا يجري قياسه
أطفئه
العملة الجديدة أم القديمة
العملة الجديدة تحمل رمز القديمة نفسه. حدّد بأيهما كُتبت الأسعار، وبأيهما تحسب كل شركة دفع وشحن. لا يُحوَّل أي مبلغ.
الجميع يحسب بالعملة نفسها
لا يبدأ البيع هنا حتى يحسب الجميع بالعملة نفسها
الأسعار وتكاليف الشحن والحدود
حُفظ الاختيار، ولم يتغير أي مبلغ.
مطلوب دائمًا
فقط إذا احتاجته وسيلة الدفع
غير مطلوب
يُتحقق منه قبل إرسال الطلب أو بدء الدفع. ولا يُسأل عنه من حُفظ بريده من قبل.
هل هو مطلوب؟
لم يُحدَّد: كما كان من قبل
حُفظت قاعدة البريد الإلكتروني
اكتب بريدك الإلكتروني للمتابعة
البريد الإلكتروني غير صحيح. راجعه وحاول مرة أخرى.
لسوق آخر المسار نفسه
محامٍ في ذلك البلد
مستشار ضريبي في ذلك البلد
من له صلاحية اعتماد النصوص القانونية
المدير المالي
مدير العمليات
مدير المتجر
المدير التقني
يختلف عن المسودة ويبقى كما كُتب
مسودات أسواق جديدة
كل مبلغ بعملة هذا السوق، ولا يُحوَّل من عملة أخرى.
كل ما في المسودات موجود، ولا شيء يُضاف.
محافظات / مدن ستُضاف
جهّزه شخص أو فتحه أو أوقفه، فلا تغيّر المسودة فيه شيئًا.
أُخرج هذا السوق من الخدمة، والمسودة لا تعيده.
يمكن اختيار محافظاته ومدنه من قائمة
أضف المسودات
شحن مجاني ابتداءً من
أكبر شحن للمحفظة
أصغر شحن للمحفظة
أقل طلب
أماكن العنوان
كسور العملة
اللغة الأولى
الأسماء بكل لغة
أرقام الهاتف
الرمز البريدي
المنطقة الزمنية
لا شركة ولا ضريبة ولا سعر ولا سعر صرف ولا تكلفة شحن ولا حساب دفع. يُدخل كلًّا منها صاحب القرار فيه من صفحة إعداد السوق.
لم يُحدَّد بعد، فلا يوجد
راجع ما سيُضاف وما سيبقى قبل الحفظ. لا يُفتح أي سوق من هنا.
رموز الدخول تُرسل من حساب رسائل خاص به
أقل طلب والشحن المجاني والحدود
يبقى كما هو
عنوان استلام المرتجعات متفق عليه
مبلغ الشحن المجاني محدد
حُفظت مبالغ السوق
إعدادات الخادم تعرّفه مسبقًا
شركة الشحن حددت المدن التي تصلها وعدد الأيام
أُضيفت المسودات، ولم يُفتح أي سوق.
سجل الأسواق متوقف. فعّل البيع في عدة دول أولًا.
أقل طلب بعملته محدد
لا يستطيع النظام التحقق منه، فاسأل عنه
ما لا تتضمنه المسودة
سيُملأ الناقص
سيُضاف كمسودة
صاحب القرار
قرارات أخرى مطلوبة
يمكن فتح السوق بدونها، لكن يلزم من يقررها.
سيُملأ
جلب ما تغيّر في Odoo
إبلاغ Odoo بما حدث في المتجر
تحرير القطع التي حجزها Odoo لعمليات دفع انتهت
البحث عن مبيعات لم يُبلَّغ بها Odoo
قراءة الرفوف التي يعدّها Odoo
يُسأل Paymob عن الدفعة بهذا المفتاح. لا يُعرض المفتاح المحفوظ أبدًا، وترك الحقل فارغًا يبقيه كما هو
مفتاح API
مقارنة المتجر مع Odoo لكل شركة
البحث عن مبالغ لم تصل إلى Odoo
تحديد ضريبة ما بيع
كتابة مسودات المصروفات المتكررة
العناوين ومطابقة الشحن
ماذا تسمّي كل شركة شحن مدننا، والحالات القليلة التي تحتاج قرارك
دولة بهذا الحجم تُقارن بالأمر geography:compare
الدولة تبقى دولة
يمكن للعميل اختيار مكان من هذا المستوى
إذا لم يذكر المصدر العالمي أماكن مستوى ما، فملف منك يكمله
رفع ملف
تحدد معنى كل عمود وترى النتيجة قبل أن يتغير أي شيء
الاسم يحتاج إلى حروف، 200 على الأكثر
اكتب اسمًا أو رقم المكان
لا يمكن أن يتبع المكان نفسه
حدد هل المكان مشكوك فيه أم لم يعد مسكونًا
المكان يتبع مكانًا من مستوى أكبر
وجود المكان في الدليل لا يفتح سوقًا ولا شحنًا
أضف مكانًا هنا
أضف منطقة
أضف ترجمة أو اسمًا آخر
أضف الاسم
أضف المكان
رابط المصدر
كل الدول
حسب مستويات الدولة
العودة إلى البداية
العودة إلى المستويات الأصلية
ستُلغى المستويات التي كتبتها لهذه الدولة وتعود الأصلية. هل تتابع؟
استورد الأماكن
أعد المكان
سيعود المكان إلى الاستخدام والعرض. هل تتابع؟
استيراد العالم
ستُنزّل ملفات العالم كله وتدخل كل دولة وحدها. الدولة التي ستفقد أماكن كثيرة تنتظر قرارك. وما عدّلته بيدك يبقى. هل تتابع؟
تحديث الدولة
حسب المستوى
رمز الاتصال
قارن بينهما
استكمال المستويات الناقصة
يجلب الدول التي لم تُستورد، والقديمة التي ينقصها مستوى
تصحيح الاسم
الدول المستوردة
الدول المنتهية
دول ينقصها مستوى
الدول المجهزة
الدول التي تبيع فيها
هذه الأرقام تعني ما يذكره المصدر، لا أن كل أحياء الدولة موجودة
دليل الأماكن
كل دولة حتى قراها وأحيائها
يحتفظ المكان برقمه وعناوينه. وما تحدده ينتقل إلى الجديد.
قسّمه إلى مكانين
نزّل جدولًا فارغًا
الفارغ يعني اليوم
أول أسطر الملف
شكل الرمز البريدي
من أي يوم
استعادة الإصدار السابق
ستعود الدولة إلى الإصدار السابق. أرقام الأماكن تبقى، وما عدّلته بيدك يبقى. هل تتابع؟
راجعته وهو صحيح
الاستيراد والتغطية
ما في الدليل من كل دولة، وكيف يزيد
في العنوان
مشكوك فيه
هو نفسه مكان آخر
الترخيص يسمح لمتاجر أخرى باستخدامه
عناوينه تذهب إلى
احفظ المستوى
احفظ المستويات
ستتغير فورًا الأماكن التي يختارها العملاء في هذه الدولة. هل تتابع؟
احفظ الاسم
احفظ الموقع
انقله هناك
انقله تحت مكان آخر
المستوى والموقع على الخريطة
المستوى
مستويات العنوان
ماذا يسمّي الناس كل مستوى، وأيها يُطلب في العنوان
تغيّر شيء هنا في هذه الأثناء. راجع ما يرتبط بالمكان ثم أعد المحاولة.
راجعه شخص
أنشئ المكان الجديد
هل يختاره العميل
اختر مكانًا آخر مستخدمًا في الدولة نفسها
يبقى هذا الرقم للطلبات القديمة ويقود إلى المكان الباقي
لن يُعرض هذا المكان بعد الآن، وستقود عناوينه إلى الآخر. يمكنك إعادته. هل تتابع؟
ادمج المكانين
اسم المكان الجديد
لا يستخدمه أي عنوان محفوظ ولا شركة شحن بعد
كما يُكتب محليًا
لم يعد المصدر يذكره
لا يوجد مكان بهذا الاسم
جرّب كتابة أخرى، أو ابحث في الدولة كلها
لم يُقرأ أي سطر في الملف كمكان
لم يغيّره أحد بعد
لم يعد أحد يسكنه
لا مصدر موثوق يذكر كم عددها
لم تُستورد بعد
ليس في الملف
لا يُعرض للعملاء
غير مستخدم
يُقرأ الملف أولًا. لا يتغير شيء حتى تنشره.
لا شيء تحت هذا المكان بعد
أضف مكانًا هنا أو ارفع ملفًا بالأماكن
عن الملف كله
أقدم من نصف سنة
بأي شروط تستخدمه، مثل CC BY 4.0
حدد العمود الذي فيه الاسم
العمود الواحد له معنى واحد
يُقسّم المكان المستخدم فقط
افتح المكان
عدد السكان
المكان الذي يتبعه
الأماكن
مكان في الدليل
لم يعد مذكورًا
مُستبعد
أماكن تحته
الرموز البريدية
انشر
ستدخل الأماكن المعروضة هنا إلى الدليل. يمكنك استعادة الإصدار السابق. هل تتابع؟
أوقف المكان
لن يُعرض بعد الآن. العناوين والطلبات القديمة تحتفظ به، ويمكنك إعادته.
لن يستطيع العملاء اختيار هذا المكان. هل تتابع؟
اقرأ الملف
الإصدارات
ابحث عن دولة
ابحث بأي اسم
ابحث في
اعرض التالي
ملف JSON بهذا الحجم يحتاج كائنًا واحدًا في كل سطر
يتوقف العمل بعد الدولة الحالية. يمكنك استئنافه. هل تتابع؟
أوقف استخدام هذا الاسم
تعذّرت قراءة الملف المضغوط
يجب أن يحتوي الملف المضغوط على جدول واحد فقط
الملف المضغوط يحتوي على ملفات كثيرة جدًا
لا يمكن أن يكون يوم الدمج في المستقبل
الدليل ما زال فارغًا
استورد العالم مرة واحدة لتظهر الدول هنا
تعذّر حفظ الملف. حاول مرة أخرى.
يجب أن يكون ملف JSON قائمة كائنات
الملف فارغ
الملف كبير جدًا
الملف كبير جدًا بعد فك الضغط
هذه أولها
يجب أن يسمّي السطر الأول الأعمدة
احفظ الملف بترميز UTF-8 ثم ارفعه مرة أخرى
حُفظت مستويات الدولة
الاسم الذي يستخدمه أهله
يجب أن يكون المكان الأعلى مستخدمًا وفي الدولة نفسها
المكان الذي يبقى
أُضيف المكان
تغيّر المكان
استخدم الاسم نفسه في المرة القادمة لتُحدَّث الأماكن نفسها
تعذّرت قراءة الجدول
المصدر لا يذكر أيًا منها
في الجدول أعمدة كثيرة جدًا
في الجدول أسطر كثيرة جدًا. قسّم الملف.
يبدأ العمل خلال دقيقة
تُستورد هذه الدولة الآن. حاول بعد دقائق.
لم يعد هذا الملف هنا. ارفعه مرة أخرى.
اكتب اللغة بحرفين، مثل ar
هذا النوع من الملفات لا يُقرأ هنا
لن يُعثر على المكان بهذا الاسم، حتى بعد الاستيراد القادم. هل تتابع؟
لم يعد هذا الاسم موجودًا
لا يمكن دمج هذا المكان مع ذاك
لا يمكن إيقاف هذا المكان
هذا المكان ليس في الدليل
هذه الإحداثيات غير ممكنة
ملف هذا الإصدار لم يعد على الخادم
تقدّم هذا العمل في هذه الأثناء. راجعه مرة أخرى.
حرفان، مثل ar أو en
ارفع الملف
شاهد أماكنها
ينتقل فقط ما يتبع هذا المكان مباشرة
ما ينتقل إلى المكان الجديد
ما يرتبط به
ما هو موجود من الدولة
نوع الاسم
يتبعه
ينتقل معه كل ما يتبعه
معنى الأعمدة
الفرق بين الإصدارين
مُستبعد من هذا الإصدار
يُستخدم حين لا يذكره السطر
مصدره
من أعدّ الملف
ماذا يقول كل عمود
كتبه المتجر
باسم عربي
باسم إنجليزي
برمز بريدي
معروض للعملاء
اسم مكرر في المكان نفسه
بلا إحداثيات
محافظة
مركز
مركز أصغر
أصغر تقسيم
نطاق
مدينة أو قرية
اختياري
لا يُطلب
ترجمة
بحروف أخرى
كتابة أخرى
اسم قديم
الاسم الدارج
مستخدم
لم يعد مسكونًا
مدموج
أُضيف اسم
أوقف اسم
صُحح الاسم
نُقل تحت مكان آخر
تغيّر المستوى
تغيّرت الإحداثيات
دُمج في مكان آخر
ضمّ مكانًا آخر
قُسّم
راجعه شخص
حدّثه استيراد
لم يعد المصدر يذكره
استيراد العالم
تحديث دولة
استكمال المستويات الناقصة
ملف مرفوع
استعادة الإصدار السابق
يبدأ بعد قليل
تنزيل وترتيب
قيد الإدخال
مقروء وغير منشور
مستخدم
استُبدل
ستختفي أماكن كثيرة. راجع الأرقام قبل النشر.
لا يوجد في الملف أماكن لهذه الدولة، فلن يتغير شيء
لم تدخل هذه الدولة. وما كان قبلها باقٍ. استأنف العمل.
دول لم تدخل:
لم يكتمل العمل. وما كان قبله باقٍ. استأنفه.
لا توجد دولة تحتاج إلى استكمال الآن
بلا اسم
دولة غير معروفة
مستوى غير معروف
إحداثيات غير ممكنة
المكان الأعلى غير موجود
أكثر من مكان أعلى يطابق
لم يُذكر المكان الأعلى
رقمنا غير معروف
الدولة ليست في الدليل بعد
السجل نفسه موجود في دولة أخرى
نقله المصدر وهو مستخدم
المكان المرتبط به لم يعد موجودًا
ليس مكانًا
أماكن يتبع بعضها بعضًا
الاطلاع على دليل الأماكن
تعديل الأماكن وأسمائها
استيراد الدول واستعادتها
ينفذ عمليات الاستيراد المطلوبة في دليل الأماكن
يبحث كل شهر عن أماكن أحدث
دليل الأماكن
كل الدول حتى القرى والأحياء، على خادمك. لا يفتح سوقًا ولا شحنًا.
أماكن أحدث كل شهر
ينزّل أماكن العالم مرة كل شهر ويُدخل ما تغيّر. الدولة التي ستفقد أماكن كثيرة تنتظر قرارك.
الرقم في المصدر
رقم المكان الأعلى
الرقم في هذا الدليل
رقم الأعلى في هذا الدليل
المستوى
الاسم العربي
الاسم الإنجليزي
أسماء أخرى
خط العرض
خط الطول
عدد السكان
الرموز البريدية
دليل العالم
الاستيراد والتغطية
شركات الشحن
المطابقة
تحتاج قراري
طلبات متأثرة
محاكاة
سجل القرارات
ينطبق هذا على
حساب حقيقي
حساب تجريبي
لم تُضف أي شركة شحن هنا بعد
اختر شركة شحن مربوطة ودولة، ثم تُقرأ قائمة مدنها في الخلفية.
اختر شركة شحن
أماكن تحتاج قرارًا
طلبات متوقفة بسببها
لا يوجد طلب ولا عنوان محفوظ يحتاج مكانًا هنا بعد، فلا يوجد ما يُقاس.
حُسم تلقائيًا
الأماكن المطلوبة
القراءة الأخيرة للقائمة لم تكتمل.
لم يُربط شيء ولم يُحذف شيء بسببها، وما زالت آخر قائمة كاملة مستخدمة. ستُعاد القراءة تلقائيًا.
عرض القراءة
لا شيء يحتاج قرارك
كل مكان يحتاجه طلب أو عنوان محفوظ تم حسمه.
قائمة هذه الشركة لم تكتمل بعد
لا تظهر الأسئلة إلا بعد قراءة قائمة كاملة مرة واحدة.
اتخذ القرار
قد يُقصد أكثر من مكان
غير موجود في قائمة الشركة
لا يوجد في قائمة الشركة شيء بهذا الاسم. ابحث فيها عن كتابة أخرى، أو حدّد أنها لا تخدم هذا المكان.
يتعارض مع رابط قائم أو مع منطقته
أُوقف الرابط لأن شيئًا تغيّر
رقمه لديهم
رقمه لدينا
لا يوجد، يُستخدم الاسم
يتبع
يوصلون إليه
نعم
لم يُذكر
آخر ظهور في القائمة
الاسم نفسه
الاسم مشابه فقط
المنطقة نفسها
المنطقة غير مذكورة
المنطقة غير معروفة
منطقة أخرى
الشركة لا تسمح باختيار هذا المكان
مربوط بمكان آخر لدينا
رُفض سابقًا
لكل طلب إلى هذا المكان، الآن ولاحقًا.
أسماء أخرى
غير مربوط بعد
القرار لا يرسل أي شحنة. الطلبات المنتظرة تعود إلى مسارها المعتاد بموافقاته.
تراجع عن آخر قرار
هل تريد التراجع عن آخر قرار لهذا المكان؟ سيعود ما كان قبله.
لا يوصلون إليه
هل تؤكد أن هذه الشركة لا توصل إلى هذا المكان؟
اسم آخر تستخدمه هذه الشركة له
احفظ الاسم
أماكننا
أماكن
ابحث في قائمة الشركة
الاسم أو الرقم
القائمة كاملة
افتح ما يتبعه
عرض المزيد
لا يوجد طلب متوقف بسبب مكان
إذا توقف طلب لأن الشركة لا تعرف مدينته، فسيظهر هنا.
بعد القرار تكمل هذه الطلبات طريقها وحدها، بالفحوص والموافقات المعتادة نفسها. لا تُرسل أي شحنة من هذه الصفحة.
طلبات يحلها قرار واحد
لم نتعرف على المدينة
المكتوب لا يطابق أي مدينة لدينا، أو يطابق أكثر من مدينة. صحّحه في عنوان الطلب.
يوصل إليه
لا يوصل إليه
يحتاج قرارًا
التغطية غير معروفة
غير مستخدم
تأخذ الاسم كما هو، فلا حاجة إلى ربط
أماكن مختلفة قُرئت
العدد الذي تعلنه الشركة
رُبطت يدويًا
تحتاج قرارًا
روابط موقوفة
متعارضة
لا يوصل إليها
تغطيتها غير معروفة
طلبات منتظرة
اقرأ القائمة الآن
أوقف الاستخدام
هل تريد إيقاف استخدام هذه القائمة؟ تبقى روابطها محفوظة إلى أن تعيد تشغيلها.
هل تريد استخدام هذه القائمة مجددًا بروابطها السابقة؟
استخدمها
لا توجد شركة مربوطة تقدّم قائمة أماكن
اربط شركة شحن أولًا. الشركة التي تأخذ اسم المدينة لا تحتاج شيئًا هنا.
يمكن إضافتها
الإضافة تقرأ قائمة الأماكن فقط. لا تفتح دولة ولا ترسل شيئًا.
إلى دولة
حرفان، إن كان ذلك مهمًا
كما يكتبها العميل
يعرض ما سيُرسل إلى كل شركة. لا يُرسل شيء ولا تُسأل أي شركة.
حسب الجدول الرسمي
الوحيد بهذا الاسم والمنطقة
حسب اسم آخر معتمد
الخاصية متوقفة
هذه الشركة غير مستخدمة هنا
تأخذ الاسم، فلا حاجة إلى ربط
ليس من أماكن هذه الدولة في قائمتنا
الشركة تحتاج المدينة لا المنطقة فقط
غير مربوط بعد
ينتظر قرارًا
قررتم أنهم لا يوصلون إليه
الشركة تقول إنها لا توصل إليه
لا تذكر الشركة إن كانت توصل إليه
لم تعد الشركة تذكره في قائمتها
لم تعد الشركة تسمح باختياره
أعطته الشركة رقمًا آخر
الرقم صار لمكان آخر
نُقل إلى منطقة أخرى
استُبدل الحساب بحساب آخر
لم يُتخذ أي قرار بعد
شركة الشحن
أُضيف اسم آخر
تغيّر الحساب فأُوقفت روابطه
أُضيفت شركة
أُوقف استخدام شركة
رُبط تلقائيًا
أُوقف رابط
تم التراجع عن قرار
اعتُمد رابط
رُفض رابط
أُلغي استخدام رابط
حُدد أنه لا يوصل إليه
أُضيفت، وستُقرأ قائمتها في الخلفية.
أُوقف استخدامها، وروابطها محفوظة.
تُقرأ القائمة في الخلفية، عادةً خلال دقائق.
حُفظ قرارك
اتخذ شخص آخر قرارًا لهذا المكان بعد أن فتحت الصفحة. راجعه مجددًا قبل أن تقرر.
لا يوجد قرار للتراجع عنه
لا يوصل إليه
هذه الشركة لا توصل إلى هناك
توقفت في المنتصف
لا تذكر الشركة شيئًا
تُقرأ الآن
لم تتأكد نهاية القائمة
القائمة أطول من الحد المسموح لقراءتها
وصلت الصفحة نفسها مرتين
لم تنتهِ القراءة في الوقت المحدد
تغيّر العدد المعلن أثناء القراءة
وصلت أماكن أقل من العدد المعلن
رقم واحد لمكانين
القائمة أقصر بكثير من السابق
العناوين ومطابقة الشحن
تُربط مدن كل شركة شحن بمدننا تلقائيًا حيث يكون الأمر مؤكدًا، ولا تُسأل إلا عن الباقي، مرة واحدة لكل مكان
قراءة مدن شركات الشحن
الإمارة
المحافظة
البلدية
الولاية
المنطقة السكنية
المركز أو المدينة
المنطقة أو المدينة
تعذّر تحميل القائمة. تحقق من اتصالك.
لم نجد مكانًا بهذا الاسم.
قائمة هذا المكان ليست جاهزة بعد. اكتب الاسم بنفسك.
لا يوجد ما تختاره هنا بعد هذا.
عرض أماكن أخرى
اختر الخانة التي قبلها أولًا
لم يعد هذا المكان متاحًا. اختر مكانًا آخر.
اختر المدينة التي تتبعها منطقتك، واكتب اسم المنطقة في خانة الحي.
اكتب اسم مدينتك أو منطقتك في خانتها.
الرمز البريدي في هذا البلد له شكل آخر. تأكد منه.
ابحث عن مدينتك أو منطقتك
اكتب اسمها بالعربية أو الإنجليزية
منطقتي ليست في القائمة
اسم المنطقة الناقصة
أخبر المتجر أنها ناقصة
شكرًا لك. سجّلنا الاسم وسنراجعه.
اكتب اسم المكان فقط، بلا أرقام ولا شارع.
هذا المكان ليس في البلد المختار. اختره من جديد.
لا نستطيع تأكيد التوصيل إلى هذه المنطقة بعد. لم يُخصم منك أي مبلغ. اختر عنوانًا آخر أو تواصل معنا.
لا نعرف هل يوصّل الناقل إلى هذا العنوان. لم يُخصم منك أي مبلغ. راجع المدينة أو اختر عنوانًا آخر أو تواصل معنا.
هذا الطلب أثقل مما يقبله الناقل في شحنة واحدة. لم يُخصم منك أي مبلغ. اطلب عددًا أقل أو تواصل معنا.
بلدان ليس لنا فيها متجر
البلد الذي لا متجر لنا فيه يُسعَّر بعملة المتجر المرسِل
ما يستطيعه العنوان
لكل قدرة مفتاحها الخاص، وكلها تبدأ مغلقة.
المتجر الذي مفتاحه مغلق يعمل كما كان من قبل.
اطلب العنوان كما هو في بلده
يختار العميل البلد أولًا ثم مناطقه ومدنه، مع بحث سريع.
التوصيل إلى بلد ليس لنا فيه متجر
يتيح لك فتح مسار إلى بلد كهذا من صفحات الشحن. تشغيله وحده لا يفتح أي مسار.
اسمح للعملاء بذكر منطقة ناقصة
يُحفظ اسم المكان فقط، ولا يُحفظ من كتبه.
تأكد أن شركة الشحن تصل إلى العنوان قبل الدفع
لا يُخصم شيء إن تعذر تأكيد التوصيل إلى المكان، ويُعاد التأكد قبل إرسال الطرد.
ينتظر تشغيل وضع العنوان
ينتظر تشغيل نموذج عنوان البلد
حُفظت المفاتيح.
أماكن لم يجدها العملاء
انظر إلى الاسم ثم أضفه إلى القوائم أو ارفضه. وضع العلامة هنا لا يغيّر أي قائمة.
بانتظار النظر
أُضيف إلى القوائم
أعد النظر فيه
أضفته
حُفظ قرارك.
لا أسماء هنا
عندما لا يجد عميل منطقته ويذكرها، تظهر هنا.
يقع في
مرات ذكره
يجري تجديد الاتصال مع أوتو. حاول بعد دقيقة
لم يُحفظ رمز التجديد لحساب أوتو هذا بعد
لم تقبل أوتو رمز التجديد لهذا الحساب
تغيّر الحساب أثناء تسجيل الدخول. حاول مرة أخرى
باقة هذا الحساب في أوتو لا تشمل هذه الخدمة
طلبت أوتو تقليل عدد الطلبات. سنسألها مرة أخرى بعد قليل
هذه الخدمة مغلقة في حساب أوتو
أوتو لا ترد الآن
أوتو تعرف هذا الحساب وترد عليه
فعلي
قراءة بيانات الحساب
قراءة المستودعات والعلامات وشركات التوصيل والطلبات من أوتو
ربط المدن
قراءة مدن أوتو والأماكن التي توصل إليها شركاتها
طلب الأسعار
السؤال عن تكلفة كل شركة وموعد توصيلها
إرسال الطلبات
تسجيل طلب المتجر لدى أوتو
حجز الشحنات
طلب شركة توصيل لتستلم وتوصل. لهذا تكلفة
طباعة البوالص
جلب بوليصة شحنة محجوزة من قبل
متابعة الشحنات
السؤال عن مكان الشحنة وقراءة إشعارات أوتو
الإلغاء
طلب إلغاء شحنة أو طلب من أوتو
طلب استلام البضاعة من العميل
بضاعة محفوظة في مستودع تديره أوتو
كتابة المخزون
تغيير الكميات المسجلة لدى أوتو
قراءة المبالغ المحصلة
قراءة ما حُصّل وما خُصم وما حُوّل
ما زالت هناك شحنة قائمة لهذا الطلب في OTO، لذلك لم تُحجز شحنة ثانية
مدينة هذا العنوان غير مربوطة بمدينة في OTO. اخترها من القائمة
بلد صنع هذا المنتج غير مسجل
الشحنة إلى بلد آخر تحتاج إلى وصف البضاعة وقيمتها وعملة القيمة
لم يعطِ OTO سعرًا لهذه الشحنة
لا توجد شركة توصيل من الشركات المسموحة تستطيع أخذ هذه الشحنة
الدفع عند الاستلام غير ممكن لشحنة إلى بلد آخر
لا يوجد سعر متغير ينتظر موافقتك هنا
لا توجد قاعدة تسمح بشركة توصيل لهذه الشحنة بعد
لم يبق في هذه الشحنة ما يمكن إرجاعه
كل ما ترسله أنت من هذا الطلب موجود بالفعل في شحنة
لا يمكن إرجاع شحنة قبل تسليمها
لا يمكن استبدال شحنة إلا إذا سُلّمت أو عادت أو كانت تحتاج إلى متابعة
هذا الحساب في وضع التجربة فقط، لذلك لم يُرسل شيء إلى OTO
تغيّر الطلب في هذه الأثناء. راجعه مرة أخرى قبل الإرسال
هذا الطلب غير جاهز للإرسال: راجع حالته ودفعته
مكان الاستلام هذا غير مستخدم
ارتفع سعر شركة التوصيل قبل إرسال الشحنة. اقبل السعر الجديد أو اختر شركة أخرى. لا يدفع العميل شيئًا إضافيًا
هذا الطلب منتهٍ بالفعل
البيع من نقطة البيع لا يُشحن
هذا الطلب عند شركة توصيل أخرى بالفعل
هذا الطلب جاء من قناة بيع ويُشحن بالطريقة التي تطلبها القناة
يظهر الطلب في OTO ولا تظهر له شحنة بعد
عقدك الخاص يقدم الخدمة نفسها
لا تبقى هذه الكمية من هذا الصنف
قواعدك لا تسمح بشركة التوصيل هذه
لم يؤكد أحد أن شركة التوصيل هذه تقبل هذا النوع من البضائع
أنت تشحن مع هذه الشركة مباشرة وليس عبر OTO
شركة التوصيل هذه لا تحصّل هذا المبلغ نقدًا
قيمة هذه الشحنة أعلى مما تقبله شركة التوصيل
هذا الرقم يخص طلبًا آخر في OTO. ضع لهذا المتجر بادئة خاصة به
لم يعد هذا العرض متاحًا لهذه الشحنة. اختر من جديد
لا توجد خطة لهذه الشحنة في OTO
هذا السعر بعملة غير عملة الطلب
طُلب هذا من قبل ويجري التحقق منه
لم ترد شركة التوصيل بعد. ستُعاد محاولة الإلغاء تلقائيًا
وزن هذا المنتج غير مسجل. اكتبه في المنتج أو أدخل وزن الشحنة
منصة شحن، ترسل بضاعتك أنت مع شركات التوصيل المربوطة بها.
مدة صلاحية السعر
توقيع رسالة الطلب الجديد
ما يشمله توقيع رسالة خطأ الشحنة
شكل الرد الذي يعرض عدة مرتجعات
حُفظت الإعدادات
حسابات OTO
لا يوجد حساب OTO بعد
أضف حسابًا في الأسفل. يبقى مغلقًا حتى تفتحه بنفسك
إضافة حساب
إضافة الحساب لا تتصل بـ OTO ولا ترسل شيئًا
تجريبي أو فعلي
لا يمكن تغيير هذا لاحقًا. الحساب التجريبي لا يرسل طردًا حقيقيًا أبدًا
حرفان: البلد الذي فُتح فيه الحساب
الباقة غير معروفة بعد
الربط
شركات الشحن
المدن
البوالص والمرتجعات
الرسائل والأخطاء
لم يُفحص هذا الحساب بعد
ما دام مغلقًا لا يُطلب من OTO أي شيء لهذا الحساب
رمز التجديد
من صفحة الربط البرمجي في حساب OTO. يُحفظ مشفّرًا ولا يظهر مرة أخرى
مفتاح توقيع الرسائل
المفتاح نفسه الذي تعطيه لـ OTO. تُرفض كل رسالة بلا توقيعه
كلمة إضافية في ترويسة الرسالة
فقط إن وضعت واحدة في OTO
حذف هذا المفتاح
ما المسموح له
كل خيار مستقل، وكلها تبدأ مغلقة
طريقة الحجز
طريقة واحدة فقط حتى لا يُحجز الطرد مرتين
الطلب أولًا ثم الشحنة
الشحنة مع الطلب في خطوة واحدة
حروف قبل رقم الطلب
تميّز أرقام متجرين في حساب OTO واحد
عقود من
أسعار OTO نفسها، أو عقدك مع شركة الشحن
العقد
عقد OTO
عقدك الخاص
دقائق الاحتفاظ بالسعر
بعدها يُطلب السعر من جديد قبل إنشاء الطرد
معامل الحجم
الطول × العرض × الارتفاع بالسنتيمتر مقسومًا على هذا الرقم هو الوزن الحجمي
من يستخدم هذا الحساب
اترك السطر فارغًا إن لم يكن مهمًا
الشركات
رموز أماكن الاستلام
العلامات التجارية
الفروع
الخدمات
ضع فاصلة بين القيم
يحتاج إعدادًا
يحتاج باقة أعلى
لم يُجرَّب بعد
لا يُستخدم هنا
بدءًا من باقة
عناوين استقبال رسائل OTO
انسخ كل عنوان إلى حسابك في OTO
جلب المستودعات من OTO
عدد المستودعات التي جُلبت:
لا يوجد مستودع للإرسال منه بعد
اجلبها من OTO ثم اختر ما ترسل منه
افتح مستودعات الحساب وفعّل ما ترسل منه
لم يعد في قائمة OTO
الإرسال من هنا
مستودعنا
غير مربوط
كيف تخرج البضاعة
من مستودعنا
يرسله الفرع
يستلمه العميل من الفرع
من مستودع خارجي متعاقد معه
عبر نظام إدارة المستودع
ساعات العمل
شركات الشحن المسموحة
تُطبَّق أدق قاعدة تناسب الطرد. وبدون قاعدة لا تُعرض أي شركة
لا توجد قاعدة بعد
أضف قاعدة تحدد من يحمل طرودك
تنطبق على
كل الطرود
رقم المتجر
اتركه فارغًا لكل المتاجر
الإرسال من
الإرسال إلى
حرفا البلد، أو فارغ للكل
إضافة قاعدة
شركة الشحن
شركات الشحن
كما تكتبها OTO، بترتيب تفضيلك
ما عُرض حتى الآن
شركات تتعامل معها مباشرة
لا تُعرض مرة ثانية عبر OTO
أيها أولًا
الأرخص
الأسرع
ترتيبي الخاص
العطور
السوائل
البخاخات
مستحضرات التجميل
لا تُعطى هذه البضائع إلا لشركة تذكرها هنا
الفئات من هذا النوع
الشركات التي تنقلها
اسأل شركة الشحن أولًا. الفراغ يعني أن لا أحد ينقلها
وجود المدينة في القائمة لا يعني أن التوصيل إليها متاح
عدد المدن التي جُلبت:
لم تُجلب أي مدن بعد
البوالص
اختر حتى 25 طردًا. الطباعة لا تنشئ شحنة جديدة
تعمل هذه الروابط لوقت قصير. اطلبها من جديد إذا انتهت
لا توجد طرود محجوزة للطباعة
جلب البوالص
لا توجد مرتجعات بعد
طُلب ولم يصل رد بعد
حُجز الإرجاع
رُفض الإرجاع
تحققت في OTO: لم يُنشأ
رسائل OTO
لا توجد رسائل بعد
بانتظار المعالجة
حُفظت لصفحات الأموال
حُدّث الإرجاع
ليس من طلباتنا
الطلب غير موجود هنا
طلبنا نحن، لا جديد
ما زال الإرسال قيد التحقق
حالة غير معروفة هنا
حُدّثت الحالة
لم تؤكد OTO الرفض
رفضت شركة الشحن الطرد
طرود لم يتأكد إرسالها
طرود رفضتها شركة الشحن
طرود ارتفع سعرها
طرود تنتظر أن ترسلها
مرتجعات بلا رد
رسائل تعذرت معالجتها
حسابات فيها خطأ
تجهيز طرد عبر OTO
تجهيز طرد بديل
من أين
الإرسال من
ما الذي في الطرد
ما يبقى يكون لطرد آخر
المتبقي للإرسال
الوزن بالكيلوغرام
اتركه فارغًا لاستخدام أوزان المنتجات
المقاس بالسنتيمتر
الثلاثة معًا أو لا شيء
الطول
الارتفاع
عدد الصناديق
إلى أين
المدينة لدى OTO
اختر فقط إذا كانت المدينة المربوطة ناقصة أو خاطئة
المدينة المربوطة
للإرسال إلى بلد آخر فقط
تقرؤه الجمارك. اكتب الحقيقة
وصف المحتوى
عرض الأسعار
تحديث العرض
تظهر العروض هنا
عرضها لا يحجز شيئًا
هذا ما سيُرسل
السعر صالح حتى
هذا الحساب في وضع التجربة. لا يصل شيء إلى OTO
الموعد المتوقع
آخر وقت للاستلام
التكلفة
هذا ما تدفعه أنت لشركة الشحن. ما يدفعه العميل لا يتغير
إنشاء هذا الطرد
المستبعدة
الطرد جاهز. راجعه ثم أرسله من هذه الصفحة
ارتفع السعر أثناء المراجعة. اعرض الأسعار من جديد
عبر OTO
رقم الطلب في OTO
رقم الشحنة
بديل عن طرد آخر. افتحه
قبول هذا السعر
رفضت شركة الشحن هذا الطرد. اختر عرضًا آخر
الحجز بهذا العرض
إرجاع البضاعة
تستلمها شركة الشحن من العميل. لهذا تكلفة ولا يعيد المبلغ تلقائيًا
الإرجاع إلى
الوصول إلى OTO
قراءة بيانات الحساب
عرض الطلبات
البحث عن طلب
قراءة حالة الطرد
قراءة سجل الطرد
قراءة المستودعات
قراءة العلامات التجارية
قراءة شركات الشحن
قراءة فروع شركات الشحن
قراءة المدن
قراءة مدن التوصيل
قراءة مدن الاستلام
التحقق من عنوان محدد
أسعار عقود OTO
أسعار عقودك الخاصة
أسعار طلب موجود هناك
عرض خيارات التوصيل
أوقات توصيل للاختيار
إرسال طلب
تعديل طلب
حجز شحنة
إلغاء شحنة
طباعة بوليصة
طلب إرجاع
البحث عن إرجاع
قراءة حركات الرصيد
قراءة رسوم الشحنات
قراءة المبالغ المحصلة
شراء رصيد
سحب المبالغ المحصلة
تفعيل عقد شركة شحن
البحث بالعنوان الوطني المختصر
طرود لم تؤكدها شركة الشحن منذ ساعات
يوجد صندوق بهذا الاسم من قبل.
يحتاج الكرتون إلى باركود خاص به، غير باركود القطعة.
آخر تعديل لهذه الكمية لم يصل رده بعد. اقرأ المخزون أولًا.
يُبرم العقد مع الشركة الأخرى خارج هذه الصفحة، وهنا تُكتب بياناته فقط.
لا تكون الكمية أقل من صفر.
تظهر قائمة الأسعار للمقارنة فقط، ولا تُسجَّل تكلفة.
رقم قديم
يوجد منتج آخر بنفس رمز SKU.
حسب إعداد الحساب
لم يصل رد بعد
اسأل قائمة الأسعار
أخبر المستودع بقدومها
اعرض ما ينتظر
الطلب لا يعني الوصول. عدّ البضاعة عند وصولها.
التشغيلات المستلمة، الأقرب انتهاءً أولًا
صناديق الشحن
الفروع التي يتوفر فيها المنتج
مرتجع لم يُفحص
طُلب ولم يصل رد
غير مطابق
بحاجة إلى مراجعة
الكراتين والعبوات
نقد الدفع عند الاستلام
نقد تقول إنها حصّلته
نُقل إلى رصيدك لديها
تحويل إلى حسابك البنكي
خُصم
رمزه لدى شركة الشحن
قارن بإجمالي الحساب
مكتوب ولم يُثبت
مُثبت
رقم العقد
العقد مع المستودع
عدد شركة الشحن
عددنا نحن
تعديلات لم يصل ردها
(العملة غير مذكورة)
لمن البضاعة في المستودع المتعاقد معه
للدفاتر المحاسبية. يُحفظ اختيارك ويظهر، ولا يُسجَّل به أي مخزون.
شركتنا
شركة المستودع
الضريبة في رسوم المحفظة
تُكتب بجانب كل تكلفة تُسجَّل من الآن. ويبقى المبلغ كما خُصم.
شاملة الضريبة
غير شاملة الضريبة
لا ضريبة عليها
من يُدخل فواتير التخزين والتغليف الشهرية
لا تصل عبر الربط. تُدخل من التكاليف التشغيلية، ثم الفواتير.
المحاسب
موظف المستودع
لا توجد فواتير كهذه
عملة الحساب
تسجيل ما خُصم كتكلفة
إنشاء المنتجات والصناديق لديها
مطابقة المنتجات
الاستلام من الفرع
قراءة الرسوم والتحويلات
قراءة المخزون
إرسال بضاعة إلى مستودعها
تعديل المخزون لديها
كل شيء متوقف حتى تشغّله.
اليوم المتوقع
توقعها
ضع لهذا المنتج رمز SKU خاصًا به أولًا.
خارجة
لا تُرسل البضاعة إليه إلا بعد هذا.
الأماكن والمنتجات والمخزون والمال
الارتفاع (سم)
في الأماكن
موجود في القائمة من قبل. طابقه بدلًا من إنشائه.
تمت مطابقته أو طلبه من قبل.
جُمع
تنقل شحناتك فقط، ومخزونك يبقى كما هو.
تم التعديل لديها
لم يتم التعديل لديها
قائمة شحناتها تقول
لم تُقرأ قائمتها بعد
الأماكن
تُحجز قطعها مرة واحدة، وفقط إذا توفرت كلها.
محفوظة هنا ولا تُرسل إلى شركة الشحن.
الطول (سم)
سطر كشف البنك
إنشاء منتج لديها
أنشئه لديها
أضف هذا الصندوق لديها
طابق هذا المنتج بقائمة شركة الشحن أولًا.
المطابقة متوقفة لهذا الحساب.
اسمه لديها
لا يتوفر في أي من فروعك هناك.
لا توجد بيانات تحصيل بعد
لا توجد رسوم لهذه الأيام
لا يوجد مكان بعد
لا يوجد مكان في هذا الحساب يخزّن بضاعتك
لم يُطابَق أي منتج بعد
لا يوجد منتج واحد محدد في المتجر بهذا الرمز SKU.
غير صالح للبيع
رقم الشحنة
منها غير صالح
في الطريق إليه
منتج له وضع مختلف
سطر البنك للتحويلات البنكية فقط.
تتم المطابقة تلقائيًا عند تطابق SKU فقط، ولا يكفي تشابه الاسم أبدًا.
فقط ما لا يوجد في قائمتها
فقط حيث تخزّن شركة الشحن بضاعتك
طلبات تنتظر التغليف هناك
منتجاتنا مقابل قائمتها
مستودعنا
عدد القطع فيه
مستودع شركة أخرى بعقد
مستودعنا، للشحن فقط
فرع يستلم منه العميل
فرع يرسل الشحنات
مستودع على نظام شركة الشحن
أماكن خروج البضاعة
قائمة الأسعار
السعر المُرسل إليها
احجز قطعها
محجوز للطلبات
شحن رصيد محفظتها (ليس تكلفة)
اقرأ قائمتها وطابق
اقرأ مخزونها
اقرأ قائمتها أولًا، فقد يكون المنتج موجودًا.
اقرأ هذه الأيام
قراءة الرسوم متوقفة لهذا الحساب.
متاح للبيع
المرجع في البنك
أرسل شحنة من هنا
رمز SKU لديها
رمز SKU في متجرنا
ما زال لدى الشركة حسب أرقامها
تحصيل النقد من العميل لا يعني أنه حُوّل إليك.
الضريبة المُرسلة إليها
عدّلها لديها
البنك يقول
لم يصل رد صالح من شركة الشحن
لا تخزّن بضاعتك هنا
لا تُبلَّغ شركة الشحن بالتشغيلة التي تُرسل أولًا.
بلا مكان محدد حسب أرقامها
الشركة تقول
الشركة تقول إنه غير متوفر
الشركة تقول إنه متوفر
غير معروف بعد. اقرأ مخزونًا لتعرف.
لم تؤكد شركة الشحن أن هذا الحساب لديه نظام مستودعات.
عقد هذا المكان لا يشمل اليوم.
عقد هذا المكان مكتوب ولم يُثبت بعد.
عدد شركة الشحن هو المعتمد هنا، لذلك لا يُرسل عددنا.
العدد في هذا المكان
غير موجود في القائمة.
القائمة أطول من أن تُقرأ دفعة واحدة. اختر أيامًا أقل.
لا يوجد هذا الرمز SKU في قائمتها.
المنتجات في قائمتها
السطور المقروءة
الشركة الأخرى
المنتجات المقروءة
القطع غير الصالحة جزء مما وصل، فلا يمكن أن تزيد عليه.
أُخرجت القطع غير الصالحة
حُجزت قطع هذه الشحنة هنا.
إجمالي الحساب مقابل الأماكن
لا يوجد فرق لإغلاقه.
ليسا المنتج نفسه
لا تُرسل مرة أخرى تلقائيًا. اقرأ المخزون أو اكتب ما حدث.
الرقمان متطابقان.
شركة الشحن هذه لا تعرض رسومها هنا.
شركة الشحن هذه لا تخزّن بضاعة.
شركة الشحن هذه غير معرّفة هنا.
تمت تسوية هذا من قبل.
هذا متوقف لهذا الحساب.
احفظ العدد
سطر البنك هذا مرتبط بتحويل آخر.
هذا الطلب لا ينتظر التغليف هنا.
هذا النوع من الأماكن لا عقد له.
لا يتوفر في هذا المكان ما يكفي من كل المنتجات، لذلك لم يُحجز شيء.
هذا المكان لا يخزّن بضاعتك.
لا يمكن تخزين هذا المنتج لدى شركة شحن.
هذا الرمز SKU مطابق لمنتج آخر.
القطع التي وصلت
نظام المستودعات لهذا الحساب
رقم البوليصة
الوزن (كجم)
تكلفة كل شحنة
نوع كل مكان، وعدد مَن هو المعتمد فيه
ما الذي يثبت سبب الفرق
فيمَ يُستخدم هذا الحساب
نوع المكان
أين يُحفظ العقد الموقّع
الحساب كله
عدد مَن هو المعتمد
العرض (سم)
لا توجد شحنة مطابقة لدينا
بدونها تظهر الرسوم التي لا عملة لها ولا تُسجَّل.
أضف مكانًا
اكتب منتجًا واحدًا على الأقل وعدد قطعه.
اكتب إثباته
اكتب الرموز التي أعطتها شركة الشحن لأماكنك.
اكتب ما عُدّ من كل منتج.
اكتب مع مَن عقد هذا المستودع ورقمه.
لا يوجد هذا الحساب في المتجر.
الدفع عند الاستلام غير متاح لهذه المنتجات. اختر طريقة دفع أخرى.
سعر الشحن إلى هذا العنوان مختلف. راجع المجموع الجديد ثم ادفع.
سطور لا توضّح الشركة معناها
قراءة قائمة منتجاتها
إنشاء منتج لديها
إضافة مقاس صندوق لديها
قراءة مخزون مستودع
قراءة إجمالي المخزون
تعديل المخزون لديها
إبلاغ المستودع ببضاعة قادمة
عرض الطلبات المطلوب تغليفها
الإبلاغ عن تغليف طلب
البحث عن فروع يتوفر فيها منتج
قراءة السعر المتوقع لشحنة
الناقص
آخر استيراد
الأسماء بلغات أخرى
كل الدول الأخرى
لا تُنفّذ المعادلات الموجودة في الملف
جدول أماكن لدليل العالم
العميل يختار شركة التوصيل
عرض ثلاث طرق مسموحة على الأكثر عند الدفع. ما يدفعه العميل لا يتغير. يحتاج أيضا إلى حساب فعلي وقاعدة ترتيبها اختيار العميل
العميل يحدد وقتا مناسبا
عرض الأوقات التي تذكرها OTO. الوقت رغبة وليس وعدا، ويرسل مع الطلب
العميل يستلم من فرع شركة التوصيل
عرض الخدمات التي تنتهي في فرع أو خزانة استلام، مع أماكنها في المدينة. شركة التوصيل هي التي تحدد المكان
اختيار العميل
ما اختاره العميل غير متاح الآن. اختر شركة التوصيل بنفسك
اختار العميل
طريقة التوصيل هذه لم تعد متاحة. اختر من جديد
كيف تحب أن يصلك طلبك؟
سعر التوصيل لا يتغير
المتجر يختار لي
نختار الأنسب لطلبك
من :from إلى :to أيام عمل
تستلمه من فرع شركة التوصيل
عند الدفع الآن فقط
فروع شركة التوصيل في مدينتك
شركة التوصيل تخبرك بالفرع الذي تستلم منه
الوقت الذي يناسبك
ننقله إلى شركة التوصيل. هو رغبة وليس وعدا
قُرئت قوائم الأموال
رسائل عن الأموال بانتظار قراءة قوائمها
إدارة حسابات شركات الشحن
رؤية المفاتيح المحفوظة محجوبةً وكتابة مفاتيح جديدة
كتابة قواعد «من يشحن لمن»
اعتماد قواعد الشحن والرجوع إلى نسخة أقدم
حجز طرد لدى شركة شحن
إلغاء طرد محجوز
طلب إرجاع بضاعة
تسوية النقد الذي حصّلته شركات الشحن
هذه الخطوة مع شركات الشحن غير ممنوحة لدورك. اطلبها ممن يدير الأدوار
صلاحيات الشحن منفصلة
تغيير حساب شركة الشحن والحجز والإلغاء والإرجاع وتسوية النقد: كل واحد منها يحتاج إذنًا باسمه في الدور. ما دام مغلقًا يبقى باب الربط كافيًا كما هو اليوم
طرود هذا الطلب
بانتظار تأكيد الحجز
تأكّد الحجز
يرى البائع طرود طلباته
يرى البائع في لوحته وفي تطبيقه حال كل طرد ترسله المنصة من بضاعته، وما يوقفه، ورقم تتبّعه. لا يرى الكلفة ولا حساب الشركة ولا اسم المخزن ولا طرود غيره.
من يشحن لمن
شركاتك وحساباتها، وما الذي أُسند إلى كل حساب
افتح حسابًا
حسابات تعمل الآن
الشركات مرتبة بالاسم، وليس هذا ترتيب استخدامها.
غير مسندة
تعمل كما كانت
متوقفة عن الحجز
خارج مدة العقد
لا حساب لك عند هذه الشركة بعد.
غير مرتبط بمتجر واحد
يعمل بإعداداته السابقة
لم يُسند إليه أي عمل
إلى أين يشحن
يبدأ الحساب الجديد مطفأً بلا عمل ولا طرق، ولا يُنشأ شيء عند الشركة.
الشركة وفرعها
ليس لهذه الشركة فرع بهذا الاسم.
اسم الحساب
اسم تعرفه أنت، مثل: بوسطة القاهرة.
المتجر الذي يخدمه
لا يمكن اختيار هذا
لم يُبنَ الربط مع هذه الشركة بعد.
الخدمة
الحساب كله
لا ينقصه شيء
الخطوة التالية
آخر فحص
حفظ المفاتيح
إثبات العقد
فحص الحساب بنجاح
إسناد عمل إليه
فتح طريق
افحص الحساب الآن
يقرأ فقط ولا ينشئ شيئًا عند الشركة.
استأنف الحجز
أوقف الحجوزات الجديدة فورًا
لا يخرج حجز جديد من هذه اللحظة. الطرود التي في الطريق يستمر تتبّعها ويمكن إلغاؤها.
لمن هذا الحساب
شركتك صاحبة العقد
غير مسجل
رقمك لدى الشركة
إذا غيّرت رقم العقد أو إصداره يُطلب إثباته من جديد.
إصدار العقد
الباقة
العملات
قد تكون أربع عملات مختلفة. اتركها فارغة إلى أن تقرأها في العقد.
عملة أسعار البضاعة
عملة الطرد
عملة التحصيل
عملة التسوية
احذف هذا المفتاح
احفظ المفاتيح
لم تُمنح صلاحية المفاتيح.
إثبات العقد
مكان الإثبات
مثل: ملف العقد، الصفحة 4. لا تكتب مفتاحًا ولا كلمة سر.
تاريخ الاطلاع
اطّلعتُ على العقد
لم يُثبت بعد.
عند الشركة
الوثيقة
المطلوب من الشركة
المستودعات ونقاط الاستلام
آخر ما قُرئ من الشركة
الحساب يعمل.
الحساب مطفأ.
التشغيل وحده لا يفتح طريقًا ولا عملية.
ماذا يعمل هذا الحساب لمتجرك؟
يمكن اختيار ما تقدمه الشركة فقط، وما عداه مكتوب سببه.
مثبت في العقد
موجود في وثائق الشركة، ولم يُثبت لهذا الحساب.
احفظ عمله
سجّل ما في العقد
التسجيل لا يسند عملًا. الاختيار لك بعده.
هل يشمله العقد؟
إلى أين تصل كل عملية
كل مجموعة تُفتح وتُغلق وحدها، ولا يُرسل شيء بمجرد الحفظ.
المفتوح منها
أغلقها كلها
القراءة
أسئلة للشركة لا تغيّر شيئًا عندها.
الإرسال والحجز
ما ينشئ طلبًا أو طردًا عند الشركة وقد يكلّفك.
الإلغاء
اتركه مفتوحًا عند إيقاف الإرسال لتتمكن من إلغاء الطرود القديمة.
قراءة كشوف الشركة لمطابقة النقد والرسوم.
مغلقة
بعد موافقة
اختره
البضاعة تخرج من
الطرد يذهب إلى
ما تقوله الشروط العامة
ما ثبت على الحساب
النقد عند الباب في الشروط العامة
النقد عند الباب على الحساب
إصدار الوثيقة
أعلى مبلغ للطرد
يُفتح الطريق إذا كانت الإجابات الثلاث: نعم.
الطرق المفتوحة
سجّل طريقًا
لا طرق بعد
سجّل من أين تخرج البضاعة وإلى أين تذهب، وما تقوله الشركة عن هذا الطريق.
الطرق
النقد عند الباب
طريق مفتوح لا يعني أن الشركة تحصّل النقد عليه. لكل طريق قراره.
من وإلى
سجّل ما تعرفه
التسجيل لا يفتح الطريق. الفتح قرارك بعده.
الشركات وحساباتها وما يعمله كل حساب
نقل هذه البضائع مع هذه الشركة على هذا الطريق لم يُثبت بعد
تغيّر العنوان بعد اختيار الشركة. يلزم قرار جديد لهذه الشحنة
عطور
سوائل
بخاخات
مستحضرات تجميل
هذه الشركة لا تنقل بضائع المتجر من هنا
بيع نقطة البيع لا يُشحن
هذا الطلب منتهٍ فلا يُرسل له شيء آخر
هذا الطلب من قناة بيع لها طريقتها في الشحن
الطلب لدى مندوب آخر بالفعل
هذا الطلب غير جاهز للإرسال بعد
هذه القطع في شحنة أخرى أو ليست من بضائع المتجر
لم يبقَ من هذا الطلب ما يُرسل
قد تكون هذه الشحنة محجوزة، لذلك تبقى شركتها وحسابها وخدمتها وسعرها كما هي
لا يُستبدل إلا ما انتهت رحلته من الشحنات
جرد هذا المكان أقدم من أن يُحجز منه. حدّث المخزون أولًا
استلام من المستودع
تغيير موعد الاستلام
تحصيل مبلغ باقٍ
غيّر العميل رأيه
وصل تالفًا
منتج غير المطلوب
المقاس غير مناسب
اللون أو الشكل غير مناسب
وصل متأخرًا
الجودة ضعيفة
أجزاء ناقصة
سبب آخر
مضى يوم هذه الزيارة والطرد ما زال هنا
أُلغيت هذه الزيارة
إثبات التسليم
محاولة تسليم لم تنجح
مغلق وصالح للبيع
منتهي الصلاحية
هذه الشركة تستقبل هذه الخطوة على صفحتها. رتّبها هناك ثم اكتب رقمها هنا
هذا تبلغ به الشركة من نفسها
أُرسل الطلب نفسه ولم يُعرف جوابه بعد. راجع صفحة الشركة وسجّل ما حدث
لا يُرجع إلا ما تم تسليمه
الاستلام لشحنة محجوزة لم تغادر بعد
موعد الاستلام محدد بالفعل. يمكن تغييره فقط
لا يوجد موعد استلام لتغييره
هذه القطع ليست لدى العميل أو في طريق العودة
لم يبقَ من هذه الشحنة ما يُرجع
حدّد حالة كل قطعة عادت
الشركة ترد والمفاتيح صحيحة
تغيّر الحساب أثناء تسجيل الدخول. حاول مرة أخرى.
هذا الحساب لدولة غير دولة الطلب
العنوان قصير ولا يكفي المندوب للوصول إلى الباب
العميل لا يدين بهذا المبلغ
المبلغ المطلوب تحصيله أكبر مما تقبله الشركة للشحنة الواحدة
الشركة لا ترد الآن
الشركة لا تعرف هذا الرقم لهذه الشحنة
لم تعطِ الشركة بوليصة لهذه الشحنة
هذه الشركة لا تقدم هذه الخدمة من هنا
الشركة تطبع البوليصة بنفسها في مستودعها
رفضت الشركة
تعذر الدخول إلى الشركة. راجع المفاتيح.
طُلب مندوب لهذا المكان في ذلك اليوم من قبل
العملة ليست عملة هذا الحساب
اختر اليوم أو يومًا بعده
ابحث عن هذا الطلب في لوحة الشركة ثم اكتب رقمه هنا
لا يُدفع ولا يُستلم مال عند الباب في هذه العملية
لم يُرسل شيء إلى الشركة
لا يمكن قراءة هذا الملف. استخدم ملف CSV بترميز UTF-8 حتى 5 ميجابايت.
ينقص الملف عمود
سطر في الملف ناقص أو غير صحيح
الحساب يسجّل الدخول الآن. حاول بعد لحظات.
مفاتيح هذا الحساب غير مكتملة
لا توجد بضاعة للمتجر لدى هذه الخدمة
لا توجد بوليصة لشحنة انتهت
لا يوجد هذا المنتج أو هذا النوع منه
لا توجد شحنة محجوزة تنتظر في هذا المكان
هذا الرقم ناقص أو تتم متابعته من قبل
لم تُجهَّز هذه الشحنة لهذه الشركة
اختر المكان الذي يأتي إليه المندوب
لم يُحدَّد بعد أي مكان لدى الشركة يطابق هذا العنوان
لم يصل رد واضح. اقرأ قائمة منتجات الشركة قبل المحاولة مرة أخرى.
اختر السبب
العنوان بدون اسم مستلم
طلبت الشركة الانتظار. لم يُرسل شيء، حاول بعد دقيقة.
الشركة لا تعرف هذا الحجم
هذا الرمز لمنتج آخر أو تمت مطابقته من قبل
المخزون الذي أبلغت به الشركة قديم أو لا يكفي
بانتظار تأكيد الشركة. لا يُطلب مرة ثانية.
تحتاج بوسطة إلى تكلفة أكبر من صفر وأقل من السعر
لا تسمح بوسطة بفتح الشحنة إلا مع صور للمنتجات، ولا يمكن إرسالها من هنا بعد
اكتب أولًا رمز فليكستوك لهذا الطلب. تجده في بوابة فليكستوك ويبدأ بـ FTT.
حدّد أولًا من يوصل حسب العقد مع فليكستوك: فليكستوك أو المتجر
فليكستوك توصل هذا بنفسها، فلا يُذكر ناقل آخر
لم تُقرأ بعد قائمة المدن والمناطق من فليكستوك
اكتب رمز الناقل ورقم بوليصة المتجر، أحرف إنجليزية وأرقام فقط
تحتاج فليكستوك إلى رمز من 3 إلى 100 حرف واسم من 3 إلى 200 حرف وصورة
ما أرسله المتجر مع ناقله يسترجعه المتجر بنفسه
التخزين والتجهيز
تتبع الطلب
رصيد المحفظة
استجابة التتبع
استجابة المحفظة
هذا العنوان لفرع آخر من M5AZN. لم يُرسل شيء: مفاتيح هذا الحساب لا تذهب إلا إلى فرعه.
لا يوجد بعد طلب لهذا الحساب برقم من M5AZN، فلا تتبع يُقرأ.
أرامكس لا تتيح إلغاء الشحنة بطلب من هنا. تواصل معهم لإلغائها
لا يمكن سؤال أرامكس عن الشحنة بدون رقمها، فابحث عنها عندهم
أرامكس لم تعطِ رقمًا للشحنة
الحساب يعمل ويرد
تغيرت بيانات الحساب بعد تجهيز الشحنة، فجهّزها من جديد
بيانات الحساب ناقصة
شركة الشحن لا ترد الآن
شركة الشحن لا تصل إلى هذا العنوان
شركة الشحن لم تعطِ سعرًا لهذه الشحنة
رفضت شركة الشحن الطلب
الدفع عند الاستلام مغلق في هذا الحساب
مدينة العنوان غير مربوطة بمدينة عند شركة الشحن
اكتب قيمة البضاعة للجمارك
تعذرت قراءة الملف
الملف غير موجود أو كبير جدًا
أعمدة ناقصة في الملف
تم اعتماد هذا الملف من قبل
لا يوجد دفع عند الاستلام في الشحن الدولي
تغير الطلب أثناء التجهيز، فأعد المحاولة
ارتفع سعر الشحن، فوافق عليه قبل الإرسال
القواعد تعطي هذا الإرجاع لشركة :company ولم تكن هي من سلّم الشحنة. رتّبه عندها، وهو ينتظر هنا.
لا توجد هذه الخدمة في هذا الحساب
لم يُطلب حضور المندوب
اكتب عند المكان متى تكون الطرود جاهزة ومتى يغلق
الطرد في ملف لدى شخص يحجزه عند الشركة، وهو ينتظر رقم البوليصة.
هذا الطلب منتهٍ ولا يُرسل
هذا بيع من الكاشير ولا يُشحن
الطلب مع مندوب أو شركة أخرى
هذا الطلب من منصة بيع وهي التي تشحنه
أوقات الاستلام غير صحيحة
هذه الشحنات لا يمكن طلب مندوب لها معًا
هذه الخدمة مغلقة في الحساب
هذا الرقم لشحنة أخرى
لم يتم تجهيز هذه الشحنة لشركة الشحن
مكان الاستلام هذا غير مستخدم
هذا المكان يصدر بوليصته بنفسه ولا يقبل بوليصتنا
الشحن بين هذين البلدين مغلق في الحساب
لا يمكن إلغاء زيارة المندوب هذه
تم إرسال هذا الطلب من قبل وننتظر الرد
بانتظار التأكد من حجز الشحنة، ولن تُرسل مرة أخرى
وزن المنتج غير معروف
مايلرز غير مربوطة، والعمل معها يدوي بالملفات
الإرجاع مع مايلرز ينتظر الاتفاق معهم
عقد للتاجر في مصر والخدمات المتفق عليها
عنوان بيئة تجريبية وحساب تجريبي
مستند الربط وعنوان كل طلب
طريقة الدخول ومدة صلاحيتها
بيانات الشحنة المطلوبة وحدودها
البحث عن الشحنة برقمنا ومنع التكرار
قائمة الأخطاء ومعنى كل خطأ
قائمة حالات الشحنة ومعنى كل حالة
كيف تصل إشعاراتهم وكيف نتأكد أنها منهم
قائمة المحافظات والمدن والمناطق بأرقامها
أنواع الخدمة ورمز كل خدمة
شكل البوليصة وطريقة طباعتها
طلب المندوب ومواعيده وإلغاؤه
إلغاء الشحنة وحتى أي مرحلة
الإرجاع والاستبدال والتسليم الجزئي
الأسعار والضريبة والوزن الحجمي
عدد الطلبات المسموح في الدقيقة
كشف التحصيل: أعمدته ومواعيده ورسومه
نموذج الملف المعتمد عندهم لرفع الشحنات
أرقام البوالص
حالات الشحنات
كشف التحصيل
شحنة غير معروفة
يتعارض مع بيانات الشحنة
بيانات غير واضحة
المبلغ مختلف عن المطلوب تحصيله
قراءة المدن
أسعار الشحن
إصدار البوالص
طباعة البوالص
طلب المندوب للاستلام
متابعة الشحنات
إرجاع الشحنات
إلغاء الشحنة
الإشعارات التلقائية
كشف التحصيل
لا يوجد طلب لإلغاء الشحنة
لا يمكن البحث عن الشحنة برقمنا
لا توجد إشعارات تلقائية
لا يوجد طلب لقراءة كشف التحصيل
معاني رموز المتابعة غير مذكورة
عنوان البيئة التجريبية غير مذكور
لا توجد طريقة ربط منشورة للتجار
شحن وتجهيز. توصل طرودك، وتخزن بضاعتك وتجهزها إذا نص عقدها على ذلك.
مركز تجهيز، يخزن بضاعتك ويجهز طلباتك.
شركة شحن، توصل طرودك داخل البلد أو خارجه.
توريد البضاعة
تخزين البضاعة
استلام البضاعة في المستودع
جرد المخزون
حجز البضاعة للطلب
التجهيز والتغليف
التوصيل داخل البلد
التوصيل إلى بلد آخر
استلام الطرود منك
تتبع الطرد
طباعة البوليصة
إرجاع الطرود
استبدال طرد بآخر
تحصيل النقد عند الباب
قراءة كشوف الحساب
فحص الحساب
قراءة قائمة المنتجات
قراءة المخزون
قراءة الأماكن
قراءة الأسعار
تتبع الطرد
جلب بوليصة طرد محجوز
قراءة الكشوف
استقبال رسائل الشركة
إرسال بيانات البضاعة
الإبلاغ عن بضاعة في الطريق إلى المستودع
طلب تجهيز البضاعة
حجز طرد
تعديل طرد محجوز
إلغاء طرد
طلب استلام
إلغاء الاستلام
حجز إرجاع
حجز استبدال
تجربة: لا يُرسل شيء
بعد موافقة شخص
موجود في وثائق الشركة
ينتظر وثائق الشركة
لا تقدمه الشركة
حساب تجريبي
حساب حقيقي
توصيل إلى العميل
إرجاع من العميل
استبدال عند العميل
كما كان: لا توجد قاعدة لهذا الطرد
تم اختيار الشركة
لا توجد شركة يمكنها حمله
لم يُحسم: أكثر من شركة متساوية
محجوز من قبل، أو يجري التأكد من حجزه
يُحجز تلقائيًا
يُحجز بعد موافقة شخص
تجربة: لا يُحجز شيء
حسب الترتيب الذي وضعته
الأرخص أولًا
الأسرع أولًا
مدفوع جزئيًا
مدفوع عبر شركة تقسيط
الدفع عند الباب
اطلب من الشركة عقدًا يشمل هذا الدور.
اطلب من الشركة وثائقها.
اختر حسابًا آخر.
اختر شركة أخرى لهذا الدور.
اختر وضعًا آخر.
أكمل العنوان.
أعط الحساب هذا الدور.
:account: طريقة عمل «:role» غير موجودة في الوثائق التي لدينا.
غير معروف من أي بلد تخرج البضاعة.
غير معروف إلى أي بلد يذهب الطرد.
أعد تشغيل الحساب.
الحجوزات الجديدة في :account متوقفة.
لا توجد وثيقة من الشركة تصف «:operation».
:account: لا توجد وثيقة من الشركة تذكر الطريق :road.
افتح التحصيل النقدي على هذا الطريق، أو اعرض طريقة دفع أخرى.
افتح العملية للحساب.
افتح الطريق للحساب.
سجل ما يثبت أن الحساب لديه هذا الطريق.
شغّل الحساب.
عقد :account لا يشمل اليوم.
عقد :account لا يشمل «:role».
:account: أيام الاتفاق على الطريق :road انتهت أو لم تبدأ.
:account: أغلقتَ الطريق :road.
لم يُعطَ :account دور «:role».
:account: الطريق :road لم يُفتح.
:account: شروط الشركة لا تشمل الطريق :road.
:account لا يحصّل نقدًا على الطريق :road.
:account لا يخدم الطريق :road.
الحساب :account لم يعد موجودًا.
:account متوقف.
:account: الشركة لا تقدم «:role».
لا يمكن ضبط «:operation» على هذا الوضع.
«:operation» مغلقة في :account.
«:operation» تجربة فقط في :account؛ لا يُرسل شيء.
«:operation» في :account تنتظر موافقة شخص.
:account: لا يوجد إثبات بعد أن الحساب لديه الطريق :road.
:account: الطريق :road مرفوض في هذا الحساب.
سجل الوثيقة التي تذكر الطريق.
سجل العقد الجديد.
سجل أيام الطريق الجديدة.
سجل مكان وجود البضاعة.
لم يتم بعد
لا توفر هذه الشركة قائمة تُقرأ تلقائيًا. ارفع الملف الذي أرسلته لك.
قائمة الشركة
قائمة أحدث
عدد المدن الذي تذكره الشركة
اتركه فارغًا إن لم تذكره الشركة. وإن اختلف عدد المدن في الملف عنه فلن يُربط منه شيء.
هذه قائمة الشركة الكاملة لهذه الدولة
لا تُربط الأماكن إلا من قائمة كاملة. والمكان الذي لم يعد فيها يتوقف استخدامه.
تُقرأ القائمة الآن. حاول مرة أخرى بعد دقيقة.
لا يوجد في الملف مكان من هذه الدولة
توجد دولة في الملف غير مكتوبة برمزها من حرفين مثل SA
في عمود المستوى كلمة غير معروفة. اترك هذا العمود أو صححه.
قائمة أماكن من شركة شحن
رُفع ملف شركة
توجد صفوف بلا اسم مكان
شركة تختارها بيدك
المسودة لا تشحن شيئًا ولا تغيّر شيئًا حتى تضعها موضع العمل.
توجد مسودة تنتظر
أضف شركة أخرى
بعد التغيير
نسخة سابقة
يُنظر في الممنوع أولًا، ثم في ترتيبك.
بحسب القاعدة
صافي النقد بعد الشركة
تعديل قاعدة
عدّل شيئًا
الشركة وحسابها وخدمتها
كل طرد يمضي كما كان يمضي دائمًا.
ما عدا
من يبيع ولمن
من أين وإلى أين
ما في الطرد
كيف ومتى
اكتب ما تعرفه عن الطرد
ابحث بالاسم
من يحمل أحد هذه الأدوار يستطيع أن يتجاوز المنع لطرد واحد بيده.
من :from إلى :to
الطرود الجديدة تتبع هذه القواعد من الآن. ما حُجز من قبل يبقى مع شركته.
ارجع إلى هذه النسخة
البضاعة موجودة عند
مليمتر
طرود متخيَّلة لا تخص أي عميل، ولا تُسأل عنها أي شركة.
أقصى عدد في اليوم
اسم القاعدة
لا توجد مسودة تنتظر.
لا يقل عن
لم تُنشأ أدوار للموظفين بعد.
لا توجد قواعد موضع العمل بعد
لم تُكتب أي قاعدة بعد
اكتب قاعدة تقول لمن تشحن كل شركة، أو من لا تشحن له. اقرأها وجرّبها قبل أن تعمل.
بلا اسم
لا أختار، القواعد تختار
إن لم تختر أحدًا فالمنع يشمل كل الشركات.
يبقى كما هو
لأي طرود
أولوية القاعدة
ضعها موضع العمل
احفظها في المسودة
اقرأها قبل الحفظ
أدوار يُسمح لها بالتجاوز
قواعد الشحن
من يشحن لمن، بكلماتك وبترتيبك.
انظر ماذا سيتغيّر
سريع
عادي
في موعد محدد
سرعة التوصيل
احذفها
رجوع إلى النسخة :number
تكلفة الشركة
ما يدفعه العميل للتوصيل
يرى العميل اسمها
تُسأل الشركات بترتيبها، وتؤخذ أول شركة يُسمح لها بهذا الطرد.
القاعدة ناقصة:
القاعدة تعمل
القواعد محفوظة لكنها مطفأة
قواعدك تختار الشركة
من عنده البضاعة
الرقم الأصغر يُسأل أولًا.
طلب متخيَّل: لا يُحجز شيء، ولا تُسأل أي شركة.
اكتب ثم اضغط إدخال
قيمة البضاعة
وزن القطعة بالغرام
ما تتركه فارغًا يبقى غير معروف، ونقول لك إن منع ذلك الجواب.
الممنوع أولًا
ما يعمل الآن
ماذا تفعل بالطرد
ماذا ستغيّر
ماذا ستغيّر المسودة
إن صلح أكثر من شركة
من يستطيع، بترتيبهم
من لا يشحنها
من يجهّز البضاعة
من يشحن، بترتيبك
من يشحنها
كيف يُحجز
من استُبعد ولماذا
من سيشحنه؟
لماذا تغيّرها؟
اكتب قاعدة
أنت تنظر إليها فقط، ولا تعمل الآن.
الرسوم المدفوعة عبر منصة تُحسب هناك ولا تُحسب هنا مرة ثانية
يُعرض الملف أولًا ولا يُحتسب إلا بموافقتك
كشف لاحق يكرر سطورًا من هذا الكشف. تراجع عن اللاحق أولًا
المكان الذي لا قاعدة له يعمل كما كان
اختر مكانًا يُجرد بنفسه، لا صورة أخرى
صورة المكان تُعرض ولا تُضاف إلى المجموع
الجرد القديم يوقف البيع
كل سطر يحتاج رقم طلب أو بوليصة ومبلغًا واحدًا على الأقل
إضافة كشف حساب
الأعمدة التي تُقرأ
الشركة التي توصل
ملف CSV أو Excel، سطر لكل شحنة
كل قطعة تُحسب في مكان واحد وحالة واحدة
اتركه فارغًا إذا كانت البضاعة للمتجر
رسوم تشملها الباقة أصلًا
تُدفع الرسوم
ملف الشركة
كشوف حساب الشركة
نقد كل شحنة
ساعات الثقة بالجرد
مدى الثقة بجرد كل مكان
طريقة كتابة التاريخ في الملف
الرف نفسه في مكان آخر
هل تطابق؟
عادت: افحصها
شحنة بديلة عن هذه
صحيح، احتسبه
تحوّل النقد كاملًا وتطالب برسومها منفصلة
تخصم رسومها من النقد قبل تحويله
تم هناك
لم يتم هناك
جرد قديم
تُلغى مبالغه ونقده وتكاليفه من الحساب
الرقم، إن رتبته هناك بالفعل
الرقم لدى الشركة
كشوف الحساب
لا الملف ولا الحساب يذكر العملة
لا يوجد جرد لهذا المنتج في أي مكان
لا توجد كشوف حساب بعد
التسليم والتحصيل والاستلام والمطابقة يُفحص كل منها وحده
مرجع الحجز
لا يعود للبيع إلا المغلق
الطلب أو البوليصة
السعر المتوقع
سجّل ما حدث
حدّد هل يأتي اليوم أم الشهر أولًا في هذا الملف
سطور مستبعدة
أقل صلاحية للبيع بالأيام
مباشرة لهذه الشركة
وصل إلى البنك
حصّلته الشركة
اليوم أولًا
الشهر أولًا
واضح من الملف
اختر المكان إذا كان هذا هو الرف نفسه في نظام آخر
تم احتساب الكشف
تم التراجع عن الكشف
لا يمكن قراءة هذا بشكل مؤكد
لا توجد مبالغ في هذا الملف
يحتاج الملف عمودًا للطلب أو البوليصة وعمودًا لمبلغ
احتُسب هذا الملف من قبل
القطع بلا تاريخ صلاحية لا تُوقف
في انتظار الفحص
التاريخ المطلوب
هل سُلّمت؟
ماذا راجعت؟
ماذا تُظهر صفحة الشركة؟
قرار الشحن
أين توجد البضاعة
مالك البضاعة
سبب التراجع
مع الرقم لا يُرسل الطلب إلى الشركة
إرسال بضاعتنا مع هذه الشركة
طلب الاستلام والإرجاع والاستبدال
قراءة كشوف حسابها من ملف
محتسب
متراجَع عنه
لم يُحتسب منه شيء بعد
محتسب في المبالغ والنقد والتكاليف
لم يعد محتسبًا
النقد المحصّل
رسوم
مسترد
الصافي
احتُسب من قبل
بلا رقم طلب
التحصيل
استلام البضاعة
رسوم أخرى
مرتجع تحت الفحص
توصيل داخل الدولة
توصيل إلى دولة أخرى
بضاعة يرسلها المورد
الطرود :parcels، والطلبات :orders
تقرير الشركات
ماذا كلّفت كل شركة وماذا أوصلت، في السوق نفسه والأيام نفسها.
طرد حُجز في هذه الأيام
نوع الخدمة
لا توجد طرود في هذه الأيام
اختر أيامًا أخرى أو نوع خدمة آخر.
ما زال في الطريق
عاد بعد التسليم
عاد دون تسليم
متوسط تكلفة الطلب
بعضها تقدير لم يؤكده كشف بعد
متوسط الوقت حتى الباب
:number ساعة
:number يوم
تأخر عن موعده
لم يوعد بيوم
:number من :all
نقد لم تسلّمه بعد
لم تخبر الشركة بعد عن :number من الطرود التي سلّمتها
فروق لم تُفسَّر
عدد الطرود: :number
رسوم لا تخص طردًا
لم تُعرف بعد تكلفة :number من هذه الطرود، فهي خارج المتوسط.
الشركات بترتيب أسمائها. هذا التقرير لا يغيّر قاعدة ولا يفضّل شركة: القرار لك.
من غيّر ماذا
تشغيل الحساب
فُتح الحساب
تغيّر الحساب
أُثبت العقد
أُوقفت الحجوزات الجديدة
عادت الحجوزات الجديدة
أُسند إليه عمل
سُحب منه عمل
سُجّل ما يقوله العقد عن عمله
تغيّر وضع عملية
سُجّل ما يُعرف عن طريق
فُتح طريق
أُغلق طريق
فُتح الدفع عند الباب على طريق
أُغلق الدفع عند الباب على طريق
شغّل القواعد
أطفئ القواعد
من الآن تختار قواعدك شركة كل طرد جديد. ما حُجز من قبل يبقى مع شركته.
كل طرد جديد يمضي كما كان يمضي قبل القواعد. القواعد تبقى محفوظة، وما حُجز من قبل يبقى مع شركته.
القواعد مطفأة الآن. تُحفظ هذه النسخة ولا تغيّر شيئًا حتى تشغّلها.
خذ هذه الدفعات أولًا
كشف حساب
بضائع تقبلها هذه الشركة
العطور والبخاخات والسوائل ومستحضرات التجميل تنتظر حتى يُكتب هنا أن الشركة تقبلها
أين قالت الشركة ذلك
فارغ يعني الكل
حرفا الدولة، مثل SA
لم تختر شيئا في «:fact». اختر قيمة أو احذف الشرط.
«:fact» يحتاج رقما، والأصغر أولا.
مكان تابع للمتجر
القاعدة تسأل عن «:fact» وهو غير معروف هنا.
القاعدة «:rule» لا تذكر أي شركة.
حدد لماذا القاعدة «:rule»: توصيل أو إرجاع أو استبدال.
قد تخص القاعدة «:rule» هذا الطرد، لكن هذا غير معروف: :facts.
القاعدة «:rule» تذكر حسابا أو خدمة غير موجودة: :account.
القاعدة تذكر حسابا غير موجود.
القاعدة «:rule» تذكر الشركة نفسها مرتين.
سم القاعدة باسم لا يزيد على 120 حرفا.
«:fact» مبلغ مالي. حدد عملته.
هذه بضاعة مورد وهو من يرسلها. لا يمكن لـ :account حملها.
غير المنع أو اختر شركة أخرى.
اختر خدمة من خدمات هذه الشركة.
اختر شركة أخرى لهذا المكان.
اترك الطرد لمورده.
اختر الحساب الذي توجد البضاعة عنده.
من يأتي أولا: :how. أولوية القاعدة: :priority.
صحح القاعدة ثم احفظها.
أدخل الأسعار، أو رتب الشركات بترتيبك.
أدخل أسعار هذا الحساب.
أكمل الناقص في المنتج أو الطلب.
أعط إحدى هذه القواعد أولوية مختلفة.
قدم إحداها على الأخرى.
لا يعرف هل حجز هذا الطرد أم لا.
لا يعرف أي مورد لديه هذه البضاعة.
اربط هذا المكان بقائمة الشركة.
تحقق من الحجز عند الشركة أولا.
لا يسمح لأي شركة بحملها.
لا توجد قاعدة تسند هذا الطرد إلى شركة.
لا يعرف هل يصل :account إلى هذا المكان.
لا يسمح لأحد بتجاوز هذا المنع يدويا.
لا يمكن لأي شركة حددتها أن تحمل هذا الطرد.
:number طرد في اليوم كحد أقصى.
لا توجد وثيقة تقول إن البضاعة تخرج من مخزن :account مع شركة أخرى.
اعرض طريقة دفع أخرى أو شركة أخرى.
افتح القواعد من جديد وأعد تعديلك.
:place. :company، الحجز: :booking.
ارفع الحد الأقصى لليوم أو انتظر إلى الغد.
اقرأ قائمة الأماكن لهذا الحساب.
عالج أحد الأسباب أدناه أو حدد شركة أخرى.
الأدوار التي حددتها تستطيع تجاوز هذا المنع يدويا، لطرد واحد في كل مرة.
منطقة الخدمة
فرع المتجر
المبلغ عند الاستلام
عملة المبلغ عند الاستلام
المركز
قناة البيع
عملة الطلب
فئة العملاء
سياسة التوصيل
بلد خروج البضاعة
نوع البضاعة
المحافظة أو المنطقة
من يخزن البضاعة
متجر المؤثر
شحن إلى خارج البلد
السلة تخرج في أكثر من طرد
الكيان القانوني البائع
أطول ضلع
حالة الدفع
الرمز البريدي
رمز الصنف
سرعة التوصيل
نوع المخزون
بلد التوريد
المورد
الوقت من اليوم
بلد التوصيل
قيمة البضاعة
القرية
الوزن
من أين إلى أين
كيف ومتى
ماذا يرسل
من يبيع
تسند الطرود إلى شركة
تمنع شركات
قواعد بالأولوية نفسها تحدد شركات مختلفة: :rules.
حدد في القاعدة من يجهز البضاعة.
هذه الشركات متساوية في القاعدة «:rule»: :accounts.
:number غرام
:number مم
حفظ شخص آخر القواعد في هذه الأثناء. لم يحفظ تعديلك.
المبلغ عند الاستلام وسعر الشركة بعملتين مختلفتين، لذلك لا يظهر الصافي.
المبلغ أكبر مما يحصله :account عند الباب.
مدينة العنوان غير معروفة، لذلك لا يمكن التحقق من :account.
لا يرى العميل اسم الشركة.
يرى العميل اسم الشركة.
القاعدة «:rule» تريد الأسرع، ولا يعرف كم يوما يستغرق: :account.
:fact: :min أو أكثر
:fact: حتى :max
:fact: الكل ما عدا :exceptions
:fact: :choices ما عدا :exceptions
:fact: من :min إلى :max
يجهز البضاعة :company.
البضاعة ليست عند :account.
البضاعة عند شركة أخرى ولم يحدد من يجهزها لـ :account.
سعر :account لهذا الطرد غير معروف.
القاعدة «:rule» تريد الأرخص، والأسعار بعملات مختلفة.
لكل الطرود (:jobs).
للطرود (:jobs) إذا كان: :conditions.
لا يسمح لهذه الشركات بحملها: :companies.
يحصل :account عملة أخرى عند الباب في هذا المسار.
لا يصل :account إلى هذا المكان.
وصل :account إلى أقصى عدد طرود سمحت به اليوم.
لا توجد هذه الخدمة عند :account.
لم يربط هذا المكان بقائمة :account بعد.
هذه النسخة من القواعد غير موجودة.
حساب تجريبي
لا يعرف ما يدفعه العميل للتوصيل.
اكتب قاعدة له أو اختر شركة يدويا.
اكتب ما يدفعه العميل للتوصيل.
قد يخص المنع «:rule» هذا الطرد، لكن هذا غير معروف: :facts.
المنع «:rule» يشمل هذا الطرد.
لا توجد شركة تستطيع توصيل هذا الطلب إلى هذا العنوان الآن. اختر عنوانا آخر أو تواصل مع المتجر.
من يشحن لمن
قواعدك تختار شركة الشحن لكل طرد، ولا يدفع العميل لطلب لا تستطيع أي شركة توصيله.
اكتب قواعدك وجربها على بعض الطلبات أولا.
بانتظار القرار: لم يتحدد من يشحن هذا الطرد، أو اختيرت له شركة أخرى.
اختيرت «:account» لهذا الطرد، لا هذه الشركة.
«:account» في وضع التجربة لهذا الطرد، فلا يتم حجز حقيقي.
«من يشحن لمن» غير مفعل.
فعله أولا.
هذا الطرد ليس في الطلب.
افتح الطلب من جديد.
هذا الطرد محجوز ويبقى مع شركته.
ألغ الحجز أولا وانتظر حتى تؤكده الشركة.
بضاعة هذه الشحنة في أماكن مختلفة.
أنشئ شحنة لكل مكان.
بضاعة المتجر
بضاعة بائع
بضاعة في مستودع شركة
بضاعة مورد
أسعارها وعملتها وتقريبها ومدة صلاحيتها غير موجودة في وثائقها
طريقة قراءة الكشوف غير موجودة في وثائقها. تُقرأ من ملف.
لا تذكر بيئة تجربة
طريقة حساب الحجم كوزن غير موجودة في وثائقها. اكتبها من العقد.
لا تصف رسائل تنبيه، لذلك نسأل عن الحالة
ردها عند البحث عن رقم غير موجود ليس في وثائقها
إبلاغها بأن البضاعة في الطريق لم يُبنَ بعد
طريقة طلب الاستبدال غير موجودة في وثائقها
طريقة طلب حضور المندوب غير موجودة في وثائقها
لا تذكر البضاعة المحجوزة أو قيد الفحص
وثائقها لا تذكر كل الحالات التي ترد بها
وثائقها تذكر أمرين مختلفين عن حق المفتاح في طلب الاستلام
قائمة المدن والمناطق تأتي من مدير الحساب لديهم وتُقرأ من ملف
أكواد شركات التوصيل تأتي من مدير الحساب لديهم
لا ترسل رقمها الخاص للطلب. ينسخه شخص من لوحتها.
قراءة الملفات غير مفتوحة لهذا الحساب
لهذا الحساب خدمتان. حدد لأي منهما هذه القائمة.
السعودية (m5azn.com)
الإمارات (m5azn.ae)
عُمان (m5azn.om)
بضاعة من مخزون الفرع
بضاعة تأتي من الخارج مثل الصين
ذكر المالك هذه الاتفاقية. لم يستطع نظامنا قراءتها، فيجب أن يراجعها شخص.
مثال على رد الطلب الجديد وقائمة الطلبات والتتبع والمحفظة
ماذا يحدث إذا أُرسل رقم الطلب مرتين، وكم أقصى طول له
عملة التكلفة والنقد والمحفظة
متى يُحوَّل النقد المحصَّل، وكشف به
أي قوائم المنتجات تأتي من الصين
بيئة للتجربة
الدول التي يوصل إليها هذا الفرع، وهل يوصل داخل عُمان، وهل يحصّل نقدًا
كيف يُلغى الطلب أو يُرجَع، ومن يدفع
هل يمكنه إرسال رسائل لنا عن الطلب
لا يمكن جمع بضاعة من الخارج وبضاعة من مخزون الفرع في شحنة واحدة. لم يُرسل شيء.
لا يحصّل M5AZN نقدًا عند الباب لهذه البضاعة.
يحصّل هذا الحساب النقد بعملة غير عملة الطلب، أو لم تُكتب عملته.
نقد هذه الشحنة أكثر مما يحصّله هذا الحساب على هذا الطريق.
هذا الحساب لمتجر آخر
عقد شحن لمصر، فيه رقم الحساب ورمز الكيان
عنوان نظام التجربة وحساب للتجربة
الخدمات المتاحة في حسابنا ورمز كل منها، وطريقة كتابة الدفع
الدول التي يشحن منها وإليها حسابنا
عدد الطلبات المسموح بها في الدقيقة وحدود كل خانة
ما تطلبه الجمارك للشحنة الدولية
رموز أنواع الطرود والوحدات في طلب الاستلام
قائمة رموز التتبع ومعنى كل رمز
رقم نموذج بوليصتنا
رمز الدفع عند الاستلام وحدوده ورسومه
رمز شحنة الإرجاع ومن يدفع ثمنها
كشف التحصيل: كيف يصل وأعمدته ومواعيده
هل يمكن الاستبدال في زيارة واحدة، وكيف يُطلب
عقد منفصل للتخزين والتجهيز مع وثيقته
الأرقام المستخدمة عند السؤال هل العنوان مخدوم
مدة صلاحية السعر
كيف يُحسب الوزن من حجم الطرد
كيف تُلغى الشحنة أو تُعدّل، وحتى أي مرحلة
هل يرسلون إشعارات، وكيف نتأكد أنها منهم
لا يوجد ما يبين البضاعة التي في هذه الشحنة.
ألغها وأنشئها من جديد.
لا يُعرف أي شركة أوصلت هذا الطرد.
بدون قاعدة ترجع البضاعة مع الشركة التي أوصلتها. وإن كان حسابها لا يسمح بذلك ينتظر المرتجع موظفًا ويظهر السبب.
لا يُطلب من :account إلا بعد موافقة موظف.
وافق على المرتجع.
اختر البضاعة التي سترجع.
طُلب هذا المرتجع من قبل ويبقى مع شركته.
ألغِ المرتجع أولًا.
من يشحن هذا الطلب
طرد لكل مكان توجد فيه البضاعة.
اسأل القواعد من جديد
اسأل القواعد
لم تُسأل القواعد عن هذا الطلب بعد
جاء الطلب قبل تشغيل القواعد، أو ليس فيه ما يُشحن.
محجوز، ويبقى مع شركته.
اختارها بيده: :name
من يشحن هذا الطرد؟
ما قبل ذلك
زنديت
أمازون باي
إيزيكو
هايبر باي
فلوسي
سي سي أفينيو
بي فيت
مون كاش
ثواني
تاب للمدفوعات
فيفا واليت
هابتل
ماكسي كاش
إي سيوا
سويش
إم تي إن مومو
باي فاست
وورلد باي
سيكس كاش
فون بي
كاش فري
إنستاموجو
ميركادو باغو بيكس
سينت باي
تمارا
مستخدم الواجهة البرمجية
مفتاح الاشتراك
رمز الوصول
عبارة المرور
معرّف التاجر
رقم التاجر
معرّف الوحدة التنظيمية
جهة إصدار JWT
مفتاح MAC
رمز التاجر
كلمة مرور XML
المفتاح المؤمَّن
كلمة مرور التاجر
معرّف الواجهة البرمجية
رمز مصدر صفحة الدفع
رقم هاتف التاجر للدفع بالجوال
رمز التاجر للدفع بالجوال
الرقم التسلسلي
عنوان الواجهة البرمجية
رمز التفعيل
عملة نقطة البيع
يُعاد المال من موقع مزود الدفع، وليس من هنا.
لا يستطيع المتجر أن يسأله عن مصير الدفعة، ولا يُعرف ذلك إلا من رده الموقَّع. ويُعاد المال من موقع مزود الدفع.
لا يعمل إلا بإضافة غير مثبتة في هذا المتجر.
لا يوجد منه هنا إلا الاسم، ولا توجد صفحة تبدأ الدفع به.
يؤكد شخص تنفيذ الاسترداد من موقع مزود الدفع.
بوابة أو حساب
السوق الذي لا تختار له شيئًا يتبع سطر «كل الأسواق».
الحساب الجديد يبدأ متوقفًا ولا يخدم أي سوق.
الدفع يعمل من دونها، وتُسجَّل التسويات بعد تفعيلها.
أضف إلى المسودة
عنوان الإشعارات
عنوان التوصيل
عنوان العودة بعد الدفع
افتح حسابًا أولًا، ثم اختر أسواقه.
حساب محفوظ بمفاتيحه
الحد الذي تتركه فارغًا لا يُطبَّق.
كما في كل الأسواق
كما هو الآن
كما سيصبح
بدأت من النسخة
غيّرتما هذا معًا، وبقيت القيمة المنشورة.
انقل تغييراتي
انقل تغييراتك إلى النسخة الجديدة وراجعها من جديد.
حسب أي إعدادات
غيّر الاسم أو المفاتيح
تغييرات في مسودتك لم تُطبَّق بعد
افحص الاتصال
اختر أسواق الحساب أولًا.
مختارة مسبقًا
الشركة صاحبة الحساب
الشركة البائعة
انسخ إلى سوق آخر
يمكن أن يخدمه
اسحب الطريقة إلى مكانها أو اكتب رقمها. الرقم الأصغر يظهر أولًا.
كل العملات
الرسوم (تقدير)
لأي قناة
لأي عملة
من سوق
إلغاء دفعة
تحصيل مبلغ محجوز
فحص الحساب دون تغيير شيء
الإبلاغ عن الاعتراضات
إيجاد الدفعة برقمنا
إرسال الإشعارات
إعادة جزء من المبلغ
معرفة حالة الاسترداد
معرفة حالة الدفعة
إعادة المال
التسوية بعملة أخرى
العمل بعدة حسابات
استلام دفعة
تقديم كشف حساب
طرق الدفع والقنوات
العملات والحدود
الاختبار والسجل
التشغيل والأسماء
يدوية
غير مربوطة
على إعداداتها القديمة
أخفاها
أعرف أن لا بوابة تستقبل الدفع هناك حتى يتغير هذا.
داخل السوق نفسه
ينتهي قبل أن يبدأ.
يُحفظ في مسودتك ويُطبَّق عند النشر.
محفوظ. اتركه فارغًا ليبقى كما هو.
تم الإيقاف.
تحل محل مسودتك وتُطبَّق عند النشر.
تخدم سوقًا
يتوقف فورًا عن استقبال دفعات جديدة.
تغيير مفاتيحه أو إيقافه يؤثر فيها كلها.
لا يغيّر مفاتيحه إلا من يكون مسؤولًا عن كل الأسواق التي يخدمها.
إعداداتها القديمة
مكانها مأخوذ من
مكانها هنا
مكانها في كل سوق
احفظ في المسودة
حُفظ في مسودتك، ولم يُطبَّق شيء بعد.
آخر فحص
آخر إشعار
آخر دفعة تجريبية
الحد الأدنى
ما لم يظهر، ولماذا
تغيّر شيء هنا. راجع الصفحة قبل الإيقاف.
الأسواق التي تشترك في هذا الحساب
اعتماد تسويات البوابات
فتح حسابات التاجر وتغيير مفاتيحها
تنزيل الدفعات والتسويات
إعادة المال عبر البوابة
ترتيب البوابات وتشغيلها وإيقافها
رؤية حسابات التاجر
ربط الحساب بسوق أو شركة أو بنك
الاسم بالعربية
الاسم بالإنجليزية
الصافي للمتجر (تقدير)
لم يُفحص بعد
لا يخدم أي حساب سوقًا بعد
لا حساب لها هناك، فلن تظهر بعد
بلا شركة
لا توجد شركة تبيع في هذا السوق بعد.
لا توجد بوابة مطابقة
لا يوجد حساب تاجر بعد
لا يُتصل بأي مزود ولا يُدفع شيء.
لا قاعدة هنا
لا توجد طريقة دفع في هذا السوق بعد
لم يتغير شيء في أسواقك.
لا شيء مختار مسبقًا
لا فرق عمّا هو مطبَّق الآن.
لم يُستبعد شيء.
لا شيء يمنعها
لم يُنشر شيء عنها بعد.
لم يُنشر شيء بعد
حساب سوق آخر
أقدم تسوية غير مطابقة
عملة إضافية في سوق
فُحصت الحقول فقط
فُحص شكل المفاتيح فقط
تظهر هنا فقط الطرق التي تنفذها هذه البوابة فعلًا.
افتح حسابًا بالمفاتيح التي أعطاك إياها المزود.
دفعات لم تُحسم بعد
ترتيب طرق الدفع
تطبيق أندرويد
تطبيق آيفون
رابط الدفع
آبل باي
تحويل بنكي
نقدًا عند الاستلام
جوجل باي
صفحة المزود
تحويل يدوي
محفظة الهاتف
ادفع لاحقًا
محفظة المتجر
الدفعات التي بدأت تكتمل، والاسترداد يستمر.
معاينة الدفع
انشر هذه التغييرات
المنطقة عند المزود
احفظ الآن
غير محدد
راجع الفرق وانشر
يخدمه
الوضع
مختارة مسبقًا
الطرق
الحد الأدنى
الاسم بالعربية
الاسم بالإنجليزية
الأولوية
حتى يوم
عملة التسوية
أظهر كيف سيصبح
أصغر خطوة
بعض الأسطر لا يمكن نشرها كما هي
نشر شخص آخر بعد أن بدأت
إيقاف حساب
أوقفه في هذا السوق
أوقفه الآن
أوقف هذا الحساب في كل الأسواق
متوقف هنا
شغّله في المسودة
أوقف هذه الصفحات
شغّل هذه الصفحات
غيّر البحث أو أزل أحد الشروط.
إذا أزلت سوقًا تزول معه حدوده وقنواته وطرقه.
حُفظ الحساب وهو متوقف. اختر أسواقه الآن.
الربط جاهز في النظام
لا توجد طريقة يدفع بها العميل.
تغيّرت المسودة بعد أن راجعتها. راجعها من جديد.
الحد الأعلى أقل من الحد الأدنى.
صفحات البوابات الجديدة متوقفة
صفحات البوابات الجديدة تعمل
النسخة القديمة في مسودتك. راجعها وانشرها.
الخاصة بالسوق
الحساب الوحيد المناسب
يُنسخ الترتيب والأسماء وما هو مخفي، ولا يُنسخ أي حساب أو شركة أو مفتاح.
الترتيب كاملًا
أسواق أخرى لهذا الحساب تستمر
التسويات غير مفعّلة بعد
الجزء الذي يختار الحساب غير مركّب بعد، فلا يوجد ما تعمل عليه هذه الصفحات.
المزود يعرف هذا الحساب
المزود لا يذكر قائمة عملات
سُئل المزود
سُئل المزود ويعرف الحساب
لم يُسأل المزود
لا توجد مسودة
يمكنك إيقاف هذه الصفحات، ويبقى ما نُشر.
هذا الحساب يعمل بالطريقة القديمة ويُعدَّل من صفحته القديمة.
لا توجد في هذه العملة قطعة بهذا الصغر.
لا يمكن فتح حساب لهذه البوابة هنا.
هذا السوق ليس من أسواقك.
هذه القاعدة أدق، وهي التي تُطبَّق
هذا يزيل آخر بوابة دفع
اختر هذا السوق لأحد الحسابات أولًا.
إلى سوق
النسخة المطبَّقة
الطرق التي تقبلها
ما يحدث في الخلفية
المطبَّق الآن
المطبَّق الآن يبقى كما هو.
ما أصبح جاهزًا
ما يراه العميل
ما تستطيع هذه البوابة فعله
ما غيّرته هذه النسخة
ما الذي سيتغير
ما تغيّره ينتظر هنا حتى تنشره.
حيث يخدم أحد الحسابات
إذا ناسب حسابان، يُستخدم صاحب الرقم الأصغر.
ما دامت متوقفة يعمل الدفع بإعداداته الحالية ولا يتغير شيء.
أي حساب يستلم المال، وفي أي سوق، وبأي ترتيب.
السبب في كلمات قليلة
الحساب لم يُتحقق منه بعد
الحساب متوقف
المبلغ أعلى من حدها
المبلغ أقل من حدها
لا تستطيع استلام هذا المبلغ بدقته
الحساب لشركة أخرى
الحساب لا يخدم هذه القناة
الدفع متوقف في هذه القناة
الحساب لا يقبل هذه العملة
وضع الاختبار والوضع المباشر غير متطابقين
البوابة متوقفة
هناك قاعدة تخفيها
الدفع متوقف في هذا السوق
لا تقبل طريقة الدفع هذه
هناك مفاتيح ناقصة
لا حساب يخدم هذا السوق بهذه العملة
الربط غير جاهز بعد
الشركة البائعة غير معروفة
متوقفة هنا أو خارج أيامها
حساب آخر للبوابة نفسها له الأولوية
منطقة الحساب غير معروفة
أُوقفت للحماية
حسابان مناسبان بالدرجة نفسها
لماذا هذا الحساب
اكتب مبلغًا لترى أثر الحدود والرسوم.
لا يحق لك تغيير هذا في كل سوق يتأثر به
مسودتك
زينة تحتفظ بعنوان واحد فقط للإشعارات، والعنوان الجديد يحل محل القديم.
يدوية وبلا حساب
يمكنك الاطلاع هنا دون تغيير شيء.
ما زلنا نتأكد من دفعتك الأولى. لا تدفع مرة أخرى.
تغيّر المبلغ أو المتجر. راجع طلبك ثم اختر طريقة الدفع.
دفعة سابقة ما زالت قيد التأكيد
لا تدفعها مرة أخرى.
تابع حالتها
لم تصلنا نتيجة الدفع بعد. لا تدفع مرة أخرى، وستظهر النتيجة هنا فور وصولها.
تحقق الآن
لكل متجر أسعاره وسلته. ما وضعته في هذا المتجر يبقى فيه.
تم دفع هذا المبلغ من قبل. لا تدفع مرة أخرى.
ما زلنا نتحقق من دفعتك الأخيرة. انتظر قليلًا ولا تدفع مرة أخرى.
دُفع ثمن السلة نفسها أو الطلب نفسه من قبل. تحقق هل يجب رد إحدى الدفعتين.
أُلغي الطلب قبل وصول المبلغ. لا يُشحن شيء تلقائيًا.
انتهى حجز المنتجات قبل وصول المبلغ. راجع المخزون قبل شحن أي شيء.
تنقص هذا الحساب مفاتيح يحتاجها الدفع.
تاريخ النهاية قبل تاريخ البداية.
لا يمكن بدء أي دفعة بهذه البوابة.
اكتب سبب الإيقاف.
اكتب اسم المستند الذي يُبنى عليه هذا.
لم يؤكد مزود الدفع أن هذه المفاتيح تخص هذا التاجر.
اكتب أين وافق مزود الدفع على ذلك قبل الاعتماد.
إعدادات الدفع غير جاهزة بعد. شغّل تحديث قاعدة البيانات أولًا.
هذا الحساب يخص دولة واحدة فقط. عدّله من صفحته.
استلم هذا الحساب دفعات في منطقته. أضف حسابًا جديدًا لمنطقة أخرى.
لا توجد هذه المنطقة لدى بوابة الدفع.
لهذا التاجر حساب مسجل. استخدمه للسوق الآخر أيضًا.
توجد شركة أخرى تبيع في هذا السوق في بعض هذه الأيام.
رمز الوصول
أنشئه في ziina.com/business/connect من خيار "Other builder or custom". تعرضه Ziina مرة واحدة، وهو يفتح الحساب كله، فاحفظه هنا فقط.
سر الإشعارات
نص طويل عشوائي تختاره أنت وتعطيه لـ Ziina مع عنوان الإشعارات. وما دام فارغًا فلن يُقبل أي إشعار.
رقم الحساب لدى Ziina
يمكن تركه فارغًا. وعند كتابته، تُوقَف للمراجعة أي دفعة تذكر Ziina أنها لحساب آخر.
أقل دفعة بالدرهم هي 2. الدنانير والريال العُماني تُقبل بمضاعفات 0.010. يمكن رد المبلغ خلال 60 يومًا. تحوّل Ziina المستحقات بالدرهم. والدفعة التي ضاع ردّها يُبحث عنها في تطبيق Ziina.
رمز الوصول ناقص أو فيه مسافة. انسخه من جديد.
لم تردّ Ziina. حاول بعد قليل.
الحقول مكتملة، لكن Ziina لم تؤكد الرمز. فهي لا تجيب عن هذا السؤال إلا لبعض الرموز، والتأكد يكون بدفعة تجريبية صغيرة.
هذا الرمز لحساب آخر في Ziina غير المكتوب هنا.
هذا الحساب ليس حساب أعمال لدى Ziina.
تقول Ziina إن هذا الحساب غير مفعّل.
ردّت Ziina والحساب مفعّل.
تُضبط هذه البوابة من حساب دفع خاص بشركة، وليس من هذه الصفحة.
عنوان الإشعارات
تخبر Ziina هذا العنوان بما آلت إليه الدفعة، وتحتفظ بعنوان واحد لكل حساب.
العنوان المطلوب نسخه
الحفظ والاختبار هنا لا يرسلان هذا العنوان إلى Ziina أبدًا، فأنت من يسجّله.
تسجيل عنوان جديد يلغي العنوان الموجود في الحساب، وما كان يعتمد على القديم لن تصله أخبار الدفعات.
لا تتيح Ziina معرفة العنوان المسجّل حاليًا. إن كان موقع أو نظام آخر يستخدم هذا الحساب، فاسأل صاحبه أولًا.
سجّله مع سر الإشعارات نفسه المحفوظ هنا.
المبالغ التي تُرسل إلى Paymera
التوصيل ورسوم أخرى
كل المبالغ، بعد تقريبها إلى رقم صحيح
المبالغ الصحيحة فقط
عند اختيار «المبالغ الصحيحة فقط» لا يُرسل مبلغ فيه كسور، ويختار العميل طريقة دفع أخرى
طريقة الدفع هذه تقبل المبالغ الصحيحة فقط. اختر طريقة أخرى.
رقم الطرفية
الرقم التسلسلي للطرفية
عنوان خدمة MTN
المفتاح الخاص للطرفية
عدد أصغر الأجزاء في الليرة الواحدة
تعطيك إياه MTN مع العقد
تعطيك MTN عنوانًا للتجربة وعنوانًا آخر للدفع الحقيقي
المفتاح الذي جرى به تفعيل الطرفية
تذكره MTN باسم Currency.Fractional في ردها على التفعيل
يكتب العميل رمزًا يصله برسالة. وتُعاد الأموال يدويًا.
ردّت MTN. ولا يثبت أن الطرفية تستلم الأموال إلا دفعة تجريبية أولى.
لم يصل من MTN رد يمكن قراءته
رقم الطرفية أو مفتاحها الخاص غير مكتوب
عنوان خدمة MTN غير مكتوب أو لا يبدأ بـ https
اكتب عدد أصغر الأجزاء في الليرة كما ذكرته MTN
MTN Cash غير متاح الآن. اختر طريقة دفع أخرى.
لم ترد MTN. انتظر قليلًا ثم حاول مرة أخرى.
الرمز غير صحيح. حاول مرة أخرى.
انتهت مدة الرمز. اطلب رمزًا جديدًا.
كُتب الرمز خطأ مرات كثيرة. ابدأ الدفع من جديد.
لم يتم الدفع. ولم يُخصم أي مبلغ.
انتهى وقت هذه الدفعة. ابدأ الدفع من جديد.
هذا الرقم ليس له محفظة MTN Cash
هذه المحفظة موقوفة مؤقتًا. اسأل MTN.
نتحقق من دفعتك. لا تدفع مرة أخرى.
اكتب رقم MTN يبدأ بـ 09
رقم الطرفية
الرمز المميز
اسم المستخدم
اسم المنصة
الوحدة التي تعد بها الطرفية
ما الذي أثبت الوحدة
تعطيك إياه Paymera مع العقد
مطلوب إذا لم تعطك Paymera مفتاحًا سريًا
فقط إذا أعطتك Paymera واحدًا
تذكره Paymera مع المفتاح السري
يجب أن تكون SYP قبل بدء أي دفع
اكتب whole بعد أن تُظهر دفعة تجريبية أن 1500 تعني 1500 ليرة
رقم تلك الدفعة التجريبية لدى Paymera
تقبل الليرات السورية الصحيحة فقط. وتُعاد الأموال يدويًا.
الحقول مكتملة. ولم تُسأل Paymera لأن سؤالها لا يكون إلا بإنشاء دفعة.
رقم الطرفية أو الرمز المميز غير مكتوب، أو لا يوجد اسم مستخدم ولا مفتاح سري
عملة الطرفية غير مكتوبة على أنها SYP
لم تثبت وحدة الطرفية بدفعة تجريبية بعد
سر HMAC
رقم التكامل للبطاقات
رقم التكامل للمحافظ الإلكترونية
رقم التكامل لـ Apple Pay
رقم التكامل لـ Google Pay
في لوحة Paymob: Settings ثم Developers ثم API Keys. ولكل من التجربة والتشغيل الحقيقي مفاتيحه.
من الصفحة نفسها. وهو لازم لسؤال Paymob عن مصير الدفعة.
من لوحة Paymob. وهو يثبت أن الإشعار من Paymob فعلًا.
في لوحة Paymob: Settings ثم Payment Integrations. ويجب أن يكون الرقم للعملة والبيئة نفسيهما.
تحتاج Paymob إلى اسم العميل وبريده وهاتفه. وإن نقص أحدها فلا نخترع بديلًا.
هذه المفاتيح لحساب تاجر آخر
لم تقبل Paymob مفتاح API في هذه المنطقة
لم يصل من Paymob رد يمكن قراءته
قبلت Paymob مفتاح API. أما أرقام التكامل فتثبتها أول دفعة.
اختر منطقة حساب Paymob هذا
أحد المفاتيح الأربعة غير مكتوب
المفاتيح من منطقة غير التي اخترتها
اختلطت مفاتيح التجربة بمفاتيح التشغيل الحقيقي
اكتب رقم تكامل واحدًا على الأقل
فوري باي
كود التاجر
المفتاح السري للتوقيع
مدة صلاحية رقم الدفع بالدقائق
تعطيه فوري عند إعداد الحساب
يوقّع كل طلب وكل إشعار بين المتجر وفوري
لا يبقى الرقم صالحًا بعد انتهاء حجز البضاعة. إذا تُرك فارغًا ولا حجز للبضاعة، فالمدة هي التي حددتها فوري للتاجر.
صفحة البطاقات عند فوري لا يمكن حصرها ببنك واحد أو شبكة بطاقات واحدة
كود التاجر أو المفتاح السري غير مكتوب
كود التاجر يخص حسابًا آخر غير هذا الحساب
قبلت فوري كود التاجر والمفتاح. طرق الدفع تثبت بأول دفعة لكل منها.
لم تقبل فوري كود التاجر أو المفتاح السري
لم تصل من فوري إجابة يمكن قراءتها
غيّر شخص آخر إعدادات الدفع في هذه الأثناء. راجع التغييرات ثم احفظ مرة أخرى.
اختر حسابًا يمكنه خدمة أكثر من متجر.
هذا الحساب تابع لبوابة دفع أخرى.
اختر المتجر والعملة.
أقل مبلغ وأعلى مبلغ غير صحيحين.
اختر أين تظهر: الموقع أم التطبيقات.
اختر طريقة دفع توفرها هذه البوابة.
هذه البوابة لا تقبل هذه العملة.
لا يشترك متجران مستقلان في حساب واحد إلا إذا كانت البوابة تبيّن لمن كل دفعة.
اختر تجريبي أو حقيقي.
السطر نفسه مكتوب مرتين.
حسابان سيستقبلان الدفعة نفسها. غيّر أولوية أحدهما أو مبلغه أو مكان ظهوره.
يمكن الرجوع فقط إلى نسخة سبق نشرها.
هذه المسودة نُشرت أو حُذفت من قبل.
هذه البوابة لا تستطيع خدمة أكثر من متجر بعد.
حدد أولًا الشركة التي تبيع في هذا المتجر.
ليس لهذا المتجر عملة واحدة. أضف حساباته يدويًا.
لم تُنقل هذه البوابة في هذا المتجر.
هذا الحساب يخدم متاجر أخرى الآن. أرجع تلك المتاجر أولًا.
حلّ حساب آخر محل هذا الحساب.
هذا الحساب لشركة أخرى، ولم يوافق أحد على أن تحصّل المال عن البائع.
حدد الشركة صاحبة حساب التاجر هذا.
حدد منطقة هذا الحساب.
الإعدادات المشتركة لا تحتوي على كل المفاتيح التي يحتاجها الدفع.
تغيّرت المفاتيح المشتركة بعد إنشاء حساب منها.
من الإعدادات المشتركة
أُعيد إلى الإعدادات السابقة
نُقل من الإعدادات السابقة
هذه البوابة ترد المال من موقعها فقط. نفّذ الرد هناك ثم سجّله هنا.
نتيجة هذا الرد معروفة من قبل.
طُلب هذا الرد من قبل بمبلغ آخر.
لا يُرد إلا المال الذي تم تحصيله.
اكتب مبلغًا أكبر من صفر.
هذا أكبر من المبلغ المتبقي للرد.
هذه البوابة ترد الدفعة كاملة فقط.
اكتب المرجع الذي يثبت أن المال رُدّ.
رمز التاجر
المفتاح السري لهذا الحساب. لدى Tabby منصتان منفصلتان للسعودية والإمارات، ولا يعمل المفتاح إلا في منصته. تبدأ مفاتيح التجربة بـ sk_test.
الرمز الذي أعطته Tabby لهذا المتجر في هذا البلد، وهو ليس المفتاح.
هذا المفتاح يمكن أن يراه العملاء. وما دام فارغًا فلن تظهر خطة المزود تحت الأسعار.
سر الإشعارات
ما دام فارغًا فلن يُقبل أي إشعار لهذا الحساب، ويسأل المتجر المزود بنفسه.
يتعهد المزود بكامل المبلغ، ويُحصَّل عند الشحن أو التسليم. وتُعاد الأموال من صفحة الطلب.
رمز الاتصال (API)
رمز الإشعارات
رمز هذا الحساب. تعطي Tamara بيئة التجربة والبيئة الفعلية رمزين مختلفين، ولا يعمل كل منهما إلا في بيئته.
اختر منطقة هذا الحساب أولًا. لم يُسأل المزود عن شيء.
مفاتيح هذا الحساب ناقصة. لم يُسأل المزود عن شيء.
مفتاح تجربة محفوظ في حساب فعلي، أو مفتاح فعلي في حساب تجربة. لم يُسأل المزود عن شيء.
لم يرد المزود. حاول مرة أخرى لاحقًا.
لا يقبل المزود هذه المفاتيح.
يقبل المزود هذه المفاتيح. أما أنها للمتجر الصحيح فتثبته أول عملية دفع.
انسخه من بوابة التجار لدى ديمة. والمفتاح نفسه يثبت أن الإشعار من ديمة.
اسم ترويسة التوقيع
الاسم الذي كتبته في خانة «Secret Header Key» ضمن إعدادات الإشعارات في بوابة ديمة. وما دام فارغًا فلن يُقبل أي إشعار، ويسأل المتجر ديمة بنفسه.
بالدينار الكويتي فقط. ولا تصبح العملية الموافق عليها طلبًا إلا حين تقول ديمة إن المبلغ حُصِّل.
رمز التطبيق
رقم المنصة (PlatformTypeId)
قيمة التفويض (Authorization)
اسم مستخدم التاجر
كلمة مرور التاجر
ترسل مدفوع هذه القيم عند قبول المتجر: مجموعة للتجربة وأخرى للدفع الفعلي.
تقول مدفوع إن الطلب دُفع من دون ذكر المبلغ، لذلك تنتظر كل عملية مراجعة شخص. وتُعاد الأموال من بوابة مدفوع.
اسم العميل التقني (client)
سر العميل التقني (client)
اسم مستخدم التاجر
كلمة مرور التاجر
عدد الدفعات
3 أو 4 كما في عقدك مع تالي. وما دام فارغًا فلن تظهر خطة تحت الأسعار.
ترسل تالي هذه القيم بالبريد الإلكتروني عند قبول المتجر.
ترسل تالي هذا المفتاح بالبريد الإلكتروني. ولا يُعد الطلب مدفوعًا إلا بإشعار من تالي موقَّع به.
بالدينار الكويتي فقط، وفي بيئة التجربة وحدها حاليًا: فوثائق تالي لا تذكر خادمها الفعلي.
لا تذكر وثائق المزود خادمه الفعلي، لذلك لا يمكن استخدام حساب فعلي بعد. ولم يُسأل عن شيء.
رد بوابة الدفع لا يطابق هذه الدفعة، ولا يُعرف هل أُخذ المبلغ. راجع الدفعة في موقع البوابة نفسها.
وصل المبلغ بعد أن أنهى أحد الموظفين هذه الدفعة يدويًا. تأكد هل دفع العميل بطريقة أخرى، ثم أعد المبلغ أو أنشئ الطلب.
لا يمكن إنهاء دفعة يدويًا إلا إذا لم ترد البوابة عليها ردًا واضحًا.
انتظر نصف ساعة من بدء الدفعة، فقد يكون العميل ما زال يدفع.
اكتب ما رأيته في موقع بوابة الدفع.
جاهز لاستقبال المدفوعات
جاهز للاختبار
بانتظار اعتماد الشركة
عملة غير مشمولة بالعقد
السوق غير مصرح به في العقد
منطقة المزوّد غير محددة
تعارض حسابين
يتطلب تحديث الموصل
مفاتيح هذا الحساب ناقصة
العقد غير سارٍ اليوم
لا يوجد إثبات أن المزوّد يخدم هذا البلد
لا يوجد ما يسمح به العقد وإعدادات هذا المتجر معًا
هذا الحساب غير مرتبط بأي متجر بعد
اكتب رمز كل بلد بحرفين، مثل AE
المنطقة اسم قصير وليست عنوان موقع
راجع العملات وأقل مبلغ وأعلى مبلغ لكل منها
اكتب إصدار واجهة المزوّد الذي ينطبق عليه هذا
اكتب المصدر الذي ذكر فيه المزوّد ذلك
تاريخ الإثبات غير صحيح
غيّر شخص آخر بيانات هذا البلد الآن. راجعها ثم احفظ.
اكتب من أكد هذه العملة وفي أي يوم
حل محله حساب تاجر آخر، ويكمل فقط المدفوعات التي استقبلها.
لا تمر أي دفعة عبر هذا الحساب اليوم
سيختلف الاختيار عما هو عليه اليوم، لذلك لم يتغير شيء
سيجد العميل نفس ما يجده اليوم.
يوافق شخص آخر على ما كتبته.
الموافقة على هذه الورقة
اختر سوقًا.
شركة الحساب
أكّده بنفسك
افعل هذا فقط بعد أن ترى هذا التاجر في صفحة مزود الدفع.
يتغير على العميل
تبيع في هذا السوق شركة أخرى. لا يحصّل هذا الحساب لها إلا بورقة تسمح بذلك.
عاد يعمل بإعداداته القديمة.
يعمل بإعداداته القديمة في هذا السوق
يعمل بالإعدادات الجديدة
أصبح يعمل بالإعدادات الجديدة في هذا السوق.
لا يستقبل أي دفعة حتى يؤكد المزود أو شخص أن هذه المفاتيح تخص هذا التاجر.
حساباته وترتيبه تُختار من هذه الصفحات
مكانه في الترتيب
المفاتيح التي يأخذها معه
اتركه فارغًا إذا كان المزود يخبرنا به بنفسه.
اطّلع على نقله
مسموح له بالتحصيل
انقله في هذا السوق
النقل إلى الإعدادات الجديدة
الإعدادات الجديدة
لا توجد ورقة بعد
رقم التاجر عند المزود
رقم المستند أو اسمه
الإعدادات القديمة والجديدة
يُنشأ حساب من المفاتيح التي يستخدمها الآن
مثل رقم رسالته التي تسمح بذلك.
أعده إلى إعداداته القديمة
إذا أعدته عمل كما كان من قبل، وتبقى كل دفعة استقبلها على حسابها.
الحساب الذي يستقبل المال
تمت الموافقة على الورقة.
سُحبت الورقة. لم يعد الحساب يحصّل لتلك الشركة.
كُتبت الورقة، وتنتظر موافقة شخص آخر.
هذه المفاتيح تخص هذا التاجر
يستقبل هذا الحساب أيضًا دفعات متجر أو برنامج آخر
يمكن لهذا الحساب استقبال الدفعات حيث هو مفعّل.
لا يمكن سؤال هذه البوابة من هنا.
سبق البتّ في هذه الورقة.
ما يحمله الحساب
ينتظر الفحص
تنتظر شخصًا آخر
ما قاله المزود
لا يسري عليه ما تكتبه في هذه الصفحات إلا بعد نقله.
ظهوره للعميل
الحساب الوحيد المناسب
اختير لهذه القناة تحديدًا
اختير لطريقة الدفع هذه تحديدًا
حدوده أقرب إلى هذا المبلغ
يأتي أولًا بين ما يساويه
يعمل بإعداداته القديمة
اكتب بيانات الورقة
لا يُعرض على العملاء هناك اليوم، فلا يوجد حساب يُنقل معه.
هذه ما زالت تعمل بإعداداتها القديمة. لن يرى العملاء شيئًا من هذا حتى تُنقل.
إعداداتها القديمة تحدد مكانها هنا.
اسحب هذه الورقة
لا تظهر هنا أي بوابة دفع. الدفع عند الاستلام والتحويل البنكي والمحفظة تتبع إعداداتها الخاصة.
لا يوجد عنوان إشعارات لهذا الحساب بعد.
رسم بلا رقم:
الفترة المقفلة لا تُفتح من هنا.
فرق حتى هذا الحد هو تقريب
تظهر الدفعة هنا بعد أن يدفع العميل عبر بوابة دفع.
حساب تجريبي
الحسابات وقواعدها
بعد الحفظ يظهر مكان لرسمين آخرين.
وافق عليه شخص أو انتهى
هناك رسم آخر لبعض البطاقات أو طرق الدفع، ولم يذكر مزود الدفع نوع هذه الدفعة.
يجب أن يوافق عليه شخص آخر.
تم الحفظ. سيراجعه الآن شخص آخر.
توجد قواعد أخرى للشيء نفسه تبدأ في اليوم نفسه.
قبل الرسوم
الدفاتر مقفلة حتى
بطاقات أجنبية
بطاقات محلية
تغييرها من يوم لاحق
الرسم على
تحويل العملة
اعتراض على دفعة
تحويل إلى البنك
مبلغ ثابت
نسبة ومبلغ ثابت
شرائح بحسب المبلغ
مركز التكلفة
عملة الدفاتر
عملة التسوية
العملة التي يدفع بها العميل
أيام التأخير
أيام إضافية قبل التنبيه
أيام حتى الوصول
هل يعود هذا الرسم عند الاسترداد؟
تُقارن كل دفعة بكشف المزود والتحويل والبنك. لا يتحرك أي مال ولا ينتظر أي عميل بسببها.
اتركه فارغًا لكل العملات.
تسوية بوابة الدفع
المتوقع بعد الرسوم
غير مربوط
ليس بعد
جزئيًا
نعم
رسم مزود الدفع
من مبلغ
رصيد مرحّل
رسم تحويل العملة
اعتراض
رسم الاعتراض
اعتراض كسبه المتجر
ضريبة الرسم
رسم الاسترداد
أُفرج عنه
تحويل إلى البنك
رسم التحويل
سطر لم يُحدد نوعه بعد
محجوز لدى مزود الدفع
لكل ما ليست له قواعد خاصة
في الدفاتر
بعملة التسوية.
يمكن أن تنتهي اليوم أو بعده، وليس قبل أول يوم لها.
الفترة المقفلة لا تُفتح مرة أخرى.
ليس هذا هو السبب
رقمه في قائمة مصادر الكشوف.
نوع المال
آخر يوم لسريانها
اترك المجهول فارغًا. لا نعدّه صفرًا أبدًا.
الباقي للمتجر
يتابعه
إعادتها إلى مسودة
حساب التاجر
لم يعتمد أحد رسوم هذه البوابة بعد
لا يوجد رسم
لا يوجد حساب تاجر بعد
لن تُطبق هذه القواعد على أي دفعة بعد ذلك اليوم.
لا توجد دفعات هنا
لم تكن هناك قواعد لهذه الدفعة، لذلك لا يوجد مبلغ متوقع لها بعد.
لا توجد قواعد سارية بعد
لم يذكرها أي كشف بعد.
لم يُقرأ أي كشف لهذا الحساب بعد
لم يُعلن عن أي تحويل لها بعد.
رقم المحاولة
رقم العقد
رقمها لدى مزود الدفع
مسجلة في Odoo
من الأسبوع بدءًا من 0 للأحد، أو من الشهر.
شخص يكتب السبب وآخر يوافق. لا يُسجل أي قيد لموازنة الفرق.
يمكن تغيير المسودة فقط.
هذه البطاقات فقط
طريقة الدفع هذه فقط
مستحق ولم يصل إلى البنك
تطبيق أندرويد
تطبيق آيفون
رابط دفع
صندوق البيع
اعتراض
دفعات تجريبية
اقتراح هذه القواعد
سعر الصرف
الفعلي
وصل إلى البنك
القواعد سارية
قواعد تنتظر موافقة شخص ثانٍ
احفظ ما غيّرته قبل الاقتراح.
كتابة السبب
دفتر يومية البنك
الحساب الوسيط
الاعتراضات
فرق العملة
الرسوم
ضريبة الرسوم
المال المحجوز
المقبوضات
المبالغ المستردة
محفظة مزود الدفع
كل يوم
مرتين في الشهر
عند طلب المتجر
تمت الموافقة
انتهى بوصول الدليل
ينتظر الموافقة
ينتظر الدليل
ضمن التقريب
تعديل غير متوقع
مبلغ الدفعة
الرسم
ضريبة الرسم
لم يصل الكشف في موعده
ذكر المزود دفعة غير معروفة هنا
سطر لا يخص أي دفعة
سعر الصرف
التحويل أقل من الكشف
الدفعة نفسها ذُكرت مرتين
لم يصل التحويل في موعده
وصل إلى البنك أقل مما حُوّل
وصل إلى البنك أكثر مما حُوّل
تنتظر الموافقة
خصم البنك رسمًا
طالبنا به مزود الدفع
لم يُرد الرسم عند الاسترداد
سبب آخر
خطأ من المتجر
استخدم المزود سعر صرف آخر
غيّر المزود رسومه
هما حركتان مختلفتان
وصلت إلى البنك
فيها فرق
في الكشف ولم تصل إلى البنك
تنتظر الكشف
تسويات بوابات الدفع
يجب أن يصل إلى البنك
سبقك شخص آخر. راجعه مرة أخرى.
بحسب كشف المزود
شرائح بحسب المبلغ
ما زال مال المتجر وليس رسمًا
ضريبة الرسم
نسبة ضريبة الرسم
يحددها المحاسب. لا يُسجل أي قيد من هنا.
أُقفلت دفاتر هذه الأيام.
ينتهي اليوم عند
تمت الموافقة على الفرق وما زال ظاهرًا.
الفرق مفتوح من جديد.
الدليل ومكانه.
رسم الدفعة يُؤخذ من تسويتها
رقم دفعة أو كشف أو تحويل.
رقم طلب أو دفعة أو كشف أو تحويل.
الدفعة الأصلية
المستحق على مزود الدفع
حوّل مزود الدفع
عادت القواعد مسودة.
حُفظت القواعد كمسودة.
تسري القواعد من أول يوم لها.
القواعد التي طُبقت عليها
عندها تأخذ تكاليف التشغيل الرسم الفعلي للبوابة بدل الرسم المقدّر.
حصة هذه الدفعة
مصدر كشوفه
كشف المزود
التحويل والبنك
وصل التحويل ناقصًا، ولا يُعرف من أي دفعة نقص.
هذه تجربة. لم يتحرك أي مال.
المنطقة الزمنية لمزود الدفع
إلى مبلغ
ذُكر مرة ثانية
هناك رسمان للشيء نفسه.
تقسيط بطاقات البنوك
تحويل بنكي
صفحة مزود الدفع
إنستا باي
تحويل يدوي
محفظة الهاتف
كود دفع نقدي
الدفع لاحقًا
تطبيق مزود الدفع
محفظة المتجر
الفروقات
متابعة المستحق على كل بوابة، دفعة بدفعة
المبلغ المتوقع من كل دفعة وما وصل منه فعلًا.
ما يأخذه مزود الدفع
مجموع الكشوف
على ماذا تسري
المتوقع
متى يصل المال
موعد وصول مال كل حساب وما يأخذه مزود الدفع.
أين يُسجل
مكان الدفع
كتابة قواعد جديدة
سعر مزود الدفع
أين وصل المال
قواعد هذا الحساب
موعد التحويل
في أي يوم
أقل رسم
أعلى رسم
ضمن تحويلات وصلت ناقصة، ولم يُحسب هنا في ما وصل
ينتظر من يراجعه
كشف مزود الدفع
في Odoo
رقم التكامل للدفع نقدًا في المنافذ (Kiosk)
رقم التكامل لتقسيط بطاقات البنوك
رقم التكامل لتقسيط valU
رقم التكامل لتقسيط Souhoola
رقم التكامل لتقسيط Forsa
رقم التكامل لتقسيط Aman
رقم التكامل لتقسيط Contact
رقم التكامل لتقسيط MOGO (MID Takseet)
رقم التكامل لتقسيط TRU
رقم التكامل لتقسيط Sympl
رقم التكامل لتقسيط Seven
رقم التكامل لتقسيط KLIVVR
رقم التكامل لتقسيط Halan
رقم التكامل لتقسيط Premium
رقم التكامل لتقسيط Mylo
لحساب في مصر فقط. في لوحة Paymob: Settings ثم Payment Integrations. اترك ما لا تعرضه فارغًا. إذا اختلف الرقم بين عملة وأخرى فاكتب: EGP 123, USD 456
أحد أرقام التكامل غير مفهوم. اكتب الرقم وحده، أو: EGP 123, USD 456
أُلغي الطلب، لكن العميل ما زال يستطيع الدفع له، لأن إنهاء الدفعة لدى بوابة الدفع لم ينجح. أنهِ الدفعة في موقع البوابة
لم تُنهِ بوابة الدفع هذه الدفعة، وما زال العميل يستطيع دفعها هناك. أنهِها هنا فقط إن أردت أن يدفع العميل بطريقة أخرى رغم ذلك
اكتب عدد ساعات حجز البضاعة رقمًا صحيحًا من 1 إلى 720، أو اتركه فارغًا
ساعات حجز البضاعة لرمز الدفع
لا يستطيع أحد غير العميل شراء هذه البضاعة إلى أن يدفع، وقد يبدو المنتج نافدًا إن كثرت الرموز غير المدفوعة. لا تُحجز البضاعة أطول من مدة صلاحية الرمز. اتركه فارغًا لتُحجز بالدقائق المحددة للمتجر كله
لا تُحجز البضاعة بالساعات إلا لطريقة يمكن للعميل أن يدفع بها لاحقًا، مثل رمز الدفع
يستطيع إنهاء دفعة لم ترد البوابة عليها بوضوح
انتهت هذه الدفعة ويستطيع العميل الدفع من جديد
دفعات بلا رد
لا يمكن دفع السلة نفسها مرة أخرى حتى ترد البوابة أو تنهي أنت الدفعة
ماذا قالت البوابة
رد يحتاج أن يقرأه شخص
الرقم لدى البوابة
رقم هذه الدفعة
أنهِ هذه الدفعة
ابحث عن هذه الدفعة في صفحة البوابة أولًا. إذا وصل مالها لاحقًا نسجله ولا ننشئ طلبًا.
كل دفعة لها رد
تظهر هنا كل دفعة لا ترد عليها البوابة
ردّت البوابة الآن ولم نحتج إلى إنهاء شيء
لم يُكتب طلب بعد
دفعة|دفعات|دفعة
الدفع لاحقًا
كيف يعمل؟
قارن بين الخطط
تقرر الشركة بشأن طلبك عند الدفع. ما تراه هنا لا يبدأ شيئًا.
تدفع اليوم
عدد الدفعات
مجموع ما تدفعه
رسوم الشركة
اقرأ الشروط
لم تذكره الشركة
تعرض هذه الشركة خطتها بنفسها.
لم تذكر الشركة شيئًا عن الرسوم.
بلا رسوم
المجموع يشمل رسومًا قدرها :amount
المجموع أعلى من السعر بمقدار :amount
كل يوم
:payments، كل دفعة :amount
تدفع اليوم :amount
تدفع اليوم :first، ثم :payments، كل دفعة :amount
تدفع اليوم :first، ثم :payments
اكتب 0 فقط إذا ذكرت الورقة أنه لا رسوم. الفارغ يعني أنها لم تذكر.
كل البضائع
بلا ترتيب محدد
يوم أو أسبوع أو شهر
اتركه فارغًا إذا كانت الدفعات متساوية.
الدفعة الأولى بالنسبة المئوية
من مبلغ
حتى مبلغ
البضائع المخفضة
المخفضة فقط
غير المخفضة فقط
إخفاء الخطة لا يغيّر الدفع بهذه الشركة.
تحت سعر المنتج
يلزم عقدها بعرض أداتها، ولم يقرر أحد بعد.
يلزم عقدها بعرض أداتها هنا، فلا يمكن إخفاؤها ما دامت الشركة تستقبل الدفع.
يلزم عقدها بعرض أداتها مع كل سعر هنا، فلا يجوز أي شرط يضيّقها.
احفظ الشعار
احفظ الورقة
اتركها مخفية
رابط الشروط
اسم الخطة
هذه الأقسام فقط
هذه المنتجات فقط
هؤلاء البائعون فقط
ما عدا هذه الأقسام
ما عدا هذه المنتجات
ما عدا هؤلاء البائعين
لا توجد في هذا المتجر شركة للدفع لاحقًا.
لم يقرر أحد بعد
لا يُدفع شيء ولا يبدأ أي طلب.
رقم المنتج
على الحاسوب
على خلفية داكنة
على خلفية فاتحة
فقط الملف الذي تعطيه الشركة لتجارها. إلى أن يُرفع يظهر اسمها نصًا.
ترتيب الشركات
الخطة تحت السعر
الخطط تحت السعر
خطط مؤكدة كتابيًا
معاينة
جرّب سعرًا مخفضًا للقطعة
اضبطها
اعرضها
هل تعرض خطتها تحت سعر المنتج؟
شغّل الدفع أو أوقفه
لا تستقبل الدفع هنا، فلا يظهر شيء
تستقبل الدفع هنا
يلزم عقد هذه الشركة بعرض أداتها.
الدفعة الأولى
الدفعة الأخيرة
حُفظ الشعار.
شعار الشركة
أرقامها وبينها فاصلة
أرقامهم وبينها فاصلة، و0 هو المتجر نفسه
هذه الشروط تضيّق ما يسمح به العقد ولا توسّعه أبدًا.
هذه الأرقام غير موجودة:
ليس لهذا الاختيار سعر.
تعرض هذه الشركة خطتها بنفسها. تُستعمل الورقة فقط حيث لا تذكر خطة.
لا تعرض هذه الشركة خطة بنفسها. لا يظهر شيء بلا ورقة معتمدة.
تستقبل هذه الشركة الدفع هنا ولم يقرر أحد بعد. إخفاء الخطة يُبقي الدفع كما هو.
لا يُباع هذا المنتج في هذا السوق.
ما يمكن للعميل دفعه لاحقًا يظهر تحت السعر. رؤيته لا تبدأ أي طلب.
ما تسمح به الشركة عند استعماله
متى تظهر
أين كُتب ذلك
مصدر الملف
أي دفعة تحمل باقي القسمة
بدونه لا تظهر خطة لمبلغ لا يقبل القسمة بالتساوي.
يُكتب المفتاح مرة واحدة ولا يُعرض بعدها.
إثبات البلد وحده لا يفتح شيئًا. يلزم معه عقد وسوق وتشغيل.
إضافة بلد للمزود
معلن ولم يثبت بعد
يستقبل هذه الدفعة حساب آخر
اكتب ما ينص عليه العقد. توسيع الحد هنا لا يوسّع العقد.
كما في العقد
حسابات الشركة المحاسبية
الفرع عند المزود
بأسمائها عند المزود، وبينها مسافة.
أقسام لا يقبلها
أغلق هذا البلد الآن
يبدأ العقد في
ينتهي العقد في
عقود هذه البوابة الموجودة من قبل
البلدان التي يُشحن إليها الطلب
بلدان المزود
بلد العقد
بلد عمل التاجر عند المزود
عملة عرض السعر
ألغه
خطط التقسيط في العقد
حالته في كل متجر
قرأت المصدر وأوافق
معرّفات التطبيقات
يسري فورًا على المدفوعات الجديدة، وما بدأ من قبل يكمل كما كان.
لا يسري إلا بعد موافقة شخص آخر.
كُتب وينتظر موافقة شخص آخر.
أُلغي ولم يتغير شيء.
تخدم عقوده عندئذ البلد الذي وُقّعت فيه.
صفحته، أو رقم رسالته.
اتركه فارغًا إذا لم يكن للعقد نهاية.
اتركه فارغًا إذا لم يعطك المزود رقمًا.
المتبقي للدفع قبل التوصيل والضريبة
العملات والحدود في العقد
مطلوب متى اخترت عملة.
لا يوجد بلد مسجل لهذا المزود
الرقم والمفاتيح
تاريخ قراءة المصدر
تعطل حساب لا يغلق غيره.
العقد الذي يشمل عدة متاجر يُربط بكل منها. لا تكتب مفاتيحه مرتين.
فقط إذا نص العقد على أكثر من ذلك
تقسيط ببطاقة البنك
إنستاباي
رمز يُدفع في منفذ
تطبيق المزود
السعر بعد الخصم
المنتج (رقمه أو رمزه)
مثبت
يُسجل في حسابات
سجّل الشركة أولًا ثم عد إلى هنا.
احفظ وانتقل إلى الاختبار
احفظ العقد
خادم المنطقة
أقسام لا يقبلها
بلدان الطلبات
خطط التقسيط
المتاجر التي يسمح بها العقد
اختبر التوافق
اختر المنطقة. عنوانها معروف ولا يُكتب.
الاتصال بالمزود
العقد واختباره
يخصم الكوبون
تتغير المفاتيح من صفحة الحسابات.
اعتماد التاجر
البلدان مقترحة حسب المتجر. راجعها قبل الحفظ.
يعمل هذا الحساب على إعداداته القديمة
دفع هذه السلة
أصبح هذا البلد مثبتًا.
أُغلق هذا البلد.
هذا الكوبون للتوصيل لا للمنتجات.
لا يباع في هذا السوق منتج بهذا الرقم أو الرمز.
اتُّخذ القرار في هذا من قبل.
ثلاثة أحرف لكل عملة، مثل AED SAR.
اربطه بالأسواق
حرفان لكل بلد، مثل AE SA.
إصدار واجهة المزود
المواقع
ما يسمح به العقد
ما تتركه فارغًا لا يقيّد شيئًا.
مصدر الإثبات عند المزود
الطلبات التي يقبلها
الشركة والبلد
من أكد هذه العملات
الشركة التي تقبض
يلزم تحديث الموصل لهذا البلد
العقد غير سارٍ اليوم
العملة غير مشمولة بالعقد
لا يقبل منتجًا في هذه السلة
السوق غير مصرح به في العقد
لا يوجد إثبات أن المزود يخدم هذا البلد
لا يقبل الطلبات المرسلة إلى هذا البلد
خطة التقسيط غير مفتوحة هنا
العقد لا يذكر هذا الموقع أو التطبيق
اختير لبلد هذا الطلب تحديدًا
يمكن بدء الدفع بهذه الصورة.
لا يمكن بدء الدفع بهذه الصورة.
لا يوجد سوق مناسب لهذا الحساب. لم يُنشأ شيء.
قد تعرض صفحة المزوّد طريقة أخفيتها هنا. أغلقها عنده أيضًا.
لكل حساب قواعده للرسوم والتسوية.
عرض تسوياته
نراسلك بخصوص هذه الدفعة على
نرسل إليه الإيصال وأي جديد عن الدفعة.
اطّلعت على هذه الطريقة بجانب السعر
انتهت مهلة الدفع، ونتحقق الآن إن كنت قد دفعت
انتهت صلاحية هذا الرقم
انتهت مهلة الدفع
رُفضت الدفعة
أُلغيت الدفعة
نراجع دفعتك
امسح الرمز للدفع
ادفع بهذا الرقم
أرسلنا إليك طلب دفع
إن كنت قد دفعت فستظهر النتيجة هنا وحدها. لا تدفع مرة أخرى قبل ذلك.
لم يُخصم أي مبلغ. ما اخترته ما زال محفوظًا، ويمكنك الدفع من جديد.
لم تتم الدفعة ولم يُخصم المبلغ. اختر طريقة أخرى أو حاول من جديد.
نحتاج إلى مراجعتها بأنفسنا. لا تدفع مرة أخرى، وسنتواصل معك.
افتح تطبيق الدفع على هاتفك
امسح هذا الرمز وتأكد من المبلغ
وافق من تطبيقك، ثم عد إلى هنا
توجّه إلى أقرب منفذ أو افتح تطبيقه
أعطهم هذا الرقم وادفع المبلغ كاملًا
احتفظ بالإيصال، وسيكتمل الأمر وحده بعد الدفع
افتح تطبيق البنك أو تطبيق الدفع
تأكد من الاسم والمبلغ، ثم وافق
عد إلى هنا، وستظهر النتيجة وحدها
لديك جهاز آخر؟ امسح الرمز منه
افتح صفحة الدفع
ادفع قبل
بتوقيت
ادفع من هاتفك بطلب دفع
عنوان الدفع الخاص بك
أوافق على إرسال طلب دفع بهذا المبلغ إلى هذا العنوان
أرسل الطلب
تتم الموافقة من تطبيقك وحده. لا نطلب رقمك السري ولا أي رمز وصلك.
لم يصلك الطلب؟
ألغِ الطلب واعرض رمزًا للمسح
لم تصلنا الدفعة بعد. يمكنك إغلاق الصفحة، وستجد الرقم نفسه عند عودتك.
ننتظر تأكيد الدفع. يمكنك إغلاق الصفحة والعودة إليها من سلتك.
دفعت، تحقق الآن
اختر طريقة الدفع
لم نتمكن من التغيير. ما تراه هنا ما زال ساريًا.
اكتب العنوان كاملًا مثل name@instapay، فرقم الهاتف وحده لا يكفي.
وافق أولًا على إرسال الطلب.
لديك دفعة لم تكتمل
المحافظ الإلكترونية
اختر محفظتك
إنستا باي
فوري
بساطة
أمان ومصاري
الوقت المتبقي:
تحصل على رقم وتدفع به في أقرب منفذ أو من التطبيق
تمسح رمزًا أو توافق على طلب دفع من تطبيقك
توافق على الدفع من محفظتك
تدفع على أقساط بعد موافقة الشركة
ادفع من تطبيقك
رقم محفظتك
اكتب رقم محفظتك كاملًا
أُرسل الطلب إلى
كي كارد
اسم المستخدم
رقم الجهاز (Terminal ID)
المفتاح العام من كي كارد
عنوان الدفع الحقيقي
تعطيك إياه كي كارد مع العقد. للتجربة واحد وللدفع الحقيقي آخر
اطلبه من كي كارد. يثبت أن الإشعار منها فعلًا. ومن دونه يسأل المتجر كي كارد بنفسه كل بضع دقائق
تجده في عقدك مع كي كارد، وينتهي بـ qi.iq. اتركه فارغًا لحساب التجربة
بالدينار العراقي فقط ومن دون كسور. كي كارد هي من تحدد الطرق الظاهرة في صفحتها، فاطلب منها إبقاء التقسيط (أقساطي) مغلقًا
اكتب اسم المستخدم وكلمة المرور ورقم الجهاز
الحساب الحقيقي يحتاج إلى العنوان المذكور في عقدك. ينتهي بـ qi.iq وليس عنوان التجربة
كي كارد تعرف هذا الجهاز. لم تُجرَ أي عملية دفع
رفضت كي كارد اسم المستخدم أو كلمة المرور أو رقم الجهاز
لم يصل رد واضح من كي كارد. حاول مجددًا بعد دقائق
زين كاش
رقم العميل (Client ID)
الرمز السري (Client Secret)
مفتاح API
عنوان الدفع الحقيقي
تعطيك إياه زين كاش مع العقد. للتجربة واحد وللدفع الحقيقي آخر
يثبت أن الإشعار من زين كاش فعلًا، وهي ترسل الإشعارات للدفع الحقيقي فقط. أعطِ زين كاش عنوان الإشعارات لهذا الحساب كي تسجّله
تعطيك إياه زين كاش عند فتح الحساب الحقيقي، وينتهي بـ zaincash.iq. اتركه فارغًا لحساب التجربة
بالدينار العراقي فقط ومن دون كسور. صفحة الدفع التي لم تُدفع تُغلق وحدها ولا يمكن إلغاؤها من هنا
اكتب رقم العميل والرمز السري
الحساب الحقيقي يحتاج إلى العنوان الذي أعطتك إياه زين كاش. ينتهي بـ zaincash.iq وليس عنوان التجربة
تعرف زين كاش هذه المفاتيح لكنها لا تسمح لها باستلام المدفوعات وقراءتها وردّها معًا. اطلب من زين كاش السماح بالثلاثة
قبلت زين كاش هذه المفاتيح. لم تُجرَ أي عملية دفع
رفضت زين كاش رقم العميل أو الرمز السري
لم يصل رد واضح من زين كاش. حاول مجددًا بعد دقائق
رقم التاجر (MID)
تجده تحت اسم المستخدم في لوحة Kashier ويبدأ بـ MID
أنشئه من Developers ثم Integrations ثم Secret Keys، مع هذه الصلاحيات: كتابة Payment sessions، وقراءة وكتابة Transactions
مفتاح الدفع (Payment API Key)
يثبت أن الإشعار من Kashier فعلًا. تجده في لوحتها ضمن Integrations
مدة صلاحية طلب InstaPay
اكتب القيمة المذكورة في عقدك مع Kashier، مثل 30. لا تنشر Kashier إن كانت بالدقائق. ومن دونها لا يظهر InstaPay لأحد
حقل رمز QR في InstaPay
اسأل Kashier في أي حقل من ردّها يأتي رمز QR واكتب مساره هنا. ومن دونه لا يُطلب رمز QR، وتعمل الطلبات المرسلة إلى عنوان InstaPay فقط
أسماء شركات التقسيط في صفحة الدفع
كما يسمّيها عقدك، مثل: forsa=forsa, mogo=mogo. اسم valU معروف مسبقًا. والشركة التي لا اسم لها هنا لا تظهر
يعمل InstaPay ومحافظ الهاتف وبساطة والتقسيط بالجنيه المصري فقط. ويجب أن تكون كل طريقة مفعّلة في عقدك مع Kashier.
اكتب رقم التاجر
أحد المفتاحين ناقص أو فيه مسافة. انسخه من جديد
رقم التاجر يختلف عن الرقم الذي فُتح به هذا الحساب
هذا المفتاح السري للبيئة الأخرى. للتجربة مفاتيح وللدفع الفعلي مفاتيح غيرها
قبلت Kashier المفتاح السري. أما رقم التاجر ومفتاح الدفع فتثبتهما أول دفعة.
رفضت Kashier المفتاح السري. تأكد أنه مفعّل، وأن له صلاحية قراءة العمليات، وأن عنوان هذا الخادم مسموح
لم تردّ Kashier. حاول بعد قليل
الدفع عبر AsiaPay
رمز التاجر
رقم التطبيق (App ID)
مفتاح التطبيق (App Key)
سر التطبيق (App Secret)
المفتاح الخاص (Private Key)
يوقّع كل طلب إلى AsiaPay ويتأكد من كل إشعار يصل منها
عنوان الدفع الفعلي
تعطيه AsiaPay مع العقد. يبدأ بـ https وينتهي بـ asiapay.iq. حساب التجربة لا يحتاجه
بالدينار العراقي فقط. ترد AsiaPay المبلغ كاملًا ولا ترد جزءًا منه. وما دامت صفحتها تقبل الدفع فلا تفتح طريقة دفع أخرى للطلب نفسه.
واحدة من القيم الخمس التي أعطتها لك AsiaPay ناقصة
رمز التاجر غير الرمز الذي فُتح به هذا الحساب
اكتب عنوان الدفع الفعلي الذي أعطته لك AsiaPay. عنوان التجربة لا يُقبل هنا
قبلت AsiaPay مفتاح التطبيق وسره. أول دفعة تثبت رمز التاجر ورقم التطبيق والمفتاح الخاص.
رفضت AsiaPay مفتاح التطبيق أو سره
لم ترد AsiaPay. أعد المحاولة بعد قليل
الدفع عبر ويل
مفتاح الربط (API)
تنشئه من لوحة ويل ويُرسل مع كل طلب
سر الإشعارات
أنت تختاره: من 10 إلى 255 حرفًا لا يمكن تخمينها. توقّع به ويل كل إشعار
بالدينار العراقي فقط، دون كسور، وأقل مبلغ 1,000. ويل هي التي تختار طرق الدفع الظاهرة في صفحتها، ولا يستطيع المتجر إخفاء أي منها. إذا كانت إحداها ممنوعة في هذا المتجر فاترك ويل مغلقة.
يعيد المتجر هذا المبلغ إلى العميل عن دفعة تمت عبر ويل، بعد أن وافق المتجر على الاسترداد. رقم هذا الاسترداد هو
مفتاح الربط ناقص
اكتب سرًا للإشعارات من 10 إلى 255 حرفًا
قبلت ويل مفتاح الربط. لكنها لا تذكر هل المفتاح للتجربة أم للدفع الفعلي، وأول دفعة تثبت ذلك.
رفضت ويل مفتاح الربط
لم ترد ويل. أعد المحاولة بعد قليل
لا يوجد في حساب Paymob رقم تكامل لطريقة الدفع هذه بهذه العملة. اكتبه في الحساب أولًا.
الرقم المكتوب هنا لطريقة الدفع هذه يختلف عن الرقم الموجود في حساب Paymob.
لا تقدّم Paymob طريقة الدفع هذه في منطقة هذا الحساب.
ستعرض صفحة Paymob طريقة دفع أغلقها هذا المتجر. افتح طرق الدفع واحدة واحدة بدلًا من الصفحة.
ڤاليو
سهولة
فرصة
تقسيط أمان
كونتكت
موجو (ميد تقسيط)
سيمبل
سيفن
كليفر
حالا
بريميوم
مايلو
أوكتو
ماي فوري تقسيط
إرادة للتمويل
قبل تشغيل المتجر تتأكد تابي من أن سطرها ظاهر تحت كل سعر، في صفحة المنتج وفي السلة، مهما كان المبلغ.
اختر طريقة الدفع، واكتب اسم البرنامج بحروف إنجليزية صغيرة وبدون مسافات
طريقة الدفع هذه لا تتبع أي حساب في هذا المتجر
افتح طريقة الدفع هذه للحساب أولًا
صفحة بوابة الدفع هذه تعرض أيضًا طريقة دفع أغلقها هذا المتجر. اطلب من مزود الخدمة رقم ربط لا يتضمنها
المبلغ المدفوع بهذه الطريقة لا يرجع عن طريق بوابة الدفع. افتح مطالبة ليتابعها موظف
إرجاع المبالغ متوقف لطريقة الدفع هذه
طريقة الدفع هذه متوقفة لهذا الحساب
هذا البرنامج متوقف لهذا الحساب
خطة التقسيط هذه غير متاحة من هذا الحساب لهذا المبلغ
عنوان طلب الدفع أو موافقة العميل غير موجودة
خطة
البنوك وشركات التقسيط
مدفوعات جديدة
الظهور في المنتج والسلة
رقم هذه الطريقة عند المزوّد
طرق الدفع والشركات في هذا السوق
رقم السطر هو مكان الطريقة أمام العميل. ورقم الحساب يحدد من يأخذ الدفعة أولًا: الأصغر قبل الأكبر.
بلا رقم تظهر في مكان بوابتها
لكل سطر ثلاثة مفاتيح مستقلة. إذا أوقفت المدفوعات الجديدة، نستمر في متابعة ما بدأ منها حتى ينتهي.
لم تُضف بنوك أو شركات لهذا الحساب. يفتح الطرق المختارة في «طرق الدفع والقنوات».
الحدود والرقم عند المزوّد
فقط إذا أعطى المزوّد هذه الطريقة رقمًا خاصًا بها
إضافة بنك أو شركة أو خطة
البنك أو الشركة
بحروف إنجليزية صغيرة مثل valu. اكتب البنك برمزه عند المزوّد.
فقط للتحكم في خطة واحدة وحدها
أضفه إلى المسودة متوقفًا
بعد أول سطر هنا لا يفتح الحساب إلا السطور المشغّلة. نضيف سطرًا لكل طريقة مفتوحة الآن حتى لا تُغلق طريقة دون علمك. وإذا حذفت كل السطور، يفتح كل طرقه المختارة من جديد.
لا تظهر في صفحة المنتج ولا في السلة
محفظة بنكية
منفذ Paymob
أمان
بساطة
كونتكت
إي آند موني
إرادة
فوري
فرصة
حالًا
كليفر
تقسيط ماي فوري
مايلو
أوكتو
أورنج كاش
بريميوم
سڤن
سهولة
سمبل
ڤاليو
فودافون كاش
وي باي
الشركة تقرر بعد الطلب.
تدفع اليوم :first، ثم :payments، كل دفعة :amount، والأخيرة :last
تعرف على الخطط عند الدفع
هذه الخطة تختلف عن التي اخترتها قبل ذلك. راجعها قبل أن تدفع.
اطلعت على الخطة الجديدة
ببطاقة بنك. يظهر بعد شركات التقسيط.
الأولى اليوم
حصة المتجر من تكلفة التقسيط
حصة المتجر من تكلفة التقسيط
حصة المتجر من تكلفة التقسيط
دفع العميل مرتين
وصل الدفع بعد إلغاء الطلب
وصل الدفع بعد انتهاء حجز المنتجات
رفضت بوابة الدفع رد المبلغ
مبلغ مستحق للعميل
يجب أن يكون المبلغ أكبر من صفر ولا يزيد على الدفعة.
يوجد مبلغ مستحق مسجل على هذه الدفعة.
أنت تتابع هذا الأمر الآن.
سأتابع هذا الأمر
تم التسجيل، ولم ينتقل أي مبلغ.
بوابة الدفع لا تستطيع رد هذا المبلغ
سجل المبلغ المستحق للعميل. يبقى مفتوحا حتى يتفق شخصان، ولا ينتقل أي مبلغ من هنا.
سجل المبلغ
البنك أو شركة التقسيط
هذا البنك أو شركة التقسيط فقط
الاسم المختصر بحروف إنجليزية، مثل valu
منها حصة المتجر من التقسيط
تقرير بوابات الدفع
ما دفعه العملاء وما رد إليهم وما أخذته البوابات وما وصل فعلا
عرض حسب
حسب المتجر
حسب الشركة
حسب حساب التاجر
حسب بوابة الدفع
حسب طريقة الدفع
حسب البنك أو شركة التقسيط
حسب الشهر
المحاولات
المدفوعة
الرسوم وضريبتها
غير متطابقة
دفعات لم تعرف رسومها أو مبلغها بعد
الرسوم هي رقم بوابة الدفع إن ورد في كشفها، وإلا فالرقم المتوقع.
المحصل
التقرير
رد للعملاء
لم يصل بعد
رقم المتجر (Store ID)
يعطيك إياه FastPay مع كلمة مرور المتجر
كلمة مرور المتجر
تبقى على الخادم، ولا تصل إلى التطبيق أو المتصفح أبدًا
عنوان الخدمة
اكتب العنوان المذكور في عقدك مع FastPay. عنوان التجربة غير عنوان الدفع الحقيقي
المفتاح السري لإعادة المال
تجده في Store Details في لوحة التاجر لدى FastPay. من دونه لا يُعاد أي مبلغ من هنا
بالدينار العراقي فقط، ومن دون كسور. يُعاد مال الدفعة من هنا مرة واحدة، كله أو جزء منه، وما بعد ذلك يتم من لوحة FastPay.
رقم المتجر أو كلمة مروره غير مكتوب
رقم المتجر يختلف عن الرقم الذي فُتح به هذا الحساب
هذا ليس عنوان https تابعًا لـ FastPay
هذا العنوان للبيئة الأخرى: للتجربة عنوان وللدفع الحقيقي عنوان آخر
قبل FastPay رقم المتجر وكلمة مروره. وأول دفعة تثبت الباقي.
رفض FastPay رقم المتجر أو كلمة مروره. انسخهما من جديد
لم يرد FastPay. حاول مرة أخرى بعد قليل
المصرف العراقي الأول (FIB)
المصرف العراقي الأول (FIB)
معرّف العميل (Client ID)
يعطيك إياه المصرف مع المفتاح السري
المفتاح السري (Client secret)
يبقى على الخادم، ولا يصل إلى التطبيق أو المتصفح أبدًا
عنوان الخدمة
يلزم للدفع الحقيقي فقط: اكتب العنوان المذكور في عقدك مع المصرف. وللتجربة اتركه فارغًا
المدة التي يمكن فيها إعادة الدفعة
كما في عقدك: P7D تعني سبعة أيام، وPT48H تعني 48 ساعة. يُبلَّغ المصرف بها عند إنشاء الدفعة، فالدفعة التي أُنشئت من دونها لا يمكن إعادتها من هنا
بالدينار العراقي فقط، ومن دون كسور. تُعاد الدفعة كاملة، وفقط إذا كان عقدك مع المصرف يسمح بذلك.
معرّف العميل أو المفتاح السري غير مكتوب
معرّف العميل يختلف عن الذي فُتح به هذا الحساب
اكتب عنوان الخدمة للدفع الحقيقي
هذا ليس عنوان https تابعًا للمصرف العراقي الأول
هذا العنوان للبيئة الأخرى: للتجربة عنوان وللدفع الحقيقي عنوان آخر
مدة إعادة الدفعة مكتوبة بشكل خاطئ. اكتبها مثل P7D أو PT48H
قبل المصرف المفاتيح. وأول دفعة تثبت الباقي.
رفض المصرف معرّف العميل أو المفتاح السري. انسخهما من جديد
لم يرد المصرف. حاول مرة أخرى بعد قليل
كي كارد
زين كاش
فاست باي
المصرف العراقي الأول
آسيا باي
افتح تطبيق FIB
افتح تطبيق FIB للأعمال
افتح تطبيق FIB للشركات
أو اكتب هذا الرمز في التطبيق
لا يمكن إلغاء هذا الرقم. إذا اخترته، فلن تستطيع الدفع بطريقة أخرى حتى تنتهي مدته
لا أحد يستطيع إلغاء هذا الرقم لدى بوابة الدفع. إذا سمحت للعميل بالدفع بطريقة أخرى، فقد يدفع مرتين. اكتب السبب
مبالغ تُرد يدويًا
لا يُرسل شيء من هنا. أعد المال أولًا، ثم سجّل ذلك.
سبب الانتظار
البوابة لا تستطيع رد هذا المبلغ
لم تخبرنا البوابة هل ردّت المبلغ
سجّل ما حدث
هل استلم العميل هذا المبلغ؟
نعم، وصل المبلغ إلى العميل
لا، وأغلق هذا الطلب
اختر هل استلم العميل المبلغ.
ما يثبت ذلك، مثل رقم التحويل
لا توجد مبالغ تنتظر الرد
يظهر هنا كل مبلغ لا تستطيع البوابة إتمام رده.
أُغلق هذا الطلب وسُجّل.
ردّت البوابة الآن، فلم نحتج إلى تسجيل شيء.
ينتظر الموافقة
سُجّلت الورقة وهي تنتظر الموافقة.
المزوّد هو من يختار طرق الدفع داخل صفحته.
إن أراد العميل طريقة أخرى
ينتظر حتى تنتهي صلاحية هذا الرقم، لأن لا أحد يستطيع إلغاءه
بلا رد من البوابة
أرقام لم يدفعها العملاء بعد
ينتظر العميل
يمكن دفعه حتى
اسمح للعميل بالدفع بطريقة أخرى
لا يوجد رقم دفع لم يُدفع بعد
يظهر هنا كل رمز أو طلب دفع ما زال العميل يستطيع دفعه
كلمة مرور الواجهة البرمجية
عنوان عقد المزوّد ناقص
عنوان MTN من العقد ناقص. يُضاف إلى قائمة المتجر قبل فحص الحساب.
هذا ليس عنوانًا لـ MTN يعرفه المتجر
اختر خطة السداد
نسأل الشركة عن خططها
الخطة التي اخترتها لم تعد متاحة. راجع الخطط واختر من جديد.
اطّلعت على هذه الخطة بجانب السعر
الخطة التي اطّلعت عليها بجانب السعر غير متاحة لهذا المبلغ. اختر واحدة من هذه الخطط.
أعادت بوابة الدفع هذا المبلغ
لا تستطيع بوابة الدفع إعادة هذا المبلغ بنفسها، فصار مهمة لموظف في قائمة المبالغ التي تُعاد يدويًا. لم يُرسل شيء بعد
رفضت بوابة الدفع إعادة هذا المبلغ، ولم يُرسل شيء. يمكن المحاولة مرة أخرى
استلمت بوابة الدفع طلب إعادة المبلغ ولم تنهه بعد. اضغط لاحقًا لمعرفة النتيجة، ولن يُرسل مرتين
لا يُعرف بعد هل أعادت بوابة الدفع هذا المبلغ، ولن يُرسل مرتين. إن لم يصل جوابها، يؤكد موظف ما حدث من قائمة المبالغ التي تُعاد يدويًا
تعذر تحديد ما يقابل هذا المبلغ من الدفعة الأصلية، فلم يُرسل شيء
أُعيد هذا المبلغ من قبل
هذا المبلغ في طريقه إلى العميل عبر بوابة الدفع، فلا يمكن اختيار طريقة أخرى أو رفض الطلب
دُفع هذا الطلب عبر المنصة، لذلك تعيد المنصة وحدها مبلغه
إذا اخترت الإعادة بطريقة الدفع نفسها، تُرسل بوابة الدفع المبلغ إلى العميل عند الضغط على الزر
إذا اخترت الدفع الرقمي، تُرسل البوابة التي استلمت المبلغ المال إلى العميل عند الضغط على الزر
حسابات الموردين
ما علينا لكل مورد، وما لنا عنده، وما نطالبه به. لا يُخصم أحدها من الآخر.
أضف فاتورة
احفظها كما كتبها المورد. لا تُحسب في التكاليف حتى تُعتمد.
أضف إشعارهم الدائن
اعتُمدت الاتفاقية
حُفظت الاتفاقية مسودةً
أُلغيت الاتفاقية
الاتفاقيات مع الموردين
هل يشتري المتجر البضاعة ويبيعها، أم يكون وسيطًا بعمولة فقط.
كل ما بقي
المبلغ غير معروف
الاعتماد يُدخل السطور الموزعة في التكاليف، ولا يدفع شيئًا.
طالِب به
الفاتورة التي يرسلها المورد
الفاتورة التي يصححها
للإشعار الدائن فقط: رقم تلك الفاتورة في هذه اللوحة.
رسوم
وُزّع السطر
فاتورة المورد
النوع يجب أن يكون goods أو shipping أو fee
يجب أن يحمل الصف الأول أسماء الأعمدة، ومنها amount أو unit_price
لا مبلغ فيه ولا سعر
رقم غير مكتوب بصيغة بسيطة مثل 1234.50
الملف غير محفوظ بترميز UTF-8
نص أطول من اللازم
السطور أكثر من 500
الضريبة تكلفة علينا
الضريبة ليست تكلفة علينا
لم يُقرَّر بعد
اعتُمدت الفاتورة
حُفظت الفاتورة
فواتير الموردين
فواتير الموردين الذين يرسلون البضاعة إلى العملاء مباشرة، وإشعاراتهم الدائنة.
أُقفلت الدفاتر حتى هذا اليوم
ألغِ الطلب
بعد إرسال الطلب إلى المورد، لا تُلغى القطع إلا بموافقته.
مطالبة على المورد
حُسب ثم أُلغي
سعر خاطئ
أرجعه العميل
وصل أقل مما حُسب
تنازلنا عنها
سُدّد بعضها
سُوّيت
تنازلنا عن المطالبة
فُتحت المطالبة
مطالبات بلا مبلغ
أقفل الدفاتر
الدفاتر المقفلة
تكاليف الأيام المقفلة لا تتغير. والفاتورة التي تصل بعدها تُسجل في الأيام المفتوحة.
مقفلة حتى
قناة البيع
المورد
ما حُصّل من العميل
منفصل عما علينا للمورد.
أُخذ من العميل
سُلّم إلينا
حُفظ التحصيل
تكلفة القطعة
حُفظت التكلفة
بلد المتجر
عمولة صانع المحتوى
سُلّم إلى العميل
رجع إلى المورد
أرسله المورد
حُفظ. لم يتغير مخزوننا.
قبله المورد
لم يُرسل بعد
أُرسل إلى المورد
في الطريق إلى العميل
ينتظر أن يرسله Odoo
حسابات الموردين
سجّل ما دُفع للموردين، وما استُعمل منه، وما عليهم لنا. لا يدفع لأحد.
فواتير الموردين
فاتورة المورد بعد اعتمادها تصير تكلفة السطور التي تخصها.
قراءة شحنات خدمات الموردين
الشحنة التي تستلمها خدمة المورد تكتب الطلب ورقمه ورقم تتبعه بنفسها.
يجوز أن يرسل Odoo الطلب
يمكن عندها أن تنص الاتفاقية على أن Odoo هو من يطلب من المورد لا المتجر. الطلب من جهة واحدة فقط.
بضاعة يرسلها الموردون
حدد لكل سطر من البيع مصدر بضاعته، مع طلب واحد لكل مورد. المفاتيح الأخرى تحتاج هذا المفتاح.
وزّع
حدد الطلب الذي يخصه كل سطر. لا يمكن أن تزيد الأجزاء على السطر.
وزّع بحسب تكلفة البضاعة
فاتورة المورد الذي أرسل البضاعة
تكلفة تقديرية بانتظار فاتورة المورد
كل القنوات
كل الشركات
كل الحالات
كل الموردين
في كل مكان
ملف الفاتورة
يُحفظ بشكل خاص مع الفاتورة. وتُقرأ السطور من ملف CSV.
الصف الأول يحمل أسماء الأعمدة
من وإلى
تنازل عنها
بضاعة يرسلها الموردون
البضاعة التي تذهب من المورد إلى العميل مباشرة لا تدخل مخزوننا أبدًا.
بضاعتنا في مستودع القناة
بضاعتنا، تجهزها وترسلها شركة أخرى
بضاعتنا في مخزن شركة أخرى
مستودعنا
من المورد مباشرة
لم يُحدَّد بعد
بائع في السوق
يرسل Odoo هذا الطلب، أو تنطبق اتفاقيتان معًا
ضمن التكاليف
إشعار دائن من مورد يرسل إلى العملاء
فاتورة مورد يرسل إلى العملاء
احفظ الفاتورة
نوع البيع
سطر من طلب
مصدر بضاعة كل سطر، وما يبقى منه ربحًا.
سطور رُبطت برقمها:
انظر وقرر
أبطلها
الهامش، ما زال تقديريًا
الهامش غير معروف بعد
سجّله مرسلًا
لا يوجد سعر صرف معروف لذلك اليوم
لم يُطلب من المورد بعد
ما دُفع لهم
اكتب ما دُفع فعلًا. هذه الصفحة لا تدفع شيئًا. تعبئة المحفظة ليست تكلفة، واستعمالها لفاتورة هو السداد.
استُعمل للفاتورة
اتفاقية جديدة
تبقى مسودة حتى يعتمدها شخص آخر، ولا تُعدَّل بعد ذلك.
لا حركة في حسابات الموردين بعد
يظهر الحساب مع أول فاتورة معتمدة أو دفعة أو مطالبة.
لا اتفاقيات بعد
لا يأتي سطر من المورد مباشرة إلا بعد اعتماد اتفاقية معه.
لا فواتير موردين هنا
حتى تصل الفاتورة تبقى تكلفة البضاعة تقديرية.
لا طلبات للموردين هنا
افتح بيعًا، وحدد السطور التي يرسلها المورد، ثم جهّز الطلبات.
لا يوجد بيع بهذا الرقم
بلا مورد
لم يوزَّع بعد
لم يُستخدم بعد
لم يُرسل شيء بعد
الرقم عند المورد
رقم المستند
فقط حين يكون المتجر وسيطًا
افتح بيعًا
افتح حساب مورد
افتح البيع
طلب من قناة بيع
طلب من المتجر
عمولتنا
رقمنا أو رقمهم أو رقم التتبع
يُدفع قبل
جهّز الطلبات
سجّل مبلغًا مدفوعًا
يرسل Odoo الطلب
يرسل المتجر الطلب
حُفظ قبول المورد
سُجّل الطلب مرسلًا
طلبات الموردين
طلب واحد لكل مورد في البيع، من الطلب حتى التسليم.
الطلبات جاهزة
احفظها مسودة
خدمة الشحن التي ترسل عنهم
حُفظ مصدر البضاعة
فاتورة مورد
إشعار دائن من مورد
دفعة مقدمة
تعبئة محفظة عندهم
موردون لم يُطلب منهم بعد
اترك التكلفة فارغة إن لم تُعرف: تبقى غير معروفة ولا تُحسب صفرًا.
أُلغيت هذه الاتفاقية. اكتب اتفاقية جديدة.
توجد اتفاقية معتمدة أخرى تنص على غير ذلك للمكان والأيام نفسها.
هذا الطلب مرتبط بشحنة أخرى.
يجب أن يعتمد شخص آخر ما كتبته.
مجموع السطور لا يساوي إجمالي الفاتورة.
تحتاج الفاتورة إلى سطر واحد على الأقل.
هذه الفاتورة مبطلة.
السعر والكمية والخصم لا تعطي مبلغ السطر.
السطر بضاعة أو شحن أو رسوم.
سطر بلا مبلغ ولا سعر.
فواتير الموردين متوقفة.
الدفاتر مقفلة أصلًا حتى يوم أبعد.
هذه المطالبة مغلقة.
الوساطة تحتاج عمولة بين 0 و100 بالمئة.
لا توجد لهذا المورد فاتورة كهذه لتصحيحها.
اذكر ما حدث وعدد القطع ورقم المستند.
تنتهي الاتفاقية قبل أن تبدأ.
لا يمكن أن يكون الرقم هنا أقل من صفر.
المتجر وسيط في هذه البضاعة فقط، ففاتورتها ليست علينا.
اذكر عدد قطع البضاعة في هذا الجزء.
ذلك السطر يخص شركة أخرى من شركاتنا.
ذلك السطر طُلب من مورد آخر.
هذا السطر لم يعد موجودًا.
اذكر سبب المبلغ، وقيمة أكبر من صفر، ورقم المستند.
هذا المبلغ وهذه الفاتورة من حسابين مختلفين.
سيُحسب عدد قطع أكبر مما طُلب.
سيُرد أكثر مما حُسب.
هذا أكثر مما بقي.
هذا أكثر مما بقي للسداد.
ستزيد الأجزاء على سطر الفاتورة.
ما لنا عند المورد أقل من ذلك.
سيُسلَّم أكثر مما حُصّل.
لا توجد قطع بهذا العدد في هذا السطر.
لا توجد اتفاقية معتمدة مع هذا المورد تشمل هذا البيع.
الطلب ليس في هذه المرحلة.
لا يجوز أن يرسل Odoo الطلبات ومفتاحه متوقف.
يرسل Odoo هذا الطلب، فلا يرسله المتجر أيضًا.
هذا الجزء ضمن التكاليف أصلًا. يُصحَّح بإشعار دائن.
اذكر السبب.
رقم المستند هذا محفوظ بمبلغ آخر.
هذه الحوالة محفوظة لهذا المورّد بنوع آخر. الحوالة الواحدة تُحسب مرة واحدة.
حدد هل يشتري المتجر ويبيع، أم هو وسيط فقط.
أُلغي هذا البيع.
طُلب من المورد بالفعل. لا تُلغِ إلا بعد موافقته.
اكتب الرقم الذي أعطاه المورد.
اختر أحد موردينا.
طُلب هذا السطر من المورد بالفعل.
حدد ما تعنيه ضريبة هذه الفاتورة لنا.
تنطبق اتفاقيتان على هذا البيع بالتساوي. ألغِ إحداهما.
المتجر يشتري ويبيع
المتجر وسيط فقط
هذا متوقف
حُفظت المفاتيح
حُفظ قرار الضريبة
وصلت الفاتورة
قبِل المورد
وافق المورد
هذه التكلفة من المورد
طُلب من المورد
اضغط بعد أن ترسل الطلب. هذه الصفحة لا ترسل رسالة.
ضريبة هذه الفاتورة
حتى يقرر شخص هل الضريبة تكلفة علينا، تبقى التكلفة تقديرية.
لنا عندهم
لا شيء عليهم لنا
هذا السطر غير مرتبط بطلب بعد
كما كُتب في الفاتورة. يجب أن يساويه مجموع السطور.
حرفان، أو اتركه فارغًا لكل البلدان
استعمله لفاتورة
نطالبهم به
علينا لهم
سبب المبلغ
دور المتجر
ما عليهم لنا
تبقى مفتوحة حتى يصل إشعارهم الدائن، وليست مالًا قبل ذلك.
أين تسري
مصدر البضاعة
من يرسل الطلب
من أخذ المال
سبب المطالبة
أودو يحسب مخزون هذا المنتج. غيّره هناك.
بيع مؤكد في أودو أُلغي هنا
بيع مؤكد في أودو تغيّر هنا
يُعمل بالرقم لمدة
يؤكده موظف في أودو
يقرر موظف
بيع لم تُسجل ضريبته
الأسواق تعطي مبلغ الضريبة ولا تذكر نوعها. اسأل المحاسب.
متاجر أخرى تبيع هذه القطع أيضًا. اجعل أودو يحجز القطع لمن يدفع، واختر نوع التسليم ومكان العملاء.
مبالغ البيع
يجب أن يساوي المجموع في أودو ما يدفعه العميل هنا. البيع المختلف لا يُؤكد.
أُنشئ طلب من هذا البيع.
رف آخر يبيع من هذا المكان في أودو. يجب أن يسأل كلاهما أودو قبل أن يدفع العميل.
فور تقديم الطلب
في متاجر أخرى أيضًا
في هذا المتجر فقط
يُلغى في أودو ويُكتب من جديد
يُلغى في أودو أيضًا
أعد الحساب إلى المتجر أولًا، ثم غيّر الرف.
الربط مع أودو
جهة اتصال للضيوف
رقم جهة الاتصال في أودو التي تُكتب عليها الطلبات بلا حساب.
جهة اتصال للأسواق
تالف أو لم يُفحص
الأيام الباقية قبل انتهاء الصلاحية
لا تُباع دفعة بقي لها أقل من ذلك.
التسليمات في أودو
ما قاله أودو عن البضاعة الخارجة والراجعة. حالة الطلب لا تتغير بذلك.
الحقل الذي فيه العلامة
الاسم التقني لحقل في بيع أودو يقول من أي متجر هو.
أرقام قديمة
متاح للبيع
إعادة الحساب إلى المتجر
تعود لهذا الرف أرقام ما قبل الفتح. عُدّ البضاعة بعد ذلك.
بضاعة رجعت
بضاعة خارجة
وصل الرقم في
الفرق المقبول بين المجموعين
للتقريب فقط، مثل 0.005. الفارغ يعني لا فرق.
كيف يُبلَّغ أودو بالمبيعات
ما لا يُقرَّر هنا يبقى بيد الموظف. الحفظ لا يشغّل شيئًا.
في أودو
تُرك كما هو.
محجوز لعملاء يدفعون الآن
نوع التسليم في أودو
نوع الاستلام في أودو
اجعل أودو يحسب هذا الرف
من الآن لا يكتب أحد مخزون هذه المنتجات هنا. تأكد أولًا أن أرقام أودو صحيحة.
مخزون المنتجات المربوطة بأودو يأتي منه. والباقي يبقى كما هو.
أطول عمر للرقم
لا يُباع من رقم أقدم من ذلك.
صار طلبًا
أنشئ طلبًا منه
إنشاء الطلبات من المبيعات المعلَّمة تلقائيًا
عند الإيقاف ينتظر كل بيع في «الموضوع جانبًا» حتى يقرر موظف.
علامة هذا المتجر
حدد أولًا من يقوم بكل خطوة.
لا يوجد ربط مع أودو بعد
اربط أودو واختر شركته أولًا.
لم يصل خبر أي تسليم
تظهر التسليمات هنا عندما يبلغنا أودو بها.
لا يوجد منتج في هذا الرف مربوط بأودو بعد.
لا يوجد رف للمتجر بعد
رفوف شركات الشحن والأسواق تحسبها هي ولا تظهر هنا.
لم يُقرَّر
لم يصل بعد
لا يُباع
لم يصل خبر عن هذا الرف بعد
تُقرأ أرقام أودو كل عشر دقائق.
لا يوجد شيء موضوع جانبًا
ما لا يتفق بين المتجر وأودو يظهر هنا مع سببه.
الرقم في أودو
رقم طلب أو تسليم أو شحنة
رقم الضريبة في أودو
أودو
أودو يحسب من الآن
أودو يحسب هذا الرف
أودو يحسب هذا الرف الآن.
ملغى
ينتظر البضاعة
لم يجب أودو كما يلزم. لم يتغير شيء.
لا توجد في أودو جهة اتصال بهذا الرقم في هذه الشركة.
البيع بدأ في أودو وينتظر قرارًا
أُلغي هنا بعد خروج البضاعة
ملغى هنا وما زال مؤكدًا في أودو
ملغى في أودو وما زال مفتوحًا هنا
تغيّر هنا بعد خروج البضاعة
تغيّر هنا بعد إصدار الفاتورة
تغيّر هنا بعد تأكيده في أودو
العملة مختلفة
العميل غير مربوط بأودو
تم البت في هذا من قبل
خرجت البضاعة هنا، وفي أودو كمية أقل
خرجت البضاعة في أودو، والطلب ملغى هنا
سطر بلا منتج
لم تُختر خدمة الخصومات
البيع بلا بضاعة
لم يُختر نوع الاستلام لهذا الرف
لم يُختر مكان العملاء لهذا الرف
الربط لا يذكر أي بلد
لم تُختر جهة الاتصال لهذا النوع من البيع
لم يُختر مكان البضاعة التالفة
لم تُختر خدمة التوصيل
لم يستطع أودو حجز كل القطع
لم يعد البيع مؤكدًا بعلامة هذا المتجر
منتج ليس على رف يحسبه أودو
كمية ليست بقطع كاملة
لا يعرف أودو تسليمًا يمكن أن ترجع منه هذه البضاعة
البيع يحمل رقمنا وغير مربوط بطلب
منتج غير مربوط بأودو
استُلم في أودو مع أن المتجر هو من يستلم المرتجعات
تعذر استلام المرتجع هنا
رجعت البضاعة إلى مكان ليس من رفوفنا
رجعت بضاعة في أودو ولا يوجد مرتجع مفتوح هنا
أُرسل هنا وفي أودو معًا
لم تُسجل ضريبة البيع
الضريبة غير مربوطة بأودو
المجموعان مختلفان
أوقفه الربط
بعد الدفع
مسؤول واحد لكل خطوة
ما يفعله طرف يسمع به الآخر فقط. لا يُحسب شيء ولا يُرسل مرتين.
فُتح في
مكان العملاء في أودو
مكان البضاعة التالفة في أودو
البضاعة هناك لا تُباع أبدًا، حتى لو كان المكان داخل الرف.
مكان البضاعة في أودو
مُجهَّز وغير مفتوح
قائمة الأسعار في أودو
اقرأ الأسماء من أودو
قراءة المخزون من أودو غير مشغّلة.
مبيعات الصندوق
لا يوجد هذا الحقل في مبيعات أودو.
مبيعات البائعين
مبيعات الأسواق الإلكترونية
فريق المبيعات في أودو
مبيعات تبدأ في أودو
لا يُنظر إلا في بيع عليه علامة هذا المتجر. وبلا علامة لا يُنظر في أي بيع.
حدد أولًا أطول عمر للرقم.
حدد أولًا أن أودو هو من يحسب قطع هذا الرف.
نبيع ونترك بعض القطع
خدمة التوصيل
خدمة الخصومات
خدمة في أودو يُكتب الخصم في سطرها، فيبقى سعر البضاعة كما كان.
موضوع جانبًا
ما لا يتفق عليه المتجر وأودو. لا يحدث له شيء حتى يقرر موظف.
غيّر شخص آخر هذا في الأثناء. راجعه ثم احفظ.
بقي أن يُقرَّر
المخزون والطلبات مع أودو
من يحسب كل رف، ومن يقوم بكل خطوة من بيعه.
يُكتب بضريبة من أودو
يُكتب بلا ضريبة
هذا الربط مع أودو غير معروف.
لا يدفع العميل حتى يجيب
مراحل البيع
التأكيد يحجز البضاعة في أودو.
قُرئت الأسماء من أودو.
الباقي يُرسل لاحقًا
حُفظت إعدادات المبيعات.
الرف في أودو
اضغط «اقرأ الأسماء من أودو» لتختار بالاسم.
يُحسب الرف كما كان من قبل.
حُفظ الرف.
المتجر يحسب من جديد
المتجر يحسب هذا الرف
تُباع هذه القطع
هذا القسم غير مثبت بعد
جداوله غير موجودة. اطلب ممن يدير الخادم تشغيل التحديثات.
شركة شحن أو سوق يحسب هذا الرف بالفعل.
هذا الرف يتبع بلدًا غير بلد الربط.
قديم، لا يُباع
القطع التي تُترك
ينتظر قرارًا
المستودع في أودو
ما على الرف
متى يُؤكد البيع في أودو
قبل التأكيد تستطيع المتاجر الأخرى بيع القطع نفسها.
عندما لا يجيب أودو
يخص القطع التي تبيعها متاجر أخرى أيضًا فقط.
أين يُكتب البيع
أي مبيعات أخرى يُبلَّغ بها
طلبات المتجر نفسه يُبلَّغ بها دائمًا بعد تشغيل المبيعات.
من يحسب القطع
من يبيع هذه القطع أيضًا
إذا باعتها متاجر أخرى أيضًا، يُطلب من أودو حجزها قبل أن يدفع العميل.
من يحجز القطع لعميل يدفع
من يستلم البضاعة الراجعة
من يرسل البضاعة
طلبات هذا البلد لا تُسجَّل هنا بعد
سطور جديدة
سطور موجودة من قبل
سطور صار لها اسم
اعتُمد هذا الكشف
لا توجد دفعة بهذا المرجع
اكتب العملة بحروفها الثلاثة
هذه السطور نفسها أُخذت من قبل من ملف باسم
هذا الحساب البنكي لشركة أو دولة أخرى
أُلغيت هذه الدفعة أو فشلت
لم يبقَ في هذا السطر هذا المبلغ
في العملة الواحدة، المسدَّد هو ما وصل مع ما أخذه البنك
هذا أكثر مما بقي مفتوحًا من الدفعة
لا يوجد سعر صرف بين العملتين. اكتبه.
لا يوجد ما يُقرَّر في هذا السطر
هذان السطران لا يلغي أحدهما الآخر
لا يوجد في الملف سطر بأسماء الأعمدة المطلوبة. اكتب أسماءها كما يسميها المصدر.
هذه السطور ليست بعملة هذا الحساب
لم يعد هذا الملف محفوظًا. اختره من جديد.
تحتاج الدفعة إلى مرجعها ومبلغ أكبر من الصفر
هذه الدفعة مسجلة من قبل
هذه الدفعة لا تخص ذلك الكشف
لم يبقَ في الدفعة هذا المبلغ
المستحق في الكشف أقل من هذا المبلغ
وصل إلى البنك مال من هذه الدفعة
هذا النوع من الكشوف لا يصدر عن ذلك الحساب
هذا المصدر موجود من قبل
كل سطور هذا الملف أُخذت من قبل
يوجد كشف بهذا الرقم. تراجع عنه أولًا.
هذا الكشف معتمد ويبقى كما هو
سمِّ أولًا ما وُضع جانبًا، وراجع الفرق مع الورقة
وصل إلى البنك مال من هذا الكشف
لا يُظهر الملف هل تُكتب الرسوم بإشارة سالبة أم بدونها. حدّد ذلك في إعدادات هذا المصدر.
ليس واضحًا أي يوم تقصده هذه السطور
لا يذكر الملف رقم الكشف. اكتب رقمه.
من القناة نفسها
فقط إذا لم يذكره الملف
الإجمالي في الورقة
تُقارن السطور به
مرجع الدفعة
أسماء الأعمدة عند هذا المصدر
كل مبلغ يُستخدم مرة واحدة
سطور البنك
أحضر ملف البنك
ملف البنك
الأيام التي يغطيها الملف، حتى التي بلا سطور
خذ السطور
لم يُقرأ منه أي سطر بعد
ما كتبه البنك
سدّد
قد يكون مكررًا
استرده البنك
رسوم البنك
فرق الصرف
ماذا سدّد هذا السطر؟
وصل اليوم والمبلغ نفسهما من طريق آخر أيضًا. هل هو سطر واحد أم اثنان؟
هو نفسه مكرر
لا توجد دفعة مفتوحة توافق نصه أو مبلغه
السطر يذكرها
المبلغ وحده متطابق. راجعها أولًا.
ما أخذه البنك
فقط ما يذكره البنك نفسه
المسدَّد من الدفعة بعملتها
تركه فارغًا يعني كل المتبقي
سعر الصرف
تركه فارغًا يأخذ سعر المتجر اليوم ويثبّته
يوم السعر
سدّد هذه
رسم يخص أي كشف؟
الرسم
كان هذا الرسم
أو أنه يلغي سطرًا سابقًا
أحدهما يلغي الآخر
الملفات المأخوذة
هي وحدها تثبت وصول المال
ما على القنوات
أضف حسابًا بنكيًا
آخر أربع خانات منه
لا تكتب الرقم كاملًا هنا
أضف الحساب
مقروء حتى
لا يوجد حساب بنكي بعد
من كل كشف إلى سطره في البنك
أضف مصدرًا
نوع الكشف
حساب القناة
يأتي معه بدولته وشركته
يدفع إلى حساب
لم يُحدد بعد
أيام وصول الدفعة
كيف يكتب ما يخصمه
يظهر من الملف
بإشارة سالبة
بدون إشارة سالبة
أضف المصدر
لا يوجد كشف بعد، فلا يُعرف شيء
مستحق ولم يظهر في البنك
محتجز
الكشوف حتى
كشوف تنتظر قرارًا
لا يوجد مصدر للكشوف بعد
أضف سوقًا أو بوابة دفع أو شركة شحن، وأحضر أول ملف لها
لم يُسجَّل شيء بعد
خذ هذا الكشف
جانبًا حتى يُسمّى
المستحق في الكشف
بنود لم تُسمَّ بعد
بعد أخذ الملف تحدد معناها، ويُحفظ جوابك للملفات القادمة.
أي عمود أُخذ لأي شيء
أعمدة لم يُقرأ منها شيء
صحّح ثم اقرأ الملف من جديد
ملف الكشف
ترى ما فيه قبل تسجيل أي شيء
عاينه أولًا
لم تُقارن أعمدة هذا القالب بملف حقيقي بعد. راجعها في المعاينة.
تسويات أرسلتها القناة بنفسها
أنشئ كشفها
دفعات أعلن عنها
لم تُسجَّل أي دفعة بعد
الرصيد في البداية
اعتمد هذا الكشف
الدفعة لعدة كشوف ووصل بعضها فقط، فلا يُعرف نصيب هذا الكشف
اعتُمد في
من البيع إلى البنك
الورقة تذكر إجماليًا آخر
ما هذه البنود؟
لا تدخل تحت أي بند حتى تسمّيها، ويُحفظ جوابك لهذا المصدر.
هل هذه هي نفسها في كشف آخر؟
كل رسم ومن يذكره
قد يذكر الرسم الواحد أكثر من جهة، ويُحسب مرة واحدة.
يُحسب مرة
عن الفترة
بينها فرق
دفعات هذا الكشف
سجّل دفعة
منه لهذا الكشف
تركه فارغًا يعني كله
يوم الإعلان عنها
الدفعة مسجلة من قبل: اجعل هذا المبلغ منها هنا
المستندات في Odoo
العمل مع Odoo غير مفعّل للتسويات
لا يوجد مستند مرتبط به
سطور الكشف
من يشحن
لم يُذكر من يتحمله
ضريبة البيع
شحن دفعه العميل
نقد محصَّل عند الباب
مبالغ مردودة للعملاء
رسوم تحصيل
رسوم تقسيط
رسوم شحن
تجهيز وشحن من القناة
رسوم تغليف
رسوم تخزين
سحب المخزون أو إتلافه
رسوم المرتجعات
اشتراك
إعلانات
غرامة
ضريبة الرسوم
ضريبة مستقطعة
تعويض
دفعة متنازع عليها
رصيد سابق
مبلغ محتجز
إفراج عن محتجز
حوالة إلى المتجر
الرسوم
ضرائب الكشف
تصحيحات
بوابات الدفع
شركات الشحن
تقرير تسوية أمازون
كشف حساب ترينديول
تقرير تفاصيل كشف نون
كشف بوابة دفع
كشف شركة شحن
كشف سوق آخر
بيان السطر
بيان السطر، عمود ثانٍ
بيان السطر، عمود ثالث
صافي السطر
أول يوم في الفترة
آخر يوم في الفترة
يوم الدفعة
إجمالي الكشف
مرجع الدفعة
يوم السطر
رقم الشحنة أو التتبع
رقم الصنف أو العملية
من يشحنه
من يتحمل الخصم
دائن
ضريبة داخل المبلغ
خصم تتحمله القناة
يوم القيد
تاريخ الاستحقاق
بيان البنك
رسوم أخذها البنك
عملة الإرسال
المبلغ المرسل
حالة السطر
وصل كله
السطور متوافقة والبنك يُظهر المبلغ كله.
وصل بفرق أقل من أصغر وحدة
الفرق أصغر من أصغر وحدة في العملة.
وصل بعضه
يبقى الباقي مفتوحًا حتى يظهر في البنك.
بانتظار الحوالة
المبلغ مستحق ولم يصل بعد.
غير موجود هنا
موجود عند الطرف الآخر وليس في المتجر.
غير موجود في Odoo
موجود في المتجر وليس في Odoo.
سجلان لشيء واحد.
يحتاج إلى قرار
يوجد سطر بلا اسم أو قد يكون مكررًا، أو يختلف الإجمالي عن الورقة.
لا دليل على وصوله
لم تُقرأ سطور البنك لهذه الأيام، فلا يمكن القول إنه وصل أو لم يصل.
لا شيء للمقارنة
لا تتحرك أموال هنا.
متصل
أجابت القناة، ونجحت آخر قراءة لأموالها.
جاهز للتجربة
الطريق جاهز، لكن لم تنجح قراءة هذا الحساب بعد.
بالملفات
تأتي كشوفه ملفاتٍ يحضرها موظف.
القناة نفسها
فاتورة الرسوم
تتحمله القناة
يتحمله المتجر
القناة
أُعلن دفعه
وصل إلى البنك
باقٍ عند القناة
كشف سوق أو بوابة دفع أو شركة شحن
سطور يعطيها البنك لحساب واحد
حفظ كشوف الأسواق وبوابات الدفع وشركات الشحن
صفحة بجانب المحاسبة تأخذ ملفاتها وتعرض المستحق والمحتجز والمدفوع. لا تحرّك أي مال.
مقارنة سطور البنك بالدفعات
سطر البنك وحده يثبت وصول الدفعة. يعمل مع المفتاح السابق.
احتساب رسوم الكشف المعتمد ضمن التكاليف
فقط عندما لا ترسل القناة رسومها بنفسها، حتى لا يُحسب رسم مرتين
سمِّه
حصة شركة أخرى تنتظر فاتورة بين الشركتين بعد الموافقة، ولا ينتقل شيء قبلها.
صورة أو ملف PDF
إضافة عقد
إضافة ورقة
إضافة حصة
إضافة مصروف
اكتب ما تقوله الورقة، ثم حدد من يتحمل المبلغ.
كل المصروفات
محسوب من قبل في تكلفة المبيعات
دفعه موظف من ماله ويُرد إليه
ملف فارغ للتعبئة
شركة أخرى
أي شخص له حق الموافقة
بجانب المجموع
مبالغ معروفة لكنها لا تدخل في المجموع، أو تحتاج إلى نظرة.
فاتورة المصروف أو إيصاله
الميزانيات
مبلغ لكل نوع في شهر أو في سنة. إذا تجاوزه مصروف ظهر ذلك قبل الموافقة.
إلغاء هذا المصروف
تعديل المصروف
تاريخ الورقة
مهلة الدفع بالأيام
تاريخ الاستحقاق
إذا تُرك فارغًا فهي عملة الشركة
ترحيل إلى الدفاتر
مرحّل في الدفاتر
كل الأنواع
الجهة نفسها مذكورة مرتين في التوزيع.
كل حصة يجب أن تكون أكبر من صفر.
اكتب من يتحمل كل حصة.
اكتب مصدر سعر الصرف مع السعر.
اكتب السبب.
الموافقة على المصروفات
تسجيل المصروفات
تنزيل المصروفات في ملف
تسجيل الدفعات
الترحيل إلى الدفاتر
رؤية كل المصروفات
الإرسال إلى Odoo والأوراق بين الشركات
القواعد والميزانيات والصلاحيات
هذا المصروف محسوب بنفسه وعليه موافقة أو دفعة.
لا يكون المبلغ أقل من صفر. استخدم الإشعار الدائن للتخفيض.
أحد المبالغ ليس رقمًا.
حُفظت الميزانية
لا يمكن ضم هذه الورقة إلى ذلك المصروف.
نوع المصروف
الإعلانات
رسوم البنوك
التخليص الجمركي
الرسوم الجمركية
البضاعة التالفة
مطالبات الموظفين
بضاعة ومواد
المصروفات النثرية
الإيجار
الخدمات
البرامج
الاشتراكات
الاتصالات
تغيّر المصروف بعد أن فتحته. راجعه من جديد.
حُفظ العقد
حُفظ القرار
اكتب لكل حصة نسبة أو مبلغًا، لا الاثنين.
وزّع كل الحصص بالنسب أو كلها بالمبالغ.
خصم من البنك
فاتورة مورد
إيصال بطاقة
مطالبة
إشعار دائن
كشف من منصة
إيصال
هذا المصروف لا ينتظر موافقة.
كل ثلاثة أشهر
كل سنة
الحملة
قناة البيع
مركز التكلفة
رقم فاتورة التكاليف
إذا كانت هذه الفاتورة مسجلة في فواتير التكاليف فاكتب رقمها هناك، حتى لا تُحسب مرتين.
دفتر اليومية
نهاية الفترة
بداية الفترة
المشروع
تاريخ الخدمة
رقم التسوية
رقم الشحنة
الملف طويل. قسّمه إلى ملفات أصغر.
أعمدة ناقصة في الملف: :columns
نوع المصروف أو نوع الورقة غير معروف.
تاريخ غير صحيح. اكتبه هكذا: 2027-01-31
هذا المصروف مغلق ولا يتغير.
هذا المصروف ليس مسودة.
هذا المصروف غير موجود.
تُسجل الدفعة بعد الموافقة.
يُرحّل بعد أن يصل إلى Odoo.
يُرسل بعد الموافقة.
أنت كتبت هذا المصروف أو عدّلته أو ستسترد مبلغه، فيوافق عليه شخص آخر.
الجهة نفسها والمبلغ نفسه في أيام متقاربة:
العقد نفسه والفترة نفسها:
الملف نفسه مرفق بمصروف آخر:
الجهة نفسها ورقم الورقة نفسه في السنة نفسها:
رقم التسوية نفسه:
يوجد فرق
لم يُطابق بعد
قد يكون هذا المصروف مكررًا مع :expense. افتحه وحدد أولًا.
سقطت الموافقة بسبب تعديل
تمت الموافقة
موافقة أولى، وتبقى أخرى
طُلب ترحيله
طُلب إرساله إلى Odoo
ضُمت إليه ورقة أخرى
انتقلت حصة إلى شركة أخرى
توقف قبل Odoo
حُفظ كورقة لمصروف آخر
دُفع في Odoo
أُضيفت ورقة
ورقة لم نجد ملفها فلم تُرسل
قُرئ من Odoo
رُد المبلغ إلى الموظف
أُعيد للتصحيح
تأكد أنه ليس مكررًا
وصل إلى Odoo
قُدم للموافقة
رُبط بمستند في Odoo
المدفوع أكبر من هذا المبلغ.
اكتب لمن هذا المصروف.
حدد الموظف الذي دفع.
سلفة
تأمين مسترد
مدفوع مقدمًا
مصروف تشغيل
تحويل بين حسابات
المبلغ أكبر من المتبقي.
المورد غير موجود.
لم يجب أودو الآن. حاول بعد قليل.
المبلغ في Odoo مختلف. راجع الفرق أولًا.
لا يوجد اتصال مع Odoo. المصروفات تعمل من دونه.
لا يوجد حساب محدد في Odoo لـ :kind.
لا يوجد مركز في Odoo لـ :part.
العملة :currency غير مفعلة في Odoo.
الموظف غير مربوط بموظف في Odoo.
وحدة مصروفات الموظفين غير مثبتة في Odoo.
لا يوجد دفتر يومية محدد في Odoo.
المورد غير مربوط بمورد في Odoo.
هذه الشركة غير مربوطة بشركة في Odoo، أو الإرسال مغلق لها.
لا يوجد منتج محدد في Odoo لمصروفات الموظفين.
لا توجد ضريبة مشتريات محددة في Odoo.
ضريبة هذا المصروف لم تُحسم بعد: :why
لم تُحسم ضريبة هذا المصروف. شغّل حسم الضرائب للشركة أولًا.
الضريبة على الورقة تختلف عما تنتهي إليه قواعد الشركة. راجع الفرق أولًا.
ضريبة هذا المصروف غير مربوطة بعد بضريبة واحدة في Odoo. راجع ملف ضرائب الشركة.
للبنود ضرائب مختلفة، ومصروف الموظف في Odoo يحمل واحدة. اكتب مصروفًا لكل منها.
اختر فئة تبيّن هل اشتُريت بضاعة أم خدمة، فالضريبة تتوقف على ذلك.
ضريبة الإشعار الدائن تتبع فاتورته الأصلية. أنشئه في Odoo من تلك الفاتورة ثم اربطه هنا.
الدفاتر في Odoo مغلقة ليوم :day، وسيقيّد Odoo الفاتورة في شهر لاحق. راجع المحاسب.
الضريبة المختارة في أودو تُسجَّل ضمن التكلفة ولا تُسترد. اختر ضريبة لها حساب خاص.
هذا مستند آخر: النوع أو الشركة أو العملة أو المبلغ مختلف، أو هو مربوط من قبل.
في Odoo فاتورة لهذا المورد بالرقم :number. اربط المصروف بها، فلا تُنشأ فاتورة ثانية.
تكاليف هذه الفاتورة مسجّلة في Odoo كقيود بالفعل، وإضافة فاتورة إلى جانبها تحسبها مرتين.
هذا يُربط بحركة البنك الموجودة في Odoo، ولا يُنشأ له مستند جديد.
تُكتب الورقة بين الشركتين مرة واحدة وبعد الموافقة.
الورقة صورة أو ملف PDF حتى 10 ميجابايت.
ورقة أخرى
إيصال
إثبات تحويل
مبلغ الورقة لا يساوي الحصة.
أُضيفت الورقة
مدفوع جزئيًا
غير مدفوع
سُجلت الدفعة
أُلغي في الدفاتر
غير مرحّل
مرحّل
ينتظر الترحيل
بعض المصروفات قد تكون محسوبة من قبل في تكلفة المبيعات، فلم تُخصم هنا.
بعض المصروفات لم توزع على أحد.
بعض المصروفات تنتظر الموافقة.
سعر الصرف غير معروف لبعض المبالغ.
بعض المبيعات تنقصها فواتير التكلفة.
المبيعات في هذه الأيام كثيرة ولم تُقرأ كلها. اختر أيامًا أقل.
رقم التحويل هذا مسجل بمبلغ آخر.
تقرير المصروفات
حُذفت القاعدة
حُفظت القاعدة
بدأ في Odoo
لم يُرسل
لا يُعرف هل وصل
ينتظر الإرسال
حُفظت الإعدادات
قناة بيع
عقد متكرر
كُتب باليد
هذا المصروف موجود في Odoo أو قد يكون هناك. صححه بإشعار دائن.
تمت الموافقة
ملغى
أُعيد للتصحيح
ينتظر الموافقة
العقود المتكررة
تُكتب مسودة واحدة لكل فترة، ويراجعها شخص.
صفحة المصروفات
إذا أُغلقت اختفت الصفحة وكل ما تحتها.
قراءة المصروفات من Odoo
يظهر هنا ما سُجل هناك في الدفاتر المحددة لهذه الشركة.
تطبيق الإدارة على الهاتف
تصوير الفاتورة والموافقة من التطبيق بالصلاحيات نفسها.
أثر المصروفات على الربح
يظهر في التقرير لمن يرى كل الشركات فقط.
الإرسال إلى Odoo
تصل كمسودة بعد الموافقة، والترحيل خطوة مستقلة.
ضريبة لا تُسترد
تبقى جزءًا من تكلفة المصروف.
ضريبة تُسترد
تستردها الشركة من الجهة الضريبية، فلا تدخل في التكلفة.
مجموع البنود :lines ولا يساوي الصافي.
مجموع الحصص أكبر من المبلغ.
يجب أن يكون الإجمالي أكبر من صفر.
عملة :currency لها :decimals منازل عشرية على الأكثر.
قد يكون مكررًا
مستحق الدفع
فوق الميزانية
من عقد
غير مطابق مع Odoo
ينتظر الموافقة
بلا ورقة
الموافقة المطلوبة الآن من دور آخر.
ينتظر الترحيل
ينتظر الإرسال إلى Odoo
أُلغي المصروف
حُفظ التعديل
قُدم المصروف للموافقة
بقي مسودة
تم الربط
سُجل المصروف
سبق أن قررت في هذا المصروف.
ليست لديك صلاحية لهذا.
مصروفات الشهر
العقود المتكررة
الإيجار والاشتراكات وما يشبهها: مسودة لكل فترة تنتظر الفاتورة.
كانت موجودة من قبل
مصروفات بلا سعر صرف معروف
مصروفات كُتبت من الملف
أول يوم
ابتداءً من مبلغ
أوراق أخرى للمصروف نفسه
تقديم للموافقة
انتقل إلى شركات أخرى
عدد الأشخاص
كم المبلغ على الورقة؟
رقم معرّف الفاتورة في Odoo
بعملة الشركة
مصدر التسجيل
لا يُحسب بنفسه.
موجود هناك من قبل
اكتب معرّف الفاتورة. لا يتم الربط إلا إذا تطابقت الشركة والعملة والمبلغ.
الاسم أو الرقم
حفظ الميزانية
محفوظ كورقة أخرى للمصروف
نوع الورقة
آخر يوم
المتبقي حتى الآن
بنود الورقة
المطابقة مع Odoo
قد يكون مكررًا
قد يكون محسوبًا في تكلفة المبيعات
الشهر أو السنة
مالي الخاص ويُرد إليّ
الصافي قبل الضريبة
أضف الإيجار أو الاشتراك مرة واحدة، فتُكتب مسودته في كل فترة وتنتظر الفاتورة.
لا توجد مصروفات بعد
صوّر فاتورة من هاتفك أو اكتب المصروف هنا.
هذا تسجيل فقط، ولا يُحوّل أي مبلغ من هنا.
لا توجد أدوار أخرى بعد
بلا ورقة
أضف صورة الفاتورة أو الإيصال.
لا يوجد سعر صرف بعد
غير موزع
لا يوجد موعد قادم
ليس في القائمة
لم يوزع شيء بعد
رقم التحويل أو الإيصال
رقم الورقة
في Odoo
منه تكلفة
تُكتب مسودة واحدة لكل فترة مهما تكرر التشغيل.
أو مبلغ
أو اختر صورة أو ملف PDF
أو اكتب ما يحتاج إلى تصحيح
دُفع من
البنك أو البطاقة أو الصندوق
مدفوع جزئيًا والباقي
الورقة بين الشركتين
اكتب الفاتورة التي صدرت بين الشركتين. المبلغ بعملة الشركة التي تتحمل الحصة.
الأوراق محفوظة في المتجر ولا تُرسل إلى أي خدمة خارجية لقراءتها.
إذا لم يكن المورد في القائمة
جهة أو رقم أو كلمة
الموافقة على مصروف أو رفضه
تصوير فاتورة وتسجيل مصروف
تسجيل دفعة لمصروف
قراءة المصروفات وأوراقها
تصوير فاتورة
صورة ومبلغ ونوع، والباقي عند المراجعة.
ربح المبيعات
إذا تُرك فارغًا أُخذ سعر المتجر إن وُجد
سعر المتجر
سعر الصرف إلى عملة الشركة
قراءة من ملف
كل سطر يصبح مسودة. إذا قُرئ الملف مرة أخرى لا يتكرر شيء.
المراجع والفترة والحسابات
رد المبلغ
القواعد والميزانيات
ما هو مفعّل، ومن يفعل ماذا، ومتى تُطلب الموافقة.
مصروفات كل الشركات
تكلفة تشغيل المتجر في
حفظ وتقديم للموافقة
إعادة للتصحيح
إرسال إلى Odoo كمسودة
الإرسال إلى Odoo
ملف المصروفات المراد إدخالها
تكاليف تشغيل المتجر، من الورقة إلى الدفع.
كشف حساب هذه الجهة
لم يُدفع بعد
صوّر الورقة
حصص من شركات أخرى
إضافة التسجيل
موجود في ملفك
من يحصّل الضريبة من العميل
السلع والأسعار مع أودو
ما ينتظر قرارك. لا يُربط شيء ولا يُغيّر قبل أن تجيب.
الأسئلة
لا يوجد ربط مفتوح
بعد فتح ربط للسلع أو الأسعار أو العملاء مع أودو يظهر هنا ما يحتاج إلى قرار.
لا شيء ينتظرك
كل ما وصل من أودو أو ذهب إليه واضح.
هل هما واحد؟
قيمتان مختلفتان
يحتاج إلى إصلاح
في أودو
اعتمد هذه
اعتمد الاختيار
اربطهما
يُكتب الربط وحده. وما يختلف بينهما يُسأل عنه بعد ذلك.
أيّها هو؟
رقمه في المتجر
أضفه إلى المتجر مخفيًا
أنشئه جديدًا في أودو
أضفه موردًا
أكواد الأنواع لا تتطابق. اختر لكل نوع في أودو ما يقابله في المتجر.
لا شيء منها
اربط المتطابق بالأكواد
تم ربط
تم حفظ قرارك
حدد ما يقابل كل وحدة في المتجر بين وحدات أودو. لا يُرسل منتج قبل ربط وحدته.
اقرأ الوحدات من أودو
تمت قراءة الوحدات
مربوطة
غير مربوطة
لم نتمكن من القراءة من أودو. حاول بعد قليل.
مربوط بأودو
غير مربوط بأودو
ينتظر قرارًا
رقمه في أودو
آخر تطابق
الوزن بالكيلو
الرمز الجمركي
الكود
يبدأ العرض
ينتهي العرض
الرمز البريدي
الجوال
الرقم الضريبي
يوجد قسم في المتجر بالاسم نفسه.
لا يوجد قسم في المتجر بهذا الاسم.
يوجد مورد يشبهه في المتجر.
لا يوجد مورد يشبهه في المتجر.
منتج واحد في المتجر يحمل الأكواد نفسها.
أكثر من منتج قد يكون هو، أو بعض الأنواع لا يتطابق.
لا يوجد منتج في المتجر بهذا الكود.
كود المنتج موجود في أودو على صنف آخر.
المنتج مربوط، وهذا النوع غير موجود فيه.
تغيّر في المكانين. اختر الصحيح لكل سطر.
عليه خصم في المتجر، فلم يُؤخذ السعر القادم.
السعر القادم صفر.
سعر يُحسب في أودو بنسبة أو معادلة، ولا يُنقل.
قاعدة سعر لأصناف كثيرة، ولا تُنقل.
خدمة وليست سلعة.
أنواع المنتج غير واضحة. راجع الألوان والخيارات.
منتج آخر في المتجر يحمل هذا الكود.
السعر فيه كسور أدق من عملة السوق.
لا يوجد منه نوع مستخدم في أودو.
عرض مركب من عدة أصناف في أودو.
طقم من عدة قطع في أودو.
لم يعد موجودًا في أودو.
يُباع في أودو بوحدة أخرى.
قسمه في أودو غير مربوط بقسم في المتجر.
الكود مستخدم أكثر من مرة.
الاسم فارغ أو أطول من المسموح.
وحدته غير مربوطة. اربطها من صفحة الوحدات.
لم يُحدد هل الأسعار شاملة الضريبة.
أودو يقرّب السعر لأنه يحفظ منازل عشرية أقل.
للعنوان عنوان وطني، ولا يُغيّر من أودو.
العنوان القادم ناقص.
سطر السعر حُذف من أودو.
لا توجد عملة محددة لهذا السوق.
مقدار الوحدة غير واضح في أودو.
انتهى العرض ولا يوجد سعر أصلي في أودو.
العبوة ليست عددًا صحيحًا من القطع.
السعر بعملة غير عملة السوق.
لم يُحدد السوق لهذا الربط.
سبب آخر
هذا الجواب لا يناسب السؤال.
اختر قيمة لكل سطر.
لم نجد ما اخترته في هذا السوق.
لا يمكن ربط نوعين بنوع واحد. اختر لكل نوع مقابلًا مختلفًا.
تغيّر السؤال أو أجاب عنه غيرك. راجعه من جديد.
أحدهما مربوط بشيء آخر.
يطبق أسعار أودو التي حان يومها
يراجع ما لم يصل إلى أودو من السلع والأسعار والعملاء
كل قنوات البيع
كل الأسواق
اتجاه
نوع من البيانات
اكتب اسم الحقل فقط إذا كانت له قاعدة خاصة به. ولا يمكنه أن يفعل أكثر مما يسمح به الإعداد أعلاه.
نظرة أولى
هذه النظرة تقرأ فقط، ولا تغيّر شيئًا في Odoo.
الربط الخاص بقناة واحدة يتقدّم على الربط الذي يشمل كل القنوات.
ربط جديد
يستطيع Odoo أن ينبّهنا على عنوان خاص. لا نأخذ بما يرسله، بل نقرأ السجل من جديد في وقت أقرب.
يقرّر شخص
أوقف أحدهم كل شيء. ما ينتظر محفوظ، ويكمل عند رفع الإيقاف.
الربط
كل ربط يصل جزءًا من المتجر بشركة واحدة في Odoo، ويبدأ مغلقًا.
ما زال هناك ربط يستعمل هذا الاتصال، فلم يُحذف.
الربط يحفظ فقط أن الاثنين شيء واحد، ولا يغيّر أيًّا منهما.
أعمال تحتاج إلى إذن خاص بها
أضف الربط
العنوان والمفتاح
اسمح بالكتابة
الموافقة لهذه القيم وحدها. إذا تغيّرت طُلبت من جديد.
يردّ هذا العنوان الآن من قاعدة بيانات أخرى. أوقفنا كل ما يمرّ به حتى لا يُكتب شيء في المكان الخطأ.
آخر ردّ
كتابات تنتظر الموافقة
كما في الإعداد أعلاه
كانت القيمة عند الاثنين
في الاتجاهين
أغلق العنوان
الشركات والمستودعات
الشركة والسوق
اربط نظام Odoo
انسخ هذا العنوان الآن، فلن يظهر مرة أخرى.
العمولات
الشحن من المورّد
التكاليف والمصاريف
التجهيز والتسليم
العملاء والمورّدون
المدفوعات
المشتريات
المرتجعات والمبالغ المعادة
الضرائب
لكل اتصال مفتاحه الخاص. وإذا تعطّل واحد أكملت البقية عملها.
هذا وحده لا يكتب شيئًا. كل نوع من البيانات يُفتح في صفحة الربط الخاص به.
أمور لم تصل إلى Odoo
يُكتب هنا كل تغيير في هذه الإعدادات مع يومه وصاحبه وسببه.
اختر الشركة
يمكن أن تشترك كل الأسواق في شركة واحدة في Odoo، أو أن يكون لكل سوق شركته.
كل عمليات الربط
كل شيء متوقف
كل القراءة من Odoo
كل الكتابة إلى Odoo
حقول لها قاعدة خاصة
أولًا، أين نظام Odoo لديك؟
من Odoo إلى المتجر
من المتجر إلى Odoo
من أي يوم
اطّلعت عليها، ابدأ
محدَّث
غير مثبّت هناك
ردّ Odoo
تم الاطلاع والقبول. تبدأ القراءة في الدورة القادمة.
مكانه هنا
لم يتم الأمر
عاد إلى العمل
تم الاتصال
نعم، المقصود قاعدة أخرى
تم الإيقاف
هو المتجر نفسه
هذا هو
يمكن إرساله مرة أخرى
الكتابة مسموحة
كتابة أعمال المتاجر في أودو
يسمح للمتاجر بالكتابة في أودو عبر هذا الاتصال. وهذا وحده لا يكتب شيئًا: لكل نوع من البيانات مفتاحه الخاص.
يقرأ فقط. الكتابة إلى Odoo مغلقة على هذا الخادم.
تغيّر الأمر في هذه الأثناء. راجعه من جديد.
دعه يكمل
دع Odoo ينبّهنا عند أي تغيير
انظر مرة أخرى
تغيّرت الإعدادات بعد المعاينة. اطّلع على معاينة جديدة أولًا.
ألقِ نظرة
ضاع الردّ في الطريق. انظر في Odoo وأخبرنا بما وجدت، حتى لا يُكتب شيء مرتين.
وقت النظر
أنشئ عنوانًا جديدًا
أنشئ عنوانًا
اسم الحقل
مطلوب حتى الإصدار 18.
مطلوب حتى الإصدار 18، أو إذا كان للعنوان أكثر من قاعدة بيانات.
لم يردّ بعد
لا يوجد اتصال مع Odoo بعد
تحتاج إلى عنوان Odoo ومفتاح لمستخدم مخصّص للمتجر.
لا يوجد ما يُربط بعد
لا يقدّم أي قسم من المتجر سجلات لربطها.
لا يعمل أي قسم من المتجر بهذا بعد.
لا يناسبه أي ربط
لا يوجد ربط بعد
اربط نظام Odoo وحدّد أي شركة تتبع أي سوق.
لم يغيّر أحد شيئًا بعد
لم يُنظر فيه بعد
لم يُنظر فيه بعد
لم يُربط
لم نجد ما يناسبه
لم يبقَ هنا ما يُربط
لا يدخل شيء إلى المتجر قبل أن يرى أحدكم ما الذي سيتغيّر.
لم يُربط شيء بعد.
لا شيء يتحرك الآن بين المتاجر وOdoo
لا شيء ينتظرك
لا شيء ينتظر هنا
يظهر هنا ما لا يجوز للنظام أن يقرّره وحده.
لم يُحدَّد شيء له رقم.
الآن ألقِ نظرة عليه
الآن حدّد ما ينتقل وفي أي اتجاه
الآن حدّد أي شركة تتبع أي سوق
الرقم في Odoo
القرار لنظام Odoo
في Odoo
لا يُقرأ شيء ولا يُكتب ولا يُحفظ لوقت لاحق حتى يُشغَّل من جديد.
هذا لا يفتح أي ربط وحده. كل ربط يُفتح من صفحته.
اقرأ فقط من الآن
لا ينتقل إلا ما فُتح في الأسفل.
الاسم وحده متطابق
افتح الربط
أو جزءًا فقط
افتح أي ربط لترى ما ينقله.
اقتراحات مؤكدة
القراءة كل
اقرأه مرة أخرى
آخر قراءة
القراءة تعمل
عدد السجلات في المرة
السجلات التي قُرئت
سجلات من Odoo لم تجد مكانها
احذف الاتصال
أصلح السبب أولًا ثم أرسلها من جديد.
احفظ العنوان والمفتاح أولًا، ثم ألقِ نظرة على ما هناك.
جهّزه في الأسفل أولًا، وافتحه في النهاية.
أكثر من واحد يناسبه
أرني
أغلق الربط
تم الدخول ولم يُجرَّب
قناة البيع
غيّره شخص آخر في هذه الأثناء. هذا وضعه الآن.
أوقف كل شيء الآن
أوقفه
أوقفه الآن
عمليات الربط عليه
أوقف التشغيل
ليست هذه كلها بعد.
لم يُنظر فيه لأن هذا الإصدار من أودو لا يحتويه
الدفاتر المحاسبية
تم إيقاف التشغيل
تم التشغيل
التشغيل متوقف. لا يُقرأ شيء ولا يُكتب.
حُذف الاتصال
هو مغلق على هذا الخادم. يمكنك تجهيز كل شيء هنا في هذه الأثناء.
الاتصالات
الرمز نفسه
المرجع نفسه
الرقم الضريبي نفسه
القرار للمتجر
المتاجر وOdoo
الربط مفتوح
الربط مغلق
أُلغي الربط بينهما
لا يملك المستخدم كل الصلاحيات عليه
هذه لم تُربط بعد
هذه هي الصحيحة
هذا الاتصال يخدم المحاسبة أيضًا، لذلك يُعدَّل من صفحتها.
تغيّر عنوان هذا المتجر. لن يُكتب شيء حتى يؤكد أحدكم أنه المتجر نفسه وليس نسخة منه.
اربطها بشيء في المتجر، أو اطلب قراءتها من جديد.
اربط المحدَّد
تم الربط
إلى صفحة المحاسبة
آخر إبلاغ
قبِل قاعدة بيانات أخرى
وافق على كتابة
رفض كتابة
اختار بين قيمتين
أضاف اتصالًا
عدّل اتصالًا
ألقى نظرة على اتصال
سحب إذن الكتابة
سمح بالكتابة
حذف اتصالًا
أوقف التشغيل كله
شغّل النظام كله
أعاد إرسال خبر
ترك خبرًا دون إرسال
وضع خبرًا في ربط
طلب قراءة سجل من جديد
أغلق عنوان التنبيهات
أنشأ عنوانًا للتنبيهات
غيّر ما ينتقل واتجاهه
وافق على القراءة الأولى
أضاف ربطًا
أغلق ربطًا
فتح ربطًا
أكد أنه المتجر نفسه
رفع الإيقاف
ربط سجلات
حدّد كيف انتهت كتابة
ألغى ربط سجلين
ألغِ الربط
استعمل مستخدمًا في Odoo مخصّصًا للمتجر، وبالصلاحيات اللازمة فقط.
قيم تغيّرت في الجهتين
ينتظر اطلاعك
ينتظر الموافقة
ماذا ستفعل القراءة الأولى
ما ينتقل واتجاهه
ما ينقص هناك
ما تمت تجربته
المتوقف الآن
ما تم ربطه
مطابقة السجلات
قبل وبعد
هذه تحتاج إلى قرارك
ما ينتقل بين المتاجر وOdoo
ما ينتظر محفوظ، ويكمل عند رفع الإيقاف.
ما حدث قبل هذا اليوم لا يُمسّ.
ما وجدناه هناك
إذا تغيّر في الجهتين
أين بحثت
حدّد أيهما الصحيح، فتُعدَّل الجهة الأخرى لتطابقه.
الاتجاه
من غيّر ماذا
لماذا يمكن أن يكمل
لماذا يجب إيقافه
لماذا لا يلزم إبلاغ Odoo
ستتغيّر
فيها تعارض
تتبع ربطًا آخر
تحتاج إلى مطابقة أولًا
كتابات ضاع ردّها
الكتابة تعمل
تردّ قاعدة بيانات أخرى على هذا العنوان.
يُرسل الآن.
يطرح Odoo سؤالًا أولًا. أجب عنه داخل Odoo.
السجل يتبع شركة أخرى.
تغيّر بعد الموافقة، فيحتاج إلى موافقة جديدة.
لا يوجد المطلوب في هذا النظام. قد ينقصه تطبيق.
تعذّر الوصول إلى Odoo.
رفض Odoo القيم المرسلة.
ينتظر الموافقة.
لم يُجرَّب بعد.
لم يوجد في Odoo.
يلزم إلقاء نظرة على الاتصال أولًا.
يناسبه أكثر من واحد، ويلزم أن يختار شخص.
مستنداته أُرسلت عبر ربط آخر، ويلزم أن يقرر شخص ما يُفعل به.
الضريبة التي حمّلتها القناة على رسومها لا تساوي ما تحسبه الضريبة المختارة في Odoo.
فُتح هذا الربط قبل أن تكون للمتجر عدة شركات. حدّد الشركة التي يخصها، وحتى ذلك الحين لا يمر عبره شيء يخص أي شركة.
حُدّدت شركة الربط
أحدهما مربوط من قبل.
أوقفه أحدهم.
هناك شيء آخر في Odoo يحمل هذا المرجع.
ضاع الردّ في الطريق.
رفضه أحدهم.
الكتابة غير مسموحة على هذا الاتصال.
الاتصال في وضع التجربة، ولا يُرسل شيء.
يحتاج هذا الإصدار إلى اسم قاعدة البيانات واسم الدخول.
الموظف الذي طلبه لم يعد يملك الصلاحية.
الكتابة إلى Odoo مغلقة على هذا الخادم.
رفض Odoo المفتاح.
إعدادات هذا الربط لا تسمح بذلك.
لم يستطع المتجر إكماله. أخبر المطوّر بالاسم الذي يظهر عند الوقوف على هذا السطر.
تعثّر Odoo عدة مرات، فننتظر قليلًا قبل المحاولة من جديد.
تغيّر عنوان هذا المتجر.
هو متوقف من جهتنا.
الربط مغلق.
يوجد ربط كهذا من قبل.
لا يملك المستخدم في Odoo صلاحية لهذا.
نظرة عامة
غير مفعَّل
موجود في Odoo
غير موجود في Odoo
الضرائب وأودو
ملف الضرائب
المصادر
تقرير الضرائب
تم الحفظ.
لا شيء هنا يغيّر ما يدفعه العميل. هذه الصفحة تحدد ضريبة كل سطر وتحفظها للدفاتر فقط.
لا توجد شركة مسجلة بعد
ملف الضرائب يخص شركة واحدة في دولة واحدة. أضف الشركة أولًا.
جداول الضرائب غير مثبتة بعد
المتجر يعمل كما كان. تفتح هذه الصفحة بعد تثبيت تحديثها.
ينتظر قرار شخص
ما هو مفعّل
كل شيء متوقف حتى تشغّله لهذه الشركة.
تحديد ضريبة كل سطر
يحفظ القرار مع قاعدته ومصدره. لا يتغير أي سعر.
إيقاف المستندات التي لم تتحدد ضريبتها
ينتظر هذا المستند وحده قبل إرساله إلى أودو، ويستمر غيره.
المقارنة مع الضرائب في أودو
يقرأ الطرفين ويعرض الفروق. لا يغيّر شيئًا.
تجربة الإرسال إلى الهيئة
يعرض ما ينقص فقط. لا يُرسل أي شيء.
هذه الخاصية متوقفة لهذه الشركة.
ما لا تجيب عنه إلا الشركة
اسأل محاسبك. إلى أن تختار يُحسب يوم الطلب.
لا توجد إجابة
في أي يوم تُستحق ضريبة البيع
هذا اليوم يحدد القاعدة والنسبة.
من يحسب الضريبة
الطرف الآخر للمقارنة فقط.
جلب الاقتراحات
المحصّل
المحصّل والمحدد
ما حصّلته المستندات بجانب ما تقوله القواعد. الفرق يراجعه شخص. لا يتغير شيء.
راجعها
اسم محاسب مؤهل.
منصة البيع
متى تنطبق
اترك الحقل فارغًا إذا لم يكن مهمًا. افصل بين القيم بفواصل. في الأماكن يمكن كتابة home للداخل وabroad للخارج أو رمز الدولة.
عدد الأيام المسموح فيها بالتصحيح
المطروح بالتصحيحات
يوم التسليم
يوم الطلب
أول يوم وآخر يوم
قابل للاسترداد
الجزء القابل للاسترداد بالمئة
للمشتريات والاستيراد. ما دام فارغًا يبقى السطر غير محدد.
مؤرشفة في أودو
شركة أخرى
لم تعد في أودو
طريقة الحساب
هل تُحسب الضريبة التالية فوقها
هل يُقرّب كل سطر أم المستند كله
للبيع أو الشراء
المشتريات
عملة المستند
لغة المستند
مستندات تنتظر
تُحسب الضريبة التالية فوقها
كل النسخ
أين كُتب هذا
المنازل العشرية
الضريبة داخل السعر
الضريبة المحسوبة يدويًا
أمثلة محسوبة يدويًا
احسب الضريبة بنفسك واكتبها هنا. لا تُعتمد القاعدة إلا إذا أعطت الأرقام نفسها.
أين يُباع
العقد
نوع العميل
صنف البضاعة
من يستورد
هل الطرف الآخر مسجل
لمن البضاعة
ما الذي يُباع
إلى دولة
أول يوم
ضريبة الأرباح وإقفال الفترة يبقيان لدى محاسبك في أودو.
القاعدة بعملة أخرى
لم تذكر المنصة كم حصّلت
لم يُحدد من يحصّل الضريبة
لا يُعرف كم يمكن استرداده
هناك معلومة ناقصة عن البيع
المبلغ المرتجع أكبر من البيع
الشركة صاحبة البيع غير معروفة
الدولة غير معروفة
العملة غير معروفة
لا توجد قاعدة تشمله
يوم الضريبة غير معروف
ضريبة البيع الأصلي لم تتحدد
ضريبة أخرى للسطر لم تتحدد
لا يُعرف هل السعر شامل للضريبة
عدد القطع غير معروف
لا يُعرف هل كانت الشركة مسجلة في ذلك اليوم
القاعدة مقترحة فقط أو متوقفة
قاعدتان تشملانه بالتساوي
صنف البضاعة
أصناف البضائع
لبعض البضائع قاعدة خاصة، مثل الأدوية المدرجة. حدّد الصنف لمنتج أو لفئة كاملة.
ما مدى التأكد من هذه المصادر؟
الضريبة في أودو
اختر الضريبة الموجودة هناك. لا يُنشأ ولا يُغيّر شيء في أودو. إذا اختلف الطرفان تنتظر المستندات.
هل ضريبة كل سطر معروفة؟
ضريبة البيع والشراء
الرسوم الجمركية
الضريبة الانتقائية
ضريبة الاستقطاع
آخر مراجعة في
آخر يوم
السطور التي حددتها
سطور لا تذكر ما حُصّل
طريقة الحساب
مبلغ لكل قطعة
بلا مبلغ
ما ينقص قبل الاعتماد
يوم المراجعة واسم من راجعها.
القاعدة لا تخص شركة بعد.
آخر يوم يسبق أول يوم.
أول يوم للقاعدة.
القاعدة التي لا تنطبق تُكتب خارج نطاق الضريبة.
اسم شخص. لا يمكن لبرنامج أن يضمن قاعدة ضريبية.
النسبة.
يجب أن يفتح شخص الصفحة الرسمية ويقرأها.
سبب عدم انطباقها.
عنوان المصدر الرسمي ورقم المادة.
حدّد هل هي موثّقة أم لا تنطبق.
فقط إذا كانت الشركة مسجلة
بدون الضريبة
لم تُحسب ضريبته بعد
لا توجد دفاتر مفتوحة للضرائب في أودو بعد.
لا توجد اقتراحات لهذه الدولة
اجلبها بالزر أعلاه. قد لا تكون لدولة ما أي اقتراحات.
لا توجد قواعد لهذه الشركة بعد
خذ اقتراحًا من المصادر وراجعه مع محاسبك ثم اعتمده.
غير قابل للاسترداد
لم توجد هذه الضريبة أو هذا الوضع في أودو.
لم تتحدد وليست ضمن المجاميع
لم يتحدد شيء في هذه الفترة
رقم الضريبة في أودو
ضريبة مدفوعة يمكن استردادها
ربع سنة
سنة
رقم الوضع الضريبي في أودو
أول يوم وآخر يوم غير صحيحين.
أحد الأمثلة يعطي رقمًا مختلفًا عن القاعدة.
مثالان محسوبان على الأقل: واحد والضريبة داخل السعر وآخر بدونها.
القواعد المقترحة
عملة المبلغ الثابت
اكتبها بنقطة عشرية. اتركها فارغة إذا لم تكن للقاعدة نسبة.
مصدر غير رسمي
تعذّر فتح الصفحة
ظهر في البحث فقط
السبب والشكوك
تحت المراجعة
غير مسجلة
يُحفظ مشفّرًا ولا يُعرض مرة أخرى.
تنزيل كجدول
بيانات لمحاسبك. ليست إقرارًا ضريبيًا ولا تقدّم شيئًا. تُطرح التصحيحات في الفترة التي تمت فيها.
تقدّم الشركة إقرارها كل
التقريب على
المستند كله
كل سطر
معتمدة ومتوقفة
حددت القاعدة سطورًا بعد هذا اليوم، أو أن اليوم يسبق أول يوم لها.
معتمدة ومفعّلة
اعتمد القاعدة أولًا.
هذه القاعدة معتمدة فلا تُعدّل. اكتب نسختها التالية.
اسم القاعدة
القواعد عبر السنوات
إرسال المستندات إلى الهيئة
من سيرسل
لا أحد بعد
أودو
يبدأ الإلزام في
لا يمكن إرسال أي شيء من هنا. تكتب ما هو معروف، والتجربة تعرض ما ينقص.
عنوان الشركة
يوم بدء الإلزام
لغة المستند وعملته
الاسم القانوني للشركة
تسجيل مؤكد مع رقمه
من يرسل المستندات
ترقيم فواتيرها
المصدر الرسمي للإلزام
لا ينقص شيء. لم يُرسل أي شيء.
لم يُرسل أي شيء. آخر تجربة:
هناك ما ينقص. القائمة في الصفحة.
ترتيب الحساب
الرقم الأصغر أولًا.
أودو
المصدر
عنوان الصفحة الرسمية
المادة
اسم المصدر
فتح شخص الصفحة الرسمية وقرأها
كل ما هنا وُجد بالبحث. لم يقرأ أحد الصفحات الرسمية بعد، لذلك لا يحدد شيء هنا أي ضريبة. يراجع محاسبك كل قاعدة قبل أن تعتمدها.
موثّقة
لا تنطبق
مقترحة وتحت المراجعة
اعتمدها شخص
مفعّلة وتحدد الضريبة
اكتمل مصدرها وأمثلتها
مجاميع الفترة
أخذ اقتراح
أخذ الاقتراح
ما الذي أخذناه من الضريبة وما الذي دفعناه؟
ضريبة المبيعات
الطرفان متطابقان
التصحيحات والمرتجعات
الرسوم الجمركية
البيع لعملاء في دول أخرى
الضريبة الانتقائية
المعفى
ضريبة الاستيراد
لغة الفاتورة وعملتها
الطرود الصغيرة من الخارج
المنصات التي تحصّل الضريبة
الشركات الأجنبية
ضريبة الأرباح، للمحاسب
النسب المخفضة
متى يجب أن تسجّل الشركة
دورية الإقرار
الخدمات المشتراة من الخارج
التقريب
الفواتير المرسلة إلى الهيئة
النسبة الأساسية
هل توجد هذه الضريبة
الاستقطاع من المدفوعات للخارج
البضائع المرسلة إلى الخارج
الأدوية بنسبة صفر
المعاملة
حصّلته منصة البيع
معفى
لم تتحدد
الشركة غير مسجلة
بنسبة محددة
خارج نطاق الضريبة
يحتسبها المشتري
بنسبة صفر
قاعدة ستبدأ قريبًا
قاعدة لم تُراجع منذ مدة طويلة
قاعدة تنتهي ولا شيء بعدها
ما عُثر عليه عن هذه الدولة
لم يُحدَّد له دفتر يومية
لم يُحدَّد من يُصدر الفاتورة
هذه العملة غير موجودة في Odoo
الطلب لا يذكر عملته
العميل غير مرتبط بـ Odoo
أحد المنتجات غير مرتبط بـ Odoo
أحد أسطر أمر البيع غير مرتبط بـ Odoo
لم يُحدَّد منتج الشحن في Odoo
لم تُحسم ضريبته
الضريبة ليست ما دفعه العميل
مجموع البنود لا يساوي الإجمالي
لم يُحدَّد من يُصدر فاتورة بضاعة البائع
في Odoo أكثر من مستند له
ما في Odoo يختلف عمّا في المتجر
تاريخه قبل أول يوم للربط
فاتورته لم تُرحَّل بعد
المبلغ أكبر من المتبقي في المستند
عُدِّل الطلب بعد إصدار فاتورته
المبلغ محجوز ولم يُحصَّل بعد
ينتظر كشف حساب البنك
لا يوجد سجل للدفعة في المتجر
دُفع بعملة أخرى
الدفعة في Odoo تغطي مبلغًا آخر
لا يوجد في Odoo رصيد مفتوح يُسوَّى معه
لم يُرَدّ المبلغ بعد
طريقة انتقال المبلغ غير معروفة
يخص شركة أخرى
الشركة التي يخصها غير معروفة
البائع غير مرتبط بـ Odoo
صانع المحتوى غير مرتبط بـ Odoo
لم يُحدَّد منتج الخدمة في Odoo
أُلغي في المتجر بعد إرساله
إشعار دائن
مبلغ مُعاد
محفظة أو بطاقة
يوم صناديق البيع
فاتورة صندوق البيع
مستحقات بائع
مستحقات صانع محتوى
صرف مستحقات
مسودة في Odoo
مُرحَّل في Odoo
غير مطابق
ملغى في Odoo
المستندات في Odoo
الفواتير والإشعارات الدائنة والدفعات والمستحقات، وحالة كل منها
من المتجر إلى الدفاتر
ما الذي يؤخر المستندات
لا يُستكمل أي مستند بالتخمين. عالج السبب، فيُكمل المستند تلقائيًا خلال يوم، أو فورًا عند طلب المحاولة مرة أخرى.
لا توجد مستندات هنا
تظهر المستندات هنا بعد ربط الشركة بـ Odoo وتشغيل الفواتير أو الدفعات لها.
الربط مع Odoo متوقف. لا يُرسل شيء ولا تُعاد أي محاولة.
أعد المحاولة
ستُعاد المحاولة خلال دقائق
لا يمكن إعادة المحاولة لهذا المستند الآن
نسخة الفاتورة
لم يُصدر Odoo نسخة مطبوعة من هذه الفاتورة بعد
لم يستجب Odoo. حاول مرة أخرى بعد دقائق.
في Odoo
المتبقي
كتابة النسخة التالية
كما هي على الورقة. الإجمالي يُحسب بجانب النموذج.
إذا غيّرت المبلغ أو الجهة أو الشركة أو التوزيع سقطت الموافقة ويُقدم من جديد.
تدفعه الشركة
مال الشركة
الورقة
المصروف نفسه، ضُم الورقة إليه
تُفصل الضريبة عند المراجعة.
هما مصروفان مختلفان
هذا الرقم ليس نهائيًا
بهذا المصروف يتجاوز هذا النوع ميزانيته
يُرد إليه المبلغ
إجمالي الورقة
ينتظر الموافقة ولم يُحسب
تنتظر الورقة بين الشركتين
ينتظر شخصًا آخر
كان مستحقًا في
ما يبقى من الربح
ما هو مفعّل
كل قدرة وحدها، وكلها مغلقة حتى تفعّلها.
إلى ماذا يعود
اكتب ما تعرفه فقط. هذه الحقول تساعد في التقارير.
طبيعته المحاسبية
مصروف التشغيل وحده يدخل في مجموع التكاليف. الأصل والتأمين والسلفة والتحويل تظهر بجانبه.
تكلفة تشغيل المتجر
ما يحتاج إلى عمل
ما نوع المصروف؟
ما سيُسجل
مصدر السعر
من يتحمله
بالنسب أو بالمبالغ. ما لا يوزع يظهر واضحًا.
المدير الرئيسي يفعل كل شيء. لغيره اختر الأدوار لكل عمل. من كتب المصروف لا يوافق عليه.
من دفع
من تُطلب موافقته
تُطلب كل قاعدة تنطبق على المصروف. إذا لم تنطبق قاعدة كفت موافقة شخص آخر.
من مال من دُفع؟
تسجيل الورقة
الصفر يلغي الميزانية
رسوم ردّ المبلغ
رسوم النزاع
رسوم التحويل
رسوم تحويل العملة
شركة هذا المصدر هي شركة حسابه أو دولته
العملة التي دفع بها العميل
المبلغ الذي دفعه العميل
سعر الصرف لدى مزود الدفع
ما يحتاجه الملف
ملف كمثال
أرسل هذه الصفحة وملف المثال إلى دعم القناة عندما يختلف شكل تقريرها.
من دون هذه الأعمدة يُرفض الملف
أعمدة مفيدة إن وُجدت في الملف
كيف يُكتب الملف
ملف CSV أو Excel، وأسماء الأعمدة فوق السطور
سطر لكل حركة، وليس مجموعًا واحدًا للفترة
كل السطور بعملة واحدة
رقم الكشف داخل الملف، أو تكتبه عند الرفع
التواريخ بترتيب سنة-شهر-يوم
الرسوم والخصومات بعلامة ناقص
هذا ليس التقرير الذي يمكننا قراءته. العمود الناقص
المستندات والمطابقة
المطابقة مطفأة لهذه الشركة
تجري مطابقة هذه الشركة الآن. أعد المحاولة بعد دقائق
حد التقريب أكبر من الصفر، ولا تزيد كسوره على كسور العملة، ولا يتجاوز
لا يُجمَّد الشهر إلا بعد انتهاء آخر يوم فيه
لا يُعتمد شهر فيه فروقات مفتوحة
لا يُربط سجل غير نهائي بعد
أُرسل الطلب إلى شخص ثانٍ، ولن يتغير شيء قبل موافقته
لأن القراءة لم تكتمل، أو لا يوجد ما يُطابق
المصروفات التي تدخل
تقسيمه على البضاعة
كل ما تمت مطابقته متفق
رؤية الرواتب وتسجيلها
بسعر التكلفة
يُقسم بحسب الكمية
يكتبها المحاسبون وحدهم
يُقسم بحسب قيمة البضاعة
تبقى خارج المصروفات
مبلغ واحد في الشهر
يبقى مصروفًا
بالتكلفة مع هامش
الرواتب
حُفظ الجواب
لا يُقسم على البضاعة إلا مصروف معتمد.
لا قيمة لبضاعة هذا الأمر فلا يمكن التقسيم بها.
اختر أمر شراء استُلمت كل بضاعته وأسطره منتجات معروفة.
جزء من هذا المصروف أو من بضاعة الأمر يخص شركة أخرى.
قُسم على البضاعة
حُسب مبلغ الورقة بين الشركتين
أُلغي التقسيم على البضاعة
اختر المصروفات التي تدخل في تكلفة البضاعة.
لم يُجب أحد بعد، فهو مغلق
هذا مغلق لهذه الشركة في هذا اليوم. يفتحه المالك من القواعد والميزانيات.
حُسب المبلغ
الرواتب لا تُرسل إلى Odoo من هنا.
الرواتب مبلغ واحد للشركة، بلا مورد ولا موظف يُسدد له.
الأوراق بين الشركات
عند توزيع مصروف على شركة أخرى يحسب المتجر المبلغ الواجب كتابته على الورقة. المحاسبون هم من يصدرونها ويضيفون ضريبتها، ولا يُكتب شيء في Odoo.
دخول المصروف في تكلفة البضاعة
يُحفظ سجل بما يتحمله كل سطر من أمر شراء مستلم. لا يتغير به سعر ولا تكلفة منتج، ولا يُكتب شيء في Odoo.
الرواتب بين المصروفات
مبلغ واحد للشركة في الشهر بلا أسماء موظفين. لا يرى أوراقه إلا من سُمّي دوره لذلك، أما المجموع فيظهر في تقارير من يقرأ كل المصروفات. لا يُرسل إلى Odoo.
حدد اليوم الذي يبدأ منه.
اكتب هامشًا أكبر من صفر ولا يزيد على 100.
هذا الجواب لا يخص هذا السؤال.
هذا المصروف ليس مما اختير دخوله في تكلفة البضاعة.
قُسم المصروف على البضاعة
أُلغي التقسيم على البضاعة
يسري من يوم
لأوراق هذا اليوم وما بعده. لا يلزم إن كان الجواب لا يفتح شيئًا.
المبلغ الواجب على الورقة
حفظ الجواب
الهامش بالمئة
لا توجد شركة مربوطة مع أودو بعد
لم يظهر فرق، لكن القراءة لم تكتمل
لم يُجمَّد أي شهر بعد
لا نسبة
لا يوجد أمر شراء مستلم.
لا تقريب مسموحًا بعد: كل فرق يظهر
لم تتم أي مطابقة بعد
لا رقم
تعذرت قراءة أحد التفسيرات، فقد يكون الباقي أكبر من حقيقته
مجموع الفروقات كلها، زيادةً ونقصًا
تساوي المبلغ وحده ليس دليلًا. اذكر الرقم المرجعي أو المستند
بالانتظار
تمت الموافقة
سقط: تغيرت الأرقام
تمت الموافقة، وينفذ يدويًا
اعتماد تقرير المتجر
اطلب موافقة شخص ثانٍ
اعتماد الشهر
تصحيح المستند
السماح بتقريب
ربط سجل
بحد أقصى
تصحيحات لم تظهر بعد
فروقات بلا جواب
عمليات بلا دليل
تحويلات متأخرة
لم تتم مطابقة أي شيء
أطراف لم تُقرأ كاملة
مستندات أُرسلت إلى أودو ولا يُعرف هل وصلت
مقفلة لهذا الشهر
ما زالت مفتوحة لهذا الشهر
غير مربوطة، فحالتها غير معروفة
تعذرت قراءتها، فحالتها غير معروفة
تُرك كما هو بموافقة شخصين
التصحيح جارٍ
ينتظر جوابًا
انتهى: السجلات متفقة
لم يحن موعده
طريقة التوزيع
التقدير
وقت الإثبات
التوقيت
المطابقة تقرأ وتقارن فقط، ولا تغيّر شيئًا في أودو ولا في دفاترنا.
المبلغ عندنا
المبلغ عند الطرف الآخر
عملة الشركة
الفرق بعملة الشركة
تاريخ الاستحقاق
العملية
طابِق وجمِّد
طابِق الآن
تُقرأ سجلات الطرفين من جديد وتُطابق. لا يُكتب شيء في أودو
تصحيح المستند
بعد الموافقة يذهب إلى القسم صاحب المستند ثم يُطابق من جديد
راجعها وقرّر
الفروقات
فروقات تنتظر جوابًا
الربح المقدّر في تقرير المتجر
العملية التي يخصها
نوعها ورقمها كما في الملف، مثل order:1024
عمليات وصلت أو تغيرت بعد الاعتماد. يبقى التقرير المعتمد كما كان
المسلَّم
الرسوم
ضريبة الرسوم
الصافي
ابحث عن سجل
من مستند في أودو أو سجل عندنا إلى كل ما طوبق معه
ابدأ بـ
يُقرأ الشهر كله ويُطابق مرة أخرى ثم يُحفظ كما هو. قد يستغرق ذلك دقائق
من ربح المتجر إلى ربح الدفاتر
قد يختلف الرقمان لأسباب صحيحة. كل سبب في سطر، والباقي لا يُخفى
جُمِّد بكل ما كان معروفًا حتى
بعملة الشركة
يخص عملية أخرى
ربما لم يُطابق بعد
ما الذي يُطابق
تسويات شركات الشحن
تسويات قنوات البيع
تسويات بوابات الدفع
المدفوعات
فواتير الموردين
الضرائب
آخر مطابقة
يبقى الفرق ظاهرًا، وإذا تغيّر رقم فُتح من جديد
التقريب المسموح
لكل نوع وعملة، بموافقة شخص ثانٍ. ولا يغطي أبدًا خطأ في الشركة أو الطرف أو المنتج أو الضريبة، ولا تكرارًا
تكاليف جاءت بغير ما قُدِّر
مقفلة للجميع حتى
مقفلة نهائيًا حتى
مقفلة لغير المستشارين حتى
المشتريات مقفلة حتى
المبيعات مقفلة حتى
الضريبة مقفلة حتى
بانتظار شخص ثانٍ
مجمَّد ولم يُعتمد بعد
حلت محله نسخة أحدث
إقفال الأشهر
يُجمَّد هنا تقرير المتجر عن الشهر ويعتمده شخص ثانٍ. أما دفاتر أودو فتُقفل في أودو
التقريران بعملتين مختلفتين، فلا يُقابل أحدهما بالآخر
عدد المبيعات أكبر مما يقرؤه تقرير المتجر دفعة واحدة
تعذرت قراءة تقرير المتجر
إيراد بعض المبيعات غير معروف
غير نهائي بعد
لا شيء في هذه القائمة
لا شيء مما طوبق يخص هذا السجل
لا شيء يمنع الاعتماد
لا شيء بالانتظار
من العمليات متفقة
ما أتابعه أنا فقط
مفتوح منذ
افتح صفحته
افتحه في أودو
مفتوح منذ
أكبر مبلغ
الأشد أثرًا
ربح الدفاتر في أودو
اقرأه من جديد
غير مربوط
لم يُقرأ
انقطعت القراءة
قُرئ حتى يوم محدد
قُرئ كاملًا
الطرفان متفقان
المبلغان مختلفان
مسجل في شركة أخرى
نوع المستند مختلف
باسم طرف آخر
لمنتج آخر
فئة ضريبية أخرى
بوحدة قياس أخرى
المجموع متفق والتفصيل مختلف
الفرق من سعر الصرف
موجود عندنا وغير موجود في أودو
وصل أقل من المتوقع
وصل مال لا يخص أي عملية بعد
وصل أكثر من المتوقع
لا يُنتظر مستند
سعر الصرف غير موثق
لا يُنتظر تحويل
لا أحد يذكر كمية
لا أحد يذكر ضريبة
لا تسوية لهذا
غير نهائي عندنا بعد
لم يُقرأ الطرف الآخر حتى هذا اليوم
كان موجودًا ولم يعد يظهر
لم تتم تسويته بعد
لم يصل المال بعد
لا شيء نهائي بعد
لم يبق منه شيء مفتوح
لا يوجد ما يُطابق معه
لا يوجد ما يُحوَّل
السجل الواحد يقول شيئين مختلفين
في أودو مسودة فقط
طرف واحد فقط يذكر التفصيل
طرف واحد فقط يذكر الكمية
طرف واحد فقط يذكر الضريبة
طرف واحد فقط يذكر تسويته
تأخر وصول المال
الكمية مختلفة
القراءة لم تكتمل
سُوّي هناك وغير معروف عندنا
طرف مطلوب غير مربوط
طرف مطلوب لم يُقرأ
الضريبة مختلفة
موجود هناك وغير موجود عندنا
سجلان لشيء واحد
رُبط بعملية أخرى
استُخدم السجل بأكثر من مبلغه
الفرق ضمن التقريب المعتمد
السجلات
ما يقوله كل طرف عنها، كما قُرئ آخر مرة
القواعد والموافقات
بعد طرح بعضها من بعض
متطابقة
تُركت كما هي
تحتاج جوابًا
بلا دليل
لم يحن موعدها
شركة الشحن
قناة البيع
مزود الدفع
أودو
المورد
بانتظار التحويل
متطابق
متطابق ضمن التقريب المسموح
ناقص عندنا
ناقص في أودو
لا دليل
جزئي
وافق شخص ثانٍ
تغيرت الأرقام فلم يُنفذ شيء
رفض شخص ثانٍ
تمت الموافقة، ولا قسم ينفذها هنا بعد
طُلب تركه كما هو
طُلب اعتماد الشهر
طُلب تصحيح المستند
طُلب السماح بتقريب
طُلب ربط سجل
عملية وصلت أو تغيرت متأخرة
تعذرت رؤيته هذه المرة
تغيّر المتابع أو السبب أو الموعد
وافق شخصان على تركه
جُمِّد الشهر
سُلِّم التصحيح
تغيرت السجلات
ظهر الفرق
فُتح من جديد
اتفقت السجلات
تغيّر أحد المفاتيح
مطابقة السجلات
المفتاحان الآخران يحتاجان إليه
مطابقة يومية
في الصباح الباكر بتوقيت الشركة، والشهر السابق كاملًا في أول أيام الشهر
الظهور في صفحات السجلات
قسم «المستندات والمطابقة» في صفحة الطلب والشراء والتسوية
مطفأ، لم يُطابَق
ما تفعله المطابقة لهذه الشركة
كل شيء مطفأ حتى يُشغَّل من هنا
كل عمليات هذه الأيام بطرفيها والفرق بينهما. ليوم واحد اختره مرتين
الدفاتر في أودو
تقرير المتجر
اعتماد التقرير لا يقفل الدفاتر، وإقفال الدفاتر لا يعتمد التقرير
عند الطرف الآخر
أودو: سطر كشف بنكي
أودو: قيد أو فاتورة
أودو: دفعة
تسوية قناة بيع
تحويل مستحقات
أمر شراء
فاتورة مورد
تسوية بائع
بانتظار شخص ثانٍ
ما الذي حدث
ما لم يفسره أحد
ما المطلوب
ما الدليل على ذلك
ما يمنع الاعتماد
ما تمت مطابقته
ما تمت قراءته
من يتابعه
سعر الصرف
خلل في الربط
رسوم أو ضريبة
لم يُسجل
سبب آخر
سُجل مرتين
فرق توقيت
مبلغ خاطئ
سجل خاطئ
أنت من طلب هذا، فالجواب لشخص آخر
لا يُربط من السجل إلا المتبقي منه
يلزم عند اختيار التكلفة مع هامش فقط
أمر الشراء المستلم
حساب المبلغ
إلغاء التقسيم
سُجل الجواب
تغيّر رقم في هذه النتيجة بعد تجميدها. جمّد الشهر من جديد
تمت مطابقة الشهر وتجميده
تمت مطابقة السجلات من جديد
العملتان مختلفتان
لا توجد عملية بهذا الرقم في هذه القائمة
يمكن تصحيح هذا، ولا يمكن تركه كما هو
سبق البت في هذا الفرق
هذا الموظف لا يملك صلاحية صفحات المطابقة
لم يعد هذا السجل موجودًا
لا يُقرأ هذا السجل إلا مع مطابقة الفترة كاملة
سبق أن ربط شخصان هذا السجل
سبق البت في هذه النتيجة
سبق إرسال هذا الطلب وهو ينتظر الجواب
ما يقرره المالك وحده
كل سؤال مغلق لكل شركة حتى يُجاب عنه. تبقى الأجوبة السابقة محفوظة بيومها وسببها.
ما تتحمله البضاعة منه
سجل فقط: لا يغير سعرًا ولا تكلفة منتج ولا مجموع المصروفات.
لا يُصحَّح ما لم يُقرأ
البيع والتسليم والمرتجعات
فواتير الطلبات ودفعاتها
أيام نقاط البيع
سطور البيع في أودو لا تُعرف أيها لأي سطر هنا. اكتب مرجع السطر في وصفه هناك
من يبيع ومن يدفع الضريبة
الشركة البائعة، ومن يدفع في كل قناة، وبضاعة البائعين.
فتح الإجابات
من يدفع الضريبة هنا؟
إجابات لم تُحسم بعد
أنت تختار، وتستطيع التغيير لاحقًا. يسري التغيير من يومه ولا يمس المستندات التي حُسمت.
القناة نفسها
شركتنا
مقسومة حسب نوع البيع
حسب تسجيل البائع
لم يُحسم
مثل البقية
تنتظر المستندات حتى تختار.
تأخذ القناة الضريبة من المشتري وتدفعها للدولة.
تدفع شركتنا ضريبة هذه المبيعات للدولة.
يدفع الضريبة البائع صاحب البضاعة.
لكل نوع بيع إجابته، وتختارها في الأسفل.
تنتظر مستندات هذه القناة حتى تختار.
تدفع شركتنا ضريبة ما يبيعه البائعون في متجرنا.
يدفع كل بائع ضريبة بضاعته.
البائع المسجل يدفع، وغير المسجل تدفع عنه شركتنا. وإن لم يُعرف تسجيله ينتظر المستند.
تنتظر مستندات بضاعة البائعين حتى تختار.
لم تعد لهذا البائع إجابة خاصة به.
بضاعتنا
بضاعة بائع
بيع إلى بلد آخر
رسوم القناة
موقعنا
تطبيقنا
أمازون
ترنديول
الشركة التي تبيع
اكتب كل شركة تفكر فيها ثم اختر واحدة منها. لا نكتب أي شركة نيابةً عنك.
مسجلة في الدفاتر.
ليست في الدفاتر بعد، لذلك تنتظر مستنداتها.
الشركة نفسها في الدفاتر
لا يُحسم المستند إلا إذا رُبطت الشركة بشركة في الدفاتر.
لا شيء منها
إضافة شركة
مسجلة في
مسجلة لضريبة
حرفان، مثل SA أو AE.
من يدفع في كل قناة
ما وجدناه معروض مع مصدره. هو اقتراح فقط، ولا يُطبَّق شيء حتى تحفظ.
إذا كانت مقسومة: من يدفع في كل نوع
قناة أخرى
اسم القناة
بأحرف لاتينية صغيرة، كما يسميها المتجر.
بضاعة البائعين عندنا
من يدفع الضريبة حين يبيع بائع في متجرنا، مع التوصيل.
كل المتاجر في هذا البلد
رقم البائع
إجابة مختلفة لبائع واحد
بائعون لا يُعرف تسجيلهم
تنتظر مستنداتهم حتى تكتب هل هم مسجلون ومن أي يوم.
تسجيل بائع
يحسب المتجر الضريبة ويراجعها أودو، وأي فرق يوقف المستند.
يحسب أودو الضريبة، والمتجر يراجعها فقط.
الإجابات عبر الزمن
كل إجابة ويوم بدايتها. لا تُمحى أي إجابة.
الشركة التي تبيع
من يدفع
بضاعة البائعين
أي طرف يحسبها
معروض ولم يُحفظ بعد
وُجد في القانون
إذا كانت شركتنا مسجلة في الضريبة هناك
إذا لم تكن شركتنا مسجلة هناك
لم نجد مصدرًا عن هذا بعد.
ما قاله البحث، ولم تُفتح الصفحة
هذه الإجابة قائمة بالفعل.
يدفعها البائع
لم تُختر الشركة التي تبيع في المتجر
الشركة المختارة ليست هي التي في الدفاتر
لا يُعرف هل البائع مسجل
للموقع والتطبيق إجابتان مختلفتان، والطلب لا يذكر من أيهما جاء
لا يُعرف في أي بلد المشتري
بلد المورّد غير مكتوب. اكتبه في صفحة المورّد أو البائع
بلد المورّد
بلد البائع
حرفان، مثل SA أو AE. به يُعرف هل يُستقطع من المدفوع له ضريبة.
لهذا النوع نسبة، فلا بد له من ضريبة في أودو
بلا بند ضريبة في أودو
إذا لم تكن في هذه الدفاتر في أودو ضريبة 0% لهذا النوع فقل ذلك مرة واحدة. يسري على كل قواعد هذا النوع، فتُرسل المستندات بلا بند ضريبة. اسأل المحاسب إن كان الإقرار الضريبي يحتاج إليه.
لا بند ضريبة له
اطلب ضريبته من جديد
عند ربط شركة تظهر مطابقة سجلاتها هنا
قبل الضريبة التي يضيفها المحاسبون
بضاعة بائع
لم تختر بعد كيف يُسجَّل
لم يُحدَّد له حساب
الدولة التي يخصها غير معروفة
بيع في الصندوق لبائع يبيع عن طريقنا، ولا يدخل في فاتورة اليوم
أعادت بوابة الدفع مبلغًا ولا يُعرف لأي استرداد
اختياراتك للدفاتر
اسأل محاسبك ثم اختر هنا. ما لم تختره ينتظر ولا يُرسل عنه شيء.
حُفظت اختياراتك
قُرئت الأسماء من Odoo
بضاعة البائعين
إذا كانت شركتنا هي التي تبيع، يحصل العميل على فاتورتنا. وإذا كان البائع هو الذي يبيع، فنحن نستلم المبلغ ونسلّمه له، ودخلنا هو العمولة.
من يبيع بضاعة البائعين
لم يُحفظ شيء بعد. مبيعات البائعين تنتظر حتى تحفظ.
شركتنا هي التي تبيع
البائع هو الذي يبيع عن طريقنا
قاعدة أخرى لبائع واحد
اكتب رقم البائع ثم اختر. هذه القاعدة تسبق القاعدة العامة.
رقم البائع
النقاط والهدايا والمناديب وتكلفة البضاعة
يُجاب عن كل سؤال مرة واحدة لهذه الشركة ويمكن تغييره لاحقًا. ما أُرسل من قبل يبقى كما هو.
نقاط العملاء
النقاط وعد للعميل. يُسجَّل عند استخدامها أو عند كسبها.
عند تحويلها إلى رصيد
عند كسبها
قيمة النقطة الواحدة
بعملة هذه الدولة.
مكافأة شحن المحفظة ودعوة صديق
مبلغ يضعه المتجر في محفظة العميل هدية.
مصروف تسويق
خصم على المبيعات
ما يكسبه مناديبنا
إذا كان راتبًا فيُسجَّل مع الرواتب ولا يُرسل من هنا شيء.
خدمة ندفع عنها لكل توصيلة
راتب
من يسجّل تكلفة البضاعة المباعة
واحد منهما فقط، وإلا حُسبت التكلفة مرتين. وما دمت لم تختر، تُرسل تكاليف المتجر كما هي اليوم.
مخزون Odoo
تكاليف المتجر
مستندات البائعين في Odoo
مع كل تسوية معتمدة تُسجَّل للبائع فاتورة بقيمة بضاعته. وتبقى للعمولة فاتورتها.
خدمة للمبالغ المستلمة عن بائع
خدمة للمبالغ المسلَّمة إلى بائع
دفتر المبالغ المسلَّمة إلى بائع
خدمة للبضاعة التي تشتريها شركتنا من بائع
دفتر البضاعة التي تشتريها شركتنا من بائع
ضريبة البضاعة التي تشتريها شركتنا من بائع
اختر ضريبة مشمولة في السعر، وإلا اختلفت الفاتورة عن التسوية.
بلا ضريبة
هذه الضريبة في Odoo
الحسابات في Odoo
تنتقل المبالغ بين هذه الحسابات. حدّد فقط ما تحتاجه اختياراتك.
دفتر هذه القيود
صندوق النقد
النقد الذي مع المناديب
تكلفة التوصيل بمناديبنا
مستحق للمناديب
البنك أو الصندوق الذي يُدفع منه للمناديب
أرصدة محافظ العملاء
مصروف التسويق
خصومات ممنوحة
مستحق للعملاء عن النقاط
فواتير العملاء
من يُصدر الفاتورة، وأين تُحفظ في Odoo.
من يُصدر الفاتورة الرسمية
جهة واحدة فقط تُصدرها. اسأل محاسبك.
المتجر، ويحفظ Odoo رقمها
منصة أخرى، ولا تُنشأ فاتورة في Odoo
دفتر المبيعات
دفتر الإشعارات الدائنة
اتركه فارغًا ليُستخدم دفتر المبيعات.
خدمة رسوم التوصيل
جهة الاتصال للضيوف
تُكتب عليها فواتير من يشتري بلا حساب. لتختارها بالاسم ابحث عنها في الأعلى.
جهة اتصال الضيوف بالاسم
مبيعات الكاشير
لكل عملية بيع فاتورتها
فاتورة واحدة لليوم
فتح نسخة الفاتورة من صفحة المستندات
يستطيع عندها فتحها الموظفون المسموح لهم بتلك الصفحة، ويُسجَّل كل فتح.
غير مسموح
طرق الدفع
لكل طريقة دفتر بنك أو صندوق في Odoo. حدّد فقط الطرق التي تستخدمها.
يدخل إلى
المبالغ المعادة تخرج من
الدفتر نفسه
دفتر:
نقدًا عند الكاشير
بطاقة عند الكاشير
محفظة العميل
إعادة المبلغ بتحويل بنكي
المدفوع للبائعين
المدفوع لصنّاع المحتوى
العمولات
فاتورة عمولتنا على البائع، وفاتورة صانع المحتوى علينا.
دفتر فواتير العمولة
خدمة عمولتنا
دفتر فواتير صنّاع المحتوى
خدمة عمل صنّاع المحتوى
الضريبة على عمولتنا
يجب أن تكون الضريبة المكتوبة في فاتورة العمولة في المتجر.
الضريبة على عمل صنّاع المحتوى
اسأل محاسبك هل صنّاع المحتوى مسجّلون في الضريبة.
ما لم يُحدَّد بعد
حدّد هذه قبل تشغيل أي شيء. إلى ذلك الحين تنتظر المستندات ولا تُرسل.
لا ينقص شيء في هذه الصفحة
الفواتير والإشعارات الدائنة
المدفوعات والمبالغ المعادة
عمولتنا
فواتير صنّاع المحتوى
بضاعة البائعين
المدفوع للبائعين وصنّاع المحتوى
النقاط والهدايا والمناديب
ما الذي تطلبه
للطلب
الأيام التي يكفيها الطلب
أقل كمية للطلب
المتجر يقترح ما تطلبه من المورّدين
يكتب المسودات التي تطلبها فقط، ولا يرسل أي طلب من نفسه.
البائعون يرون ما يطلبونه لمنتجاتهم
فقط ما دام المتجر نفسه يقترح الطلبات.
كم يومًا يجب أن يكفي الطلب من المورّد
كم يومًا يحتاج المورّد للتوصيل
للمورّد الذي لم تكتب أيام توصيله.
كم يومًا من المبيعات يبقى احتياطيًا
كم قطعة يجب أن تُباع قبل اقتراح عدد
كم يومًا يجب أن يتوفر المنتج قبل اقتراح عدد
حتى ذلك الحين يظهر عند المنتج الجديد «المعلومات لا تكفي».
يُباع منه :rate في اليوم، محسوبًا على :days كان فيها متوفرًا.
ما بقي يكفي :days، والتوصيل يحتاج :delivery.
تنتهي صلاحيته قبل أن يُباع ولم نحسبه: :pieces.
وصل إلى الحد المكتوب على المنتج: :pieces.
المطلوب لمدة :cover مع احتياطي :reserve: :wanted. المتوفر والقادم: :have.
المباع خلال :days من توفره: :pieces. هذا لا يكفي لاقتراح عدد.
أقل كمية يرسلها المورّد: :pieces.
يأتي في كراتين، في كل كرتون :pieces.
أكثر ما يُباع قبل أن تنتهي صلاحية الدفعة الجديدة: :pieces.
هذا أقل مما يرسله المورّد، لذلك لا نقترح شيئًا.
كم يومًا حتى يصل الطلب
منتجات تحتاج طلبًا من المورّدين
حدّد أولًا ما تريد طلبه
اختر مورّدًا لكل سطر حدّدته
اكتب عدد القطع في كل سطر حدّدته
تركناها لأن أحدًا طلبها قبلك
كُتبت المسودات
محجوز لطلبات مفتوحة
المباع يوميًا (30 يومًا)
المباع يوميًا (90 يومًا)
العدد المقترح
لماذا هذا العدد
لماذا لا يوجد عدد
في المسودات
آخر تكلفة
المعلومات لا تكفي
تنتهي صلاحيته قبل أن يُباع
ينفد اليوم
يكفي
التوصيل يحتاج
اختر المورّد
الكرتون وأقل كمية
خلال أسبوع
خلال أسبوعين
ما الذي سينفد، وكم تطلب منه وممن
ما الذي سينفد، وكم تطلب منه
المسودات
للطلب الآن
ما لديك لا يكفي مدة التوصيل والاحتياطي.
الطلب يكفي
الاحتياطي
غيّر القاعدة
أي المنتجات
بلا عدد مقترح
بلا مورّد
الاسم أو الرمز
هذه المنتجات موجودة في هذا المستودع. العدد المقترح لكل المستودعات معًا.
لا يوجد شيء بهذا الوصف
لا شيء يحتاج إلى طلب اليوم
كل المنتجات لها عدد مقترح
ما لديك وما في الطريق يكفي حتى يصل طلب جديد.
ما لديك يكفي حتى يصل طلب جديد.
تظهر هنا المنتجات قليلة البيع أو قريبة الانتهاء.
حدّد كل ما في هذه الصفحة
المحدّد
مسودة لكل مورّد، ولا يُرسل شيء.
اكتب المسودات
كيف يرسله المورّد
القطع في الكرتون
يُطلب عادةً من هذا المورّد
لا يظهر هنا ما هو في الطريق إليك من المورّد. اطرحه من العدد بنفسك.
نحسب سرعة بيع المنتجات كل ليلة. قبل أول حساب لا تكون هذه القائمة كاملة.
احسبها الآن
تم الحساب
يحسب سرعة بيع المنتجات
سعر الجملة الخاص بك
أقل طلب بأسعار الجملة الخاصة بك هو :amount
مجموعة جديدة
الصيدلية أو الصالون أو المحل الصغير يشتري هنا بأسعار خاصة به.
الصيدلية أو الصالون يشتري بأسعار خاصة به.
كلمة إلى العميل
وكم تبلغ البضاعة نفسها بسعر الجميع.
اطلب أسعار الجملة
بسعر الجميع
أقل من تكلفته
اشترته المجموعات هذا الشهر
ارفع الجدول
يطلب العملاء ذلك من حساباتهم، ويمكنك أن تضيف أي عميل إلى مجموعة بنفسك.
احذف المجموعة
مجموعات الجهات التي تشتري بأسعار خاصة، وأعضاؤها وطلباتها وأسعارها
كل الأنواع
يدفع الجميع
الجميع يدفع هذا أو أقل
لبضاعة المتجر نفسه فقط. وإذا كان للمنتج سعر خاص أقل، يُحسب السعر الأقل.
لك ولزملائك
ابتداءً من كم قطعة
أعطِ المجموعة سعرًا خاصًا لبضاعتك. لا يراه أحد غيرها.
تظهر هنا البضاعة التي بيعت بسعر مجموعة.
إلى أي مجموعة
يشتري أعضاؤها بأسعارها
النوع، إن كان واحدًا فقط
اتركه فارغًا إن لم يكن هناك حد
أقل مما يدفعه الجميع
تم القبول
أسطر لم تُقبل
تأكد من الرقم قبل أن تقبل الجهة.
أنشئ مجموعة أولًا، ثم اقبل الطلب.
أنشئ المجموعة
أسعار كثيرة دفعة واحدة
اسم الجهة
اسم المجموعة
لم تشترِ أي مجموعة شيئًا في هذه المدة
لا يوجد سعر لهذا المنتج
لا توجد أسعار خاصة بعد
لا توجد طلبات هنا
لا أحد في هذه المجموعة بعد
خصم على كل الأسعار
خصم على كل الأسعار، بالنسبة المئوية
لا يقرؤه إلا أنت والمتاجر التي تبيع هنا.
الطلبات السابقة تبقى بأسعارها التي بيعت بها.
لا تُحسب الطلبات الملغاة أو المرتجعة كلها.
ما دفعته المجموعات
سعر القطعة
أسعار للجهات والمحلات
أسعار خاصة
أسعار أُزيلت
أسعار سُجلت
أضف إلى المجموعة
رقم السجل التجاري أو الرقم الضريبي
نزّل الجدول وعدّله ثم ارفعه. السعر الذي تتركه فارغًا يُزال.
أزل هذا السعر
هل تزيل هذا السعر؟
عرّفنا بنشاطك
تُحذف المجموعة وأسعارها، وتبقى الطلبات بأسعارها. هل تحذفها؟
تشتري المجموعة في بلد واحد وتدفع بعملته.
حُذفت المجموعة
أُنشئت المجموعة. أعطها أسعارها الآن.
يُحسب أقل سعر ينطبق، ولا يُجمع سعران أبدًا.
أُزيل السعر
سُجل السعر
سُجل السعر، لكنه لا يغيّر شيئًا لأن الجميع يدفع هذا أو أقل.
سُجل السعر. انتبه: هو أقل من تكلفة البضاعة.
إدارة المتجر تنشئ المجموعات، وأنت تعطيها أسعارك.
لا توجد مجموعات بعد
يقرؤها العميل في حسابه
سيدفع هذا العميل سعر الجميع. هل تخرجه من المجموعة؟
لم نتمكن من قبول طلبك هذه المرة
نراجع بيانات نشاطك ونجيبك هنا.
ماذا تشتري، وكم تقريبًا؟
إعدادات المجموعة
مشتريات المجموعات
ما كتبوه
طلبات الانضمام
مجموعات الجملة
أسعار الجملة
أسعار الجملة متوقفة. يمكنك تجهيز كل شيء، ولا يشتري بها أحد بعد. زر التشغيل هنا:
اكتب اسمًا أو هاتفًا أو رقمًا
اكتب سعرًا في الأعلى، أو ارفع أسعارًا كثيرة في جدول.
سجّل السعر
أنت تشتري بأسعار الجملة
يمكنك أن تطلب مرة أخرى ببيانات أخرى.
ترى سعرك عند كل منتج له سعر خاص.
نشاطك
أسعارك
وصلنا طلبك
أُرسل طلبك. ستقرأ الجواب هنا.
يجب أن يكون السعر أكبر من صفر.
اختر بلد المجموعة.
لا يوجد عميل بهذه البيانات.
حُفظ. ولا يتغير أي طلب سابق.
سبق أن أجاب أحد عن هذا الطلب.
في هذه المجموعة أعضاء. انقلهم أولًا أو أوقف المجموعة.
يقرأ العميل الجواب في حسابه.
لا يوجد سعر في السطر، ولا سعر سابق ليُزال.
عدد القطع غير صحيح.
الجدول فارغ.
يشتري هذا العميل الآن بأسعار المجموعة.
هذا العميل في مجموعة بلد آخر، ولا يمكنك تغييرها.
عاد هذا العميل يدفع سعر الجميع.
لا يمكن قراءة هذا الملف كجدول.
هذه المجموعة تشتري في بلد غير بلد المنتج.
أسعار الجملة غير متاحة الآن.
أنت تشتري بأسعار الجملة بالفعل.
طلبك ينتظر الجواب.
أسعار الجملة
الصيدلية أو الصالون أو المحل الصغير يشتري بأسعار خاصة. تضع العملاء في مجموعات، ولا يرى هذه الأسعار أحد غيرهم.
سيدفع أعضاء المجموعات سعر الجميع حتى تعيد تشغيلها.
الكوبونات على بضاعة الجملة
يعمل الكوبون أيضًا على البضاعة التي تباع بسعر مجموعة.
أسعار جملة للبائعين
يمكن للبائعين أن يعطوا المجموعات سعرًا خاصًا لبضاعتهم.
جدول أسعار مجموعة الجملة
مفصولان
غير معروض للبيع
منتج واحد لعدة بائعين
حين يبيع عدة بائعين المنتج نفسه يراه العميل مرة واحدة ويختار البائع. ويبقى لكل بائع منتجه وسعره ومخزونه.
منتج واحد لعدة بائعين
يبيعه :sellers
من يبيع هذا المنتج
متوسط تقييمات المنتج عند كل هؤلاء البائعين
السعر مع التوصيل
من :amount
هذا العرض أمامك الآن
اختر هذا البائع
يظهر أولًا ما يمكن شراؤه الآن.
ثم يُحسب
أقل سعر مع التوصيل
أعلى تقييم للبائع
العرض الأقدم
السعر بعد الخصم، ومعه أقل تكلفة توصيل
متوسط ما كتبه العملاء عن منتجات البائع
المنتج الذي أُضيف إلى المتجر أولًا
لا يستطيع أي بائع أن يدفع مقابل ترتيبه.
أي عرض يظهر أولًا؟
يمكن شراؤه الآن
متوفر، ومتجر البائع مفتوح، ويباع في بلد العميل
قدّمه خطوة
يرى العملاء المنتج مرة واحدة ويختارون البائع
ابحث عن الباركود المتطابق الآن
ادمج منتجين
الميزة مطفأة: يرى العملاء كل عرض منتجًا مستقلًا
يمكنك دمج المنتجات الآن وتشغيل الميزة لاحقًا.
الاسم أو الباركود
بانتظار قرارك
غير مدموجة
لا شيء ينتظر قرارك
لا منتجات مدموجة بعد
لم يُرفض أي دمج
تصل إلى هنا تلقائيًا المنتجات التي لها الباركود نفسه والعلامة نفسها. ولا يُدمج شيء دون موافقتك.
تراهما جنبًا إلى جنب قبل الدمج
المنتج الأول
المنتج نفسه عند بائع آخر
قارن بينهما
راجعهما من جديد
اختر منتجين مختلفين
المنتجان الآن بانتظار القرار
لم نجد شيئًا جديدًا
منتجات جديدة للمراجعة: :pairs
دُمج المنتجان، ويراهما العميل منتجًا واحدًا
يبقى المنتجان منفصلين
عاد المنتج مستقلًا كما كان
رُتّبت العروض بالترتيب الجديد
الباركود مختلف
العلامة التجارية مختلفة
القسم مختلف
بطلب من بائع
من البحث أو من الإدارة
مطابقة الخيارات
لأحد المنتجين خيارات وليس للآخر أي خيار. تأكد من أنهما المنتج نفسه.
غير موجود عند هذا البائع
المنتج نفسه، ادمجهما
لا تدمجهما
سيقرأ البائع هذا السبب
يُحفظ السبب في سجل العمليات
باركود مختلف
افصله
فصل المنتج
يبقى المنتج وطلباته وتقييماته كما هي
منتجات يبيعها غيرك أيضًا
حين يتوفر المنتج عند عدة بائعين يراه العميل مرة واحدة ويختار البائع
أبيع هذا المنتج أيضًا
عروضك بجانب عروض غيرك
الترتيب :place من :sellers
عرضك يظهر أولًا
منتجك غير معروض للبيع الآن
نفدت كميتك، وعند غيرك كمية
متجرك مغلق الآن
عند غيرك سعر أقل مع التوصيل
بائع آخر تقييمه أعلى
كل شيء متساوٍ، والعرض الآخر أقدم
افصل منتجي
يرى العملاء منتجك مستقلًا من جديد، ولا يضيع منه شيء
لا منتج لك مدموج مع غيره بعد
أخبرنا أي منتجاتك يبيعها غيرك أيضًا
بانتظار القرار
دُمج
سحبتَ الطلب
فُصل
سحبت طلبك
أي هذه المنتجات هو نفسه؟
اختر منتجك أولًا
منتجك
لا باركود له، فابحث بالاسم
بلا باركود
هو نفسه
لا أحد غيرك يبيع منتجًا بهذا الباركود
ابحث بكلمة أخرى من الاسم
سنراجع طلبك، وتجد الرد هنا
فُصل هذا المنتج من قبل
سبق أن اتُّخذ قرار في هذا الطلب
أحد المنتجين لم يعد موجودًا
المنتجان مدموجان من قبل
كل منهما مدموج مع منتجات أخرى. افصل أحدهما أولًا.
المنتجان يباعان في بلدين مختلفين
المنتجان لبائع واحد
لهذا البائع عرض آخر للمنتج نفسه
منتجك مدموج مع غيره. افصله أولًا.
هذان المنتجان بانتظار القرار من قبل
مدموجة
مجاني
المدفوعات عبر البوابات
الأعمال الجارية والأخيرة
هذا الحساب متوقف
ما لديها لنا
ملفاتها
ما أبلغتنا به الشركة
لا يُطلب من الشركة شيء إلا عندما تضغط زرًا.
لم تعد في قائمتها
يرسله مدير حسابك لدى الشركة بصيغة CSV
اقرأها من الشركة
منتجات تمت مطابقتها
مطابقات للمراجعة
منتجات عدّتها الشركة
اقرأ المخزون
مطابقة منتج يدويًا
عندما يختلف رمز المنتج لديها عن رمزه لدينا
يُنشأ المنتج لديها دون أي كمية
أماكن تمت قراءتها
منتجات في قائمتها
مطابقات جديدة لمراجعتك
زيارة المندوب
مرة واحدة لكل مكان في اليوم
مكان الاستلام
شحنات تنتظر
لا يأتي مندوب بوسطة يوم الجمعة
من يسلّم الشحنات
اطلب المندوب
اقرأ أسماء أماكن الاستلام
تم طلب المندوب
اسأل عن حالتها
بانتظار تأكيد الشركة
مؤكدة
كشوف الشركة ورسومها
أنت تنقل الملفات بنفسك
لا يوجد ربط مع هذه الشركة. نزّل الشحنات المنتظرة، أدخلها لدى الشركة، ثم ارفع هنا ما تعطيك إياه.
نزّل الشحنات المنتظرة
شحنات بلا بوليصة
لتنزيل الملف، اجعل حجز الشحنات «محاكاة» في صفحة ما تفعله الشركة.
نزّل ملف Excel
في الملف أسماء العملاء وهواتفهم وعناوينهم. لا نحتفظ بنسخة منه، فاحذفه بعد استخدامه.
ارفع أرقام البوالص
رقم بوليصة الشركة أمام رقم كل شحنة.
ارفع حالات الشحنات
أين وصلت كل شحنة ومتى.
راجع الملف أولًا
نموذج فارغ
كلمات الحالة المقبولة
الملفات التي رفعتها
لم يُرفع أي ملف بعد
أسطر اعتُمدت
لم يُعتمد بعد
اعتُمد هذا الملف.
لم يتغير شيء بعد. راجع الأسطر ثم اعتمدها.
اعتمد الأسطر الجديدة
رقم الشحنة لدينا
نتيجة السطر
أرقام بوالص أو حالات شحنات تنقلها بنفسك
بانتظار مراجعتك
أُنشئ المنتج لدى الشركة
محتواه
عدد الشحنات
بضاعتها
البضاعة التي توردها
في قائمتها
دخلت المتجر
بانتظار الإدخال
تحتاج مراجعتك
اقرأ قائمتها
العودة إلى بضاعتها
كيف تدخل المتجر
تدخل متجر
لم يُحدَّد للحساب متجر يبيع فيه، لذلك لا يدخل منه شيء.
قراءة القائمة متوقفة
لم يُراجَع رد الشركة بعد
إدخال البضاعة إلى المتجر متوقف
متابعة المخزون متوقفة
القاعدة «:rule» تسأل عن «:fact»، والمتجر لا يسجل ذلك بعد.
المتجر لا يسجل هذا بعد.
لا يوجد ما يثبت أن :account تقبل هذه البضاعة: :kinds.
سجّل ما وافقت الشركة على نقله.
مندوبها
شحنات محجوزة تنتظر المندوب
إلغاء الزيارة لا يلغي أي شحنة.
طلب المندوب مغلق في هذا الحساب. افتحه من
لا توجد شحنات تنتظر. تظهر الشحنة هنا بعد حجزها.
تكون الشحنات جاهزة الساعة
يصل المندوب قبل الساعة
يغلق المكان الساعة
شحنات ارتفع سعرها قبل الإرسال
تنتظر هذه الشحنات موافقتك. لا يدفع العميل أي زيادة.
وافق على السعر الجديد
تغيّر السعر مرة أخرى. راجعه ثم وافق.
تمت الموافقة على السعر. افتح الشحنة وأرسلها.
لم تُطلب أي زيارة بعد
طُلب الإلغاء ولم تؤكده الشركة بعد
لم أجد الزيارة لدى الشركة
اضغط بعد أن تتأكد من حسابك لدى الشركة. إن كانت الزيارة قائمة فقد يأتي المندوب مرتين.
أعد الشحنات إلى الانتظار
تنتظر الشحنات زيارة جديدة
الشركة التي أوصلتها
ترجع البضاعة معها إن لم توجد قاعدة
غير محدد
الأقرب إلى العميل
الذي توجد فيه كل البضاعة
حسب الترتيب الذي أكتبه
هذا السوق غير موجود.
حدد مستودعًا واحدًا على الأقل.
أحد هذه المستودعات غير موجود.
لا يوجد مستودع فيه كل الكمية المطلوبة.
زوّد أحد المستودعات، أو أرسلها على دفعات.
:warehouse هو الوحيد الذي فيه كل الكمية المطلوبة.
لا يُعرف موقع العنوان.
لا يُعرف موقع :warehouse.
اكتب مدينة المستودع.
:warehouse هو الأقرب إلى العميل، على بعد نحو :kilometres كم.
عدة مستودعات على المسافة نفسها.
اكتب ترتيبًا للمستودعات.
كل البضاعة موجودة في :warehouse.
لا يوجد مستودع فيه كل البضاعة.
كل البضاعة موجودة في أكثر من مستودع.
ترتيب المستودعات لا يتضمن مستودعًا توجد فيه هذه البضاعة.
:warehouse هو الأول في ترتيبك الذي توجد فيه هذه البضاعة.
من أي مستودع تخرج البضاعة؟
لا يختار النظام مستودعًا.
يحتاج مدينة المستودع وعنوان العميل. إذا تساوت المسافة لا يختار النظام.
يخرج الطلب من مستودع واحد. إذا كانت البضاعة كلها في أكثر من مستودع لا يختار النظام.
يُؤخذ أول مستودع في ترتيبك فيه الكمية المطلوبة.
لا يوجد مستودع بعد.
اكتب رقم كل مستودع. الرقم 1 هو الأول. اترك الفراغ لما لا تريده.
يخص التغيير الطلبات الجديدة. الطلب السابق يبقى مع مستودعه.
لا يوجد عقد مكتوب مع هذه الشركة.
اكتب العقد وأسعاره.
لا يمكن حساب سعر في العقد: :part (:why).
لا يوجد في العقد سعر لـ: :part.
أسعار العقد مكتوبة بأكثر من عملة.
أكمل العقد أو بيانات البضاعة والعنوان.
لا يذكر العقد إن كانت الضريبة تُضاف إلى السعر.
اكتب ضريبة العقد، أو صفرًا إن لم توجد.
تكلفة تجهيز البضاعة غير معروفة.
تجهيز البضاعة
تقريب العقد
عدد السنتيمترات المكعبة المحسوبة كيلوغرامًا
اكتبه فقط إذا كانت الشركة تحسب الحجم إلى جانب الوزن.
يُقرَّب الوزن إلى الأعلى لأقرب (كغ)
يُقرَّب المبلغ إلى الأعلى لأقرب
الضريبة المضافة إلى الأسعار (%)
الفارغ يعني غير معروف. اكتب صفرًا إذا كانت الأسعار شاملة أو لا توجد ضريبة.
الأيام التي تعد بها الشركة
اتركه فارغًا إذا لم يذكره العقد.
يجب أن يكون هذا الرقم أكبر من صفر.
الضريبة فوق السعر
الوزن المحسوب
السعر صالح حتى
العقد، النسخة :number
التكلفة حسب العقد
ما طلبته الشركة فعلًا
لا شيء بعد
ينقص جزء من التكلفة.
كيف حُسب سعر العقد
أسعار الحساب
هذه أسعار الشركة كلها، وليست لهذا الحساب وحده.
اكتب أسعار هذا الحساب
أكثر من العقد، الفرق
أقل من العقد، الفرق
لا توجد شحنة يمكن وضعها في ملف الآن. سبب الانتظار مكتوب في صفحة كل شحنة.
شحنات في ملف تنتظر رقم البوليصة
ضاع الملف، أعطني إياه مرة أخرى
غير محدد
حسب قيمة البضاعة
حسب الوزن
بالتساوي بين الطرود
كله على الطرد الأول
مبالغ موقوفة
راجع صفحة البوابة واكتب ما يظهر فيها، ثم يوافق عليه شخص آخر.
المبلغ يخص هذا الطلب
المبلغ لا يخص هذا الطلب
ما يثبت ذلك
بانتظار شخص آخر
انسخ الرقم والمبلغ والعملة من صفحة البوابة. يجب أن تطابق الطلب.
يمكن بعدها دفع الطلب مرة أخرى. لا يُعاد أي مبلغ من هنا.
إرسال للموافقة
لا توجد مبالغ موقوفة
تظهر هنا المبالغ التي لا تطابق دفعتها
تم التسجيل. لا يتغير شيء قبل الموافقة.
يمكن دفع الطلب مرة أخرى
تم تأكيد الدفعة وأصبح الطلب مدفوعًا
تم تأكيد الدفعة، لكن لم يكتمل بها طلب. ستجدها في قائمة المدفوعات التي تحتاج مراجعة.
لم تعد هذه الدفعة موقوفة
مبلغ الدفع التجريبي لا يسدد أي طلب
وصل من البوابة جديد بعد الكتابة. راجعها مرة أخرى.
سبق أن كتب أحدهم عن هذه الدفعة، وهي بانتظار الموافقة
هذا الرقم يخص دفعة أخرى
العملة لا تطابق عملة الطلب
المبلغ لا يطابق مبلغ الطلب
اكتب رقم الدفعة لدى البوابة
أعطت البوابة هذه الدفعة رقمًا آخر
أكد شخصان أن المبلغ لا يخص هذه الدفعة
لم تذكر البوابة المبلغ أو العملة التي استلمتها
ذكرت البوابة مبلغًا آخر
ذكرت البوابة عملة أخرى
أحدهما تجريبي: المبلغ أو الدفعة
وصل المبلغ إلى حساب تاجر آخر
ذكرت البوابة دفعة أخرى
عملة هذا الجهاز ووحدته غير مسجلتين كما يتطلب المزوّد
هذه البوابة لا تذكر العملة أبدًا. تنتظر كل دفعة تأكيد شخصين، إلا إذا اخترت أدناه أن المقصود هو عملة هذا العقد الوحيدة.
اعتبار عملة هذا العقد هي المقصودة لدى البوابة
يمكن اختيار ذلك فقط عندما يقبل العقد عملة واحدة، ولهذه العملة
راجعت البوابة وأوافق
حساب العميل
البنك يظهر هذا التحويل بعملة أخرى.
حركات البنك محفوظة في صفحة البنك. حدد هناك أي حركة هي هذا التحويل.
نقد سلّمته شركة الشحن
كشوف هذه الشركة تُرفع في صفحة حسابها، ونقدها يُتابع هناك.
كشوف هذا الحساب تُقرأ في صفحة شركة الشحن نفسها، لذلك لا تُستلم هنا.
طلب من أكثر من مكان
أي مستودع يرسل، وكيف يُوزَّع سعر التوصيل
كيف يُوزَّع سعر التوصيل على الطرود؟
يدفع العميل سعرًا واحدًا، ولا يتغير ما يدفعه. التوزيع لحساباتك فقط. الطلبات السابقة تبقى كما هي.
يبقى سعر كل طرد غير معروف.
الطرد الأغلى يحمل جزءًا أكبر.
الطرد الأثقل يحمل جزءًا أكبر. يحتاج وزن كل منتج.
لكل طرد الجزء نفسه.
الطرود الأخرى بلا سعر توصيل.
حتى لو بقي متجر بلا طريقة دفع
التخزين الذي لا يخص شحنة بعينها
يغيّر ما يعرضه التقرير فقط، ولا يُسجَّل به شيء في الحسابات.
لا يُوزَّع، ويظهر مبلغًا واحدًا
بالتساوي على شحنات الشهر
على البضاعة، بعدد القطع وأيام بقائها في المخزن
لم يُقرَّر بعد كيف يُوزَّع التخزين
لم تخرج أي شحنة في ذلك الشهر
لم تُقرأ كميات البضاعة في ذلك الشهر
نصيب هذه الشحنات من التخزين
اسم المكان
الشخص المسؤول
اسم الشركة على البوليصة
تكملة العنوان
المحافظة أو المنطقة
الرمز البريدي
الطرود جاهزة من الساعة
آخر وقت لوصول المندوب
يغلق المكان الساعة
تخرج منه الطرود الآن
جهة أخرى تغلّف الطرود فيه
ويقبل بوليصتنا
ما تحتاجه منا
كل ما تحتاجه مكتوب
هذا ما ينقص
لا تبدأ الشركة بالشحن حتى تختار عملها والدول التي تشحن إليها.
رموز العقد
اكتبها كما أعطتك الشركة، حرفًا بحرف. اترك الفراغ لما لا تعرفه.
مكان تخرج منه الطرود
من أين تخرج طرودها
يُكتب هذا العنوان على البوليصة، ويأتي المندوب في هذه الساعات.
يُعرف بهذا المكان من أي دولة يخرج الطرد. اتفق مع الشركة على الاستلام بنفسك.
يأتي المندوب بين
مستودعنا فيه
لم يُربط بمستودع من مستودعاتك.
اربطه برمزه
أضف مكانًا
الخدمة والدفع
البوليصة
رقم الحساب
رمز الفرع (Entity)
عنوان نظام التجربة
بداية أرقامنا عندها
مجموعة الخدمة
نوع الخدمة
نوع خدمة الإرجاع
طريقة دفع الشحن
خيارات الدفع
رمز الدفع عند الاستلام
نوع جهة الاتصال
رقم نمط الخدمة
وحدة الوزن
وحدة الطول
وحدة الحجم
القاسم في الوزن الحجمي
نوع الطرود في طلب المندوب
رقم نموذج البوليصة
نوع ملف البوليصة
معنى رموز التتبع عندها
الرمز غير المكتوب هنا لا يغيّر حالة أي طرد. لحذف رمز أفرغ خانته.
رمز الشركة
معناه
ليس هذا عنوان تجربة من أرامكس
لا يمكن طلب المندوب من هنا قبل كتابة ساعات المكان.
الناقص
هذا المبلغ موجود في محفظة العميل، لذلك لا يُرسل مرة أخرى. اسحبه من المحفظة أولًا إن كان يجب أن يعود بطريقة أخرى.
لم يُرسل شيء. سيتجاوز المجموع ما دُفع، لأن جزءًا منه مسجل أنه أُعيد بطريقة أخرى. افتح النموذج مرة أخرى وعلّم على ما لم يُسلَّم.
علّم على المبلغ الذي لم يُسلَّم
مسجل أنه سُلِّم يدويًا
كيف عرفت أنه لم يُسلَّم
يُحفظ اسمك وهذا النص، ويُعلَّم السجل بأنه لم يُسلَّم
لم يثبت بعد أن هذا الحساب يسلّم ما يحصّله من نقد.
أثبت عمل «النقد عند الباب» لهذا الحساب ثم أعطه إياه.
يجيب عنه إثبات «النقد عند الباب» في صفحة عمل الحساب. لا يُكتب هنا.
مندوبنا، برمزه عند الشركة
العقد يقول إن المتجر يرسل شركة التوصيل بنفسه.
رقم بوليصتنا
حجم الطرد
لم يُذكر
متوسط
ضخم وخفيف
ضخم وثقيل
هل يفتحه العميل قبل الاستلام؟
ملاحظة للمندوب
يقرؤها من يوصل الطرد. لا تكتب فيها ما لا يجب أن يعرفه.
أخبر الشركة عن هذا الطرد
يذهب مع الحجز. لا تُسأل أي شركة الآن.
اصنع شحنته وأخبر الشركة عنها
تنتظر الشحنة حتى تطلقها أنت. لا يخرج شيء الآن.
اصنع الشحنة
صُنعت الشحنة وهي تنتظر الإطلاق
لهذا الطرد شحنة بالفعل، أو لا تُصنع شحنته هنا.
رسم التخزين ومن يحمله
لم تحاسب الشركة على تخزين هذا الشهر ولا الماضي.
حُسبت عن الشهر
حُسبت حتى اليوم
أيام العدّ: :count
يظهر مبلغًا واحدًا، والسبب
اختر كيف يُقسم التخزين
ومن يحمله غيرها
حُجز عندها
تابع طردًا حجزته في لوحة الشركة
نسأل الشركة عن الرقم أولًا، ولا نحجز طردًا ثانيًا.
اعرض بضاعته
لا يوجد طلب بهذا الرقم في متجر هذا الحساب.
كل ما في هذا الطلب له طرد.
اكتب كم قطعة في الطرد.
نتابع الطرد من الآن.
طلبات ينقصها رمز الشركة
تجد الرمز في لوحة فلكستوك. لا تُطبع بوليصة ولا يُطلب إرجاع من دونه.
رمزه عند الشركة
تحقق منه واحفظه
الشركة تعرف هذا الرمز، وقد حُفظ.
اختر بيدك من يعيد البضاعة
اختيارك يسبق القواعد. لا نطلب شيئًا من أي شركة الآن.
من يعيد البضاعة؟
مطلوب عندما تختار شركة
إرجاع أم استبدال؟
```

`resources/views/admin-views/analytics/sections/_breakdown.blade.php`

```php
<span class="is-gone" data-k-tip="{{ translate('this_record_has_been_deleted_since') }}">#{{ $row['key'] }}{{ session('direction') === 'rtl' ? '،' : ',' }} {{ translate('deleted') }}</span>
```

`resources/views/admin-views/analytics/sections/journeys.blade.php`

```php
[translate('first_touch'), collect([WordsOfTheVisits::of(dimension: 'source', key: (string) $visitor->first_source), WordsOfTheVisits::of(dimension: 'medium', key: (string) $visitor->first_medium)])->unique()->implode(session('direction') === 'rtl' ? '، ' : ', ')],
```

`resources/views/admin-views/customer/partials/_coins.blade.php`

```php
<li style="--k-i: {{ $place }}" @if ($column) tabindex="0" data-k-tip="{{ $time->wholeNameOf($place) }}" data-k-tip-note="{{ translate('came_in') }} {{ $column['says']['came'] }}{{ session('direction') === 'rtl' ? '،' : ',' }} {{ translate('went_out') }} {{ $column['says']['went'] }}" @endif>
```

`resources/views/admin-views/customer/partials/_strings.blade.php`

```php
<span style="--k-at: {{ $bead['at'] }}; --k-hangs: {{ $bead['hangs'] }}; --k-b: {{ $loop->index }}" data-k-tip="{{ $bead['name'] }}" data-k-tip-note="{{ translate('points_given') }} {{ $bead['says']['given'] }}{{ session('direction') === 'rtl' ? '،' : ',' }} {{ translate('points_used') }} {{ $bead['says']['used'] }}">
```

`resources/views/admin-views/fulfillment/partials/_own-parcel.blade.php`

```php
<p class="k-note">{{ translate('write_the_hours_of_the_place_to_ask_for_the_courier') }} @if ($hoursMissing){{ translate('what_is_not_written_there') }}: {{ collect($hoursMissing)->map(static fn (string $hour): string => translate('place_' . $hour))->implode('، ') }}.@endif
```

`resources/views/admin-views/fulfillment/places/_matching.blade.php`

```php
@if ($about['names'] !== [])<p>{{ translate('places_other_names') }}: {{ implode('، ', $about['names']) }}</p>@endif
```

`resources/views/admin-views/fulfillment/who-ships/needs.blade.php`

```php
@if ($termsLeft !== [])<li><b>{{ translate('words_of_the_agreement') }}</b> <span>{{ collect($termsLeft)->map(static fn (string $term): string => translate('aramex_term_' . $term))->implode('، ') }}</span></li>@endif
@foreach ($unfinished as $place)<li><b><bdi>{{ ($place['name'] ?? '') ?: $place['code'] }}</bdi></b> <span>{{ collect($place['lacks'])->map(static fn (string $word): string => translate('place_' . $word))->implode('، ') }}</span></li>@endforeach
<p><bdi>{{ collect([$place['line1'] ?? null, $place['city'] ?? null, \App\Services\Fulfillment\Centre\NameOfACountry::of($place['country'] ?? null)])->filter()->implode('، ') }}</bdi></p>
```

`resources/views/admin-views/geography/country.blade.php`

```php
@if ($level['known'])<p>{{ translate('of_all_known') }} <b class="k-num">{{ number_format($level['known']) }}</b> <small><a class="k-link" href="{{ $level['known_from']['url'] }}" target="_blank" rel="noopener noreferrer" dir="ltr">{{ $level['known_from']['name'] }}</a>{{ session('direction') === 'rtl' ? '،' : ',' }} <span class="k-num">{{ $level['known_from']['read_on'] }}</span></small></p>@else<p class="k-note">{{ translate('nobody_says_how_many_there_are') }}</p>@endif
```

`resources/views/admin-views/odoo/documents/_missing.blade.php`

```php
@forelse ($missing[$kind] as $field)<a href="#{{ str_replace('.', '_', $field) }}">{{ $wordOf($field) }}</a>@if (!$loop->last){{ session('direction') === 'rtl' ? '،' : ',' }} @endif @empty{{ translate('odoo_missing_nothing') }}@endforelse
```

`resources/views/admin-views/odoo/expenses/show.blade.php`

```php
<p class="k-note">{{ translate('odoo_says') }}: <span class="k-num">{{ $money($expense->odoo_total) }}</span>{{ session('direction') === 'rtl' ? '،' : ',' }} {{ translate('open') }} <span class="k-num">{{ $money($expense->odoo_open_amount) }}</span></p>
:when="mb_chr(0x2068) . ($names[$moment->admin_id] ?? ($moment->by_whom === 'odoo' ? 'Odoo' : translate('the_shop'))) . mb_chr(0x2069) . (session('direction') === 'rtl' ? '، ' : ', ') . dateForItsReaders($moment->created_at, 'j M Y, H:i')">
```

`resources/views/admin-views/odoo/stock-and-orders/sales.blade.php`

```php
<x-k.word tone="warning">{{ translate('still_to_be_decided') }}: {{ implode('، ', array_map(fn (string $name): string => translate($missingWords[$name]), $missing)) }}</x-k.word>
```

`resources/views/admin-views/payments/plans/_logo.blade.php`

```php
@if ($mark)<p class="k-pay-quiet">{{ translate('pay_plan_where_the_file_is_from') }}: <bdi>{{ $mark->source }}</bdi>@if ($mark->terms){{ session('direction') === 'rtl' ? '،' : ',' }} {{ translate('pay_plan_terms') }}: <bdi>{{ $mark->terms }}</bdi>@endif</p>@endif
```

`resources/views/admin-views/third-party/payment-method/partials/_connection-wire.blade.php`

```php
{{ translate($availability['reason_key']) }}{{ !$availability['ready'] && $availability['status'] === GatewayStatus::DisabledInAdmin ? (session('direction') === 'rtl' ? '،' : ',') : '' }}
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
