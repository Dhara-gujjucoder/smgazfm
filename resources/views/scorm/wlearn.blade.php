<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    var API_1484_11 = {}; // SCORM API

    (function($) {
        setupScormApi();

        function setupScormApi() {
            API_1484_11.Initialize = Initialize;
            API_1484_11.Commit = Commit;
            API_1484_11.Terminate = Terminate;
            API_1484_11.GetValue = GetValue;
            API_1484_11.SetValue = SetValue;
            API_1484_11.GetErrorString = GetErrorString;
            API_1484_11.GetDiagnostic = GetDiagnostic;
            API_1484_11.GetLastError = GetLastError;
        }

        function displayLog(textToDisplay) {
            console.log(textToDisplay);
        }

        function Initialize(parameter) {
            displayLog('Initialize ' + parameter);
            return "true"; // SCORM expects a string "true"
        }

        function Commit(parameter) {
            displayLog('Commit: ' + parameter);
            return "true";
        }

        function Terminate(parameter) {
            displayLog('Terminate ' + parameter);
            return "true";
        }

        function GetValue(name) {
            displayLog('GetValue ' + name);
            return ""; // Return empty string if no value found
        }

        function SetValue(name, value) {
            displayLog('SetValue ' + name + ' = ' + value);
            return "true"; 
        }

        function GetErrorString() {
            return "No error"; // SCORM requires an error string
        }

        function GetDiagnostic() {
            return "No diagnostic info";
        }

        function GetLastError() {
            return "0"; // No error
        }
    })(jQuery);

    //  **Make API available to the SCORM window**
    window.API_1484_11 = API_1484_11; // SCORM will now find this API

    // Open SCORM in a new window
    var scormWindow = window.open(
        "{{ $course_url }}?session_key={{ $sessionKey }}",
        "ScormCourse",
        "width=1200,height=800,resizable=yes,scrollbars=yes"
    );

    // If the window fails to open (popup blocked), show a manual link
    if (!scormWindow || scormWindow.closed || typeof scormWindow.closed == 'undefined') {
        document.write(
            "<p>Popup blocked! <a href='{{ $course_url }}?session_key={{ $sessionKey }}' target='_blank'>Click here</a> to open the course.</p>"
        );
    }
</script>
