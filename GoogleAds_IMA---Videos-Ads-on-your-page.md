The **GoogleAds_IMA** plugin integrates with the **Google IMA SDK**, supporting **VAST 3.0** and **VPAID 2 JS** standards. Despite its name, the plugin is **not limited to Google Ads services**. It works with any ad server or provider that follows VAST standards, offering powerful customization and control over video ad placement.

---

## **Configuration and Usage**

### **1. Apply for an AdSense account or another VAST-compatible service**
   - Complete the service's approval process.
   - Upon approval, you will receive a publisher ID for live video ads.

### **2. Remove testing parameters**
   - Ensure all `adtest=on` parameters are removed from your ad tag URLs for live environments.

### **3. Refer to Google AdSense**
   - For more details on setting up AdSense for video ads, check out [[Google's tutorial](https://support.google.com/adsense/answer/1705823)](https://support.google.com/adsense/answer/1705823).

---

## **Plugin Features**

### **Ad Tag URLs**
- Add one or more VAST URLs to display ads. Separate multiple URLs with a semicolon (`;`).
  - Example:
    ```plaintext
    https://myvasttag.com/vast.xml;https://anotheradtag.net/vast.xml
    ```

### **Special Ad Tags**
- **Default Ad Tag URL**:
  - The main tag used for serving ads unless overridden.
- **Ad Tag URL for Kids**:
  - A specific tag used when the video is marked as "made for kids."
- **Pre-Roll Ad Tag**:
  - An optional tag for pre-roll ads that will always be played first in any ad request.

---

## **Show AD in a Specific Time**

You can configure ads to play at specific times using the following rules:

1. **Exact Times**:
   - List the times separated by commas (e.g., `10,60,130`).
   - Ads will play exactly at these moments during the video.
   - **Example**:
     - Input: `10,60,130`
     - Ads will play at 10, 60, and 130 seconds.

2. **Repeating Intervals**:
   - **Single Value**: Ads will repeat every X seconds (e.g., `60` for every 60 seconds).
   - **Two or Three Values**:
     - Must include valid combinations like:
       - `0,60`: Pre-roll at 0 seconds, then every 60 seconds.
       - `60,-1`: Every 60 seconds and post-roll at the end.
       - Invalid combinations (e.g., `10,60,130`) are not allowed.
   - **Example**:
     - Input: `0,60,-1`
     - Ads will play at 0 seconds (pre-roll), every 60 seconds, and at the end of the video (post-roll).

3. **Special Cases**:
   - `0`: Pre-roll at the start of the video.
   - `-1`: Post-roll at the end of the video.
   - Any positive number: Defines the interval for repeating ads.

---

## **Advanced Customization**

### **Dynamic VAST URL Placeholders**

The plugin supports the following placeholders for dynamic customization of VAST URLs. These placeholders are replaced with actual values during ad requests:

#### **General Placeholders**
- `{ip}`: Viewer’s IP address.
- `{content_page_url}`, `{{ENCODED_URL}}`: The content page URL (encoded).

#### **Video Metadata**
- `{video_duration}`, `{{DURATION}}`: Video duration.
- `[VIDEO-TITLE-HERE]`: Clean video title.
- `{Category}`: URL-encoded video category.
- `{ChannelName}`: URL-encoded channel name.

#### **Ad Tracking**
- `{cb}`, `[ADS-TRACKING-ID]`, `{{CACHEBUSTER}}`: Cache buster values.

#### **Device and User Information**
- `{device_id}`: Device ID.
- `[DEVICE-USER-AGENT]`: URL-encoded user agent.
- `{os}`: Operating system.
- `{Country}`: Country (URL-encoded).
- `{u_paln}`: User plan.
- `{ifa}`: Identifier for advertisers.

#### **Geolocation Data**
- `{lat}`: Latitude.
- `{lon}`: Longitude.

#### **Display Dimensions**
- `{width}`, `[CONTENT-DISPLAY-WIDTH]`, `{{WIDTH}}`: Content display width.
- `{height}`, `[CONTENT-DISPLAY-HEIGHT]`, `{{HEIGHT}}`: Content display height.

#### **Additional Tracking**
- `[LIMIT-TRACKING]`: Tracking limit (0 or 1).

---

### **Example**
```plaintext
https://adserver.com/vast?ip={ip}&duration={video_duration}&title=[VIDEO-TITLE-HERE]&cb={cb}&country={Country}&device={device_id}
```


### **Predefined Time Intervals for Ads**
- You can set specific intervals for each tag, allowing different schedules for different ad tags.
  - Example:
    ```plaintext
    10,60,130
    ```
  - These intervals will define when ads appear for the corresponding tag.

---

## **Ad Tag URL Options**

The plugin allows the definition of up to **10 different ad tags** with optional fallbacks:

1. **Optional Ad Tag URLs**:
   - Define up to 10 optional ad tag URLs (`optionalAdTagUrl1`, `optionalAdTagUrl2`, etc.).
   - Example:
     ```plaintext
     https://myvasttag.com/vast.xml
     ```

2. **Fallback Mechanism**:
   - If an optional tag URL is blank, the plugin will fall back to the default tag URL.
   - Separate fallbacks for "kids" content are also supported.

---

## **Ad Performance Reporting**

Monitor the performance of your ads using the **Video Ad Events Report**. This report provides insights into:
- Ad impressions.
- Click-through rates.
- Skipped ads.

For more information, refer to the [[Video Ad Events Report Tutorial](https://github.com/WWBN/AVideo/wiki/Video-Ad-Events-Report)](https://github.com/WWBN/AVideo/wiki/Video-Ad-Events-Report).

---

## **Additional Features**

1. **Exempt Paid Users**:
   - Prevent ads from being displayed to paid users.

2. **Live Stream Ads**:
   - Enable pre-roll ads for live streams.

3. **Percentage-Based Ads**:
   - Automatically display ads at 25%, 50%, and 75% of video progress.

---

## **Troubleshooting**

1. **Check Ad Provider**:
   - Ensure your ad provider does not have restrictions or configuration issues.

2. **Test with a Reliable Ad Tag**:
   - Use this test tag to verify your setup:
     ```plaintext
     https://vast.forjesus.tv/vast.xml
     ```

3. **Use Multiple VAST Feeds**:
   - Separate feeds with semicolons to ensure fallback options.

