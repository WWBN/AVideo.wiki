The **GoogleAds_IMA** plugin provides integration with the **Google IMA SDK**, enabling compliance with **VAST 3.0** and **VPAID 2 JS** standards. Although the plugin name mentions "GoogleAds," it is **not limited to Google's services**. You can use it with any ad server or provider that follows VAST standards.

## Configuration and Usage

1. **Apply for an AdSense account or another VAST-compatible service**:
   - Follow the service's approval process.
   - After approval, you'll receive a publisher ID for live video ads.

2. **Remove testing parameters**:
   - Make sure to remove all instances of the `adtest=on` parameter to ensure your ads function correctly in a live environment.

3. **Refer to Google AdSense if needed**:
   - For more information on the Google AdSense setup process, check out their tutorial [here](https://support.google.com/adsense/answer/1705823).

## Working Beyond Google

The plugin works with any **VAST-compliant ad server**. You can explore various ad providers if you're not using Google. Here’s a useful [list of ad server companies](https://www.adglare.com/top-ad-server-list) to consider.

## Show AD in a Specific Time

The plugin allows you to define when ads should play during the video using the following rules:

1. **Specific moments**:
   - Provide exact times, separated by commas (e.g., `10,60,130,190`). Ads will play at these specific moments: 10, 60, 130, and 190 seconds.
   - **Note**: If more than 4 times are specified, ads will play only at these specific moments and will not repeat at regular intervals.

2. **Repeating intervals**:
   - If the input contains 1, 2, or 3 values:
     - For a **single value** (e.g., `60`): Ads will repeat every 60 seconds.
     - For **two values**:
       - Must be in one of the following formats:
         - `0,60`: Pre-roll at 0 seconds, then every 60 seconds.
         - `-1,60`: Post-roll at the end and every 60 seconds.
         - `60,0`: Every 60 seconds and pre-roll at 0 seconds.
         - `60,-1`: Every 60 seconds and post-roll at the end.
       - **Invalid combinations** (e.g., `10,60`) are not allowed.
     - For **three values**:
       - Same rules as two values apply. Valid formats include:
         - `0,60,-1`: Pre-roll at 0 seconds, post-roll at the end, and every 60 seconds.
         - `60,0,-1`: Every 60 seconds, with both pre-roll at the start and post-roll at the end.
         - **Invalid combinations** (e.g., `10,60,130`) are not allowed.
       - Only one positive integer is allowed for intervals (e.g., `60` in the examples above).

   **Examples**:
   - Input: `60`
     - Ads will repeat every 60 seconds (e.g., 60, 120, 180...).
   - Input: `0,60`
     - Ads will play at 0 seconds (pre-roll) and every 60 seconds thereafter.
   - Input: `0,60,-1`
     - Ads will play at 0 seconds (pre-roll), every 60 seconds, and at the end of the video (post-roll).

3. **Special cases**:
   - `0`: Start of the video (pre-roll ad).
   - `-1`: End of the video (post-roll ad).
   - Any positive number: The interval at which ads will repeat.

## User Customization

The plugin allows for user customization, enabling users to set their own VAST URLs. This feature is particularly useful for publishers, as it gives them the flexibility to use custom ad URLs that align with their specific advertising goals.

## Adding Multiple VAST URLs

The GoogleAds_IMA plugin supports multiple VAST feed URLs. You can list them in a single field, separated by a semicolon (`;`). This allows the plugin to try loading ads from multiple sources, providing more flexibility.

### Example of Multiple VAST URLs

```plaintext
https://vast.forjesus.tv/vast.xml;https://company1.vast.xml;https://company2.vast.xml
```

In this example:
- The `https://vast.forjesus.tv/vast.xml` feed always returns an ad.
- If ads from other feeds (e.g., `https://company1.vast.xml` or `https://company2.vast.xml`) fail to load, the ForJesus feed will still deliver an ad, confirming that your configuration is working correctly.

This approach helps determine whether an ad provider is failing to deliver ads.

## Advanced Customization Options

The plugin supports the use of macros for **dynamic VAST URL replacements**. You can even use **PHP code in VMAP tags**, giving you more control over ad serving. You can define up to **10 different ad tags**, ideal for using VMAP scripts across different apps. The plugin provides an API to request VMAP from various tags.

### Customizable VAST URL Placeholders

To further enhance ad serving and tracking, the plugin provides several placeholders for dynamic VAST URL customization:

1. `{ip}`: Viewer’s IP address.
2. `{ChannelName}`: URL-encoded channel name.
3. `{Category}`: URL-encoded category name.
4. `{content_page_url}`: Content page URL.
5. `{cb}`: Cache buster value.
6. `{video_duration}`: Video duration.
7. `{width}`, `[CONTENT-DISPLAY-WIDTH]`, `{{WIDTH}}`: Content display width.
8. `{height}`, `[CONTENT-DISPLAY-HEIGHT]`, `{{HEIGHT}}`: Content display height.
9. `{device_id}`: Device ID.
10. `[VIDEO-TITLE-HERE]`: Clean video title.
11. `[ADS-TRACKING-ID]`: Cache buster value (similar to `{cb}`).
12. `[DEVICE-USER-AGENT]`: URL-encoded user agent.
13. `[LIMIT-TRACKING]`: Tracking limit (0 or 1).

You can also use:
- `{{ENCODED_URL}}`: Encoded content page URL.
- `{{CACHEBUSTER}}`: Cache buster value.
- `{{DURATION}}`: Video duration.

To use these placeholders, include them in your VAST URL. The plugin automatically replaces these placeholders with the corresponding values during ad requests.

## Ad Performance Reports

Once you have set up the plugin and started delivering ads, you can monitor ad performance using the **Video Ad Events Report**. This report provides detailed insights into how ads are performing, including data on event types and campaigns. You can find the tutorial for the report here:  
[Video Ad Events Report Tutorial](https://github.com/WWBN/AVideo/wiki/Video-Ad-Events-Report).

## Troubleshooting

If your ad provider is not delivering ads, follow these steps to troubleshoot:

1. **Check your ad provider**:
   - Confirm there are no restrictions or issues with your ad provider.

2. **Test your configuration**:
   - Use the following test VAST tag to ensure the plugin is working:

   ```plaintext
   https://vast.forjesus.tv/vast.xml
   ```

   This tag always returns an ad. If it works, your plugin setup is correct. If you're still not seeing ads from other providers, the problem likely lies with your provider.

### Using Multiple VAST Feeds to Identify Provider Issues

The plugin can handle multiple VAST feeds, which helps you identify issues with specific providers. By separating each feed with a semicolon (`;`), the plugin will try loading ads from each source sequentially.

For example:

```plaintext
https://vast.forjesus.tv/vast.xml;https://company1.vast.xml;https://company2.vast.xml
```

In this case:
- The **ForJesus feed** always returns an ad.
- If the other feeds fail to deliver ads, you’ll know the issue lies with those specific ad providers, not your plugin configuration.

## Conclusion

The GoogleAds_IMA plugin offers flexibility and powerful customization features to help you serve video ads effectively. Whether you are using Google services or another VAST-compatible provider, this plugin gives you the tools to enhance user experience and maximize your advertising revenue on the AVideo platform.