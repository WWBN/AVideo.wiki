
Enhance your video's visibility on search engines with the power of AI. Our plugin analyzes your video content to suggest optimized meta-tags that boost your SEO performance.

**How It Works:**

1. **Upload Your Video**: You can upload a new video or update existing video details.
2. **Provide Essential Details**: 
   - **Title**: At least provide a relevant title.
   - **Description**: Briefly describe your video.
   - **MP3 File** (Optional but recommended): Submitting an audio file can enhance the results.
3. **AI Analysis**: Our system will examine the video's title, description, and even transcribe the speech from the MP3.
4. **Get Meta-Tag Recommendations**: Based on the analysis, the AI suggests SEO-optimized meta-tags for your video.
5. **Fine-Tune**: Review and adjust your video's meta information as needed before publishing.

**Key Features:**

- **Automatic Transcription**: Converts the video's speech into text, improving meta-tag recommendations.
- **AI-Driven Suggestions**: Receive suggestions for titles, keywords, descriptions, summaries, and more, all tailored for SEO.
- **Transparent Pricing**: Understand the computational cost of AI features upfront.

**Benefits:**

- **Enhanced Visibility**: Increase the likelihood of your videos being found on search engines.
- **Time Efficiency**: Let AI handle meta-tag suggestions, reducing manual efforts.
- **Data-Driven Decisions**: Our AI's suggestions are rooted in vast data, ensuring optimal tagging.

**Technical Insight:**

- **Communication with AI**: The plugin communicates with the AI model using the `queryAI` function. Responses include meta-tag suggestions and computational costs. For JSON responses, use `queryAIJSON`.
  
- **Comprehensive Suggestions**: The `getVideoMetadata` function offers a complete metadata package for your video, optimizing it for search engines.
  
- **Audio to Subtitle**: For videos with speech, the `mp3ToSubtitle` function translates audio to the VTT subtitle format. This transcription enhances meta-tag suggestions.

**Transcription Extraction:**

If you provide an MP3 for a video, our system can extract spoken content and save it as a subtitle (VTT). Remember:

- **One-Time Extraction**: Once extracted, the system won't reprocess the same content.
- **Manual Checks**: If there's an MP3 without transcription, you can extract it. If already done, you'll be notified.

Ensure to submit quality MP3s for accurate and relevant transcriptions.

**Conclusion:**

In the digital era, SEO determines video success. Our plugin ensures immediate optimization. By leveraging AI, you boost SEO and enhance the viewer experience.

**Note**: Ensure your server has the needed specifications for optimal plugin performance.

**Maximize Results**: The more details you provide, the better the AI's recommendations will be. Aim for comprehensive input!