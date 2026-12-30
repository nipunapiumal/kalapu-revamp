# Running the KALAPU site

## Where to change things

| To change | Go to |
|---|---|
| Home page dishes, titles, pictures and layout | Appearance → Customize → KALAPU → Home: layout and three dishes |
| Phone, WhatsApp, address, hours, social links, footer | Appearance → Customize → KALAPU → Contact details, Footer |
| Message above the header (holidays, offers) | Appearance → Customize → KALAPU → Shop and checkout |
| Header and footer links | Appearance → Menus |
| About, Contact, Questions, Terms, Privacy text | Pages |
| Logo and browser icon | Appearance → Customize → Site Identity |
| Dishes, prices, photos | Products |
| Categories, their photos and order | Products → Categories |
| Orders | WooCommerce → Orders |

## The home page

The home page shows three dishes, one full screen each. Every dish builds itself in a short film, and then its price and order button appear. Settings are under Appearance → Customize → KALAPU → **Home: layout and three dishes**.

- **Choose the dishes:** pick a product for each screen. Price, sizes, sides and "sold out" come from the product. Change the tab, title and text as well.
- **If you change a dish, change its pictures too.** The supplied pictures and films show the crab curry, the king prawns and the sawan.
- **Your own pictures:** wide (16:9), at least 1,920 px, almost black background, food on the right half. As soon as you add your own picture, the supplied film for that dish stops.
- **Your own film:** H.264 MP4, 16:9, about 5 seconds, from the empty plate to the finished dish. The last frame should match your finished picture. Aim for under 4 MB, and under 2 MB for phones. No sound is played.
- **Dishes with many choices:** a dish with up to 4 sizes, or with one required choice, can be ordered on the page. Others show "Choose options" and open the product page.
- **Menu button:** this page has no footer, so the menu button holds the links to questions, terms and privacy.
- Visitors who ask for less motion or use data saver see the finished dishes without films.

The pictures and films on this page were **made with AI from your dish photos**. They are not photographs. Product pages show your real photos.

### The earlier home page

Set "Home page layout" to **Full page** to bring back the earlier home page with categories, best sellers and your story. Its settings are the sections that start with "Full page". Text added to the Home page in the editor, and the promotion banner, only show in this layout.

## The scrolling film (Full page only)

The three-dish section plays a short film that moves as visitors scroll: forwards, backwards, or stopped. Settings are under Appearance → Customize → KALAPU → **Full page: three-dish showcase**.

- **Switch it off:** untick "Play a film while visitors scroll". The section shows the photos instead.
- **Changing a photo** in that section also switches the supplied film off, because the film shows the three original dishes. If you change only the dish or the text, untick the film yourself.
- **Your own film:** three parts of equal length, one per dish, each ending on the finished plate. Landscape (16:9) with the food on the right and the left third dark. Add a second, almost square version for phones. No sound is played. Aim for under 6 MB, and under 2.5 MB for phones.
- **For whoever makes the film:** save it as H.264 MP4 with every frame a keyframe, otherwise it stutters when scrolled.
- Visitors who ask for less motion or use data saver see the photos.

The supplied film was made with AI from your dish photos. It stops on the real photo of each dish. The effects between the dishes come from Envato Elements. Keep each licence registered to the KALAPU website:

- Explosion of Colorful Spices on Black Background
- Bright Orange Flames Burst Against Black Background
- Steaming Pot on Black Background
- Abstract Smoke Rising on a Black Background

## Dishes

- **Signature dishes** on the Full page home are the products with a star in the product list. Click a star to add or remove one.
- **Best sellers** are worked out from real orders. The section is hidden while there are no sales.
- **Sold out:** open the product → Inventory → Stock status → Out of stock.
- **Photos:** use photos at least 1,400 px wide. A dish without a photo gets a KALAPU tile.

### Sides, sauces and extras

Open a dish → Product data → **Dish options**.

- **One choice** or **several choices**, required or optional.
- **Extra price, once per line:** charged once, even for 3 portions.
- **Extra price, for each item:** charged for every portion.
- **Notice needed:** for dishes that take longer, such as sawans (180 minutes). Earlier times are not offered while the dish is in the cart.

## Delivery

**City fees:** WooCommerce → Settings → Shipping → Sri Lanka → Delivery → Edit. One city per line:

```
Colombo 03 - Kollupitiya | 300
```

Customers can only choose cities on this list. The questions page shows the same table automatically. You can also set an order value for free delivery there.

**Times:** WooCommerce → Settings → Shipping → **Delivery times**. Set opening times, length of each time, notice needed, orders per time, days ahead, closed weekdays and closed dates.

**On an order:** the chosen time is in the "Wanted for" column and on the order itself, where you can change it. The customer is not told automatically, so call them.

An order counts towards the limit until it is cancelled, failed or refunded. An unpaid order stops counting after an hour.

## Good to know

- Dish options, city fees and delivery times are part of this theme. They stop working if you switch to another theme.
- Change the theme's files only in a child theme, so that an update does not remove your changes.
- Keep the classic cart and checkout. The block versions cannot show delivery times, and orders through them are refused.

## Before going live

- [ ] Backup made and tested
- [ ] Bank details entered
- [ ] Card payments tested in the provider's sandbox, then with one real payment and refund
- [ ] Order emails arrive in your inbox and in a customer's inbox (check spam)
- [ ] WooCommerce → Settings → Emails: the sender and the "New order" recipient are right
- [ ] Contact form message arrives (set the email under Contact details)
- [ ] Contact details, opening hours and copyright line checked
- [ ] Terms read by you or a lawyer. The current text refers to **the law of the Netherlands**
- [ ] City fees and delivery times checked
- [ ] Home page checked on a real iPhone and a real Android phone: swiping, films, ordering all three dishes
- [ ] One delivery order and one pickup order placed on a phone
- [ ] Caching plugin excludes Cart, Checkout and My account
- [ ] Settings → Reading: "Discourage search engines" is off
