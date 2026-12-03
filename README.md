# TipTapRichEditor enterprise foundation

Target stack:
- Tiptap 3.35.1
- Mantine 9.8.3
- React + TypeScript
- Laravel + Inertia integration through callbacks

## Install missing Tiptap packages

```bash
npm install \
  @tiptap/extension-emoji@3.35.1 \
  @tiptap/extension-table-of-contents@3.35.1
```

The project already has the other packages used by this implementation according to the supplied `npm ls` output.

## Copy

Copy the `resources/` directory from this archive into the NMS project, merging with existing directories. Review the existing `TipTapRichEditor.tsx` before overwriting it.

## Example

```tsx
import TipTapRichEditor from '@/shared/ui/forms/TipTapRichEditor';

<TipTapRichEditor
  label="Nội dung bài viết"
  value={form.data.content}
  onChange={(html) => form.setData('content', html)}
  error={form.errors.content}
  toolbar="full"
  minHeight={450}
  showFooter
  showWordCount
  showCharacterCount
  showTableOfContents
  maxLength={100000}
  onImageUpload={async (file) => {
    // Upload to your Laravel Media API or open CKFinder.
    // Return the public URL of the uploaded image.
    return uploadImageAndReturnUrl(file);
  }}
  onFileUpload={async (file) => {
    // Upload PDF through Laravel and return metadata.
    return uploadFileAndReturnMetadata(file);
  }}
  onUploadError={(error) => console.error(error)}
/>
```

## Important integration notes

1. `onImageUpload` and `onFileUpload` are adapters. This package does not assume your Laravel route names or response shape.
2. The sample toolbar uses `window.prompt` for links and YouTube URLs. Replace those prompts with Mantine dialogs in the next UI pass.
3. The YouTube callback is prepared in the component but the button is not yet exposed in the toolbar.
4. The PDF embed currently renders an iframe. Only allow trusted, validated media URLs from your own storage/domain. Configure CSP `frame-src` accordingly.
5. Sanitize editor HTML on the Laravel backend before publishing. Do not trust client-side validation.
6. Review CSS output and renderer behavior on the public article page. Editor HTML and public frontend HTML must use matching styles.
7. `maxLength` uses CharacterCount with `autoTrim: false`; transactions that increase content while already over the limit are blocked by the extension. Verify behavior against your chosen character-count mode and content requirements.
8. `TableOfContents` is rendered as an editor-side navigation panel. Persist heading IDs in content if public-page anchors must remain stable across renders.
9. This is a foundation, not a complete media manager. CKFinder integration, drag/drop upload, video nodes, file-size validation, media permissions, and comprehensive tests remain separate implementation tasks.
10. Run `npm run build` and TypeScript checks after copying. Adjust import aliases if the NMS project uses a different alias configuration.
