                    <div class="content">
                        <div class="row justify-content-center">
                            <div class="col-lg-8">
                                <form class="form" method="post">
                                    <p class="text-center text-danger fs-12px mb-30">The field required is mark as *</p>
                                    <div class="row">
                                        <div class="col-lg-6">
                                            <div class="form-group mb-20">
                                                <input type="text" name="fullname" id="fullname" class="form-control" placeholder="Name *" required> 
                                                <script>
                                                    // Capitalize the first letter of each word in the input field
                                                    document.getElementById('fullname').addEventListener('input', function () {
                                                        this.value = this.value.replace(/\b\w/g, function (l) {
                                                            return l.toUpperCase();
                                                        });
                                                    });
                                                </script>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group mb-20">
                                                <input type="email" name="contact_email" id="contact_email" class="form-control" placeholder="Email Address *" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group mb-20">
                                                <input type="text" name="company_name" id="company_name" class="form-control" placeholder="Company Name (optional)">
                                                <script>
                                                    // Capitalize the first letter of each word in the input field
                                                    document.getElementById('company_name').addEventListener('input', function () {
                                                        this.value = this.value.replace(/\b\w/g, function (l) {
                                                            return l.toUpperCase();
                                                        });
                                                    });
                                                </script>
                                            </div>
                                        </div>
                                        <div class="col-lg-6">
                                            <div class="form-group mb-20">
                                                <input type="tel" name="hp" id="hp" class="form-control"  style="width: 350px !important;" placeholder="Phone Number *" required>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group mb-20">
                                                <select name="subject" id="subject" class="form-select" required>
                                                    <option value="" selected disabled>Subject</option>
                                                    <option value="1">Enquiry</option>
                                                    <option value="2">Feedback</option>
                                                    <option value="3">Compliant</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-lg-12">
                                            <div class="form-group">
                                                <textarea rows="10" name="message" id="message" class="form-control" placeholder="How can we help you?"></textarea>
                                            </div>
                                        </div>

                                        <!-- alert message -->
                                        <div class="my-3">
                                            <div id="response"></div>
                                        </div>
                                        <div class="col-lg-12 text-center">
                                            <button type="submit" id="submitBtn" class="butn bg-darkBlue2 border-0 rounded-3 text-white">Send Your Request</button>

                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <img src="assets/img/icons/contact_a.png" alt="" class="contact_a">
                        <img src="assets/img/icons/contact_message.png" alt="" class="contact_message">
                    </div>