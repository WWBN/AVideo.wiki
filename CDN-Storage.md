## 🌍 **Global Edge Storage Advantages**

Thanks to replication across 4 continents, **Edge Storage** offers:
- 🚀 **Up to 5X Faster Speeds:** Avoid bottlenecks and slow transfer speeds by keeping your files close to your users.
- 🌐 **Lowest Latency:** Automatically replicates files globally for the highest possible throughput, no matter your user's location.

---

## 🛠️ **How to Start Using CDN Storage**

### **Step 1: Signup and Account Creation**
To enable CDN Storage, you must:
1. Signup for our **[CDN](https://github.com/WWBN/AVideo/wiki/CDN-Plugin)**.
2. Create an account on the **[Marketplace](https://streamphp.com/marketplace/)**.

> For more details:
   - **[Prices](https://streamphp.com/marketplace/CDN/prices)**  
   - **[Terms of Service](https://streamphp.com/marketplace/CDN/termsOfService)**  
   - **[Acceptable Use Policy](https://streamphp.com/marketplace/CDN/acceptableUsePolicy)**  

---

## 💡 **Benefits of CDN Storage**

### 📈 **Infinite Scalability**
Our custom-built technology ensures no limits on file count or size as your platform grows.

### 🌐 **Strategic Positioning**
Geographical locations are selected to maximize data performance for users worldwide.

### 🔗 **Direct CDN Integration**
Seamless integration with our CDN system for optimized internal connectivity.

---

## 💲 **Pricing**

- **Storage Cost:** $0.02/GB/month. For example:
   - 100 GB of videos = $2/month (~$0.06/day).
   - Charges are proportional and debited daily based on storage usage.
- **CDN Usage:** Charged separately based on location.
- **No Hidden Fees:** No upload or additional hidden charges.

For detailed pricing, visit **[CDN Storage Prices](https://streamphp.com/marketplace/CDN/iframeTemplate.php)**.

---

## 🚀 **How to Set Up CDN Storage**

### **1. Add the Main Storage Region**
This central region will handle uploads. Choose the region closest to your server for best performance, though this is not mandatory.

### **2. Enable GEO Replication**
Replication focuses exclusively on **video files** and provides:
- 🎥 **Video File Redundancy:** Automatically replicates your files across selected regions to enhance reliability and durability.  
- ⚡ **Optimized Delivery:** Ensures videos are delivered from the closest region to your users for faster playback.  
- 🔒 **Data Durability:** Protects against data loss by keeping multiple copies of video files in different regions.  

> **Note:** Once replication is enabled, regions cannot be removed. 

---

### **Backup vs. Replication**

Replication and backup serve different purposes, but together they offer the most comprehensive reliability:

- 🛡️ **Backup Server:**
  - Protects your **platform infrastructure**, including script files, metadata, and database. 
  - **Does not include video files**, as they are stored in the CDN. 
  - Ensures your system can be restored in case of critical failures.

- 🌍 **Replication:**
  - Focuses only on **video files**, ensuring redundancy and optimized delivery across the globe.
  - Improves playback performance by minimizing latency for uncached requests.
  - Protects video files against regional storage issues.

> **Together, backup and replication provide the closest possible level of protection for your platform, ensuring both system recovery and uninterrupted user experience.**

![chrome-capture-2022-4-17](https://user-images.githubusercontent.com/18009293/168800418-47781b06-f10e-4694-a255-233c098eed0f.gif)

---

### **3. Configure the AVideo Plugin**
Ensure:
- The `enable_storage` option is checked in your CDN plugin.
- Storage plugin credentials are correctly filled.
- Save your changes after completing the setup.

![image](https://user-images.githubusercontent.com/18009293/168801186-7aa758c7-46f2-4702-8682-6631103fa8e8.png)

---

### **4. Access CDN Storage via FTP**
You can use any external FTP client with these credentials:
- **FTP Username:** `storage_username`
- **FTP Host:** `storage_hostname`
- **FTP Password:** `storage_password`

---

## 🔄 **How the File Transfer Works**

When uploading a video (via encoder or direct upload):
1. Files are first uploaded to your streamer server.
2. After verifying permissions, files are transferred to the **CDN Storage**.

### ⏩ **Transfer Speed Examples**

**HLS File Transfer:**  
- Transfers at ~6.89 MBps (0.4 GB/min).  
- ~24 GB/hour or 580 GB/day.

| Total File | Total Size | How Long It Takes | Average Upload Speed |
|------------|------------|-------------------|-----------------------|
| 2722       | 6.98GB     | 00:16:38          | 7.16MBps             |
| 3037       | 7.84GB     | 00:21:28          | 6.23MBps             |
| 3883       | 10.00GB    | 00:23:27          | 7.28MBps             |

---

**MP4 File Transfer:**  
- Transfers ~6X faster than HLS files.  
- ~37.13 MBps (2.1 GB/min).  
- ~130 GB/hour or 3 TB/day.

| Total File | Total Size | How Long It Takes | Average Upload Speed |
|------------|------------|-------------------|-----------------------|
| 1          | 1.55GB     | 00:00:43          | 39.25MBps            |
| 1          | 2.01GB     | 00:00:46          | 44.46MBps            |
| 1          | 2.37GB     | 00:01:28          | 27.68MBps            |

---

## 🛡️ **Learn More**

For detailed guidance on backup and replication strategies, visit:  
👉 **[Best Practices for Backup and CDN Storage Replication](https://github.com/WWBN/AVideo/wiki/Best-Practices-for-Backup-and-CDN-Storage-Replication)**

---

## 💬 **Need Help?**

If you need assistance configuring CDN Storage or enabling replication:
- Email us at **developer@streamphp.com** with:
   - Your Marketplace User ID.
   - Your Streamer Site Domain.
- Free support is available for this configuration.

Start leveraging the power of **CDN Storage** today for a faster, more reliable platform!
