<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Six States LLC – Hero & Booking Form</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            primary:    '#1e3a5f',
            secondary:  '#0ea5e9',
            accent:     '#eff6ff',
            foreground: '#1e293b',
            border:     '#e2e8f0',
          }
        }
      }
    }
  </script>
  <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="bg-gray-100 ">

<!-- ==============================================================
     HERO SECTION
============================================================== -->
<section
  class="relative pt-24 pb-16 lg:pt-32 lg:pb-32 overflow-hidden min-h-screen"
  id="quote"
  x-data="{
    currentImage: 0,
    images: [
      'https://images.unsplash.com/photo-1558618666-fcd25c85cd64?w=1600&q=80',
      'https://images.unsplash.com/photo-1600585152220-90363fe7e115?w=1600&q=80',
      'https://images.unsplash.com/photo-1505843513577-22bb7d21e455?w=1600&q=80'
    ],
    init() { setInterval(() => { this.currentImage = (this.currentImage + 1) % this.images.length; }, 5000); }
  }"
  x-init="init()"
>
  <!-- Sliding Background Images -->
  <template x-for="(img, index) in images" :key="index">
    <div class="absolute inset-0 z-0 transition-opacity duration-1000 ease-in-out"
         :class="index === currentImage ? 'opacity-100' : 'opacity-0'">
      <div class="absolute inset-0 bg-black/40 z-10"></div>
      <img :src="img" :alt="'Moving scene ' + (index + 1)" class="w-full h-full object-cover" />
    </div>
  </template>

  <div class="container mx-auto px-4 relative z-20">

    <!-- Hero Text -->
    <div class="text-center text-white space-y-6 mb-12">
      <div class="inline-flex items-center px-3 py-1 rounded-full bg-white/20 backdrop-blur-sm text-white border border-white/30 text-sm font-medium">
        <span class="flex h-2 w-2 rounded-full bg-secondary mr-2 animate-pulse"></span>
        Reliable Interstate Moving
      </div>
      <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold tracking-tight leading-tight drop-shadow-md">
        Moving Across <br class="hidden lg:block" />
        <span class="text-secondary drop-shadow-md">New England</span> Made Simple
      </h1>
      <p class="text-xl text-white/90 max-w-2xl mx-auto drop-shadow-sm">
        Professional interstate moving for people, luggage, and household goods.
        Safe, reliable, and on-time transport across all six states.
      </p>
      <div class="flex items-center justify-center gap-8 text-sm text-white/80 flex-wrap">
        <div class="flex items-center gap-2">
          <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M1 3h13v13H1zM14 8h4l3 3v5h-7V8z"/>
            <circle cx="5.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/>
          </svg>
          <span class="font-medium">Interstate Transport</span>
        </div>
        <div class="flex items-center gap-2">
          <div class="h-5 w-5 rounded-full bg-green-500/20 flex items-center justify-center text-green-400 font-bold border border-green-500/30 text-xs">✓</div>
          <span class="font-medium">Fully Insured</span>
        </div>
      </div>
    </div>

    <div
      class="w-full max-w-3xl mx-auto mb-20"
      x-data="{
        /* ── formData mirrors BookingFormData ── */
        formData: {
          serviceType: '',
          termsAccepted: false,
          paymentMethod: '',
          referralSource: '',
          customerInfo: {
            fullName: '', email: '', phone: '',
            customerType: 'individual', companyName: ''
          },
          locations: {
            pickup: {
              formattedAddress: '', aptSuiteUnit: '', buildingType: '',
              accessNotes: '', city: '', stateCode: '', stateName: '', zipCode: ''
            },
            delivery: {
              formattedAddress: '', aptSuiteUnit: '', buildingType: '',
              accessNotes: '', city: '', stateCode: '', stateName: '', zipCode: ''
            },
            pickupDate: '', pickupTime: '',
            deliveryDate: '', deliveryTime: '',
            distanceMiles: null
          },
          movingDetails:      { items: '', weight: '', notes: '' },
          residentialDetails: { bedrooms: '', floor: '', elevator: false, notes: '' },
          commercialDetails:  { officeSize: '', equipment: '', notes: '' },
          luggageDetails:     { pieces: '', weight: '', notes: '' },
          cargoDetails:       { description: '', weight: '', dimensions: '', notes: '' },
        },

        currentStep: 0,
        isSubmitting: false,
        submitted: false,
        toast: { show: false, title: '', description: '', variant: 'default' },

        /* SERVICE_TYPE_LABELS */
        serviceTypeLabels: {
          interstate_moving:      'Interstate Moving',
          residential_relocation: 'Residential Relocation',
          commercial_relocation:  'Commercial Relocation',
          luggage:                'Luggage',
          cargo:                  'Cargo / Freight',
        },

        /* SERVICE_TAB_LABELS */
        serviceTabLabels: {
          interstate_moving:      'Moving Details',
          residential_relocation: 'Residential',
          commercial_relocation:  'Commercial',
          luggage:                'Luggage',
          cargo:                  'Cargo / Freight',
        },

        serviceTypes: [
          { value: 'interstate_moving',      label: 'Interstate Moving',      icon: 'truck'    },
          { value: 'residential_relocation', label: 'Residential Relocation', icon: 'home'     },
          { value: 'commercial_relocation',  label: 'Commercial Relocation',  icon: 'building' },
          { value: 'luggage',                label: 'Luggage',                icon: 'bag'      },
          { value: 'cargo',                  label: 'Cargo / Freight',        icon: 'box'      },
        ],

        /* steps mirrors React — includes service_details with per-service label */
        get steps() {
          if (!this.formData.serviceType) return [];
          return [
            { key: 'customer',        label: 'Customer'   },
            { key: 'locations',       label: 'Locations'  },
            { key: 'schedule',        label: 'Schedule'   },
            { key: 'service_details', label: this.serviceTabLabels[this.formData.serviceType] },
            { key: 'review',          label: 'Review'     },
          ];
        },
        get canNext() { return this.currentStep < this.steps.length - 1; },
        get canPrev() { return this.currentStep > 0; },
        get currentStepKey() { return this.steps[this.currentStep]?.key ?? ''; },

        goNext() { if (this.canNext) this.currentStep++; },
        goPrev() { if (this.canPrev) this.currentStep--; },

        /* mirrors onChange in ServiceTypeStep + setCurrentStep(0) */
        selectService(type) {
          this.formData.serviceType = type;
          this.currentStep = 0;
        },

        showToast(title, description = '', variant = 'default') {
          this.toast = { show: true, title, description, variant };
          setTimeout(() => { this.toast.show = false; }, 3500);
        },

        /* mirrors React validateForm exactly */
        validateForm() {
          if (!this.formData.termsAccepted) {
            this.showToast('Please accept the Terms & Conditions', '', 'destructive');
            return false;
          }
          const ci = this.formData.customerInfo;
          if (!ci.fullName || !ci.email || !ci.phone) {
            this.showToast('Please fill in all required customer fields', '', 'destructive');
            this.currentStep = 0;
            return false;
          }
          if (!this.formData.locations.pickup.formattedAddress ||
              !this.formData.locations.delivery.formattedAddress) {
            this.showToast('Please provide pickup and delivery addresses', '', 'destructive');
            this.currentStep = 1;
            return false;
          }
          return true;
        },

        /* mirrors handleSubmit */
        handleSubmit() {
          if (!this.validateForm()) return;
          this.isSubmitting = true;
          setTimeout(() => {
            this.isSubmitting = false;
            this.submitted = true;
            this.showToast('Quote Request Submitted!', 'We\'ll contact you within 24 hours.');
          }, 1500);
        },

        /* mirrors handleWhatsApp + buildWhatsAppMessage */
        handleWhatsApp() {
          if (!this.validateForm()) return;
          const d  = this.formData;
          const ci = d.customerInfo;
          const p  = d.locations.pickup;
          const dl = d.locations.delivery;
          const loc = d.locations;
          const lines = [
            '\u{1F4E6} *New Quote Request \u2014 Six States LLC*',
            '',
            `*Service:* ${d.serviceType ? this.serviceTypeLabels[d.serviceType] : 'N/A'}`,
            '',
            '*\u2014 Customer \u2014*',
            `Name: ${ci.fullName || '\u2014'}`,
            `Type: ${ci.customerType}`,
            `Email: ${ci.email || '\u2014'}`,
            `Phone: ${ci.phone || '\u2014'}`,
            ...(ci.companyName ? [`Company: ${ci.companyName}`] : []),
            '',
            '*\u2014 Pickup \u2014*',
            `Address: ${p.formattedAddress || 'Not set'}`,
            ...(p.stateCode    ? [`State: ${p.stateName} (${p.stateCode})`] : []),
            ...(p.city         ? [`City: ${p.city}`]         : []),
            ...(p.zipCode      ? [`ZIP: ${p.zipCode}`]       : []),
            ...(p.aptSuiteUnit ? [`Unit: ${p.aptSuiteUnit}`] : []),
            ...(p.buildingType ? [`Building: ${p.buildingType}`] : []),
            ...(p.accessNotes  ? [`Access: ${p.accessNotes}`]   : []),
            '',
            '*\u2014 Delivery \u2014*',
            `Address: ${dl.formattedAddress || 'Not set'}`,
            ...(dl.stateCode    ? [`State: ${dl.stateName} (${dl.stateCode})`] : []),
            ...(dl.city         ? [`City: ${dl.city}`]         : []),
            ...(dl.zipCode      ? [`ZIP: ${dl.zipCode}`]       : []),
            ...(dl.aptSuiteUnit ? [`Unit: ${dl.aptSuiteUnit}`] : []),
            ...(dl.buildingType ? [`Building: ${dl.buildingType}`] : []),
            ...(dl.accessNotes  ? [`Access: ${dl.accessNotes}`]   : []),
            '',
            '*\u2014 Schedule \u2014*',
            (`Pickup: ${loc.pickupDate || '\u2014'} ${loc.pickupTime || ''}`).trim(),
            (`Delivery: ${loc.deliveryDate || '\u2014'} ${loc.deliveryTime || ''}`).trim(),
            ...(loc.distanceMiles !== null ? [`Distance: ${loc.distanceMiles} miles`] : []),
            '',
            ...(d.paymentMethod  ? [`*Payment:* ${d.paymentMethod}`]  : []),
            ...(d.referralSource ? [`*Referral:* ${d.referralSource}`] : []),
          ];
          window.open('https://wa.me/17082693689?text=' + encodeURIComponent(lines.join('\n')), '_blank');
          this.showToast('Opening WhatsApp\u2026', 'Your quote details are ready to send.');
        },

        /* reset mirrors setSubmitted(false) + setFormData(initialFormData) + setCurrentStep(0) */
        reset() {
          this.submitted = false;
          this.currentStep = 0;
          this.formData.serviceType = '';
          this.formData.termsAccepted = false;
          this.formData.paymentMethod = '';
          this.formData.referralSource = '';
          this.formData.customerInfo = { fullName:'', email:'', phone:'', customerType:'individual', companyName:'' };
          this.formData.locations.pickup   = { formattedAddress:'', aptSuiteUnit:'', buildingType:'', accessNotes:'', city:'', stateCode:'', stateName:'', zipCode:'' };
          this.formData.locations.delivery = { formattedAddress:'', aptSuiteUnit:'', buildingType:'', accessNotes:'', city:'', stateCode:'', stateName:'', zipCode:'' };
          this.formData.locations.pickupDate = '';
          this.formData.locations.pickupTime = '';
          this.formData.locations.deliveryDate = '';
          this.formData.locations.deliveryTime = '';
          this.formData.locations.distanceMiles = null;
        },
      }"
    >

      <!-- Toast -->
      <div
        x-show="toast.show" x-cloak
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-end="opacity-0"
        :class="toast.variant === 'destructive' ? 'bg-red-600 border-red-500' : 'bg-gray-900 border-gray-700'"
        class="fixed top-4 right-4 z-[100] flex items-start gap-3 px-4 py-3 rounded-lg border shadow-xl text-white max-w-xs"
      >
        <div>
          <p class="text-sm font-semibold" x-text="toast.title"></p>
          <p class="text-xs text-white/70 mt-0.5" x-show="toast.description" x-text="toast.description"></p>
        </div>
        <button @click="toast.show=false" class="ml-auto text-white/60 hover:text-white text-lg leading-none">&times;</button>
      </div>

      <!-- ── Submitted / Success state ── -->
      <div x-show="submitted" x-cloak
           class="w-full max-w-3xl mx-auto bg-primary/95 backdrop-blur-md rounded-xl shadow-2xl p-8 border border-white/10 text-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-16 h-16 text-green-400 mx-auto mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
        </svg>
        <h3 class="text-2xl font-bold text-white mb-2">Request Submitted!</h3>
        <p class="text-white/70 mb-6">Thank you for your interest. Our team will review your request and get back to you within 24 hours.</p>
        <div class="space-y-2 text-white/80 text-sm mb-6">
          <p>📞 (555) 123-4567</p>
          <p>✉️ info@sixstates.com</p>
        </div>
        <button @click="reset()"
          class="px-5 py-2 border border-white/30 text-white rounded-md hover:bg-white/10 transition-colors text-sm font-medium">
          Submit Another Request
        </button>
      </div>

      <!-- ── Main form (when not submitted) ── -->
      <div x-show="!submitted" x-cloak>

        <!-- ① Service Type Selector -->
        <div class="bg-primary/95 backdrop-blur-md rounded-xl shadow-2xl p-6 border border-white/10 mb-4">
          <div class="text-center mb-5">
            <h3 class="text-2xl font-bold text-white mb-1">Request a Quote</h3>
            <p class="text-white/60 text-sm">Complete the form below for a personalized quote.</p>
          </div>

          <!-- Select2-style dropdown -->
          <div class="relative"
               x-data="{ open: false }"
               @click.outside="open = false">

            <!-- Trigger button -->
            <button
              type="button"
              @click="open = !open"
              class="w-full flex items-center z-10 justify-between gap-3 px-4 py-3 bg-white/10 border border-white/20 rounded-lg text-sm font-medium transition-all hover:bg-white/15 focus:outline-none focus:ring-2 focus:ring-secondary/50"
              :class="formData.serviceType ? 'text-white border-secondary/60' : 'text-white/50'"
            >
              <span class="flex items-center gap-3">
                <template x-if="formData.serviceType === 'interstate_moving'">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M1 3h13v13H1zM14 8h4l3 3v5h-7V8z"/>
                    <circle cx="5.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/>
                  </svg>
                </template>
                <template x-if="formData.serviceType === 'residential_relocation'">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12L12 3l9 9"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                  </svg>
                </template>
                <template x-if="formData.serviceType === 'commercial_relocation'">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="3" y="3" width="18" height="18" rx="1"/>
                    <path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                  </svg>
                </template>
                <template x-if="formData.serviceType === 'luggage'">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <rect x="6" y="7" width="12" height="13" rx="1"/>
                    <path stroke-linecap="round" d="M9 7V5a2 2 0 0 1 4 0v2"/>
                    <circle cx="8" cy="21" r="1"/><circle cx="16" cy="21" r="1"/>
                  </svg>
                </template>
                <template x-if="formData.serviceType === 'cargo'">
                  <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-secondary flex-shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                    <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                    <line x1="12" y1="22.08" x2="12" y2="12"/>
                  </svg>
                </template>
                <span x-text="formData.serviceType ? serviceTypeLabels[formData.serviceType] : 'Select a service type…'"></span>
              </span>
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-white/50 flex-shrink-0 transition-transform duration-200"
                   :class="open ? 'rotate-180' : ''"
                   fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
              </svg>
            </button>

            <!-- Dropdown options -->
            <div
              x-show="open"
              x-transition:enter="transition ease-out duration-150"
              x-transition:enter-start="opacity-0 -translate-y-1"
              x-transition:enter-end="opacity-100 translate-y-0"
              x-transition:leave="transition ease-in duration-100"
              x-transition:leave-start="opacity-100 translate-y-0"
              x-transition:leave-end="opacity-0 -translate-y-1"
              class="absolute top-full left-0 right-0 mt-1 bg-[#0f2744] border border-white/20 rounded-lg shadow-2xl z-50 overflow-hidden"
              style="display:none;"
            >
              <template x-for="svc in serviceTypes" :key="svc.value">
                <button
                  type="button"
                  @click="selectService(svc.value); open = false"
                  class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-left transition-colors hover:bg-secondary/20 border-b border-white/5 last:border-0"
                  :class="formData.serviceType === svc.value ? 'bg-secondary/20 text-white' : 'text-white/70'"
                >
                  <span class="w-4 flex-shrink-0">
                    <template x-if="formData.serviceType === svc.value">
                      <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-secondary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                      </svg>
                    </template>
                  </span>
                  <template x-if="svc.icon === 'truck'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" :class="formData.serviceType === svc.value ? 'text-secondary' : 'text-white/40'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M1 3h13v13H1zM14 8h4l3 3v5h-7V8z"/>
                      <circle cx="5.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/>
                    </svg>
                  </template>
                  <template x-if="svc.icon === 'home'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" :class="formData.serviceType === svc.value ? 'text-secondary' : 'text-white/40'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M3 12L12 3l9 9"/>
                      <path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/>
                    </svg>
                  </template>
                  <template x-if="svc.icon === 'building'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" :class="formData.serviceType === svc.value ? 'text-secondary' : 'text-white/40'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <rect x="3" y="3" width="18" height="18" rx="1"/>
                      <path d="M9 3v18M15 3v18M3 9h18M3 15h18"/>
                    </svg>
                  </template>
                  <template x-if="svc.icon === 'bag'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" :class="formData.serviceType === svc.value ? 'text-secondary' : 'text-white/40'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <rect x="6" y="7" width="12" height="13" rx="1"/>
                      <path stroke-linecap="round" d="M9 7V5a2 2 0 0 1 4 0v2"/>
                      <circle cx="8" cy="21" r="1"/><circle cx="16" cy="21" r="1"/>
                    </svg>
                  </template>
                  <template x-if="svc.icon === 'box'">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 flex-shrink-0" :class="formData.serviceType === svc.value ? 'text-secondary' : 'text-white/40'" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                      <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                      <line x1="12" y1="22.08" x2="12" y2="12"/>
                    </svg>
                  </template>
                  <span x-text="svc.label"></span>
                </button>
              </template>
            </div>
          </div><!-- /Select2 wrapper -->
        </div>

        <!-- ② Step Content -->
        <div x-show="formData.serviceType !== ''" x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-2"
             x-transition:enter-end="opacity-100 translate-y-0"
             class="bg-primary/95 backdrop-blur-md rounded-xl shadow-2xl z-30 p-6 md:p-8 border border-white/10">

          <!-- Step Indicators -->
          <div class="flex items-center justify-between mb-6">
            <template x-for="(step, i) in steps" :key="step.key">
              <button type="button" @click="currentStep = i"
                class="flex flex-col items-center gap-1.5 flex-1 group">
                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                  :class="i === currentStep
                    ? 'bg-secondary text-white shadow-lg shadow-secondary/30'
                    : i < currentStep
                      ? 'bg-secondary/30 text-white'
                      : 'bg-white/10 text-white/40'">
                  <template x-if="i < currentStep">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                      <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                  </template>
                  <template x-if="i >= currentStep">
                    <span x-text="i + 1"></span>
                  </template>
                </div>
                <span class="text-[10px] sm:text-xs font-medium transition-colors"
                  :class="i === currentStep ? 'text-white' : 'text-white/40'"
                  x-text="step.label"></span>
              </button>
            </template>
          </div>

          <!-- Divider -->
          <div class="h-px bg-white/10 mb-6"></div>

          <div class="min-h-[200px]">

            <!-- CustomerInfoTab -->
            <div x-show="currentStepKey === 'customer'">
              <h4 class="text-white font-semibold text-lg mb-4">Customer Information</h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Full Name <span class="text-red-400">*</span></label>
                  <input type="text" placeholder="John Smith" x-model="formData.customerInfo.fullName"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Email <span class="text-red-400">*</span></label>
                  <input type="email" placeholder="john@example.com" x-model="formData.customerInfo.email"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Phone <span class="text-red-400">*</span></label>
                  <input type="tel" placeholder="+1 (555) 000-0000" x-model="formData.customerInfo.phone"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Customer Type</label>
                  <select x-model="formData.customerInfo.customerType"
                    class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                    <option value="individual" class="text-gray-900">Individual</option>
                    <option value="business" class="text-gray-900">Business</option>
                  </select>
                </div>
                <div x-show="formData.customerInfo.customerType === 'business'" class="sm:col-span-2">
                  <label class="block text-white/70 text-xs font-medium mb-1">Company Name</label>
                  <input type="text" placeholder="Acme Corp" x-model="formData.customerInfo.companyName"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
              </div>
            </div>

            <!-- LocationsTab -->
            <div x-show="currentStepKey === 'locations'">
              <h4 class="text-white font-semibold text-lg mb-4">Pickup &amp; Delivery</h4>
              <div class="space-y-4">
                <p class="text-white/50 text-xs uppercase tracking-widest font-semibold">Pickup</p>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Address <span class="text-red-400">*</span></label>
                  <input type="text" placeholder="123 Main St, Boston, MA 02101"
                    x-model="formData.locations.pickup.formattedAddress"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Apt / Suite / Unit</label>
                    <input type="text" placeholder="Apt 4B" x-model="formData.locations.pickup.aptSuiteUnit"
                      class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                  </div>
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Building Type</label>
                    <select x-model="formData.locations.pickup.buildingType"
                      class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                      <option value="" class="text-gray-900">Select…</option>
                      <option class="text-gray-900">House</option>
                      <option class="text-gray-900">Apartment</option>
                      <option class="text-gray-900">Office</option>
                      <option class="text-gray-900">Storage Unit</option>
                    </select>
                  </div>
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Access Notes</label>
                  <input type="text" placeholder="Gate code, parking…" x-model="formData.locations.pickup.accessNotes"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <p class="text-white/50 text-xs uppercase tracking-widest font-semibold pt-2">Delivery</p>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Address <span class="text-red-400">*</span></label>
                  <input type="text" placeholder="456 Elm Ave, Providence, RI 02903"
                    x-model="formData.locations.delivery.formattedAddress"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Apt / Suite / Unit</label>
                    <input type="text" placeholder="Unit 2" x-model="formData.locations.delivery.aptSuiteUnit"
                      class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                  </div>
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Building Type</label>
                    <select x-model="formData.locations.delivery.buildingType"
                      class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                      <option value="" class="text-gray-900">Select…</option>
                      <option class="text-gray-900">House</option>
                      <option class="text-gray-900">Apartment</option>
                      <option class="text-gray-900">Office</option>
                      <option class="text-gray-900">Storage Unit</option>
                    </select>
                  </div>
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Access Notes</label>
                  <input type="text" placeholder="Buzzer code, narrow driveway…" x-model="formData.locations.delivery.accessNotes"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
              </div>
            </div>

            <!-- ScheduleTab -->
            <div x-show="currentStepKey === 'schedule'">
              <h4 class="text-white font-semibold text-lg mb-4">Schedule</h4>
              <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Pickup Date</label>
                  <input type="date" x-model="formData.locations.pickupDate"
                    class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Pickup Time</label>
                  <input type="time" x-model="formData.locations.pickupTime"
                    class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Delivery Date</label>
                  <input type="date" x-model="formData.locations.deliveryDate"
                    class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Delivery Time</label>
                  <input type="time" x-model="formData.locations.deliveryTime"
                    class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
              </div>
            </div>

            <!-- renderServiceTab() -->
            <div x-show="currentStepKey === 'service_details'">
              <h4 class="text-white font-semibold text-lg mb-4" x-text="serviceTabLabels[formData.serviceType] || 'Service Details'"></h4>

              <!-- MovingDetailsTab -->
              <div x-show="formData.serviceType === 'interstate_moving'" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Home Size</label>
                    <select x-model="formData.movingDetails.items"
                      class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                      <option value="" class="text-gray-900">Select…</option>
                      <option class="text-gray-900">Studio</option>
                      <option class="text-gray-900">1 Bedroom</option>
                      <option class="text-gray-900">2 Bedrooms</option>
                      <option class="text-gray-900">3 Bedrooms</option>
                      <option class="text-gray-900">4+ Bedrooms</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Est. Weight (lbs)</label>
                    <input type="number" min="1" placeholder="e.g. 2000" x-model="formData.movingDetails.weight"
                      class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                  </div>
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Special Items / Notes</label>
                  <textarea rows="3" placeholder="Piano, antiques, fragile items…" x-model="formData.movingDetails.notes"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary resize-none"></textarea>
                </div>
              </div>

              <!-- ResidentialTab -->
              <div x-show="formData.serviceType === 'residential_relocation'" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Bedrooms</label>
                    <select x-model="formData.residentialDetails.bedrooms"
                      class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary">
                      <option value="" class="text-gray-900">Select…</option>
                      <option class="text-gray-900">Studio</option>
                      <option class="text-gray-900">1</option>
                      <option class="text-gray-900">2</option>
                      <option class="text-gray-900">3</option>
                      <option class="text-gray-900">4+</option>
                    </select>
                  </div>
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Floor</label>
                    <input type="text" placeholder="e.g. 3rd" x-model="formData.residentialDetails.floor"
                      class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                  </div>
                </div>
                <label class="flex items-center gap-2 cursor-pointer">
                  <input type="checkbox" x-model="formData.residentialDetails.elevator" class="accent-secondary w-4 h-4" />
                  <span class="text-white/70 text-sm">Elevator available</span>
                </label>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Notes</label>
                  <textarea rows="2" x-model="formData.residentialDetails.notes"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary resize-none"></textarea>
                </div>
              </div>

              <!-- CommercialTab -->
              <div x-show="formData.serviceType === 'commercial_relocation'" class="space-y-4">
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Office Size (sq ft)</label>
                  <input type="text" placeholder="e.g. 2000" x-model="formData.commercialDetails.officeSize"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Equipment / Inventory</label>
                  <textarea rows="2" placeholder="Computers, servers, furniture…" x-model="formData.commercialDetails.equipment"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary resize-none"></textarea>
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Notes</label>
                  <textarea rows="2" x-model="formData.commercialDetails.notes"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary resize-none"></textarea>
                </div>
              </div>

              <!-- LuggageTab -->
              <div x-show="formData.serviceType === 'luggage'" class="space-y-4">
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Number of Pieces</label>
                    <input type="number" min="1" placeholder="e.g. 3" x-model="formData.luggageDetails.pieces"
                      class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                  </div>
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Total Weight (lbs)</label>
                    <input type="number" min="1" placeholder="e.g. 80" x-model="formData.luggageDetails.weight"
                      class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                  </div>
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Notes</label>
                  <textarea rows="2" placeholder="Fragile, oversized…" x-model="formData.luggageDetails.notes"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary resize-none"></textarea>
                </div>
              </div>

              <!-- CargoTab -->
              <div x-show="formData.serviceType === 'cargo'" class="space-y-4">
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Cargo Description</label>
                  <input type="text" placeholder="e.g. Industrial equipment" x-model="formData.cargoDetails.description"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Weight (lbs)</label>
                    <input type="number" min="1" placeholder="e.g. 500" x-model="formData.cargoDetails.weight"
                      class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                  </div>
                  <div>
                    <label class="block text-white/70 text-xs font-medium mb-1">Dimensions (L×W×H)</label>
                    <input type="text" placeholder='48"×40"×36"' x-model="formData.cargoDetails.dimensions"
                      class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary" />
                  </div>
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Notes</label>
                  <textarea rows="2" x-model="formData.cargoDetails.notes"
                    class="w-full bg-white/10 border border-white/20 text-white placeholder-white/30 rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary focus:ring-1 focus:ring-secondary resize-none"></textarea>
                </div>
              </div>
            </div>

            <!-- ReviewTab -->
            <div x-show="currentStepKey === 'review'">
              <h4 class="text-white font-semibold text-lg mb-4">Review &amp; Submit</h4>
              <div class="text-sm text-white/80 bg-white/5 rounded-lg p-4 border border-white/10 mb-4">
                <div class="grid grid-cols-2 gap-x-4 gap-y-1.5">
                  <span class="text-white/50">Service</span>
                  <span x-text="serviceTypeLabels[formData.serviceType] || '—'"></span>
                  <span class="text-white/50">Name</span>
                  <span x-text="formData.customerInfo.fullName || '—'"></span>
                  <span class="text-white/50">Email</span>
                  <span x-text="formData.customerInfo.email || '—'"></span>
                  <span class="text-white/50">Phone</span>
                  <span x-text="formData.customerInfo.phone || '—'"></span>
                  <span class="text-white/50">Pickup</span>
                  <span class="break-all" x-text="formData.locations.pickup.formattedAddress || '—'"></span>
                  <span class="text-white/50">Delivery</span>
                  <span class="break-all" x-text="formData.locations.delivery.formattedAddress || '—'"></span>
                  <span class="text-white/50">Pickup Date</span>
                  <span x-text="(formData.locations.pickupDate || '—') + ' ' + (formData.locations.pickupTime || '')"></span>
                  <span class="text-white/50">Delivery Date</span>
                  <span x-text="(formData.locations.deliveryDate || '—') + ' ' + (formData.locations.deliveryTime || '')"></span>
                </div>
              </div>
              <label class="flex items-start gap-2 cursor-pointer mb-4">
                <input type="checkbox" x-model="formData.termsAccepted" class="mt-0.5 accent-secondary w-4 h-4" />
                <span class="text-white/70 text-xs">
                  I agree to the <a href="/terms" class="text-secondary underline">Terms &amp; Conditions</a> and confirm all information is accurate.
                </span>
              </label>
              <div class="grid grid-cols-2 gap-4">
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">Payment Method</label>
                  <select x-model="formData.paymentMethod"
                    class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary">
                    <option value="" class="text-gray-900">Select…</option>
                    <option value="credit_card" class="text-gray-900">Credit Card</option>
                    <option value="cash" class="text-gray-900">Cash</option>
                    <option value="bank" class="text-gray-900">Bank Transfer</option>
                    <option value="zelle" class="text-gray-900">Zelle / Venmo</option>
                  </select>
                </div>
                <div>
                  <label class="block text-white/70 text-xs font-medium mb-1">How did you hear about us?</label>
                  <select x-model="formData.referralSource"
                    class="w-full bg-white/10 border border-white/20 text-white rounded-md px-3 py-2 text-sm focus:outline-none focus:border-secondary">
                    <option value="" class="text-gray-900">Select…</option>
                    <option value="google" class="text-gray-900">Google</option>
                    <option value="facebook" class="text-gray-900">Facebook</option>
                    <option value="referral" class="text-gray-900">Referral</option>
                    <option value="other" class="text-gray-900">Other</option>
                  </select>
                </div>
              </div>
            </div>

          </div><!-- /min-h-[200px] -->

          <!-- Navigation -->
          <div class="flex justify-between items-center mt-6 pt-4 border-t border-white/10">

            <button type="button" @click="goPrev()" :disabled="!canPrev"
              :class="canPrev ? 'text-white/70 hover:text-white hover:bg-white/10' : 'text-white/20 cursor-not-allowed'"
              class="flex items-center gap-1 px-4 py-2 rounded-md text-sm font-medium transition-colors">
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
              </svg>
              Back
            </button>

            <div class="flex flex-col gap-2" x-show="currentStepKey === 'review'">
              <button type="button" @click="handleSubmit()" :disabled="isSubmitting"
                class="flex items-center justify-center gap-2 bg-secondary hover:bg-secondary/90 text-white font-bold px-6 h-11 w-full rounded-md transition-colors disabled:opacity-60">
                <template x-if="isSubmitting">
                  <svg class="w-4 h-4 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v8z"/>
                  </svg>
                </template>
                <span x-text="isSubmitting ? 'Submitting...' : 'Submit Quote'"></span>
              </button>
              <button type="button" @click="handleWhatsApp()"
                class="flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1ebe57] text-white font-bold px-5 h-11 w-full rounded-md transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                  <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                </svg>
                Send via WhatsApp
              </button>
            </div>

            <button x-show="currentStepKey !== 'review'" type="button" @click="goNext()" :disabled="!canNext"
              :class="canNext ? 'bg-secondary hover:bg-secondary/90 text-white' : 'bg-white/10 text-white/30 cursor-not-allowed'"
              class="flex items-center gap-1 px-6 py-2 rounded-md text-sm font-medium transition-colors">
              Next
              <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
              </svg>
            </button>

          </div>
        </div><!-- /Step Content Card -->
      </div><!-- /!submitted -->

    </div><!-- /Booking Form -->
  </div><!-- /container -->
</section>

</body>
</html>