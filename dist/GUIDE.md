# Running the KALAPU site

## Where to change things

| To change | Go to |
|---|---|
| Home page text, photos, promotion banner | Appearance → Customize → KALAPU |
| Phone, WhatsApp, address, hours, social links, footer | Appearance → Customize → KALAPU → Contact details, Footer |
| Message above the header (holidays, offers) | Appearance → Customize → KALAPU → Shop and checkout |
| Header and footer links | Appearance → Menus |
| About, Contact, Questions, Terms, Privacy text | Pages |
| Logo and browser icon | Appearance → Customize → Site Identity |
| Dishes, prices, photos | Products |
| Categories, their photos and order | Products → Categories |
| Orders | WooCommerce → Orders |

## Dishes

- **Signature dishes** on the home page are the products with a star in the product list. Click a star to add or remove one.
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
- [ ] One delivery order and one pickup order placed on a phone
- [ ] Caching plugin excludes Cart, Checkout and My account
- [ ] Settings → Reading: "Discourage search engines" is off
