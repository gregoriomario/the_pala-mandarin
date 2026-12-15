<?php

?>
<div id="custom-alert" class="custom-alert-overlay">
    <div class="custom-alert-box">
        <div class="custom-alert-icon">!</div>
        <p id="custom-alert-message">Message here</p>
        <button id="custom-alert-close">OK</button>
    </div>
</div>

<div class="tpr-booking">
  <div class="booking-bar">

    <!-- DATES -->
    <div class="bb-segment bb-dates" data-r="seg-dates">
      <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg></span>
      <span class="bb-label date-text">
        <span data-r="lbl-in" class="placeholder">Check-in</span>
        <span class="arrow">&rarr;</span>
        <span data-r="lbl-out" class="placeholder">Check-out</span>
      </span>
    </div>

    <!-- GUESTS -->
    <div class="bb-segment bb-guests" data-r="seg-guests">
      <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg></span>
      <span class="bb-label" data-r="guest-summary">1 Adults, 0 Children</span>
      <div class="guest-popup" data-r="guest-popup">
        <button class="gp-close" data-r="gp-close" aria-label="Close">&times;</button>
        <div data-r="rooms"></div>
        <button class="add-room" data-r="add-room">+ Add a room</button>
      </div>
    </div>

    <!-- VILLA NAME -->
    <div class="bb-segment bb-villa" data-r="seg-villa">
      <span class="icon"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg></span>
      <span class="bb-label" data-r="villa-label"><span class="placeholder">Villa Name</span></span>
      <span class="chevron"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg></span>
      <div class="villa-popup" data-r="villa-popup"></div>
    </div>

    <!-- SEARCH -->
    <button class="bb-search" data-r="search">Check Availability
      <span class="search-circle"><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg></span>
    </button>

    <!-- CALENDAR PANEL -->
    <div class="cal-panel" data-r="cal-panel">
      <button class="cal-close" data-r="cal-close" aria-label="Close">&times;</button>
      <button class="cal-arrow prev" data-r="cal-prev" aria-label="Previous"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg></button>
      <button class="cal-arrow next" data-r="cal-next" aria-label="Next"><svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg></button>
      <div class="cal-months">
        <div class="cal-month">
          <div class="cal-title" data-r="title-0"></div>
          <div class="cal-weekdays"><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span></div>
          <div class="cal-grid" data-r="grid-0"></div>
        </div>
        <div class="cal-month">
          <div class="cal-title" data-r="title-1"></div>
          <div class="cal-weekdays"><span>Mo</span><span>Tu</span><span>We</span><span>Th</span><span>Fr</span><span>Sa</span><span>Su</span></div>
          <div class="cal-grid" data-r="grid-1"></div>
        </div>
      </div>
    </div>
  </div>

  <div class="cal-backdrop" data-r="cal-backdrop"></div>

  <!-- ALERT (milik tiap widget) -->
  <div data-r="alert" class="tpr-alert-overlay">
  <div class="tpr-alert-box">
    <div class="tpr-alert-icon">!</div>
    <p class="tpr-alert-msg" data-r="alert-msg">Message here</p>
    <button class="tpr-alert-btn" data-r="alert-close">OK</button>
  </div>
</div>
</div>

<script>
(function () {
  /* ===================== KONFIGURASI ===================== */
  var RESORT_NAME = "The Pala Ubud Resort";
  var WA_PHONE    = "628113888565";
  var MAX_ROOMS   = 4;
  var WINDOW_DAYS = 365;                       // batas pemesanan ke depan (hari)
  var VILLAS      = [
  "Riverside Villa · Catur (1 Bedroom)",
  "Riverside Villa · Batur (Single Room)",
  "Riverside Villa · Batur (2 Bedrooms)",
  "Riverside Villa · Seraya (Single Room)",
  "Riverside Villa · Seraya (2 Bedrooms)",
  "Grand Villa · Sanghyang (5 Bedrooms)",
  "Grand Villa · Agung (5 Bedrooms)",
  "Exclusive Buyout (15 Bedrooms)"
];   // <-- ganti nama villa di sini
  var AVAILABILITY = {};                       // opsional: {'2026-07-04':'noarrival','2026-07-10':'minstay'}

  var MONTHS = ["JANUARY","FEBRUARY","MARCH","APRIL","MAY","JUNE","JULY","AUGUST","SEPTEMBER","OCTOBER","NOVEMBER","DECEMBER"];

  function initWidget(root) {
    if (root.dataset.init) return;
    root.dataset.init = "1";
    var $ = function (name) { return root.querySelector('[data-r="' + name + '"]'); };

    /* ALERT */
    var aOverlay = $('alert'), aMsg = $('alert-msg');
    function showAlert(t){ aMsg.textContent=t; aOverlay.classList.add('is-active'); document.body.style.overflow='hidden'; }
    $('alert-close').addEventListener('click', function(){ aOverlay.classList.remove('is-active'); document.body.style.overflow=''; });

    /* HELPER */
    function strip(d){ return new Date(d.getFullYear(), d.getMonth(), d.getDate()); }
    var today = strip(new Date());
    var maxDate = (function(){ var d=new Date(today); d.setDate(d.getDate()+WINDOW_DAYS); return d; })();
    function same(a,b){ return a && b && a.getTime()===b.getTime(); }
    function iso(d){ return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0'); }
    function fmt(d){ return d.toLocaleDateString('en-GB',{day:'numeric',month:'short',year:'numeric'}); }

    /* STATE */
    var checkIn=null, checkOut=null, selectedVilla="";
    var viewY=today.getFullYear(), viewM=today.getMonth();

    var seg=$('seg-dates'), panel=$('cal-panel'), backdrop=$('cal-backdrop');
    var prevBtn=$('cal-prev'), nextBtn=$('cal-next');
    var lblIn=$('lbl-in'), lblOut=$('lbl-out');

    var segG=$('seg-guests'), popup=$('guest-popup'), segV=$('seg-villa'), villaPopup=$('villa-popup');
    function refreshOpen(){
      root.classList.toggle('is-open', panel.classList.contains('open') || popup.classList.contains('open') || villaPopup.classList.contains('open'));
    }
    function announce(){ document.dispatchEvent(new CustomEvent('tpr-booking-open', { detail: root })); }
    document.addEventListener('tpr-booking-open', function(e){
      if (e.detail !== root) { closeCal(); closeGuests(); closeVilla(); }
    });
    function openCal(){ announce(); closeGuests(); closeVilla(); panel.classList.add('open'); backdrop.classList.add('open'); refreshOpen(); }
    function closeCal(){ panel.classList.remove('open'); backdrop.classList.remove('open'); refreshOpen(); }

    function renderMonth(idx,y,m){
      $('title-'+idx).textContent = MONTHS[m]+' '+y;
      var grid=$('grid-'+idx); grid.innerHTML='';
      var offset=(new Date(y,m,1).getDay()+6)%7;
      var days=new Date(y,m+1,0).getDate();
      var cells=[];
      for(var i=0;i<offset;i++){ var e=document.createElement('div'); e.className='cal-day empty'; grid.appendChild(e); cells.push(e); }
      for(var d=1; d<=days; d++){
        var date=new Date(y,m,d);
        var btn=document.createElement('button'); btn.type='button';
        var available = date>=today && date<=maxDate;
        btn.className='cal-day'+(date<today?' past':'');
        if(available){
          btn.classList.add('avl');
          if(checkIn && checkOut && date>checkIn && date<checkOut) btn.classList.add('rng');
          if(same(date,checkIn) || same(date,checkOut)) { btn.classList.add('rng'); btn.classList.add('end'); }
          var st=AVAILABILITY[iso(date)], dot='';
          if(st==='minstay') dot='<span class="dot minstay"></span>';
          if(st==='noarrival') dot='<span class="dot noarrival"></span>';
          btn.innerHTML='<span>'+d+'</span>'+dot;
          (function(dt){ btn.addEventListener('click', function(ev){ ev.stopPropagation(); pick(dt); }); })(date);
        } else { btn.innerHTML='<span>'+d+'</span>'; }
        grid.appendChild(btn); cells.push(btn);
      }
      for(var r=0; r<cells.length; r+=7){
        var row=cells.slice(r,r+7);
        roundEnds(row,'avl','avl-l','avl-r');
        roundEnds(row,'rng','rng-l','rng-r');
      }
    }
    function roundEnds(row,cls,lCls,rCls){
      var idxs=[]; for(var i=0;i<row.length;i++){ if(row[i].classList.contains(cls)) idxs.push(i); }
      if(!idxs.length) return;
      row[idxs[0]].classList.add(lCls);
      row[idxs[idxs.length-1]].classList.add(rCls);
    }
    function render(){
      var ny=viewY, nm=viewM+1; if(nm>11){nm=0;ny++;}
      renderMonth(0,viewY,viewM); renderMonth(1,ny,nm);
      prevBtn.disabled = (viewY===today.getFullYear() && viewM===today.getMonth());
    }
    function labels(){
      lblIn.textContent = checkIn?fmt(checkIn):'Check-in';
      lblIn.classList.toggle('placeholder', !checkIn);
      lblOut.textContent = checkOut?fmt(checkOut):'Check-out';
      lblOut.classList.toggle('placeholder', !checkOut);
    }
    function pick(date){
      if(!checkIn || (checkIn && checkOut)){ checkIn=date; checkOut=null; }
      else if(date>checkIn){ checkOut=date; setTimeout(closeCal,280); }
      else { checkIn=date; checkOut=null; }
      labels(); render();
    }
    prevBtn.addEventListener('click', function(e){ e.stopPropagation(); if(prevBtn.disabled)return; viewM--; if(viewM<0){viewM=11;viewY--;} render(); });
    nextBtn.addEventListener('click', function(e){ e.stopPropagation(); viewM++; if(viewM>11){viewM=0;viewY++;} render(); });
    $('cal-close').addEventListener('click', function(e){ e.stopPropagation(); closeCal(); });
    backdrop.addEventListener('click', closeCal);
    panel.addEventListener('click', function(e){ e.stopPropagation(); });
    seg.addEventListener('click', function(){ panel.classList.contains('open') ? closeCal() : openCal(); });
    render(); labels();

    /* POPUP TAMU */
    var rooms=[{adults:1,children:0}];
    var cont=$('rooms'), summary=$('guest-summary'), addBtn=$('add-room');
    function closeGuests(){ popup.classList.remove('open'); refreshOpen(); }
    function sumUp(){
      var a=0,c=0; rooms.forEach(function(r){a+=r.adults;c+=r.children;});
      var t=a+' Adults, '+c+' Children'; if(rooms.length>1) t+=' \u00B7 '+rooms.length+' Rooms';
      summary.textContent=t;
    }
    function renderRooms(){
      cont.innerHTML='';
      rooms.forEach(function(room,i){
        var b=document.createElement('div'); b.className='room-block';
        b.innerHTML=
          '<div class="room-head"><span>Room '+(i+1)+'</span>'+(rooms.length>1?'<button type="button" class="room-remove" data-rm="'+i+'">Remove</button>':'')+'</div>'+
          '<div class="counter-row"><span class="label">Adults</span><div class="stepper">'+
            '<button type="button" data-act="dec" data-type="adults" data-i="'+i+'"'+(room.adults<=1?' disabled':'')+'>&minus;</button>'+
            '<span class="value">'+room.adults+'</span>'+
            '<button type="button" data-act="inc" data-type="adults" data-i="'+i+'">+</button>'+
          '</div></div>'+
          '<div class="counter-row"><span class="label">Children</span><div class="stepper">'+
            '<button type="button" data-act="dec" data-type="children" data-i="'+i+'"'+(room.children<=0?' disabled':'')+'>&minus;</button>'+
            '<span class="value">'+room.children+'</span>'+
            '<button type="button" data-act="inc" data-type="children" data-i="'+i+'">+</button>'+
          '</div></div>';
        cont.appendChild(b);
      });
      addBtn.disabled = rooms.length>=MAX_ROOMS; sumUp();
    }
    popup.addEventListener('click', function(e){ e.stopPropagation(); });   // cegah +/- menutup popup
    segG.addEventListener('click', function(e){
      if(popup.contains(e.target))return;
      var willOpen = !popup.classList.contains('open');
      if(willOpen) announce();
      closeCal(); closeVilla();
      popup.classList.toggle('open', willOpen); refreshOpen();
    });
    $('gp-close').addEventListener('click', function(e){ e.stopPropagation(); closeGuests(); });
    document.addEventListener('click', function(e){ if(!segG.contains(e.target)) closeGuests(); });
    cont.addEventListener('click', function(e){
      var btn=e.target.closest('button'); if(!btn)return;
      if(btn.dataset.rm!==undefined){ rooms.splice(+btn.dataset.rm,1); renderRooms(); return; }
      var act=btn.dataset.act, type=btn.dataset.type, i=btn.dataset.i; if(!act)return;
      if(act==='inc') rooms[i][type]++;
      if(act==='dec') rooms[i][type]=Math.max(type==='adults'?1:0, rooms[i][type]-1);
      renderRooms();
    });
    addBtn.addEventListener('click', function(){ if(rooms.length<MAX_ROOMS){ rooms.push({adults:1,children:0}); renderRooms(); } });
    renderRooms();

    /* DROPDOWN VILLA */
    var villaLabel=$('villa-label');
    function closeVilla(){ villaPopup.classList.remove('open'); segV.classList.remove('open'); refreshOpen(); }
    function renderVillas(){
      villaPopup.innerHTML='';
      VILLAS.forEach(function(v){
        var b=document.createElement('button'); b.type='button';
        b.className='villa-opt'+(v===selectedVilla?' selected':'');
        b.textContent=v;
        b.addEventListener('click', function(e){
          e.stopPropagation();
          selectedVilla=v;
          villaLabel.innerHTML=''; var sp=document.createElement('span'); sp.textContent=v; villaLabel.appendChild(sp);
          renderVillas(); closeVilla();
        });
        villaPopup.appendChild(b);
      });
    }
    villaPopup.addEventListener('click', function(e){ e.stopPropagation(); });
    segV.addEventListener('click', function(e){
      if(villaPopup.contains(e.target))return;
      var willOpen = !villaPopup.classList.contains('open');
      if(willOpen) announce();
      closeCal(); closeGuests();
      villaPopup.classList.toggle('open', willOpen);
      segV.classList.toggle('open', willOpen); refreshOpen();
    });
    document.addEventListener('click', function(e){ if(!segV.contains(e.target)) closeVilla(); });
    renderVillas();

    /* SEARCH -> WHATSAPP */
    $('search').addEventListener('click', function(){
      if(!checkIn)       return showAlert("Please select your check-in date first!");
      if(!checkOut)      return showAlert("Please select your check-out date first!");
      if(!selectedVilla) return showAlert("Please select your Villa first!");
      var a=0,c=0; rooms.forEach(function(r){a+=r.adults;c+=r.children;});
      var msg="Hello "+RESORT_NAME+", I'd like to check availability:\n\n"
        +"Villa: "+selectedVilla+"\n"
        +"Check-in: "+fmt(checkIn)+"\nCheck-out: "+fmt(checkOut)+"\n"
        +"Rooms: "+rooms.length+"\nGuests: "+a+" Adults, "+c+" Children";
      window.open("https://api.whatsapp.com/send?phone="+WA_PHONE+"&text="+encodeURIComponent(msg), "_blank");
    });
  }

  function initAll(){
    var roots = document.querySelectorAll('.tpr-booking');
    for (var i=0; i<roots.length; i++) initWidget(roots[i]);
  }
  if (document.readyState==='loading') document.addEventListener('DOMContentLoaded', initAll);
  else initAll();
})();
</script>
