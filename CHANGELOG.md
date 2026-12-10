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
