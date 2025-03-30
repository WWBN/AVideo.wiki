## Why Choose BTCPayments for AVideo?

BTCPayments is the best solution for monetizing content on your AVideo platform. Unlike traditional payment processors such as Stripe and PayPal, which charge high fees and can restrict access to funds, BTCPayments provides a **secure, low-cost, and censorship-resistant** payment method.

### Benefits of BTCPayments
- **Lowest Fees** – Keep more of your earnings compared to Stripe and PayPal.
- **Fast Transactions** – Bitcoin payments are settled directly in your wallet.
- **No Chargebacks** – All transactions are final, eliminating fraud risks.
- **Decentralized & Secure** – No risk of frozen funds or account restrictions.
- **No Currency Conversion Fees** – Avoid extra costs when dealing with multiple currencies.
- **Enhanced Privacy** – Bitcoin transactions do not require personal banking details.
- **No Mandatory Declarations** – Keep your earnings private.

---

## Important: BTCPayments is for One-Time Payments or Wallet Funding

Currently, **Bitcoin payments cannot be used for recurring subscriptions**. However, users can **fund their AVideo Wallet using Bitcoin** and then use the balance for **subscriptions or other purchases**.

For more details, visit: [AVideo Wallet Guide](https://github.com/WWBN/AVideo/wiki/YPTWallet-Usage).

---

## Fee Comparison

| Payment Method  | Fees  |
|----------------|---------------|
| **BTCPayments** | $0.50 + 0.5% service fee + Bitcoin network mining fee (**~$0.30** for High-Speed transactions). Transactions **≤ 0.000020 BTC** (~$1.40 at a $70,000 BTC price) **have no service charge**, but the **mining fee always applies**. |
| **Stripe**      | 2.9% + $0.30 per transaction, plus extra fees for international cards and currency conversion. |
| **PayPal**      | 3.49% + $0.49 per transaction, with higher fees for international transactions. |

*Note: BTCPayments fees depend on Bitcoin network conditions. Check [here](https://youphp.tube/marketplace/BTC/TermsOfService.php) for the latest rates.*

---

## Example: Fees for a $100 Payment

The table below compares how much you receive from a $100 payment using different gateways, including processing time and detailed fee structure.

| Payment Method                | Transaction Amount | Processing Time              | Fixed Gateway Fee | Service/Platform Fee | Mining Fee (if any)   | Total Fees | Net Received |
|------------------------------|--------------------|------------------------------|-------------------|----------------------|------------------------|------------|--------------|
| **BTCPayments (High-Speed)** | $100               | ~10 minutes (1 confirmation) | $0.50             | 0.5% = $0.50         | ~$0.30 (Bitcoin fee)   | $1.30      | $98.70       |
| **Stripe**                   | $100               | 1–3 business days            | $0.30             | 2.9% = $2.90         | N/A                    | $3.20      | $96.80       |
| **PayPal**                   | $100               | Instant to 24 hours          | $0.49             | 3.49% = $3.49        | N/A                    | $3.98      | $96.02       |

*Notes:*
- **BTCPayments**  
  - Transaction is processed on the Bitcoin blockchain, with confirmation in ~10 minutes.  
  - Mining fee is a network-level cost, not charged by the platform and does not scale with the transaction amount.  
  - Lower total fees, especially for larger transactions, due to fixed mining costs.
- **Stripe**  
  - Typically settles funds to your bank in 1–3 business days.  
  - Fees include a percentage of the total amount plus a fixed per-transaction fee.
- **PayPal**  
  - May offer instant access to funds, but bank withdrawals can take longer.  
  - Highest fee structure among the three for international and high-volume payments.
- **Important:** Fee structures and processing times were accurate when this table was created.  
  Please check the official documentation of each provider for the most current rates and policies.

### **Why BTCPayments is the Lowest Fee Option**
- **Compared to Stripe**: Stripe charges **2.9% + $0.30**, which is **higher than BTCPayments**.
- **Compared to PayPal**: PayPal charges **3.49% + $0.49**, making it the most expensive option.
- **Bitcoin Mining Fees Are Not a Percentage**: The mining fee **does not scale with transaction amount**, making large transactions cheaper in percentage terms.

---

## Bitcoin Mining Fee: How Much Will It Cost?

Bitcoin transactions **always** include a **mining fee**, which varies based on network conditions.  
BTCPayments uses **"High-Speed" mode**, ensuring fast confirmation **typically in ~10 minutes**.

### Estimated Mining Fee for High-Speed Mode:

| Speed Mode  | Estimated Mining Fee |
|------------|----------------------|
| **High-Speed (~10 min)** | **$0.30** (May vary based on network congestion) |

*Note: The mining fee is dynamic and can change depending on blockchain activity. During high congestion, fees may increase.*

### Example: Fees for Different Payment Amounts

| Transaction Amount | Gateway Fee ($0.50) | Service Fee (0.5%) | Mining Fee (High-Speed) | Total Fees | Net Received | Total % Discounted |
|--------------------|------------------|----------------|----------------|-------------|---------------|----------------------|
| **$20**   | $0.50 | $0.10 | **$0.30** | **$0.90** | **$19.10** | **4.50%** |
| **$50**   | $0.50 | $0.25 | **$0.30** | **$1.05** | **$48.95** | **2.10%** |
| **$100**  | $0.50 | $0.50 | **$0.30** | **$1.30** | **$98.70** | **1.30%** |
| **$200**  | $0.50 | $1.00 | **$0.30** | **$1.80** | **$198.20** | **0.90%** |
| **$500**  | $0.50 | $2.50 | **$0.30** | **$3.30** | **$496.70** | **0.66%** |

### **Key Takeaways:**
- **Smaller transactions have a higher percentage of fees** due to the fixed $0.50 gateway fee and mining fee.
- **Larger transactions have a lower percentage deducted**, making BTCPayments **the most cost-effective option for high-value payments**.
- **Mining fees are fixed per transaction, not per amount sent**, so larger payments benefit the most.
- **High-Speed mode ensures fast processing (~10 min confirmation)**.
- **For real-time fees, check:** [Bitcoin Network Fee Estimator](https://mempool.space/).

---

## How to Enable BTCPayments on Your AVideo Platform

### 1. Log in to the AVideo Marketplace
- Go to [YouPHPTube Marketplace](https://youphp.tube/marketplace/).
- Sign in using your AVideo account.

### 2. Access the Bitcoin Payment Menu
- Click the **BTC** menu at the top.
- Add your AVideo site to the system.

### 3. Get Your BTCMarketPlaceKey
- Once your site is registered, you will receive a **BTCMarketPlaceKey**.
- Copy this key for the next step.

### 4. Activate the BTCPayments Plugin
- Log into your **AVideo admin panel**.
- Navigate to **Plugins > BTCPayments**.
- Paste your **BTCMarketPlaceKey** into the plugin settings.
- Save the configuration.

### 5. Start Accepting Bitcoin Payments
- Your platform is now ready to accept Bitcoin payments.
- Transactions are processed instantly, and your earnings are transferred to your Bitcoin wallet.

---

## Transaction Fees Summary

- **Service fee:** 0.5% per transaction.
- **Gateway fee:** $0.50 per transaction.
- **Network mining fee:** **~$0.30 per transaction** (processed in ~10 minutes, but can change).
- **Transactions ≤ 0.000020 BTC** are **free of service fees**, but the **mining fee still applies**.

For the latest fees, visit: [BTC Payment Terms](https://youphp.tube/marketplace/BTC/TermsOfService.php).

---

## Conclusion

BTCPayments provides **lower fees, instant payments, full control over your funds, and enhanced privacy**. It is the **best payment option** for AVideo users who prefer **single transactions or funding their wallets for subscriptions**.

### **Why BTCPayments is the Best Option**
✅ **Lowest fees** compared to Stripe & PayPal  
✅ **No chargebacks** or frozen funds  
✅ **Privacy & security** with direct payments  
✅ **Best for large transactions** where mining fees are a smaller percentage  

If you're looking for **the cheapest and most reliable** way to accept payments on AVideo, **BTCPayments is the answer**.
