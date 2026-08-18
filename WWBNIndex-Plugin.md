# WWBNIndex plugin

WWBNIndex submits/indexes eligible AVideo site information with the SearchTube/WWBN indexing service. The current source labels this integration as **Beta**. Enabling it does not guarantee that every page is accepted, ranked or displayed.

## Before enabling

1. Confirm the site has a public HTTPS domain, correct title/contact and content you are authorized to publish.
2. Review what metadata leaves your server and the current external-service terms/privacy policy.
3. Enable the plugin and follow its verification/indexing interface.
4. Test that private, inactive, protected and unlisted content is not exposed unexpectedly.

See the general [site indexing guide](Indexing-your-AVideo-Platform-instance) for search-engine basics.

## Common questions

**Why is the site not visible immediately?** Verification, crawling and external review can be asynchronous; Beta services can also change.

**Does this submit to Google/Bing?** It is a specific AVideo/SearchTube integration, not a universal search-engine submission.

**Can disabling remove old indexed data?** Do not assume immediate deletion. Follow the external service's current removal process.

## Related discovery plugins

| Plugin | Added value |
| --- | --- |
| [Video Tags](VideoTags-Plugin) | Adds useful keywords to organize and describe content |
| [Social Media Publisher](SocialMediaPublisher-Plugin) | Prepares supported social publishing workflows |
| [Notifications](Notifications-Plugin) | Brings existing viewers back when content is published |
