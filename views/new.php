<?php
// new.php - Page for creating a new blog post

require_once __DIR__ . '/../config/header.php';
?>

<link rel="stylesheet" href="https://unpkg.com/easymde/dist/easymde.min.css">

<style>
    main{
        background: linear-gradient(135deg, rgba(54, 52, 48, 0.4) 0%, rgba(62, 34, 16, 0.23) 100%),url('../assets/images/bg4.jpg');
        background-size: cover;

    }
    /* Card style for light mode */
    .card-light {
        background: #ffffff8d;
        border: 1px solid #e5e7eb; /* border-gray-200 */
        backdrop-filter: blur(20px);
        border-radius: 1rem; /* rounded-2xl */
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        transition: all 0.3s ease;
    }
    
    /* Gradient button */
    .btn-primary {
        background: linear-gradient(135deg, #5d1020ff 0%, #97560cff 100%);
        border: none;
        color: white;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
        box-shadow: 0 4px 15px rgba(102, 126, 234, 0.3);
    }
    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(102, 126, 234, 0.4);
    }
    /* Secondary button for 'Cancel' */
    .btn-secondary {
        background-color: #f3f4f6;
        color: #374151;
        border: 1px solid #e5e7eb;
        padding: 10px 24px;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    .btn-secondary:hover {
        background-color: #e5e7eb;
        border-color: #d1d5db;
    }
    
    /* Light-mode badges for preview */
    .location-badge-light {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background-color: #f3f4f6;
        color: #4b5563;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 0.875rem;
    }
    .read-time-light {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        background-color: #ede9fe;
        color: #d98928ff;
        padding: 4px 12px;
        border-radius: 9999px;
        font-size: 0.875rem;
        font-weight: 600;
    }

    /* 2. EasyMDE Theme Tweaks (to match light mode) */
    .EasyMDEContainer {
        border-color: #d1d5db; /* border-gray-300 */
        border-radius: 0.5rem; /* rounded-lg */
    }
    .EasyMDEContainer .CodeMirror {
        background: #f9fafb; /* bg-gray-50 */
        color: #111827; /* text-gray-900 */
        border-color: #d1d5db;
        border-radius: 0;
    }
    .EasyMDEContainer .CodeMirror-cursor {
        border-left: 1px solid #111827;
    }
    .EasyMDEContainer .editor-toolbar {
        background: #ffffff;
        border-bottom-color: #d1d5db;
    }
    .EasyMDEContainer .editor-toolbar button {
        color: #4b5563; /* text-gray-600 */
    }
    .EasyMDEContainer .editor-toolbar button:hover,
    .EasyMDEContainer .editor-toolbar button.active {
        background: #f3f4f6; /* bg-gray-100 */
        border-color: #d1d5db;
    }
    .EasyMDEContainer .editor-statusbar {
        background: #f9fafb;
        color: #6b7280;
        border-top-color: #d1d5db;
    }

    /* 3. Styling for the rendered Markdown preview */
    .story-content-preview {
        color: #bfc3cafff; /* text-gray-700 */
    }
    .story-content-preview h2,
    .story-content-preview h3 {
        font-size: 1.25rem;
        font-weight: 600;
        margin-top: 1em;
        margin-bottom: 0.5em;
        color: #bfc3caff; /* text-gray-900 */
    }
    .story-content-preview p {
        margin-bottom: 1em;
        line-height: 1.6;
    }
    .story-content-preview ul, .story-content-preview ol {
        list-style-position: inside;
        padding-left: 1.5em;
        margin-bottom: 1em;
        list-style-type: disc;
    }
    .story-content-preview blockquote {
        border-left: 4px solid #e5e7eb; /* border-gray-200 */
        padding-left: 1em;
        margin-left: 0.5em;
        font-style: italic;
        color: #bfc3caff; /* text-gray-500 */
    }
    .story-content-preview code {
        background: #f3f4f6;
        padding: 2px 6px;
        border-radius: 4px;
        font-family: monospace;
    }
    .story-content-preview a {
        color: #d98928ff;
        text-decoration: underline;
    }
    /* NEW: Styles for location search results */
    .location-results {
        position: absolute;
        background: white;
        border: 1px solid #d1d5db;
        border-top: none;
        border-radius: 0 0 0.5rem 0.5rem;
        z-index: 10;
        max-height: 200px;
        overflow-y: auto;
    }
    .location-item {
        padding: 0.75rem 1rem;
        cursor: pointer;
    }
    .location-item:hover {
        background: #f3f4f6;
    }
</style>

<main class="max-w-full mx-auto py-12 min-h-screen">
  <section class="grid grid-cols-1 lg:grid-cols-4 gap-8 px-4 max-w-7xl mx-auto mt-20 main-content">
    <div class="lg:col-span-2">
      <div class="card-light p-6 rounded-2xl">
        <h2 class="text-2xl font-semibold mb-2 text-gray-900">Create New Story</h2>
        <p class="text-black text-sm mb-4">Write a travel story with photos, location and tags — make it feel like a journey.</p>

        <?php
        if (session_status() !== PHP_SESSION_ACTIVE) session_start();
        $old = $_SESSION['old_post'] ?? [];
        $err = $_SESSION['error'] ?? null;
        unset($_SESSION['error'], $_SESSION['old_post']);
        ?>
        <?php if ($err): ?>
          <div class="p-3 mb-4 rounded-lg bg-red-100 text-red-800 border border-red-200 text-sm">
            <?= htmlspecialchars($err) ?>
          </div>
        <?php endif; ?>

        <form action="../src/create_post.php" method="POST" enctype="multipart/form-data" class="space-y-4">
          
          <label class="text-sm font-medium text-gray-700">Title</label>
          <input name="title" required value="<?= htmlspecialchars($old['title'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 focus:outline-none focus:ring-1 focus:ring-yellow-500 focus:border-yellow-500" placeholder="A Week in the Alps — A Slow Travel Story">

          <label class="text-sm font-medium text-gray-700">Subtitle</label>
          <input name="subtitle" value="<?= htmlspecialchars($old['subtitle'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 focus:outline-none focus:ring-1 focus:ring-yellow-500 focus:border-yellow-500" placeholder="Hiking, village cafés and mountain mornings...">

          <!-- NEW: Interactive Location Search -->
          <div class="relative">
              <label class="text-sm font-medium text-gray-700">Location</label>
              <input name="location" id="locationSearch" autocomplete="off" value="<?= htmlspecialchars($old['location'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 focus:outline-none focus:ring-1 focus:ring-yellow-500 focus:border-yellow-500" placeholder="Start typing a city or place...">
              <div id="locationResults" class="location-results w-full hidden"></div>
          </div>
          <input type="hidden" name="latitude" id="latitude" value="<?= htmlspecialchars($old['latitude'] ?? '') ?>">
          <input type="hidden" name="longitude" id="longitude" value="<?= htmlspecialchars($old['longitude'] ?? '') ?>">

          <div class="flex gap-4">
            <div class="flex-1">
              <label class="text-sm font-medium text-gray-700">Read Time (min)</label>
              <input name="read_time" type="number" min="1" value="<?= htmlspecialchars($old['read_time'] ?? '4') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 focus:outline-none focus:ring-1 focus:ring-yellow-500 focus:border-yellow-500">
            </div>
            <div class="flex-1">
              <label class="text-sm font-medium text-gray-700">Tags</label>
              <input name="tags" value="<?= htmlspecialchars($old['tags'] ?? '') ?>" class="w-full px-3 py-2 rounded-lg bg-gray-100 border border-gray-300 text-gray-900 focus:outline-none focus:ring-1 focus:ring-yellow-500 focus:border-yellow-500" placeholder="Alps, Hiking">
            </div>
          </div>

          <label class="text-sm font-medium text-gray-700">Cover Image (single)</label>
          <input name="cover" type="file" accept="image/*" id="coverInput" class="w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-100 file:text-yellow-700 hover:file:bg-yellow-200">

          <label class="text-sm font-medium text-gray-700">Additional Photos (optional, multiple)</label>
          <input name="images[]" type="file" accept="image/*" id="imagesInput" multiple class="w-full text-sm text-gray-700 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-yellow-100 file:text-yellow-700 hover:file:bg-yellow-200">

          <label class="text-sm font-medium text-gray-700">Story Content</label>
          <textarea name="content" rows="10" style="display:none;"><?= htmlspecialchars($old['content'] ?? '') ?></textarea>

          <div class="flex items-center gap-3 pt-2">
            <button type="submit" class="btn-primary">Publish Story</button>
            <a href="landing.php" class="btn-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
      <div class="card-light p-6 rounded-2xl">
        <div id="previewHero" class="w-full h-72 md:h-96 rounded-xl overflow-hidden bg-cover bg-center bg-gray-200" style="background-image: url('https://via.placeholder.com/1600x900?text=Cover+Preview');"></div>

        <div class="mt-6 flex items-start gap-6">
          <div class="flex-1">
            <h3 id="previewTitle" class="text-3xl font-bold text-gray-900">Preview title</h3>
            <p id="previewSubtitle" class="text-gray-600 mt-2">Preview subtitle</p>
            <div class="flex flex-wrap gap-3 mt-4 items-center">
              <span id="previewLocation" class="location-badge-light">
                <i class="fas fa-map-marker-alt opacity-60"></i>
                Location
              </span>
              <span id="previewReadTime" class="read-time-light">
                <i class="fas fa-clock opacity-60"></i>
                4 min read
              </span>
            </div>
            
            <h4 class="text-lg font-semibold text-gray-900 mt-6 pt-4 border-t border-gray-200">Live Content Preview</h4>
            <div id="previewContent" class="story-content-preview mt-4">
                <p class="text-gray-500 italic">Story content preview will appear here...</p>
            </div>

          </div>

          <div class="w-48 hidden md:block">
            <div id="thumbs" class="grid grid-cols-1 gap-3"></div>
          </div>
        </div>
      </div>

      <div class="card-light p-6 rounded-2xl">
        <h4 class="text-lg font-semibold mb-2 text-gray-900">Tips for a great travel story</h4>
        <ul class="text-gray-900 list-disc pl-5 space-y-1">
          <li>Use Markdown for headings, lists, and bold text.</li>
          <li>Lead with a vivid scene to hook readers.</li>
          <li>Use 3–4 photos that tell a narrative arc.</li>
          <li>Include location and approximate read time for context.</li>
        </ul>
      </div>
    </div>
  </section>
</main>

<script src="https://unpkg.com/easymde/dist/easymde.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>

<script>
  // Small UI helpers: live preview and image thumbnails
  (function () {
    const coverInput = document.getElementById('coverInput');
    const imagesInput = document.getElementById('imagesInput');

    const previewHero = document.getElementById('previewHero');
    const previewTitle = document.getElementById('previewTitle');
    const previewSubtitle = document.getElementById('previewSubtitle');
    const previewLocation = document.getElementById('previewLocation');
    const previewReadTime = document.getElementById('previewReadTime');
    const thumbs = document.getElementById('thumbs');
    
    // Get the new preview content element
    const previewContent = document.getElementById('previewContent');
    const contentTextarea = document.querySelector('[name="content"]');

    // Initialize EasyMDE
    const easyMDE = new EasyMDE({
        element: contentTextarea,
        spellChecker: false,
        placeholder: "Write your journey in Markdown...",
        minHeight: "250px",
        toolbar: ["bold", "italic", "heading-2", "heading-3", "|", "quote", "unordered-list", "ordered-list", "|", "link", "guide"],
        status: ["lines", "words"],
        renderingConfig: {
            codeSyntaxHighlighting: true, 
            markedOptions: { sanitize: true }
        }
    });

    // Update live preview for metadata (title, etc.)
    document.querySelector('form').addEventListener('input', function (e) {
      if (e.target.name === 'content') return;
      const form = e.currentTarget;
      previewTitle.textContent = form.title.value || 'Preview title';
      previewSubtitle.textContent = form.subtitle.value || 'Preview subtitle';
      previewLocation.innerHTML = `<i class="fas fa-map-marker-alt opacity-60"></i> ${form.location.value || 'Location'}`;
      previewReadTime.innerHTML = `<i class="fas fa-clock opacity-60"></i> ${(form.read_time.value || '4')} min read`;
    });

    // Update live preview for Markdown content
    easyMDE.codemirror.on("change", function() {
        const markdown = easyMDE.value();
        if (markdown) {
            previewContent.innerHTML = marked.parse(markdown);
        } else {
            previewContent.innerHTML = '<p class="text-gray-500 italic">Story content preview will appear here...</p>';
        }
    });

    // ensure underlying textarea gets editor content on submit and validate non-empty
    const formEl = document.querySelector('form');
    formEl.addEventListener('submit', function (e) {
      const md = easyMDE.value().trim();
      if (!md) {
        e.preventDefault();
        // show inline error UI instead of native browser message
        alert('Please add your story content before publishing.');
        // focus the editor
        easyMDE.codemirror.focus();
        return false;
      }
      // sync content to textarea (EasyMDE typically syncs, but ensure it)
      contentTextarea.value = md;
      return true;
    });

    // Trigger initial render on load
    const initialMarkdown = easyMDE.value();
    if (initialMarkdown) {
        previewContent.innerHTML = marked.parse(initialMarkdown);
    }

    // File input listeners
    coverInput && coverInput.addEventListener('change', function (ev) {
      const f = ev.target.files && ev.target.files[0];
      if (!f) {
        previewHero.style.backgroundImage = `url('https://via.placeholder.com/1600x900?text=Cover+Preview')`;
        return;
      }
      const url = URL.createObjectURL(f);
      previewHero.style.backgroundImage = `url('${url}')`;
    });

    imagesInput && imagesInput.addEventListener('change', function (ev) {
      thumbs.innerHTML = '';
      const files = Array.from(ev.target.files || []);
      files.slice(0,6).forEach(f => {
        const img = document.createElement('img');
        img.src = URL.createObjectURL(f);
        img.className = 'w-full h-24 object-cover rounded-md';
        const wrapper = document.createElement('div');
        wrapper.className = 'overflow-hidden rounded-md border border-gray-200';
        wrapper.appendChild(img);
        thumbs.appendChild(wrapper);
      });
    });

    // --- NEW: Location Search Functionality ---
    const locationInput = document.getElementById('locationSearch');
    const resultsContainer = document.getElementById('locationResults');
    const latInput = document.getElementById('latitude');
    const lonInput = document.getElementById('longitude');
    let searchTimeout;

    locationInput.addEventListener('keyup', () => {
        clearTimeout(searchTimeout);
        const query = locationInput.value;

        if (query.length < 3) {
            resultsContainer.classList.add('hidden');
            return;
        }

        searchTimeout = setTimeout(async () => {
            const response = await fetch(`/blog/src/geocode.php?q=${encodeURIComponent(query)}`);
            const locations = await response.json();
            
            resultsContainer.innerHTML = '';
            if (locations && locations.length > 0) {
                resultsContainer.classList.remove('hidden');
                locations.forEach(loc => {
                    const item = document.createElement('div');
                    item.className = 'location-item';
                    item.textContent = loc.display_name;
                    item.addEventListener('click', () => {
                        locationInput.value = loc.display_name;
                        latInput.value = loc.lat;
                        lonInput.value = loc.lon;
                        resultsContainer.classList.add('hidden');
                    });
                    resultsContainer.appendChild(item);
                });
            } else {
                resultsContainer.classList.add('hidden');
            }
        }, 300); // Debounce requests
    });

    // Hide results when clicking outside
    document.addEventListener('click', function(e) {
        if (!locationInput.contains(e.target)) {
            resultsContainer.classList.add('hidden');
        }
    });
  })();
</script>

