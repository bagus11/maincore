(function () {
  'use strict'

  /* The opening screen leaves after a second and a half; the hero starts as it goes. */
  var splash = document.querySelector('.splash')
  var ready = function () { document.documentElement.classList.add('is-ready') }
  if (splash && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    window.setTimeout(ready, Math.max(0, 1450 - window.performance.now()))
    window.setTimeout(function () { splash.remove() }, 2600)
  } else ready()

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
  var hidden = document.querySelectorAll('.reveal, .stagger, [data-net]')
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

  // The systems map: pointing at a system shows it in the hub. Until someone does, it goes round by itself.
  var net = document.querySelector('[data-net]')
  if (net) {
    var parts = net.querySelectorAll('[data-i]')
    var nodes = net.querySelectorAll('.net-node')
    var current = 0
    var show = function (index) {
      current = index
      net.style.setProperty('--at', index)
      parts.forEach(function (part) { part.classList.toggle('is-active', Number(part.getAttribute('data-i')) === index) })
    }
    var turning = null
    var stop = function () { if (turning) { window.clearInterval(turning); turning = null } }
    var touch = window.matchMedia('(hover: none)').matches
    nodes.forEach(function (node) {
      var index = Number(node.getAttribute('data-i'))
      node.addEventListener('pointerenter', function () { stop(); show(index) })
      node.addEventListener('focus', function () { stop(); show(index) })
      // Without a pointer to hover with, the first tap shows the system and the second opens it.
      node.addEventListener('click', function (event) {
        if (touch && current !== index) { event.preventDefault(); stop(); show(index) }
        else stop()
      })
    })
    // While the map is held on screen, scrolling walks through the systems one by one; the page
    // moves on after the last.
    var track = document.querySelector('[data-net-track]')
    var pin = track && track.querySelector('.net-pin')
    if (track && pin && nodes.length > 1) {
      var stepping = false
      var step = function () {
        stepping = false
        if (window.getComputedStyle(pin).position !== 'sticky') return
        var room = track.offsetHeight - pin.offsetHeight
        if (room <= 0) return
        var top = parseFloat(window.getComputedStyle(pin).top) || 0
        var done = (top - track.getBoundingClientRect().top) / room
        var index = Math.max(0, Math.min(nodes.length - 1, Math.floor(done * nodes.length)))
        if (index !== current) show(index)
      }
      window.addEventListener('scroll', function () { if (!stepping) { stepping = true; window.requestAnimationFrame(step) } }, { passive: true })
      window.addEventListener('resize', step)
      step()
    }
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
