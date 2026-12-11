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

  /* Reveal on scroll */
  var hidden = document.querySelectorAll('.reveal')
  if ('IntersectionObserver' in window) {
    var observer = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (!entry.isIntersecting) return
        entry.target.classList.add('is-in')
        observer.unobserve(entry.target)
      })
    }, { rootMargin: '0px 0px -8% 0px' })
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

  // Depth while scrolling: the hero's layers drift apart as it is left behind, and in each section
  // the heading trails the scroll while the content runs slightly ahead of it.
  var calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches
  var hero = document.querySelector('.hero')
  var layers = []
  if (!calm) {
    document.querySelectorAll('.section .sec-head, .section .split-lead').forEach(function (el) { layers.push([el, 26]) })
    document.querySelectorAll('.section .sys-list, .section .split-body, .section .cells, .section .quotes').forEach(function (el) {
      if (!el.classList.contains('split-body') && el.closest('.split-body')) return
      layers.push([el, -12])
    })
    layers.forEach(function (layer) { layer[0].setAttribute('data-depth', '') })

    var queued = false
    var drift = function () {
      queued = false
      var view = window.innerHeight
      if (hero) {
        var past = Math.min(Math.max(window.scrollY / Math.max(hero.offsetHeight, 1), 0), 1)
        hero.style.setProperty('--hp', past.toFixed(3))
      }
      var wide = window.innerWidth >= 1024
      layers.forEach(function (layer) {
        var el = layer[0]
        if (!wide) { el.style.translate = ''; return }
        var box = el.getBoundingClientRect()
        var now = parseFloat(el.dataset.shift || '0')
        if (box.bottom - now < -200 || box.top - now > view + 200) return
        // -1 when the element's middle is one screen above the centre, 1 when one screen below.
        var offset = (box.top - now + box.height / 2 - view / 2) / view
        var shift = Math.max(-1, Math.min(1, offset)) * layer[1]
        el.dataset.shift = shift.toFixed(1)
        el.style.translate = '0 ' + shift.toFixed(1) + 'px'
      })
    }
    var ask = function () { if (!queued) { queued = true; window.requestAnimationFrame(drift) } }
    window.addEventListener('scroll', ask, { passive: true })
    window.addEventListener('resize', ask)
    drift()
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
