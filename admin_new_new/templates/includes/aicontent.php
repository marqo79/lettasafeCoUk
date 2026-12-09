<!-- == BUTTON + MODAL (Twoje klasy i ID bez zmian poza fixami) == -->
<div id="aiModal" class="generalDataCanvas message2 modal-large" style="display:none;">
  <div class="closeX closeXcss-Wrapper" data-reload="">
    <div class="closeXcss" onclick="$('#aiModal').hide()"></div>
  </div>

  <div class="dflex flexgap5">
    <!-- LEFT -->
    <div class="itemBox flexbasis47proc">
      <div class="itemBoxHeadDiv">Text Basic Settings</div>

      <!-- Article type -->
      <div class="itemBoxInputDiv flexgap5 posRel">
        <div class="label txA_l paddL21">Article type:</div>
        <button type="button" class="bt_showmoreinfo" onclick="showinfo('articletype')"></button>
        <select class="formInput font12 wWFA" name="type" id="type" onchange="suggestWordCount()">
          <option value="blog">Blog article</option>
          <option value="product">Product description</option>
          <option value="ad">Ad text</option>
          <option value="guide">Guide</option>
        </select>

        <!-- PUSTO + data-template -->
        <div id="articletype" class="info-section posAbs" data-template="tpl-articletype">
          <div class="closeXcss" onclick="closeInfo('articletype')"></div>
        </div>
      </div>

      <!-- Word count -->
      <div class="itemBoxInputDiv flexgap5 posRel">
        <div class="label txA_l paddL21">Word count:</div>
        <button type="button" class="bt_showmoreinfo" onclick="showinfo('wordcount')"></button>
        <div class="diflex">
          <input type="number" id="word_count" class="formInput font12 wWFA" placeholder="Enter count" min="20" step="20">
          <div class="wc-list">
            <div data-val="20">20</div>
            <div data-val="50">50</div>
            <div data-val="100">100</div>
            <div data-val="300">300</div>
            <div data-val="500">500</div>
            <div data-val="800">800</div>
            <div data-val="1000">1000</div>
            <div data-val="1200">1200</div>
            <div data-val="1500">1500</div>
          </div>
        </div>

        <!-- PUSTO + data-template -->
        <div id="wordcount" class="info-section posAbs" data-template="tpl-wordcount">
          <div class="closeXcss" onclick="closeInfo('wordcount')"></div>
        </div>
      </div>
    </div>

    <!-- RIGHT -->
    <div class="itemBox flexbasis47proc">
      <div class="itemBoxHeadDiv">Text Advanced Settings</div>

      <!-- Audience -->
      <div class="itemBoxInputDiv flexgap5 posRel">
        <div class="label txA_l paddL21">Target audience:</div>
        <button type="button" class="bt_showmoreinfo" onclick="showinfo('textaudience')"></button>
        <select class="formInput font12 wWFA" name="audience" id="audience">
          <option value="individuals">Individuals</option>
          <option value="businesses">Businesses</option>
          <option value="specialists">Specialists</option>
          <option value="everyone">Everyone</option>
        </select>

        <!-- PUSTO + data-template -->
        <div id="textaudience" class="info-section posAbs" data-template="tpl-textaudience">
          <div class="closeXcss" onclick="closeInfo('textaudience')"></div>
        </div>
      </div>

      <!-- Tone -->
      <div class="itemBoxInputDiv flexgap5 posRel">
        <div class="label txA_l paddL21">Text Tone:</div>
        <button type="button" class="bt_showmoreinfo" onclick="showinfo('texttone')"></button>
        <select class="formInput font12 wWFA" name="tone" id="tone">
          <option value="professional">Professional</option>
          <option value="casual">Casual</option>
          <option value="humorous">Humorous</option>
          <option value="marketing">Marketing</option>
        </select>

        <!-- PUSTO + data-template -->
        <div id="texttone" class="info-section posAbs" data-template="tpl-texttone">
          <div class="closeXcss" onclick="closeInfo('texttone')"></div>
        </div>
      </div>
    </div>

    <!-- DATA -->
    <div class="itemBox flexbasis100proc">
      <div class="itemBoxHeadDiv">Text Data</div>
      <div class="diflex w100pcent">
        <div class="flexbasis47proc">
          <!-- Title -->
          <div class="itemBoxInputDiv flexgap5 posRel">
            <div for="product" class="label txA_l paddL21">Title:</div>
            <button type="button" class="bt_showmoreinfo" onclick="showinfo('texttitle')"></button>
            <input name="product" id="product" class="formInput font12" type="text" value="">
            <div class="hinttip hinttip0">Suggest a <strong>title</strong> or leave blank to generate it</div>
            <!-- PUSTO + data-template -->
            <div id="texttitle" class="info-section posAbs" data-template="tpl-texttitle">
              <div class="closeXcss" onclick="closeInfo('texttitle')"></div>
            </div>
          </div>

          <!-- Meta Title -->
          <div class="itemBoxInputDiv flexgap5">
            <div class="label txA_l">Meta Title:</div>
            <input name="meta_title" id="meta_title" class="formInput font12" type="text" value="" placeholder="e.g. LED lamp for living room – save & style">
            <div class="hinttip hinttip0">Suggest a <strong>meta title</strong> or leave blank to generate it</div>
          </div>

          <!-- Meta Description -->
          <div class="itemBoxInputDiv flexgap5">
            <div class="label txA_l">Meta Description:</div>
            <input name="meta_description" id="meta_description" class="formInput font12" type="text" value="" placeholder="e.g. LED lamp for living room – save & style">
            <div class="hinttip hinttip0">Suggest a <strong>meta description</strong> or leave blank to generate it</div>
          </div>
        </div>

        <!-- Features -->
        <div class="image-url-wrapper itemBoxInputDiv flexbasis47proc flexgap5 flexgrow1 posRel">
          <div class="label txA_l paddL21">Brief/Guidance:</div>
          <button type="button" class="bt_showmoreinfo" onclick="showinfo('txtfeatures')"></button>
          <textarea name="features" id="features" class="txtareaAI wWFA"></textarea>
          <div class="hinttip hinttip0">List features or selling points: <strong>UK Made, Waterproof</strong>. Here also write feedback if you want to correct anything.</div>
          <!-- PUSTO + data-template -->
          <div id="txtfeatures" class="info-section posAbs" data-template="tpl-txtfeatures">
            <div class="closeXcss" onclick="closeInfo('txtfeatures')"></div>
          </div>
        </div>
      </div>
    </div>

    <!-- IMAGE BOX -->
    <div class="itemBox flexbasis100proc">
      <div class="itemBoxHeadDiv posRel">Image Box
        <button type="button" id="aiGeneratePromptBtn" class="bt_addImgBox" onclick="addImageBlock()">Add ImgBox</button>
      </div>
      <div class="imageBlocksHolder">
       <div id="imageBlocksWrapper" class="imageBlocksWrapperAI"></div>
      </div>
    </div>

    <!-- FEEDBACK -->
    <div class="itemBox flexbasis100proc posRel dnn">
      <!-- PUSTO + data-template -->
      <div id="textfeedback" class="info-section posAbs" data-template="tpl-textfeedback">
        <div class="closeXcss" onclick="closeInfo('textfeedback')"></div>
      </div>
      <div class="itemBoxHeadDiv">
        <button type="button" class="bt_showmoreinfo right45pc" onclick="showinfo('textfeedback')"></button>
        Feedback
      </div>
      <div class="itemBoxInputDiv flexgap5">
        <textarea name="feedback" id="feedback" class="txtareaAI wWFA"></textarea>
      </div>
    </div>


  </div>
  <div class="flexbasis100proc aiModalFooter">
    <button type="button" id="aiGenerateTextBtn" class="btn" onclick="generateAITextFromModal()">Generate Text</button>
  </div> 
</div>


<!-- == JS (Twoje wywołania zachowane) == -->
<script>
$('#imageBlocksWrapper').sortable({
  items: '> .imagesWrapper',
  tolerance: 'pointer',
  placeholder: 'imagesWrapper-placeholder',
  forcePlaceholderSize: false,
  cancel: 'input,textarea,button,select,a,.imgpick-icon,.closeXcss',
  start: function(e, ui){
    ui.placeholder.height(ui.item.outerHeight());
    ui.item.addClass('dragging');
  },
  stop: function(e, ui){
    ui.item.removeClass('dragging');
  }
});

document.querySelectorAll('.wc-list div').forEach(function(el){
  el.addEventListener('click',function(){
    var inp=document.getElementById('word_count');
    if(inp){inp.value=el.dataset.val;}
  });
});

/* ŁADOWANIE INFO Z <template> TYLKO RAZ */
function showinfo(id){
  var box=document.getElementById(id);
  if(!box)return;
  if(!box.dataset.loaded){
    var tplId=box.getAttribute('data-template');
    var tpl=tplId?document.getElementById(tplId):null;
    if(tpl){
      box.insertAdjacentHTML('beforeend',tpl.innerHTML);
      box.dataset.loaded='1';
    }
  }
  document.querySelectorAll('.info-section.active').forEach(function(el){el.classList.remove('active');});
  box.classList.add('active');
}
function closeInfo(id){
  var el=document.getElementById(id);
  if(el){el.classList.remove('active');}
}
</script>

<!-- == TEMPLATES (wszystkie treści w jednym miejscu) == -->
<template id="tpl-articletype">
  <p><strong>Blog article</strong> – A longer, conversational piece intended for readers seeking information, stories, or opinions. Often structured with headings, subheadings, and engaging content to keep readers on the page. Suitable for SEO, thought leadership, and building audience trust. <i>Suggested word count: 800–1,200 words.</i></p>
  <p><strong>Product description</strong> – A short, persuasive text focused on explaining the features, benefits, and unique selling points of a specific product. Optimized to encourage purchases, highlight key specifications, and drive conversions. <i>Suggested word count: 100–300 words.</i></p>
  <p><strong>Ad text</strong> – A compact, high-impact promotional message designed to grab attention quickly. Used in advertising campaigns (social media, search ads, banners) and written with strong calls-to-action for maximum impact. <i>Suggested word count: 20–50 words.</i></p>
  <p><strong>Guide</strong> – An instructional or educational piece that walks the reader step-by-step through a process, skill, or topic. Structured for clarity, usefulness, and practical application. Ideal for detailed learning resources. <i>Suggested word count: 1,000–1,500 words.</i></p>
</template>

<template id="tpl-wordcount">
  <p><strong>Blog (800–1,200 words)</strong> – Enough space for a conversational, SEO-friendly article with headings, subheadings, and in-depth coverage. Ideal for building authority and keeping readers engaged.</p>
  <p><strong>Product description (100–300 words)</strong> – Concise yet persuasive, highlighting key features and benefits without overwhelming the reader. Optimized for quick decision-making.</p>
  <p><strong>Ad text (20–50 words)</strong> – Short, impactful copy for ads and promotions. Focused on grabbing attention and delivering a strong call-to-action.</p>
  <p><strong>Guide (1,000–1,500 words)</strong> – Detailed, instructional content covering a topic step-by-step. Allows room for clarity, examples, and practical application.</p>
</template>

<template id="tpl-textaudience">
  <p><strong>Individuals</strong> – Content tailored for personal use, self-improvement, lifestyle, or hobbies. Written in a relatable tone that speaks directly to a single reader’s needs and interests.</p>
  <p><strong>Businesses</strong> – Professional and results-oriented content addressing the needs of companies, organizations, or teams. Focused on efficiency, growth, and value delivery.</p>
  <p><strong>Specialists</strong> – Highly focused, in-depth content intended for readers with advanced knowledge in a specific field. Uses precise terminology and assumes prior understanding of the topic.</p>
  <p><strong>Everyone</strong> – Broad, inclusive content designed for a wide range of readers, using clear and accessible language without technical jargon.</p>
</template>

<template id="tpl-texttone">
  <p><strong>Professional</strong> – Formal and precise language, focusing on accuracy, credibility, and authority. Suitable for business communication, reports, or expert articles.</p>
  <p><strong>Casual</strong> – Friendly, relaxed, and conversational tone. Creates a sense of familiarity and approachability, ideal for blogs, social media, or personal storytelling.</p>
  <p><strong>Humorous</strong> – Lighthearted and entertaining tone, using wit, jokes, or playful language to engage and amuse readers while delivering the main message.</p>
  <p><strong>Marketing</strong> – Persuasive and energetic tone aimed at inspiring action. Uses emotional appeal, benefits-focused language, and strong calls-to-action to drive engagement or sales.</p>
</template>

<template id="tpl-texttitle">
  <p><strong>How to find inspiration and write effective titles:</strong></p>
  <ul class="ultip">
    <li><strong>Focus on the main benefit</strong> — Show the reader what they’ll gain, learn, or feel.<br><em>Example:</em> “Secure Your Mail in Style with Our Luxury Postboxes”</li>
    <li><strong>Trigger curiosity</strong> — Use questions, surprising facts, or unfinished ideas.<br><em>Example:</em> “What Makes This Postbox the Choice of Royal Estates?”</li>
    <li><strong>Include powerful keywords</strong> — Use words your audience searches for (luxury, secure, weatherproof, UK-made).<br><em>Example:</em> “UK-Made Postboxes with Timeless Craftsmanship”</li>
    <li><strong>Keep it concise and clear</strong> — Aim for 5–12 words.<br><em>Example:</em> “Elegant Postboxes Built for Generations”</li>
    <li><strong>Add emotional or sensory appeal</strong> — Words like “exclusive,” “heritage,” “handcrafted.”<br><em>Example:</em> “Heritage-Inspired Postboxes for the Discerning Homeowner”</li>
    <li><strong>Consider the format</strong> — Lists, how-to, or problem/solution titles.<br><em>Example:</em> “5 Ways a Luxury Postbox Elevates Your Home’s Entrance”</li>
    <li><strong>Match the tone</strong> — Align with your brand’s personality.<br><em>Example:</em> “Bold, British, and Built to Last — Meet Our Newest Postbox”</li>
    <li><strong>Highlight exclusivity</strong> — Suggest rarity or limited availability.<br><em>Example:</em> “Limited-Edition Brass Postboxes for Signature Homes”</li>
    <li><strong>Appeal to heritage</strong> — Link craftsmanship to history or tradition.<br><em>Example:</em> “A Century of Craft in Every Postbox”</li>
    <li><strong>Show lifestyle integration</strong> — Place the product in aspirational contexts.<br><em>Example:</em> “The Postbox That Completes Your Country Estate”</li>
    <li><strong>Promise long-term value</strong> — Focus on durability and timeless design.<br><em>Example:</em> “Built to Last: Postboxes That Stand the Test of Time”</li>
  </ul>
  <p>💡 <em>Think of a title as your content’s first impression — it should spark interest, promise value, and set the right expectations for the reader.</em></p>
</template>

<template id="tpl-txtfeatures">
  <p><strong>This field is your BRIEF</strong> — one place for product features <em>and</em> revision feedback. The clearer your guidance, the closer the output will be to your intent.</p>

  <p><strong>For a NEW text, include:</strong></p>
  <ul>
    <li><strong>Subject & scope</strong> — what this piece is about and where it will live (blog, product page, ad).</li>
    <li><strong>Main benefits</strong> — what the reader gains; what to emphasise vs. downplay.</li>
    <li><strong>Tone & audience</strong> — e.g., “elegant, heritage, UK homeowners”, “playful, Gen-Z”.</li>
    <li><strong>Key specs / proofs</strong> — materials, sizes, standards, warranty, awards.</li>
    <li><strong>CTA & outcome</strong> — what you want the reader to do or feel.</li>
    <li><strong>Structure (optional)</strong> — headings you want (H1/H2 bullets), lists, FAQs.</li>
  </ul>

  <p><strong>For a REVISION, write feedback like this:</strong></p>
  <ul>
    <li><strong>KEEP:</strong> what must stay (phrases, sections, voice elements).</li>
    <li><strong>CHANGE:</strong> what must be reworked (facts, order, clarity, claims).</li>
    <li><strong>ADD/REMOVE:</strong> missing points to include or fluff to cut.</li>
    <li><strong>TITLE:</strong> “keep as is” <em>or</em> “refresh (heritage vibe, ≤60 chars)”.</li>
    <li><strong>LENGTH:</strong> target word count or “shorter sentences / more bullets”.</li>
    <li><strong>TONE & AUDIENCE:</strong> sharpen or soften (“more premium, less hype”).</li>
    <li><strong>SEO:</strong> keywords to include; words to avoid; one clear CTA.</li>
    <li><strong>LINKS/IMAGES:</strong> if anchors are provided, use <em>exact</em> wording; don’t invent new anchors.</li>
  </ul>

  <p><strong>Examples</strong></p>
  <ul>
    <li><strong>NEW — BRIEF:</strong>
      <ul>
        <li><strong>Subject:</strong> Luxury wall-mounted postbox.</li>
        <li><strong>Benefits:</strong> weatherproof, UK-made, silent-close, anti-rust.</li>
        <li><strong>Tone/Audience:</strong> elegant, heritage; premium UK homeowners.</li>
        <li><strong>Structure:</strong> H1, 3 benefit sections, bullet specs, CTA to enquire.</li>
      </ul>
    </li>
    <li><strong>REVISION — BRIEF:</strong>
      <ul>
        <li><strong>KEEP:</strong> “UK-made” phrase and heritage feel.</li>
        <li><strong>CHANGE:</strong> open with problem/solution, not specs.</li>
        <li><strong>ADD:</strong> 2-year warranty mention, silent-close benefit earlier.</li>
        <li><strong>TITLE:</strong> refresh to heritage style (≤60 chars), no clickbait.</li>
        <li><strong>SEO:</strong> include “luxury postbox”, avoid “cheap”.</li>
      </ul>
    </li>
  </ul>

  <p>💡 <strong>Tips:</strong> Use explicit tags like <em>KEEP / CHANGE / ADD / REMOVE / TITLE / TONE / LENGTH / SEO</em>. Be concrete (“move silent-close to intro”, “replace ‘best’ with a measurable claim”). The model will follow exact anchors and order of images if provided above.</p>
</template>



<template id="tpl-textfeedback">
  <p><strong>How to give effective feedback for regeneration:</strong></p>
  <ul>
    <li><strong>Be specific</strong> — Instead of “make it better,” say “add more technical details about battery life” or “use a more playful tone.”</li>
    <li><strong>Point out gaps</strong> — Mention missing features, incorrect details, or sections that need expansion.</li>
    <li><strong>Highlight what works</strong> — Let the AI know which parts or phrases you want to keep so they remain in the next version.</li>
    <li><strong>Adjust emphasis</strong> — Ask for certain benefits to be placed earlier, repeated more, or made more prominent.</li>
    <li><strong>Control style</strong> — Request shorter sentences, more bullet points, or stronger calls-to-action.</li>
  </ul>
  <p>💡 <em>Good feedback is precise, actionable, and focused on the end goal — this ensures the regenerated text aligns exactly with your expectations.</em></p>
</template>
