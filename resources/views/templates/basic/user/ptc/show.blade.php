    <style>
        * {
            background-color: #C3DCF5;
            color: white; /* Set text color to white for better visibility */
        }

        /* Additional styles for specific elements */
        body {
            margin: 0; /* Remove default margin to fill the entire viewport */
            padding: 20px; /* Optional: Add padding to create some spacing around the content */
        }

        /* Add more CSS rules for specific elements if needed */
    </style>

                                    <center>
                                    </center>
                                    <!--- Line --->
                                    <!--- Line/ --->
                                    <form action="{{ route('user.ptc.confirm', encrypt($ptc->id.'|'.auth()->user()->id)) }}" id="confirm-form" method="post">
                                        @csrf
                                        <button class="btn btn-primary btn-lg btn-block" id="confirm" type="submit">
                                            Precessing...
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--- Code Ends --->
        </div>
    </div>
</div>

<script src="/assets/global/js/jquery-3.6.0.min.js"></script>

<script>
    (function ($, document) {
        "use strict";
        function confirmEnergy() {
            var confirmButton = document.getElementById("confirm");
            confirmButton.innerHTML = "Opeaning Youtube";
            confirmButton.removeAttribute('disabled');
            document.getElementById("confirm-form").submit();
        }
        function move() {
            var elem = document.getElementById("myBar");
            var width = 0;
            var id = setInterval(frame, 10);
            function frame() {
                if (width >= 100) {
                    clearInterval(id);
                    setTimeout(confirmEnergy, 100);
                } else {
                    width++;
                    elem.style.width = width + '%';
                    elem.innerHTML = width + '%';
                }
            }
        }
        window.onload = move;
    })(jQuery, document);
</script>
