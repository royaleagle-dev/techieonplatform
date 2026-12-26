@extends('layouts.app')

@section('content')
@php $priceLabel = $price !== null ? '₦' . number_format($price) : '₦0'; @endphp
<style>
    body { font-family: 'Poppins', sans-serif; }
    .field-card { background:#fff; border:1px solid #f3f4f6; border-radius:1rem; padding:1.25rem; }
  </style>

  <!-- ========== COURSE INTRO ========== -->
  <section class="bg-[#E8F5C8] mt-16 md:mt-20">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
      <h2 class="font-bold text-brand-dark text-sm sm:text-base">Course Registration</h2>
      <p class="mt-1 text-sm text-brand-dark/80">
        Complete your details below to register and pay for your selected course.
      </p>
      <p class="mt-2 text-sm font-medium text-brand-dark/90">
        <span class="font-semibold">Note:</span> The registration fee is strictly non-refundable.
      </p>
    </div>
  </section>

  <main class="bg-gray-50/50 py-8 md:py-12">
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">

      @if ($courseName === '' || $price === null)
        <!-- Missing course / price -->
        <div class="bg-white rounded-2xl border border-gray-100 p-8 text-center shadow-sm">
          <h1 class="text-xl font-extrabold text-gray-900">Course not available</h1>
          <p class="mt-3 text-sm text-gray-600 max-w-md mx-auto">
            We could not find pricing for the course you selected. Please choose a course from the
            courses page, or contact us to enroll.
          </p>
          <a href="{{ route('courses') }}" class="mt-6 inline-flex items-center bg-brand-dark text-white font-semibold px-6 py-2.5 rounded-full hover:bg-brand-green transition text-sm">
            Back to Courses
          </a>
        </div>
      @else
        <!-- Course summary -->
        <div class="bg-white rounded-2xl border border-gray-100 p-5 mb-8 shadow-sm">
          <div class="flex items-center justify-between gap-4">
            <div class="min-w-0">
              <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">You are registering for</p>
              <h1 class="mt-1 text-lg font-extrabold text-gray-900 leading-snug">{{ $courseName }}</h1>
              <span class="mt-1 inline-flex items-center rounded-full bg-brand-dark/5 px-2.5 py-0.5 text-xs font-semibold text-brand-dark">
                {{ ucfirst($mode) }}
              </span>
            </div>
            <div class="text-right flex-shrink-0">
              <p class="text-xs font-semibold tracking-wider text-gray-400 uppercase">Amount</p>
              <p id="summary-price" class="mt-1 text-lg sm:text-xl font-extrabold text-brand-dark">{{ $priceLabel }}</p>
            </div>
          </div>
        </div>

        <form id="enrollment-form" novalidate>
          <h2 class="text-sm font-bold tracking-wide text-gray-900 uppercase mb-1">Your details</h2>
          <p class="text-sm text-gray-500 mb-6">Tell us a little about yourself so we can complete your registration.</p>

          <div class="space-y-4">
            <!-- Names -->
            <div class="grid sm:grid-cols-2 gap-4">
              <div class="field-card">
                <label for="first-name" class="block text-sm font-semibold text-gray-900 mb-1">
                  First name <span class="text-red-500">*</span>
                </label>
                <input id="first-name" name="first_name" type="text" placeholder="e.g. Ada" required
                  class="w-full border-0 border-b border-gray-200 pb-2 text-sm focus:outline-none focus:border-brand-dark transition" />
              </div>
              <div class="field-card">
                <label for="last-name" class="block text-sm font-semibold text-gray-900 mb-1">
                  Last name <span class="text-red-500">*</span>
                </label>
                <input id="last-name" name="last_name" type="text" placeholder="e.g. Okafor" required
                  class="w-full border-0 border-b border-gray-200 pb-2 text-sm focus:outline-none focus:border-brand-dark transition" />
              </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <!-- Gender -->
              <div class="field-card">
                <p class="text-sm font-semibold text-gray-900 mb-3">Gender <span class="text-red-500">*</span></p>
                <div class="space-y-2.5">
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="gender" value="male" required class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                    <span class="text-sm text-gray-700">Male</span>
                  </label>
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="gender" value="female" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                    <span class="text-sm text-gray-700">Female</span>
                  </label>
                </div>
              </div>

              <!-- Email -->
              <div class="field-card">
                <label for="email" class="block text-sm font-semibold text-gray-900 mb-1">
                  Email address <span class="text-red-500">*</span>
                </label>
                <input id="email" name="email" type="email" placeholder="you@example.com" required
                  class="w-full border-0 border-b border-gray-200 pb-2 text-sm focus:outline-none focus:border-brand-dark transition" />
              </div>
            </div>

            <div class="grid sm:grid-cols-2 gap-4">
              <!-- Phone -->
              <div class="field-card">
                <label for="phone" class="block text-sm font-semibold text-gray-900 mb-1">
                  Phone number <span class="text-red-500">*</span>
                </label>
                <p class="text-xs text-gray-500 mb-2">WhatsApp number preferred</p>
                <input id="phone" name="phone" type="tel" placeholder="+234 800 000 0000" required
                  class="w-full border-0 border-b border-gray-200 pb-2 text-sm focus:outline-none focus:border-brand-dark transition" />
              </div>

              <!-- Preferred Start Date -->
              <div class="field-card">
                <p class="text-sm font-semibold text-gray-900 mb-3">Preferred Start Date <span class="text-red-500">*</span></p>
                <div class="space-y-2.5">
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="preferred_start_date" value="2026-12-07" required class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                    <span class="text-sm text-gray-700">7th December 2026</span>
                  </label>
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="preferred_start_date" value="2027-01-11" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                    <span class="text-sm text-gray-700">11th January 2027</span>
                  </label>
                  <label class="flex items-center gap-3 cursor-pointer">
                    <input type="radio" name="preferred_start_date" value="2027-03-29" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                    <span class="text-sm text-gray-700">29th March 2027</span>
                  </label>
                </div>
              </div>
            </div>

            <!-- Country -->
            <div class="field-card">
              <p class="text-sm font-semibold text-gray-900 mb-3">Country <span class="text-red-500">*</span></p>
              <div class="grid sm:grid-cols-2 gap-2.5">
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="country" value="Nigeria" required class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Nigeria</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="country" value="United Kingdom" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">United Kingdom</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="country" value="United States" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">United States</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="country" value="Ghana" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Ghana</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="country" value="Kenya" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Kenya</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="country" value="Canada" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Canada</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="country" value="Other" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Other</span>
                </label>
              </div>
            </div>

            <!-- City -->
            <div class="field-card">
              <p class="text-sm font-semibold text-gray-900 mb-3">City <span class="text-red-500">*</span></p>
              <div class="grid sm:grid-cols-2 gap-2.5">
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="city" value="Lagos" required class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Lagos</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="city" value="Abeokuta" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Abeokuta</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="city" value="Ibadan" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Ibadan</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="city" value="Abuja" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Abuja</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="city" value="Port-Harcourt" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Port-Harcourt</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="city" value="Ijebu-Ode" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Ijebu-Ode</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="city" value="Other" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Others</span>
                </label>
              </div>
            </div>

            <!-- Educational Level -->
            <div class="field-card">
              <p class="text-sm font-semibold text-gray-900 mb-3">Educational Level <span class="text-red-500">*</span></p>
              <div class="grid sm:grid-cols-2 gap-2.5">
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="educational_level" value="High School" required class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">High School</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="educational_level" value="Degree" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Degree</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="educational_level" value="Masters" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Masters</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="educational_level" value="HND" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">HND</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="educational_level" value="Diploma" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Diploma</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="educational_level" value="Others" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Others</span>
                </label>
              </div>
            </div>

            <!-- Current status -->
            <div class="field-card">
              <p class="text-sm font-semibold text-gray-900 mb-3">Your current status <span class="text-red-500">*</span></p>
              <div class="grid sm:grid-cols-2 gap-2.5">
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="current_status" value="Student" required class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Student</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="current_status" value="Graduate" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Graduate</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="current_status" value="Working professional" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Working professional</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="current_status" value="Self-employed" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Self-employed</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="current_status" value="Unemployed" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Unemployed</span>
                </label>
                <label class="flex items-center gap-3 cursor-pointer">
                  <input type="radio" name="current_status" value="Other" class="w-4 h-4 text-brand-dark focus:ring-brand-dark" />
                  <span class="text-sm text-gray-700">Other</span>
                </label>
              </div>
            </div>
          </div>

          <p id="form-error" class="hidden mt-5 text-sm font-medium text-red-600"></p>

          <div class="mt-8 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <a href="{{ route('courses') }}" class="text-sm font-semibold text-gray-600 hover:text-brand-dark transition text-center sm:text-left">
              ← Back to courses
            </a>
            <button type="submit" id="submit-btn"
              class="inline-flex justify-center items-center bg-brand-lime text-brand-dark font-semibold px-6 py-3 rounded-full hover:bg-brand-yellow transition text-sm">
              Pay {{ $priceLabel }} &amp; Register
            </button>
          </div>
        </form>

        <!-- Success panel -->
        <div id="success-panel" class="hidden text-center py-12">
          <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 flex items-center justify-center mb-5">
            <svg class="w-8 h-8 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
              <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
            </svg>
          </div>
          <h2 class="text-2xl font-extrabold text-gray-900">Registration complete!</h2>
          <p class="mt-3 text-gray-600 max-w-md mx-auto">
            You have successfully registered for <strong>{{ $courseName }}</strong> ({{ ucfirst($mode) }}).
            Our team will reach out with your onboarding details.
          </p>
          <a href="{{ route('courses') }}" class="mt-8 inline-flex items-center bg-brand-dark text-white font-semibold px-6 py-2.5 rounded-full hover:bg-brand-green transition text-sm">
            Back to Courses
          </a>
        </div>
      @endif
    </div>
  </main>
@endsection

@section('javascript')
<script src="https://js.paystack.co/v1/inline.js"></script>
<script>
  (function () {
    const form = document.getElementById('enrollment-form');
    if (!form) return;

    const publicKey = '{{ config('services.paystack.public_key') }}';
    const courseName = @json($courseName);
    const mode = @json($mode);
    const submitBtn = document.getElementById('submit-btn');
    const errorEl = document.getElementById('form-error');

    function showError(message) {
      errorEl.textContent = message;
      errorEl.classList.remove('hidden');
      errorEl.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    function collect() {
      const pick = (name) => {
        const el = document.querySelector('input[name="' + name + '"]:checked');
        return el ? el.value : '';
      };
      return {
        first_name: document.getElementById('first-name').value.trim(),
        last_name: document.getElementById('last-name').value.trim(),
        email: document.getElementById('email').value.trim(),
        phone: document.getElementById('phone').value.trim(),
        gender: pick('gender'),
        country: pick('country'),
        city: pick('city'),
        preferred_start_date: pick('preferred_start_date'),
        educational_level: pick('educational_level'),
        current_status: pick('current_status'),
        course_name: courseName,
        mode: mode,
      };
    }

    function validate(data) {
      if (!data.first_name || !data.last_name || !data.email || !data.phone || !data.gender ||
          !data.country || !data.city || !data.preferred_start_date || !data.educational_level || !data.current_status) {
        return 'Please fill in all required fields before continuing.';
      }
      if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(data.email)) {
        return 'Please enter a valid email address.';
      }
      return null;
    }

    let processing = false;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (processing) return;

      errorEl.classList.add('hidden');
      const data = collect();
      const invalid = validate(data);
      if (invalid) { showError(invalid); return; }

      processing = true;
      submitBtn.disabled = true;
      submitBtn.textContent = 'Starting payment…';

      try {
        const initRes = await fetch('/api/enrollments/initialize', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify(data),
        });
        const init = await initRes.json();

        if (!init.success) {
          throw new Error(init.message || 'Unable to start the payment. Please try again.');
        }

        const reference = init.data.reference;
        const amountKobo = Math.round(init.data.amount * 100);

        const handler = PaystackPop.setup({
          key: publicKey,
          email: data.email,
          amount: amountKobo,
          currency: init.data.currency || 'NGN',
          ref: reference,
          callback: function () {
            verifyPayment(reference);
          },
          onClose: function () {
            resetButton();
            showError('Transaction was not completed. You can try again.');
          },
        });
        handler.openIframe();
      } catch (err) {
        resetButton();
        showError(err.message || 'Something went wrong. Please try again.');
      }
    });

    async function verifyPayment(reference) {
      submitBtn.textContent = 'Confirming payment…';
      try {
        const res = await fetch('/api/enrollments/verify', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
          body: JSON.stringify({ reference: reference }),
        });
        const result = await res.json();

        if (result.success) {
          form.classList.add('hidden');
          document.getElementById('success-panel').classList.remove('hidden');
          window.scrollTo({ top: 0, behavior: 'smooth' });
          return;
        }

        throw new Error(result.message || 'We could not confirm your payment. Please contact support with your reference: ' + reference);
      } catch (err) {
        resetButton();
        showError(err.message || 'We could not confirm your payment. Please try again.');
      }
    }

    function resetButton() {
      processing = false;
      submitBtn.disabled = false;
      submitBtn.textContent = 'Pay {{ $priceLabel }} & Register';
    }
  })();
</script>
@endsection
