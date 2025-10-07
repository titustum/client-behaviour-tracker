<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Client Behaviour Tracker</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-900">
  <div class="max-w-3xl mx-auto p-6 bg-white shadow-md mt-10 rounded-lg">
    <h1 class="text-2xl font-bold mb-4">Client Behaviour Tracker</h1>
    <p class="text-sm text-gray-600 mb-6">
      When you submit this form, it will not automatically collect your details like name and email address unless you provide it yourself.
    </p>

    <form action="#" method="POST" class="space-y-6">

      <!-- Select Client -->
      <div>
        <label class="block font-semibold mb-1">Select Client</label>
        <select name="client" required class="w-full border rounded p-2">
          <option value="">-- Select Client --</option>
          <option value="mitchel">Mitchel Martin</option>
          <option value="jane">Jane Doe</option>
          <option value="john">John Smith</option>
          <option value="other">Other</option>
        </select>
        <input type="text" name="clientOther" placeholder="Enter client name" class="mt-2 w-full border rounded p-2 hidden" />
      </div>

      <!-- Date -->
      <div>
        <label class="block font-semibold mb-1">1. Please Enter Today's Date</label>
        <input type="date" name="date" required class="w-full border rounded p-2">
      </div>

      <!-- Employee Name -->
      <div>
        <label class="block font-semibold mb-1">2. Support Employee Name</label>
        <input type="text" name="employeeName" required class="w-full border rounded p-2">
      </div>

      <!-- Behaviours of Concern -->
      <div>
        <label class="block font-semibold mb-1">3. Did the client display any behaviours of concern during your shift?</label>
        <select name="behaviourConcern" required class="w-full border rounded p-2">
          <option value="no">No, behaviours of concern</option>
          <option value="yes">Yes, behaviours of concern exhibited - including being awake overnight</option>
        </select>
      </div>

      <!-- When did the behaviour occur -->
      <div>
        <label class="block font-semibold mb-1">4. When did the behaviour occur?</label>
        <select name="behaviourTime" required class="w-full border rounded p-2">
          <option value="earlyMorning">Early Morning - 12am-6am</option>
          <option value="morning">Morning - 6am-11am</option>
          <option value="afternoon">Afternoon - 1pm-6pm</option>
          <option value="evening">Evening - 6pm-12am</option>
        </select>
      </div>

      <!-- Where did the behaviour occur -->
      <div>
        <label class="block font-semibold mb-1">5. Where did the behaviour occur?</label>
        <select name="behaviourLocation" required class="w-full border rounded p-2">
          <option value="home">At home</option>
          <option value="community">In the community</option>
          <option value="car">In the car</option>
          <option value="other">Other</option>
        </select>
        <input type="text" name="behaviourLocationOther" placeholder="Enter location" class="mt-2 w-full border rounded p-2 hidden" />
      </div>

      <!-- Behaviour Type -->
      <div>
        <label class="block font-semibold mb-1">6. What is the behaviour of concern?</label>
        <select name="behaviourType" required class="w-full border rounded p-2">
          <option value="verbal">Verbal aggression - yelling/screaming/swearing</option>
          <option value="physical">Physical aggression - kicking, punching</option>
          <option value="property">Property damage</option>
          <option value="substance">Harm to self - Substance Use</option>
          <option value="wandering">Harm to self - Wandering/leaving placement</option>
          <option value="other">Other</option>
        </select>
        <input type="text" name="behaviourTypeOther" placeholder="Enter behaviour" class="mt-2 w-full border rounded p-2 hidden" />
      </div>

      <!-- Trigger -->
      <div>
        <label class="block font-semibold mb-1">7. What triggered the behaviour?</label>
        <select name="trigger" required class="w-full border rounded p-2">
          <option value="routineChange">Change in routine</option>
          <option value="newEnvironment">New/unfamiliar environments</option>
          <option value="loud">Loud or overstimulating environments</option>
          <option value="instruction">Instruction or demand given</option>
          <option value="unwell">Feeling unwell or in pain</option>
          <option value="anxiety">High levels of anxiety</option>
          <option value="other">Other</option>
        </select>
        <input type="text" name="triggerOther" placeholder="Enter trigger" class="mt-2 w-full border rounded p-2 hidden" />
      </div>

      <!-- Outcome -->
      <div>
        <label class="block font-semibold mb-1">8. What occurred after the behaviour?</label>
        <select name="outcome" required class="w-full border rounded p-2">
          <option value="itemGranted">Access to an item or activity was granted</option>
          <option value="attention">Social connection/attention was received</option>
          <option value="sensory">Sensory was achieved or removed</option>
          <option value="escape">Escaped from a demand, task, or activity</option>
          <option value="other">Other</option>
        </select>
        <input type="text" name="outcomeOther" placeholder="Enter outcome" class="mt-2 w-full border rounded p-2 hidden" />
      </div>

      <!-- Overnight -->
      <div>
        <label class="block font-semibold mb-1">9. Overnight Reporting - Was the client up overnight?</label>
        <select name="overnight" required class="w-full border rounded p-2">
          <option value="yes">Yes</option>
          <option value="no">No</option>
          <option value="other">Other</option>
        </select>
        <input type="text" name="overnightOther" placeholder="Explain" class="mt-2 w-full border rounded p-2 hidden" />
      </div>

      <!-- Overnight Report Notes -->
      <div>
        <label class="block font-semibold mb-1">10. Overnight Report (Times, prompts, interactions, etc)</label>
        <textarea name="overnightReport" rows="4" required class="w-full border rounded p-2"></textarea>
      </div>

      <!-- Submit -->
      <div>
        <button type="submit" class="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 font-semibold">
          Submit
        </button>
      </div>
    </form>

    <p class="text-xs text-gray-500 mt-6 border-t pt-4">
      Never give out your password. This form does not collect data automatically.
    </p>
  </div>

  <!-- JavaScript for dynamic 'Other' inputs -->
  <script>
    const otherFields = [
      { select: "client", input: "clientOther" },
      { select: "behaviourLocation", input: "behaviourLocationOther" },
      { select: "behaviourType", input: "behaviourTypeOther" },
      { select: "trigger", input: "triggerOther" },
      { select: "outcome", input: "outcomeOther" },
      { select: "overnight", input: "overnightOther" }
    ];

    otherFields.forEach(({ select, input }) => {
      const selectEl = document.querySelector(`[name="${select}"]`);
      const inputEl = document.querySelector(`[name="${input}"]`);

      if (selectEl && inputEl) {
        selectEl.addEventListener("change", () => {
          inputEl.classList.toggle("hidden", selectEl.value !== "other");
        });
      }
    });
  </script>
</body>
</html>
