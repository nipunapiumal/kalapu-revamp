# Installing the KALAPU site

You need WordPress 6.6 or newer, PHP 8.1 or newer, and an administrator login. **Try it on a test copy (staging site) before your live site.**

## New site

1. **WooCommerce.** Plugins → Add new → search "WooCommerce" → Install → Activate. Skip its setup wizard. It is the only plugin needed.
2. **Theme.** Appearance → Themes → Add new → Upload theme → choose `kalapu.zip` → Install → Activate.
3. **Permalinks.** Settings → Permalinks → choose "Post name" → Save.
4. **Setup, first time.** Appearance → KALAPU setup → leave everything ticked → Run setup. This creates the pages, menus, categories, city fees and Sri Lankan store settings.
5. **Menu.** Products → All products → Import → choose `kalapu-products.csv` → Continue → Run the importer. It downloads the photos from kalapu.lk, so keep that site online and allow several minutes.
6. **Setup, second time.** Run Appearance → KALAPU setup again. It now links the home page to the imported dishes and gives the categories photos.
7. **Payments.** WooCommerce → Settings → Payments. Switch on Cash on delivery and Bank transfer, and enter your bank details. See "Card payments" below.

Setup never overwrites a page, menu, shipping zone or contact detail that already exists. The one exception is "Sri Lankan store settings", which changes the listed WooCommerce settings. Untick it if you have set them yourself.

## Existing kalapu.lk shop

The live shop already has the products and customers. **Do not import `kalapu-products.csv` there**, because every dish would appear twice.

1. Make a full backup, then make a staging copy (most hosts offer this).
2. On staging, activate the theme and run KALAPU setup. Untick "Delivery and pickup" if you want to keep your current shipping zone.
3. Products → Import → choose `kalapu-existing-options.csv`, **tick "Existing products that match by ID or SKU will be updated"**, and run it. It adds the dish options to the products you have, by their live ID.
4. Switch off the plugins the theme replaces: product add-ons, delivery date and time, city shipping rates, and the page builder. If you leave them on, customers see two sets of options.
5. Place test orders, then repeat the steps on the live site at a quiet hour.

## Card payments

The theme works with WooCommerce's normal checkout, so use the official WooCommerce plugin of your payment provider and enter its keys in WooCommerce → Settings → Payments. Test in the provider's sandbox first. No keys belong in theme files.

## If something looks wrong

| What you see | What to do |
|---|---|
| A dish page says "not found" | Settings → Permalinks → Save |
| No date and time at checkout | Run KALAPU setup with "Cart and checkout pages" and "Delivery and pickup" ticked |
| Old design still shows | Empty your caching plugin, your host's cache and the browser cache |
| No emails arrive | Ask your host about SMTP. WordPress alone is often blocked |
