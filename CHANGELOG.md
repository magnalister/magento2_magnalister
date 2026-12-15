# 3.4.0
- The Composer packages now carry the version of the current magnalister plugin release. From the next version on, every release lists its changes here

# 3.4.1
- All Marketplaces - Support: The installed plugin version is now sent to magnalister with every request, so support can see which version a shop runs
- Amazon - Order Import: Tax-free B2B orders ("B2B-Order with Tax ID") now book discounts, shipping discounts and gift wrapping at 0 % VAT also when "Create tax-free orders as net" is off, so the order no longer shows VAT on them and a net total above the gross total
- Hood/OTTO - Product Preparation: Fixed "Save failed" when the attribute matching was saved for a large product selection
- OTTO - Configuration: New option "Description from field" takes the item description from a product attribute of the shop instead of the shop description
- OTTO - Order Status Sync: "Return warehouse" can now be read per order from the field "Return Warehouse" in the magnalister box of the order details, and is sent to OTTO with the shipping confirmation
- Temu - Product Preparation & Product Upload: Compliance data (governance attributes, certificates, actual photos, user manual) can now be prepared in the attribute matching; new button "Upload compliance only" for products already on Temu

# 3.4.2
- All Marketplaces - Inventory Sync: Product lookup entries in the inventory sync log now include the marketplace name and its connection ID
- All Marketplaces - Product Preparation: Fixed "Save failed" when the attribute matching was saved for several hundred products at once
- All Marketplaces - Product Preparation: The attribute matching of products prepared with an older plugin version is no longer replaced when the preparation is opened, or removed when other data of the preparation is saved; Hood no longer preselects category "1"
- Amazon - Order Details: Added a link in the order details that opens the order in Amazon Seller Central
- Amazon, eBay - Order Details: The order links appear in rows labeled "Amazon Seller Central" and "eBay Seller Hub"
- eBay - Order Details: The Seller Hub link text now explains that it opens the order, and the link opens in a new tab

# 3.4.3
- Admin Menu: The magnalister entry now shows the magnalister icon instead of Magento's default icon
- All Marketplaces - Layout: The footer no longer overlaps the page content when the shop uses an HTML minifier
- All Marketplaces - Logs: Times in "Search in order logs" and in the "Log explorer" are now shown in your local time with the time zone, e.g. "18:16:34 CET", instead of the server time (often UTC)
- All Marketplaces - Order Import: Orders are no longer imported hours late with "Order import skipped - locked by another process" when a shop has several accounts of the same marketplace or after an import crashed with a fatal error
- Amazon - Order Import: Gift wrap lines are now named after the article and the gift paper ("Gift wrap for {SKU}: {paper}"), and free gift wraps and gift messages are imported as 0 € lines
- Amazon, eBay - Product Preparation: Opening a prepared product no longer causes PHP warnings when its stored attribute matching is missing
- Amazon, eBay, Etsy, Hood, Kaufland, METRO, OTTO, Temu - Attribute Matching: The attribute matching no longer stays at "Loading..." when an HTML minifier such as FroshPlatformHtmlMinify is active
- Amazon, eBay, Kaufland, Cdiscount, Hood, PriceMinister, METRO, Etsy, Ricardo, Check24, idealo - Inventory: Products whose SKU starts with a space are shown with their shop data again; Check24 and idealo now show the marketplace data immediately and load the shop data afterwards
- eBay - Order Import: Added a space between the tax amount and "Tax/VAT handled by eBay" in the order details
- eBay - Product Upload: Variation names and attribute values no longer repeat the quantity when the base price is added (e.g. "500g Klar" no longer becomes "500g Klar 500 g (...)")
- Temu - Configuration: A payment or shipping method of the order import that is not valid for the shop is now named in an error message instead of silently keeping all Temu tabs locked, and "Payment Methods of the Orders" and "Shipping Service of the Orders" are now always shown
- Temu - Product Preparation: Added the option "Product has no variation" for products without variants and a hint that Temu allows at most 2 variation attributes
- Temu - Product Upload, Inventory Sync: New option "Align variant prices of a colour" under "Price and Stock" gives all sizes of a colour one price, so Temu no longer rejects apparel uploads with error 150010086
