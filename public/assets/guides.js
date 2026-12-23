(() => {
  const root = document.querySelector('.manual');
  const query = root.querySelector('#guide-query');
  const jump = root.querySelector('#guide-jump');
  const status = root.querySelector('#guide-result');
  const chapters = [...root.querySelectorAll('.chapter')].map(section => ({
    section,
    title: section.querySelector('h2').textContent.toLowerCase(),
    link: root.querySelector('.guide-toc a[href="#'+section.id+'"]'),
    option: jump.querySelector('[value="'+section.id+'"]'),
    topics: [...section.querySelectorAll('article')].map(node => ({
      node, text: node.textContent.toLowerCase().replace(/\s+/g,' ')
    }))
  }));
  root.querySelector('.guide-search').hidden = false;
  jump.parentElement.hidden = false;

  function track() {
    const shown = chapters.filter(c => !c.section.hidden);
    const current = shown.filter(c => c.section.getBoundingClientRect().top <= 125).pop() || shown[0];
    chapters.forEach(c => {
      if(c===current) c.link.setAttribute('aria-current','location');
      else c.link.removeAttribute('aria-current');
    });
  }

  function filter() {
    const terms = query.value.toLowerCase().trim().split(/\s+/).filter(Boolean);
    let count = 0;
    for (const c of chapters) {
      let matched = 0;
      for (const topic of c.topics) {
        topic.node.hidden = !terms.every(term => c.title.includes(term) || topic.text.includes(term));
        if (!topic.node.hidden) matched++;
      }
      count += matched;
      c.section.hidden = c.link.hidden = c.option.hidden = !matched;
      c.option.disabled = !matched;
    }
    jump.value = '';
    status.textContent = !terms.length ? '' : count ?
      status.dataset.match+' · '+count : status.dataset.empty;
    track();
  }

  function go(id) {
    const target = document.getElementById(id);
    if(!target || !root.contains(target)) return;
    if(target.hidden) { query.value=''; filter(); }
    if (location.hash !== '#'+id) history.pushState(null,'','#'+id);
    target.scrollIntoView({block:'start'});
    if(target!==root) target.focus({preventScroll:true});
    jump.value='';
    track();
  }
  query.addEventListener('input',filter);
  root.querySelector('#guide-reset').addEventListener('click',()=>{
    query.value=''; filter(); query.focus();
  });
  root.addEventListener('click',event=>{
    const a=event.target.closest('a[href^="#"]');
    if(!a || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
    event.preventDefault();
    if(a.closest('article') && query.value){query.value='';filter();}
    go(a.hash.slice(1));
  });
  jump.addEventListener('change',()=>go(jump.value));
  window.addEventListener('hashchange',()=>go(location.hash.slice(1)));
  window.addEventListener('scroll',track,{passive:true});
  filter();
})();