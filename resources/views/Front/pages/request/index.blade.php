@extends('Front.layouts.layouts')
@section('content')

{{-- ══════════════════════════════════════════════
     Hero Banner
══════════════════════════════════════════════ --}}
<section class="pt-28 pb-24 text-white relative overflow-hidden" style="background-color:#0b2441">
    <div class="absolute inset-0" style="background: radial-gradient(ellipse at top right, rgba(40,169,214,0.12), transparent 60%)"></div>

    <div class="container mx-auto px-4 text-center relative z-10">

        {{-- Badge --}}
        <div class="inline-flex items-center px-3 py-1 rounded-full bg-[#28a9d6]/20 text-[#28a9d6] border border-[#28a9d6]/30 text-sm font-medium mb-6">
            <svg class="w-3.5 h-3.5 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
            </svg>
            Free, no-obligation quote
        </div>

        <h1 class="text-4xl md:text-5xl font-bold mb-4">Request a Quote</h1>
        <p class="text-lg text-white/70 max-w-2xl mx-auto mb-8">
            Tell us about your move and we'll provide a personalized, competitive quote.
            No hidden fees — just transparent pricing.
        </p>

        {{-- Highlights --}}
        <div class="flex flex-wrap items-center justify-center gap-6">
            <div class="flex items-center gap-2 text-white/80 text-sm">
                <div class="w-8 h-8 rounded-full bg-[#28a9d6]/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-[#28a9d6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <span>Response within 24 hours</span>
            </div>
            <div class="flex items-center gap-2 text-white/80 text-sm">
                <div class="w-8 h-8 rounded-full bg-[#28a9d6]/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-[#28a9d6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <span>Fully licensed &amp; insured</span>
            </div>
            <div class="flex items-center gap-2 text-white/80 text-sm">
                <div class="w-8 h-8 rounded-full bg-[#28a9d6]/20 flex items-center justify-center">
                    <svg class="w-4 h-4 text-[#28a9d6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <span>Call: +1 (708) 269-3689</span>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════════════
         BOOKING FORM (Alpine.js)
    ══════════════════════════════════════════════ --}}
    <div class="container mx-auto px-4 mt-12 pb-24 mb-5">
    <div
        class="w-full max-w-3xl mx-auto"
        x-data="{
            formData: {
                serviceType: '',
                termsAccepted: false,
                paymentMethod: '',
                referralSource: '',
                customerInfo: { fullName:'', email:'', phone:'', customerType:'individual', companyName:'' },
                locations: {
                    pickup:   { formattedAddress:'', aptSuiteUnit:'', buildingType:'', accessNotes:'', city:'', stateCode:'', stateName:'', zipCode:'' },
                    delivery: { formattedAddress:'', aptSuiteUnit:'', buildingType:'', accessNotes:'', city:'', stateCode:'', stateName:'', zipCode:'' },
                    pickupDate:'', pickupTime:'', deliveryDate:'', deliveryTime:'', distanceMiles: null
                },
                movingDetails:      { items:'', weight:'', notes:'' },
                residentialDetails: { bedrooms:'', floor:'', elevator:false, notes:'' },
                commercialDetails:  { officeSize:'', equipment:'', notes:'' },
                luggageDetails:     { pieces:'', weight:'', notes:'' },
                cargoDetails:       { description:'', weight:'', dimensions:'', notes:'' },
            },
            currentStep: 0,
            isSubmitting: false,
            submitted: false,
            toast: { show:false, title:'', description:'', variant:'default' },
            serviceTypeLabels: {
                interstate_moving:'Interstate Moving', residential_relocation:'Residential Relocation',
                commercial_relocation:'Commercial Relocation', luggage:'Luggage', cargo:'Cargo / Freight',
            },
            serviceTabLabels: {
                interstate_moving:'Moving Details', residential_relocation:'Residential',
                commercial_relocation:'Commercial', luggage:'Luggage', cargo:'Cargo / Freight',
            },
            serviceTypes: [
                { value:'interstate_moving',      label:'Interstate Moving',      icon:'truck'    },
                { value:'residential_relocation',  label:'Residential Relocation', icon:'home'     },
                { value:'commercial_relocation',   label:'Commercial Relocation',  icon:'building' },
                { value:'luggage',                 label:'Luggage',                icon:'bag'      },
                { value:'cargo',                   label:'Cargo / Freight',        icon:'box'      },
            ],
            get steps() {
                if (!this.formData.serviceType) return [];
                return [
                    { key:'customer',        label:'Customer'  },
                    { key:'locations',       label:'Locations' },
                    { key:'schedule',        label:'Schedule'  },
                    { key:'service_details', label: this.serviceTabLabels[this.formData.serviceType] },
                    { key:'review',          label:'Review'    },
                ];
            },
            get canNext() { return this.currentStep < this.steps.length - 1; },
            get canPrev() { return this.currentStep > 0; },
            get currentStepKey() { return this.steps[this.currentStep]?.key ?? ''; },
            goNext() { if (this.canNext) this.currentStep++; },
            goPrev() { if (this.canPrev) this.currentStep--; },
            selectService(type) { this.formData.serviceType = type; this.currentStep = 0; },
            showToast(title, description='', variant='default') {
                this.toast = { show:true, title, description, variant };
                setTimeout(() => { this.toast.show = false; }, 3500);
            },
            validateForm() {
                if (!this.formData.termsAccepted) { this.showToast('Please accept the Terms & Conditions','','destructive'); return false; }
                const ci = this.formData.customerInfo;
                if (!ci.fullName || !ci.email || !ci.phone) { this.showToast('Please fill in all required customer fields','','destructive'); this.currentStep=0; return false; }
                if (!this.formData.locations.pickup.formattedAddress || !this.formData.locations.delivery.formattedAddress) { this.showToast('Please provide pickup and delivery addresses','','destructive'); this.currentStep=1; return false; }
                return true;
            },
            handleSubmit() {
                if (!this.validateForm()) return;
                this.isSubmitting = true;
                setTimeout(() => { this.isSubmitting=false; this.submitted=true; this.showToast('Quote Request Submitted!', 'We\'ll contact you within 24 hours.'); }, 1500);
            },
            handleWhatsApp() {
                if (!this.validateForm()) return;
                const d=this.formData, ci=d.customerInfo, p=d.locations.pickup, dl=d.locations.delivery, loc=d.locations;
                const lines=['\u{1F4E6} *New Quote Request \u2014 Six States LLC*','',`*Service:* ${d.serviceType ? this.serviceTypeLabels[d.serviceType] : 'N/A'}`,'','*\u2014 Customer \u2014*',`Name: ${ci.fullName||'\u2014'}`,`Type: ${ci.customerType}`,`Email: ${ci.email||'\u2014'}`,`Phone: ${ci.phone||'\u2014'}`,...(ci.companyName?[`Company: ${ci.companyName}`]:[]),'','*\u2014 Pickup \u2014*',`Address: ${p.formattedAddress||'Not set'}`,...(p.stateCode?[`State: ${p.stateName} (${p.stateCode})`]:[]),...(p.city?[`City: ${p.city}`]:[]),...(p.zipCode?[`ZIP: ${p.zipCode}`]:[]),...(p.aptSuiteUnit?[`Unit: ${p.aptSuiteUnit}`]:[]),...(p.buildingType?[`Building: ${p.buildingType}`]:[]),...(p.accessNotes?[`Access: ${p.accessNotes}`]:[]),'','*\u2014 Delivery \u2014*',`Address: ${dl.formattedAddress||'Not set'}`,...(dl.stateCode?[`State: ${dl.stateName} (${dl.stateCode})`]:[]),...(dl.city?[`City: ${dl.city}`]:[]),...(dl.zipCode?[`ZIP: ${dl.zipCode}`]:[]),...(dl.aptSuiteUnit?[`Unit: ${dl.aptSuiteUnit}`]:[]),...(dl.buildingType?[`Building: ${dl.buildingType}`]:[]),...(dl.accessNotes?[`Access: ${dl.accessNotes}`]:[]),'','*\u2014 Schedule \u2014*',(`Pickup: ${loc.pickupDate||'\u2014'} ${loc.pickupTime||''}`).trim(),(`Delivery: ${loc.deliveryDate||'\u2014'} ${loc.deliveryTime||''}`).trim(),...(loc.distanceMiles!==null?[`Distance: ${loc.distanceMiles} miles`]:[]),'', ...(d.paymentMethod?[`*Payment:* ${d.paymentMethod}`]:[]),...(d.referralSource?[`*Referral:* ${d.referralSource}`]:[])];
                window.open('https://wa.me/17082693689?text='+encodeURIComponent(lines.join('\n')),'_blank');
                this.showToast('Opening WhatsApp\u2026','Your quote details are ready to send.');
            },
            reset() {
                this.submitted=false; this.currentStep=0; this.formData.serviceType=''; this.formData.termsAccepted=false; this.formData.paymentMethod=''; this.formData.referralSource='';
                this.formData.customerInfo={fullName:'',email:'',phone:'',customerType:'individual',companyName:''};
                this.formData.locations.pickup={formattedAddress:'',aptSuiteUnit:'',buildingType:'',accessNotes:'',city:'',stateCode:'',stateName:'',zipCode:''};
                this.formData.locations.delivery={formattedAddress:'',aptSuiteUnit:'',buildingType:'',accessNotes:'',city:'',stateCode:'',stateName:'',zipCode:''};
                this.formData.locations.pickupDate=''; this.formData.locations.pickupTime=''; this.formData.locations.deliveryDate=''; this.formData.locations.deliveryTime=''; this.formData.locations.distanceMiles=null;
            },
        }"
    >

        {{-- Toast --}}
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
            <div class="flex-1">
                <p class="text-sm font-semibold" x-text="toast.title"></p>
                <p class="text-xs text-white/70 mt-0.5" x-show="toast.description" x-text="toast.description"></p>
            </div>
            <button @click="toast.show=false" class="text-white/60 hover:text-white text-lg leading-none ml-auto">&times;</button>
        </div>

        {{-- ── Success State ── --}}
        <div x-show="submitted" x-cloak
             class="bg-white rounded-2xl shadow-2xl p-8 border border-gray-200 text-center">
            <div class="w-16 h-16 rounded-full bg-green-100 flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 1 1-18 0 9 9 0 0 1 18 0z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold mb-2" style="color:#0b2441">Request Submitted!</h3>
            <p class="text-gray-500 mb-6">Thank you for your interest. Our team will review your request and get back to you within 24 hours.</p>
            <div class="space-y-1 text-gray-700 text-sm mb-6">
                <p>📞 +1 (708) 269-3689</p>
                <p>✉️ info@sixstates.com</p>
            </div>
            <button @click="reset()"
                class="px-6 py-2.5 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition text-sm font-medium">
                Submit Another Request
            </button>
        </div>

        {{-- ── Main Form ── --}}
        <div x-show="!submitted" x-cloak class="space-y-4">

            {{-- ① Service Type Card --}}
            <div class="relative z-20 bg-white rounded-2xl shadow-xl p-6 border border-gray-200">
                <div class="text-center mb-5">
                    <h3 class="text-2xl font-bold mb-1" style="color:#0b2441">Request a Quote</h3>
                    <p class="text-gray-500 text-sm">Complete the form below for a personalized quote.</p>
                </div>

                {{-- Dropdown --}}
                <div class="relative overflow-visible" x-data="{ open: false }" @click.outside="open = false">
                    <button
                        type="button"
                        @click="open = !open"
                        class="w-full flex items-center justify-between gap-3 px-4 py-3 bg-gray-50 border border-gray-300 rounded-lg text-sm font-medium transition hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50"
                        :class="formData.serviceType ? 'text-gray-900 border-[#28a9d6]' : 'text-gray-400'"
                    >
                        <span class="flex items-center gap-3">
                            <template x-if="formData.serviceType === 'interstate_moving'">
                                <svg class="w-4 h-4 text-[#28a9d6] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 3h13v13H1zM14 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/></svg>
                            </template>
                            <template x-if="formData.serviceType === 'residential_relocation'">
                                <svg class="w-4 h-4 text-[#28a9d6] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12L12 3l9 9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/></svg>
                            </template>
                            <template x-if="formData.serviceType === 'commercial_relocation'">
                                <svg class="w-4 h-4 text-[#28a9d6] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg>
                            </template>
                            <template x-if="formData.serviceType === 'luggage'">
                                <svg class="w-4 h-4 text-[#28a9d6] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="6" y="7" width="12" height="13" rx="1"/><path stroke-linecap="round" d="M9 7V5a2 2 0 0 1 4 0v2"/><circle cx="8" cy="21" r="1"/><circle cx="16" cy="21" r="1"/></svg>
                            </template>
                            <template x-if="formData.serviceType === 'cargo'">
                                <svg class="w-4 h-4 text-[#28a9d6] flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg>
                            </template>
                            <span x-text="formData.serviceType ? serviceTypeLabels[formData.serviceType] : 'Select a service type…'"></span>
                        </span>
                        <svg class="w-4 h-4 text-gray-400 flex-shrink-0 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 -translate-y-1"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-end="opacity-0 -translate-y-1"
                        class="absolute top-full left-0 right-0 mt-1 bg-white border border-gray-200 rounded-lg shadow-xl z-50 overflow-hidden"
                        style="display:none;"
                    >
                        <template x-for="svc in serviceTypes" :key="svc.value">
                            <button
                                type="button"
                                @click="selectService(svc.value); open = false"
                                class="w-full flex items-center gap-3 px-4 py-3 text-sm font-medium text-left transition hover:bg-[#28a9d6]/10 border-b border-gray-100 last:border-0"
                                :class="formData.serviceType === svc.value ? 'bg-[#28a9d6]/10 text-gray-900' : 'text-gray-600'"
                            >
                                <span class="w-4 flex-shrink-0">
                                    <template x-if="formData.serviceType === svc.value">
                                        <svg class="w-4 h-4 text-[#28a9d6]" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </template>
                                </span>
                                <template x-if="svc.icon === 'truck'"><svg class="w-4 h-4 flex-shrink-0" :class="formData.serviceType===svc.value?'text-[#28a9d6]':'text-gray-400'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M1 3h13v13H1zM14 8h4l3 3v5h-7V8z"/><circle cx="5.5" cy="18.5" r="1.5"/><circle cx="18.5" cy="18.5" r="1.5"/></svg></template>
                                <template x-if="svc.icon === 'home'"><svg class="w-4 h-4 flex-shrink-0" :class="formData.serviceType===svc.value?'text-[#28a9d6]':'text-gray-400'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12L12 3l9 9"/><path stroke-linecap="round" stroke-linejoin="round" d="M9 21V12h6v9"/></svg></template>
                                <template x-if="svc.icon === 'building'"><svg class="w-4 h-4 flex-shrink-0" :class="formData.serviceType===svc.value?'text-[#28a9d6]':'text-gray-400'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="3" y="3" width="18" height="18" rx="1"/><path d="M9 3v18M15 3v18M3 9h18M3 15h18"/></svg></template>
                                <template x-if="svc.icon === 'bag'"><svg class="w-4 h-4 flex-shrink-0" :class="formData.serviceType===svc.value?'text-[#28a9d6]':'text-gray-400'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="6" y="7" width="12" height="13" rx="1"/><path stroke-linecap="round" d="M9 7V5a2 2 0 0 1 4 0v2"/><circle cx="8" cy="21" r="1"/><circle cx="16" cy="21" r="1"/></svg></template>
                                <template x-if="svc.icon === 'box'"><svg class="w-4 h-4 flex-shrink-0" :class="formData.serviceType===svc.value?'text-[#28a9d6]':'text-gray-400'" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/><polyline points="3.27 6.96 12 12.01 20.73 6.96"/><line x1="12" y1="22.08" x2="12" y2="12"/></svg></template>
                                <span x-text="svc.label"></span>
                            </button>
                        </template>
                    </div>
                </div>
            </div>

            {{-- ② Step Form Card --}}
            <div
                x-show="formData.serviceType !== ''" x-cloak
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-2"
                x-transition:enter-end="opacity-100 translate-y-0"
                class="relative z-10 bg-white rounded-2xl shadow-xl p-6 md:p-8 border border-gray-200"
            >
                {{-- Step Indicators --}}
                <div class="flex items-center justify-between mb-6">
                    <template x-for="(step, i) in steps" :key="step.key">
                        <button type="button" @click="currentStep = i" class="flex flex-col items-center gap-1.5 flex-1 group">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition-all"
                                :class="i === currentStep ? 'text-white shadow-lg' : i < currentStep ? 'bg-[#28a9d6]/20 text-[#28a9d6]' : 'bg-gray-100 text-gray-400'"
                                :style="i === currentStep ? 'background-color:#0b2441' : ''">
                                <template x-if="i < currentStep">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                </template>
                                <template x-if="i >= currentStep"><span x-text="i + 1"></span></template>
                            </div>
                            <span class="text-[10px] sm:text-xs font-medium transition-colors"
                                :class="i === currentStep ? 'text-gray-900' : 'text-gray-400'"
                                x-text="step.label"></span>
                        </button>
                    </template>
                </div>

                <div class="h-px bg-gray-200 mb-6"></div>

                <div class="min-h-[200px]">

                    {{-- Customer --}}
                    <div x-show="currentStepKey === 'customer'">
                        <h4 class="font-semibold text-lg mb-4" style="color:#0b2441">Customer Information</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Full Name <span class="text-red-500">*</span></label>
                                <input type="text" placeholder="John Smith" x-model="formData.customerInfo.fullName"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    style="--tw-border-opacity:1" onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Email <span class="text-red-500">*</span></label>
                                <input type="email" placeholder="john@example.com" x-model="formData.customerInfo.email"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Phone <span class="text-red-500">*</span></label>
                                <input type="tel" placeholder="+1 (555) 000-0000" x-model="formData.customerInfo.phone"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Customer Type</label>
                                <select x-model="formData.customerInfo.customerType"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                    <option value="individual">Individual</option>
                                    <option value="business">Business</option>
                                </select>
                            </div>
                            <div x-show="formData.customerInfo.customerType === 'business'" class="sm:col-span-2">
                                <label class="block text-gray-600 text-xs font-medium mb-1">Company Name</label>
                                <input type="text" placeholder="Acme Corp" x-model="formData.customerInfo.companyName"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                        </div>
                    </div>

                    {{-- Locations --}}
                    <div x-show="currentStepKey === 'locations'">
                        <h4 class="font-semibold text-lg mb-4" style="color:#0b2441">Pickup &amp; Delivery</h4>
                        <div class="space-y-4">
                            <p class="text-xs uppercase tracking-widest font-semibold" style="color:#0b2441">Pickup</p>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Address <span class="text-red-500">*</span></label>
                                <input type="text" placeholder="123 Main St, Boston, MA 02101" x-model="formData.locations.pickup.formattedAddress"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Apt / Suite / Unit</label>
                                    <input type="text" placeholder="Apt 4B" x-model="formData.locations.pickup.aptSuiteUnit"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                </div>
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Building Type</label>
                                    <select x-model="formData.locations.pickup.buildingType"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                        <option value="">Select…</option>
                                        <option>House</option><option>Apartment</option><option>Office</option><option>Storage Unit</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Access Notes</label>
                                <input type="text" placeholder="Gate code, parking…" x-model="formData.locations.pickup.accessNotes"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>

                            <p class="text-xs uppercase tracking-widest font-semibold pt-2" style="color:#0b2441">Delivery</p>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Address <span class="text-red-500">*</span></label>
                                <input type="text" placeholder="456 Elm Ave, Providence, RI 02903" x-model="formData.locations.delivery.formattedAddress"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Apt / Suite / Unit</label>
                                    <input type="text" placeholder="Unit 2" x-model="formData.locations.delivery.aptSuiteUnit"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                </div>
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Building Type</label>
                                    <select x-model="formData.locations.delivery.buildingType"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                        <option value="">Select…</option>
                                        <option>House</option><option>Apartment</option><option>Office</option><option>Storage Unit</option>
                                    </select>
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Access Notes</label>
                                <input type="text" placeholder="Buzzer code, narrow driveway…" x-model="formData.locations.delivery.accessNotes"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                        </div>
                    </div>

                    {{-- Schedule --}}
                    <div x-show="currentStepKey === 'schedule'">
                        <h4 class="font-semibold text-lg mb-4" style="color:#0b2441">Schedule</h4>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Pickup Date</label>
                                <input type="date" x-model="formData.locations.pickupDate"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Pickup Time</label>
                                <input type="time" x-model="formData.locations.pickupTime"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Delivery Date</label>
                                <input type="date" x-model="formData.locations.deliveryDate"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Delivery Time</label>
                                <input type="time" x-model="formData.locations.deliveryTime"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                        </div>
                    </div>

                    {{-- Service Details --}}
                    <div x-show="currentStepKey === 'service_details'">
                        <h4 class="font-semibold text-lg mb-4" style="color:#0b2441" x-text="serviceTabLabels[formData.serviceType] || 'Service Details'"></h4>

                        {{-- Interstate Moving --}}
                        <div x-show="formData.serviceType === 'interstate_moving'" class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Home Size</label>
                                    <select x-model="formData.movingDetails.items" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition" onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                        <option value="">Select…</option>
                                        <option>Studio</option><option>1 Bedroom</option><option>2 Bedrooms</option><option>3 Bedrooms</option><option>4+ Bedrooms</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Est. Weight (lbs)</label>
                                    <input type="number" min="1" placeholder="e.g. 2000" x-model="formData.movingDetails.weight"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Special Items / Notes</label>
                                <textarea rows="3" placeholder="Piano, antiques, fragile items…" x-model="formData.movingDetails.notes"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition resize-none"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''"></textarea>
                            </div>
                        </div>

                        {{-- Residential --}}
                        <div x-show="formData.serviceType === 'residential_relocation'" class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Bedrooms</label>
                                    <select x-model="formData.residentialDetails.bedrooms" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition" onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                        <option value="">Select…</option>
                                        <option>Studio</option><option>1</option><option>2</option><option>3</option><option>4+</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Floor</label>
                                    <input type="text" placeholder="e.g. 3rd" x-model="formData.residentialDetails.floor"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                </div>
                            </div>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox" x-model="formData.residentialDetails.elevator" class="accent-[#28a9d6] w-4 h-4 rounded">
                                <span class="text-gray-600 text-sm">Elevator available</span>
                            </label>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Notes</label>
                                <textarea rows="2" x-model="formData.residentialDetails.notes"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition resize-none"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''"></textarea>
                            </div>
                        </div>

                        {{-- Commercial --}}
                        <div x-show="formData.serviceType === 'commercial_relocation'" class="space-y-4">
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Office Size (sq ft)</label>
                                <input type="text" placeholder="e.g. 2000" x-model="formData.commercialDetails.officeSize"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Equipment / Inventory</label>
                                <textarea rows="2" placeholder="Computers, servers, furniture…" x-model="formData.commercialDetails.equipment"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition resize-none"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''"></textarea>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Notes</label>
                                <textarea rows="2" x-model="formData.commercialDetails.notes"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition resize-none"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''"></textarea>
                            </div>
                        </div>

                        {{-- Luggage --}}
                        <div x-show="formData.serviceType === 'luggage'" class="space-y-4">
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Number of Pieces</label>
                                    <input type="number" min="1" placeholder="e.g. 3" x-model="formData.luggageDetails.pieces"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                </div>
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Total Weight (lbs)</label>
                                    <input type="number" min="1" placeholder="e.g. 80" x-model="formData.luggageDetails.weight"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Notes</label>
                                <textarea rows="2" placeholder="Fragile, oversized…" x-model="formData.luggageDetails.notes"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition resize-none"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''"></textarea>
                            </div>
                        </div>

                        {{-- Cargo --}}
                        <div x-show="formData.serviceType === 'cargo'" class="space-y-4">
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Cargo Description</label>
                                <input type="text" placeholder="e.g. Industrial equipment" x-model="formData.cargoDetails.description"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Weight (lbs)</label>
                                    <input type="number" min="1" placeholder="e.g. 500" x-model="formData.cargoDetails.weight"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                </div>
                                <div>
                                    <label class="block text-gray-600 text-xs font-medium mb-1">Dimensions (L×W×H)</label>
                                    <input type="text" placeholder='48"×40"×36"' x-model="formData.cargoDetails.dimensions"
                                        class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition"
                                        onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                </div>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Notes</label>
                                <textarea rows="2" x-model="formData.cargoDetails.notes"
                                    class="w-full bg-gray-50 border border-gray-300 text-gray-900 placeholder-gray-400 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition resize-none"
                                    onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''"></textarea>
                            </div>
                        </div>
                    </div>

                    {{-- Review --}}
                    <div x-show="currentStepKey === 'review'">
                        <h4 class="font-semibold text-lg mb-4" style="color:#0b2441">Review &amp; Submit</h4>
                        <div class="text-sm text-gray-700 bg-gray-50 rounded-lg p-4 border border-gray-200 mb-4">
                            <div class="grid grid-cols-2 gap-x-4 gap-y-2">
                                <span class="text-gray-400">Service</span>      <span x-text="serviceTypeLabels[formData.serviceType] || '—'"></span>
                                <span class="text-gray-400">Name</span>         <span x-text="formData.customerInfo.fullName || '—'"></span>
                                <span class="text-gray-400">Email</span>        <span x-text="formData.customerInfo.email || '—'"></span>
                                <span class="text-gray-400">Phone</span>        <span x-text="formData.customerInfo.phone || '—'"></span>
                                <span class="text-gray-400">Pickup</span>       <span class="break-all" x-text="formData.locations.pickup.formattedAddress || '—'"></span>
                                <span class="text-gray-400">Delivery</span>     <span class="break-all" x-text="formData.locations.delivery.formattedAddress || '—'"></span>
                                <span class="text-gray-400">Pickup Date</span>  <span x-text="(formData.locations.pickupDate || '—') + ' ' + (formData.locations.pickupTime || '')"></span>
                                <span class="text-gray-400">Delivery Date</span><span x-text="(formData.locations.deliveryDate || '—') + ' ' + (formData.locations.deliveryTime || '')"></span>
                            </div>
                        </div>

                        <label class="flex items-start gap-2 cursor-pointer mb-5">
                            <input type="checkbox" x-model="formData.termsAccepted" class="mt-0.5 accent-[#28a9d6] w-4 h-4">
                            <span class="text-gray-600 text-xs">
                                I agree to the <a href="/terms" class="text-[#28a9d6] underline">Terms &amp; Conditions</a> and confirm all information is accurate.
                            </span>
                        </label>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">Payment Method</label>
                                <select x-model="formData.paymentMethod" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition" onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                    <option value="">Select…</option>
                                    <option value="credit_card">Credit Card</option>
                                    <option value="cash">Cash</option>
                                    <option value="bank">Bank Transfer</option>
                                    <option value="zelle">Zelle / Venmo</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-gray-600 text-xs font-medium mb-1">How did you hear about us?</label>
                                <select x-model="formData.referralSource" class="w-full bg-gray-50 border border-gray-300 text-gray-900 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-[#28a9d6]/50 transition" onfocus="this.style.borderColor='#0b2441'" onblur="this.style.borderColor=''">
                                    <option value="">Select…</option>
                                    <option value="google">Google</option>
                                    <option value="facebook">Facebook</option>
                                    <option value="referral">Referral</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                        </div>
                    </div>

                </div>{{-- /min-h --}}

                {{-- Navigation --}}
                <div class="flex justify-between items-center mt-6 pt-4 border-t border-gray-200">
                    <button type="button" @click="goPrev()" :disabled="!canPrev"
                        :class="canPrev ? 'text-gray-600 hover:text-gray-900 hover:bg-gray-100' : 'text-gray-300 cursor-not-allowed'"
                        class="flex items-center gap-1 px-4 py-2 rounded-lg text-sm font-medium transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                        Back
                    </button>

                    <div class="flex flex-col gap-2" x-show="currentStepKey === 'review'">
                        <button type="button" @click="handleSubmit()" :disabled="isSubmitting"
                            class="inline-flex items-center justify-center gap-2 text-white font-bold px-6 h-11 rounded-lg transition disabled:opacity-60 hover:opacity-90"
                            style="background-color:#0b2441">
                            <template x-if="isSubmitting">
                                <svg class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 0 1 8-8v8z"/></svg>
                            </template>
                            <span x-text="isSubmitting ? 'Submitting…' : 'Submit Quote'"></span>
                        </button>
                        <button type="button" @click="handleWhatsApp()"
                            class="inline-flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#1ebe57] text-white font-bold px-5 h-11 rounded-lg transition">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/></svg>
                            Send via WhatsApp
                        </button>
                    </div>

                    <button x-show="currentStepKey !== 'review'" type="button" @click="goNext()" :disabled="!canNext"
                        :class="canNext ? 'text-white hover:opacity-90' : 'bg-gray-100 text-gray-300 cursor-not-allowed'"
                        :style="canNext ? 'background-color:#0b2441' : ''"
                        class="flex items-center gap-1 px-6 py-2 rounded-lg text-sm font-bold transition">
                        Next
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>

            </div>{{-- /Step Card --}}
        </div>{{-- /Main Form --}}
    </div>{{-- /Alpine root --}}
    </div>{{-- /container --}}
</section>

{{-- ══════════════════════════════════════
     Trust Bar
══════════════════════════════════════ --}}
<section class="py-10 bg-gray-50">
    <div class="container mx-auto px-4 text-center">
        <h3 class="text-lg font-semibold mb-2" style="color:#0b2441">Why Request a Quote with Us?</h3>
        <p class="text-sm text-gray-500 mb-8">Transparent. Fast. Personal.</p>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 max-w-3xl mx-auto">
            <div class="flex flex-col items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#28a9d6]/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#28a9d6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h4 class="font-semibold text-sm" style="color:#0b2441">No Obligation</h4>
                <p class="text-gray-500 text-xs leading-relaxed">Get your quote with zero commitment. Compare and decide at your pace.</p>
            </div>
            <div class="flex flex-col items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#28a9d6]/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#28a9d6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
                    </svg>
                </div>
                <h4 class="font-semibold text-sm" style="color:#0b2441">Fast Turnaround</h4>
                <p class="text-gray-500 text-xs leading-relaxed">We review every request and respond within 24 hours with a detailed estimate.</p>
            </div>
            <div class="flex flex-col items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-[#28a9d6]/10 flex items-center justify-center">
                    <svg class="w-5 h-5 text-[#28a9d6]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                </div>
                <h4 class="font-semibold text-sm" style="color:#0b2441">Personal Support</h4>
                <p class="text-gray-500 text-xs leading-relaxed">Have questions? Call or WhatsApp us anytime for immediate assistance.</p>
            </div>
        </div>
    </div>
</section>

@endsection