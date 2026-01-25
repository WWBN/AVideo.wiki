## Why Choose BTCPayments for AVideo?

BTCPayments is the most efficient and secure way to monetize your AVideo platform. Compared to traditional gateways like Stripe and PayPal, BTCPayments offers **lower fees**, **faster settlements**, and **greater control over your funds**.

---

## Key Advantages
- **Lowest fees** – Keep more of what you earn.
- **Fast settlement** – Funds reach your Bitcoin wallet in ~10 minutes.
- **No chargebacks** – All transactions are final.
- **No frozen accounts** – 100% decentralized.
- **No currency conversion fees**
- **No banking info required** – Enhanced privacy.

> 🔒 BTCPayments is ideal for **one-time payments** or **wallet funding**.  
> Recurring subscriptions are not supported directly but can be managed through the AVideo Wallet.  
> [Learn more](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage)

---

## Fee Comparison Overview

| Payment Method  | Total Fee Structure |
|----------------|----------------------|
| **BTCPayments** | $0.50 + 0.5% service fee + Bitcoin mining fee (~$0.30). No service fee for payments ≤ 0.000020 BTC (~$1.40). |
| **Stripe**      | 2.9% + $0.30 per transaction (+ additional international/currency fees). |
| **PayPal**      | 3.49% + $0.49 per transaction (+ higher fees for international use). |

> ⚠️ Fees may change. Always refer to [official documentation](https://streamphp.com/marketplace/BTC/TermsOfService.php) for the latest rates.

---

## Fee Breakdown: $100 Transaction

| Payment Method                | Amount | Processing Time        | Fixed Fee | Percent Fee        | Mining Fee | Total Fees | Net Received |
|------------------------------|--------|------------------------|-----------|--------------------|------------|------------|---------------|
| **BTCPayments**              | $100   | ~10 min (1 confirmation) | $0.50     | 0.5% = $0.50       | ~$0.30     | **$1.30**  | **$98.70**     |
| **Stripe**                   | $100   | 1–3 business days      | $0.30     | 2.9% = $2.90       | N/A        | $3.20      | $96.80        |
| **PayPal**                   | $100   | Instant to 24 hours    | $0.49     | 3.49% = $3.49      | N/A        | $3.98      | $96.02        |

> ✅ **BTCPayments provides the highest payout.** Mining fees are fixed per transaction, making high-value payments even more efficient.

---

## Scaled Fees by Payment Amount (BTCPayments)

| Amount | Gateway Fee | Service Fee (0.5%) | Mining Fee | Total Fees | Net Received | % Fee |
|--------|-------------|---------------------|-------------|------------|---------------|--------|
| $20    | $0.50       | $0.10               | ~$0.30      | $0.90      | $19.10        | 4.50% |
| $50    | $0.50       | $0.25               | ~$0.30      | $1.05      | $48.95        | 2.10% |
| $100   | $0.50       | $0.50               | ~$0.30      | $1.30      | $98.70        | 1.30% |
| $200   | $0.50       | $1.00               | ~$0.30      | $1.80      | $198.20       | 0.90% |
| $500   | $0.50       | $2.50               | ~$0.30      | $3.30      | $496.70       | 0.66% |

> 💡 The larger the transaction, the lower the percentage impact of the mining fee.

---

## How to Enable BTCPayments on AVideo

1. Go to [YouPHPTube Marketplace](https://streamphp.com/marketplace/) and log in.
2. Click the **BTC** menu and register your AVideo site.
3. Copy the **BTCMarketPlaceKey** generated for your site.
4. In the AVideo admin panel, go to **Plugins > BTCPayments**, and paste the key.
5. Save settings – your site is now ready to accept Bitcoin payments.

---

## Summary

| Fee Type          | Value                  |
|-------------------|------------------------|
| Service Fee       | 0.5%                   |
| Gateway Fee       | $0.50 per transaction  |
| Bitcoin Mining Fee| ~ $0.30 (varies)       |
| Free Service Tier | ≤ 0.000020 BTC         |

> Transactions below ~0.000020 BTC have no service fee, but the mining fee still applies.  
> For current rates, visit the [Terms of Service](https://streamphp.com/marketplace/BTC/TermsOfService.php).

---

## Final Notes

BTCPayments is the **most cost-effective and privacy-friendly** solution for AVideo. With **low fees**, **no chargebacks**, and **fast direct payouts**, it stands out as the **best option**, especially for content creators and platforms handling high-value payments.

✅ **Highest payout**  
✅ **Full control of your funds**  
✅ **Privacy and security by design**

## 🔧 How to Use BTCPayments Plugin (Mainnet vs Testnet)

BTCPayments allows users to fund their wallets directly with Bitcoin. Below is a step-by-step explanation of how to use the plugin, including **how to test using Testnet**.

---

### ⚙️ Plugin Configuration

In your plugin parameters, you’ll find the following options:

```ini
siteWallet        = <your mainnet Bitcoin address>
siteWalletTest    = <your testnet Bitcoin address>
BTCMarketPlaceKey = <unique gateway key – do not change>
useTestNet        = 0 or 1 (0 = mainnet, 1 = testnet)
````

* Set `useTestNet = 1` to test payments without using real Bitcoin.
* When you’re ready for real payments, set `useTestNet = 0`.

---

### 🧪 Testing with Testnet

To test the payment process:

1. Set `useTestNet = 1` in the plugin parameters.
2. Use a **Bitcoin Testnet-compatible wallet** (e.g., any wallet that supports Bitcoin Testnet addresses).
3. You will need **Testnet coins** to simulate the payment.  
   These coins are free and can be obtained from online faucets.  
   > 🔍 Search online for “Bitcoin Testnet faucet” to find a site that distributes testnet BTC.

> ⚠️ Testnet coins have no real-world value and are only used for development and testing purposes.


---

### 💵 Adding Funds as a User

1. Go to your AVideo account and click **"Add Funds"**.

2. Choose the USD amount you want to add (e.g., `$5.00`).

3. Click the **Bitcoin** button.
  
![chrome-capture-2025-5-11](https://github.com/user-attachments/assets/24df2966-2311-407a-b7e5-71fc68abb1a8)

4. You’ll be redirected to the **payment interface**:

   * Click **"Make a New Payment"**.
   * A **QR code** and **BTC address** will appear.

![image](https://github.com/user-attachments/assets/66102248-34fc-4e0c-bbad-1d406ef0a9c8)


---

### 📤 Completing the Payment

* Open your Bitcoin wallet (Testnet or Mainnet depending on setup).
* **Scan the QR code** or copy the BTC address shown.
* Send the **exact BTC amount** displayed.

> 💡 The plugin automatically converts from USD (or your local currency) to BTC at the current market rate. You do **not** need to calculate BTC manually.

Once confirmed on the blockchain:

* The payment will appear as **"Paid"**.
* Funds are credited to the user's AVideo wallet.

---

### 📥 Where Does the Payment Go?

All payments are forwarded to the wallet addresses you configure in the plugin:

- `siteWallet` when using **mainnet** (real Bitcoin).
- `siteWalletTest` when using **testnet** (for testing only).

> 💰 This is how your platform earns money:  
> When a user completes a BTC payment, the amount is sent directly to your wallet address (`siteWallet`).  
> This ensures full control and ownership of the funds, allowing you to monetize your AVideo platform without intermediaries.

However, the final amount you receive in your `siteWallet` will have **fees automatically deducted**, including:

- A fixed **gateway fee** (`$0.50` per transaction).
- A **service fee** (0.5% of the transaction amount).
- The standard **Bitcoin mining fee** (network fee).

> 📉 These deductions are processed before the funds reach your wallet.

---

### 🧾 Invoice History

After payment, users can:

* See all transactions in the **BTC Invoices** table.
* Click **“View Receipt”** to verify details.

![image](https://github.com/user-attachments/assets/3b321adb-108a-4f3c-b964-13a6e0208569)


