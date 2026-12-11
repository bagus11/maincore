(function () {
  'use strict'

  /* Mobile menu */
  var nav = document.getElementById('nav')
  var navButton = document.querySelector('[data-nav-toggle]')

  function setMenu(open) {
    nav.classList.toggle('is-open', open)
    navButton.setAttribute('aria-expanded', String(open))
    navButton.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu')
  }

  if (nav && navButton) {
    navButton.addEventListener('click', function () { setMenu(!nav.classList.contains('is-open')) })
    nav.addEventListener('click', function (event) { if (event.target.closest('a')) setMenu(false) })
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape') setMenu(false) })
  }

  /* The menu marks the section that is under the header line. */
  var links = Array.prototype.slice.call(document.querySelectorAll('#nav a[href^="#"]'))
  var targets = links.map(function (link) { return document.querySelector(link.getAttribute('href')) })

  function markActive() {
    var line = window.scrollY + 160
    var current = -1
    targets.forEach(function (section, index) {
      if (section && section.offsetTop <= line) current = index
    })
    // At the very bottom the last section may be too short to reach the line.
    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 2) current = links.length - 1
    links.forEach(function (link, index) {
      var on = index === current
      link.classList.toggle('active', on)
      if (on) link.setAttribute('aria-current', 'true')
      else link.removeAttribute('aria-current')
    })
  }

  window.addEventListener('scroll', markActive, { passive: true })
  window.addEventListener('resize', markActive)
  markActive()

  /* Things that come into place when scrolled to. Children of .stagger follow one another. */
  document.querySelectorAll('.stagger').forEach(function (group) {
    Array.prototype.forEach.call(group.children, function (child, index) { child.style.setProperty('--i', index) })
  })
  var hidden = document.querySelectorAll('.reveal, .stagger')
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return
        entry.target.classList.add('is-in')
        observer.unobserve(entry.target)
      })
    }, { rootMargin: '0px 0px -12% 0px' })
    hidden.forEach(function (el) { observer.observe(el) })
  } else {
    hidden.forEach(function (el) { el.classList.add('is-in') })
  }

  /* Forms post in the background. The server answers "OK" when the message went out;
     anything else is shown as the reason it did not. */
  document.querySelectorAll('form[data-ajax]').forEach(function (form) {
    var status = form.querySelector('.form-status') || form.parentNode.querySelector('.form-status')
    var button = form.querySelector('[type="submit"]')

    function say(text, state) {
      if (!status) return
      status.textContent = text
      status.classList.toggle('is-ok', state === 'ok')
      status.classList.toggle('is-error', state === 'error')
    }

    form.addEventListener('submit', function (event) {
      event.preventDefault()
      if (button.disabled) return
      button.disabled = true
      say('Mengirim…')
      fetch(form.action, { method: 'POST', body: new FormData(form), headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(function (response) {
          if (!response.ok) throw new Error(response.status + ' ' + response.statusText)
          return response.text()
        })
        .then(function (text) {
          if (text.trim() !== 'OK') throw new Error(text.trim() || 'Server tidak memberi jawaban.')
          say(form.getAttribute('data-sent'), 'ok')
          form.reset()
        })
        .catch(function (error) {
          say('Gagal mengirim: ' + error.message, 'error')
        })
        .finally(function () {
          button.disabled = false
        })
    })
  })

  // The line that runs down the page: a section's node lights up once the section reaches mid-screen.
  var sections = document.querySelectorAll('.section')
  if (sections.length) {
    var waiting = false
    var light = function () {
      waiting = false
      var middle = window.innerHeight * 0.55
      sections.forEach(function (section) { section.classList.toggle('is-on', section.getBoundingClientRect().top < middle) })
    }
    window.addEventListener('scroll', function () { if (!waiting) { waiting = true; window.requestAnimationFrame(light) } }, { passive: true })
    light()
  }

  // The systems console: pointing at a system shows it on the right, typing narrows the list,
  // the arrow keys move through it and Enter opens the one that is lit.
  var board = document.querySelector('[data-console]')
  if (board) {
    var rows = Array.prototype.slice.call(board.querySelectorAll('.console-list li'))
    var panels = board.querySelectorAll('.console-panel')
    var search = board.querySelector('[data-console-search]')
    var none = board.querySelector('.console-none')
    var link = function (row) { return row.querySelector('.console-item') }
    var open = function () { return rows.filter(function (row) { return !row.hidden }) }

    var pick = function (row) {
      var index = row ? link(row).getAttribute('data-i') : null
      rows.forEach(function (other) { link(other).classList.toggle('is-active', other === row) })
      panels.forEach(function (panel) { panel.classList.toggle('is-active', panel.getAttribute('data-i') === index) })
    }
    var lit = function () { return open().filter(function (row) { return link(row).classList.contains('is-active') })[0] }

    rows.forEach(function (row) {
      link(row).addEventListener('pointerenter', function () { pick(row) })
      link(row).addEventListener('focus', function () { pick(row) })
    })

    search.addEventListener('input', function () {
      var words = search.value.toLowerCase().trim().split(/\s+/)
      rows.forEach(function (row) {
        var text = row.getAttribute('data-text')
        row.hidden = !words.every(function (word) { return text.indexOf(word) !== -1 })
      })
      var left = open()
      none.hidden = left.length > 0
      pick(lit() || left[0] || null)
    })

    board.addEventListener('keydown', function (event) {
      var left = open()
      if (!left.length) return
      var at = left.indexOf(lit())
      if (event.key === 'ArrowDown' || event.key === 'ArrowUp') {
        event.preventDefault()
        var next = left[(at + (event.key === 'ArrowDown' ? 1 : -1) + left.length) % left.length]
        pick(next)
        if (document.activeElement !== search) link(next).focus()
        else link(next).scrollIntoView({ block: 'nearest' })
      } else if (event.key === 'Enter' && document.activeElement === search && at !== -1) {
        event.preventDefault()
        link(left[at]).click()
      }
    })
  }
  // Service status, written every few seconds by the host's monitor. Shown only when it can be read.
  var statusList = document.querySelector('[data-status]')
  if (statusList && window.fetch) {
    var readStatus = function () {
      fetch(statusList.getAttribute('data-status'), { cache: 'no-store' })
        .then(function (response) {
          if (!response.ok) throw new Error(response.status)
          return response.json()
        })
        .then(function (data) {
          var shown = 0
          statusList.querySelectorAll('[data-status-key]').forEach(function (item) {
            var value = data[item.getAttribute('data-status-key')]
            var lamp = item.querySelector('.lamp')
            item.hidden = value !== 'online' && value !== 'offline'
            if (item.hidden) return
            shown++
            lamp.classList.toggle('is-on', value === 'online')
            lamp.classList.toggle('is-off', value === 'offline')
            item.title = value === 'online' ? 'Online' : 'Offline'
          })
          var time = statusList.querySelector('[data-status-time]')
          var clock = /(\d{2}:\d{2}):\d{2}$/.exec(String(data.updated || ''))
          if (time) time.textContent = clock ? 'cek ' + clock[1] : ''
          statusList.hidden = shown === 0
        })
        .catch(function () { statusList.hidden = true })
    }
    readStatus()
    window.setInterval(readStatus, 30000)
  }
})()
