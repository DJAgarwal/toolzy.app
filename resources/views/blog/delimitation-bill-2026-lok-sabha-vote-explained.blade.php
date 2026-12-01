@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-10 col-xl-9">
            <!-- Article Header -->
            <header class="mb-5 text-center">
                <div class="mb-3">
                    <span class="badge bg-secondary-subtle text-secondary fw-semibold px-3 py-2 rounded-pill">Miscellaneous</span>
                    <span class="badge bg-danger-subtle text-danger fw-semibold px-3 py-2 rounded-pill ms-2">Trending Today</span>
                </div>
                <h1 class="display-5 fw-bold mb-4 text-dark lh-sm">Delimitation Bill 2026 Passes Lok Sabha Vote: 363 Ayes vs. 166 Noes Explained</h1>
                <p class="lead text-secondary max-width-720 mx-auto mb-4">
                    India's biggest political story of the day: how the Delimitation and Women's Reservation constitutional package cleared the Lok Sabha with 363 "Ayes", 166 "Noes", and 1 abstention (530 total MPs participating), what the 850-seat expansion proposes, and what happens next under Article 368.
                </p>
                <div class="d-flex align-items-center justify-content-center text-muted gap-3 small flex-wrap">
                    <span class="d-flex align-items-center"><i class="bi bi-person-circle me-1 text-primary"></i> Toolzy Team</span>
                    <span>•</span>
                    <span class="d-flex align-items-center"><i class="bi bi-calendar3 me-1 text-primary"></i> December 01, 2026</span>
                    <span>•</span>
                    <span class="d-flex align-items-center"><i class="bi bi-clock me-1 text-primary"></i> 8 min read</span>
                </div>
            </header>

            <hr class="my-4 opacity-10">

            <!-- Featured Overview Box -->
            <div class="p-4 mb-5 rounded-4 bg-light border border-primary-subtle shadow-sm">
                <div class="d-flex align-items-start gap-3">
                    <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; flex-shrink: 0;">
                        <i class="bi bi-bank2 fs-4"></i>
                    </div>
                    <div>
                        <h5 class="fw-bold mb-2 text-dark">Executive Summary &amp; Vote Breakdown (Dec 1, 2026)</h5>
                        <ul class="mb-0 text-secondary ps-3 small leading-relaxed">
                            <li><strong>Passed the Lok Sabha Threshold:</strong> Out of <strong>530 MPs participating</strong> in the Lok Sabha division (529 valid Ayes/Noes plus 1 abstention), <strong>353 votes</strong> were needed to clear the two-thirds majority mark of members present and voting. The bill secured <strong>363 "Ayes"</strong> against <strong>166 "Noes"</strong> and <strong>1 abstention</strong>—clearing the threshold by <strong>10 votes</strong>.</li>
                            <li><strong>What the Legislative Package Covers:</strong> The companion bills—including the <em>Constitution (132nd Amendment) Bill, 2026</em>, the <em>Delimitation (Second) Bill, 2026</em>, and the <em>Union Territories Laws (Amendment) Second Bill, 2026</em>—propose a uniform 50% expansion of parliamentary and assembly seats.</li>
                            <li><strong>850-Seat Ceiling &amp; 2051 Freeze:</strong> Raises the Lok Sabha strength ceiling from 550 to <strong>850 seats</strong> while extending the inter-state proportional freeze (anchored to the 1971 Census ratios) until <strong>2051</strong>, alongside enabling the <strong>33% women's reservation quota</strong>.</li>
                            <li><strong>Road Ahead:</strong> Following Lok Sabha passage, the constitutional amendment must still clear the <strong>Rajya Sabha</strong> and secure ratification from at least <strong>50% of State Legislative Assemblies</strong> under Article 368.</li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Table of Contents Quick Links -->
            <div class="p-4 mb-5 rounded-4 bg-body-tertiary border">
                <h6 class="fw-bold text-dark mb-3"><i class="bi bi-list-nested me-2 text-primary"></i> Table of Contents</h6>
                <div class="row g-2 small">
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="#vote-breakdown" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 1. Today's Lok Sabha Vote: 363 Ayes vs. 166 Noes</a></li>
                            <li class="mb-2"><a href="#why-353-needed" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 2. Why 353 Votes Were Needed (The Special Majority Math)</a></li>
                            <li class="mb-2"><a href="#what-is-in-the-bill" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 3. What Is Inside the Delimitation Bill 2026 Package?</a></li>
                            <li class="mb-2"><a href="#womens-reservation" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 4. How It Unlocks the 33% Women's Reservation Quota</a></li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <ul class="list-unstyled mb-0">
                            <li class="mb-2"><a href="#debate-perspectives" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 5. Why It's Trending: Arguments For &amp; Against</a></li>
                            <li class="mb-2"><a href="#what-happens-next" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 6. What Happens Next? Rajya Sabha &amp; State Ratification</a></li>
                            <li class="mb-2"><a href="#faqs" class="text-decoration-none text-secondary hover-link"><i class="bi bi-chevron-right text-primary me-1"></i> 7. Frequently Asked Questions (FAQ)</a></li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Article Body -->
            <article class="blog-content fs-5 leading-relaxed text-dark">

                <!-- Introduction -->
                <section class="mb-5">
                    <p class="lead">
                        Even though Toolzy normally focuses on developer utilities and tech explainers, today's top trending headline across India belongs in our <strong>Miscellaneous</strong> desk: the high-stakes parliamentary vote on the <strong>Delimitation Bill 2026</strong> and its companion constitutional amendment in the Lok Sabha.
                    </p>
                    <p>
                        On <strong>December 1, 2026</strong>, after intense floor debates and fierce opposition pushback, the Lok Sabha voted on the landmark electoral reform package. With <strong>530 MPs participating</strong> (529 valid Ayes/Noes plus 1 abstention) and <strong>353 votes required</strong> to pass the two-thirds threshold, the legislation secured <strong>363 "Ayes"</strong> against <strong>166 "Noes"</strong> and <strong>1 abstention</strong>—passing by a decisive 10-vote margin above the constitutional bar.
                    </p>
                </section>

                <!-- Section 1: Vote Breakdown -->
                <section id="vote-breakdown" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">1. Today's Lok Sabha Vote: 363 Ayes vs. 166 Noes (1 Abstain)</h2>
                    <p>
                        Every major search trend today revolves around the exact division numbers from the Lower House. Here is the complete breakdown of the vote tally:
                    </p>

                    <div class="row g-3 my-4 text-center">
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-4 bg-light border shadow-sm h-100">
                                <span class="badge bg-primary-subtle text-primary mb-2">Total Cast</span>
                                <div class="display-6 fw-bold text-dark">530</div>
                                <small class="text-secondary">529 Ayes/Noes + 1 Abstain</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-4 bg-light border shadow-sm h-100">
                                <span class="badge bg-warning-subtle text-warning-emphasis mb-2">Required</span>
                                <div class="display-6 fw-bold text-dark">353</div>
                                <small class="text-secondary">2/3 Threshold Needed</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-4 bg-success-subtle border border-success-subtle shadow-sm h-100">
                                <span class="badge bg-success mb-2">Passed</span>
                                <div class="display-6 fw-bold text-success">363</div>
                                <small class="text-success-emphasis fw-semibold">Ayes (In Favour)</small>
                            </div>
                        </div>
                        <div class="col-6 col-md-3">
                            <div class="p-3 rounded-4 bg-danger-subtle border border-danger-subtle shadow-sm h-100">
                                <span class="badge bg-danger mb-2">Opposed</span>
                                <div class="display-6 fw-bold text-danger">166</div>
                                <small class="text-danger-emphasis">Noes (+ 1 Abstain)</small>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive my-4">
                        <table class="table table-bordered align-middle shadow-sm bg-white rounded-3 overflow-hidden fs-6">
                            <thead class="table-light">
                                <tr>
                                    <th>Vote Metric</th>
                                    <th>Count</th>
                                    <th>Share / Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td><strong>Total MPs Participating</strong></td>
                                    <td><strong>530</strong></td>
                                    <td>363 Ayes + 166 Noes + 1 Abstention (529 valid Ayes/Noes)</td>
                                </tr>
                                <tr>
                                    <td><strong>Threshold Needed (2/3rds)</strong></td>
                                    <td><strong>353</strong></td>
                                    <td><code>529 &times; 2 &divide; 3 = 352.67 &rarr; 353</code> minimum affirmative votes</td>
                                </tr>
                                <tr class="table-success">
                                    <td><strong>Ayes (In Favour)</strong></td>
                                    <td><strong>363</strong></td>
                                    <td>68.62% of Ayes/Noes (68.49% of 530) — <strong>Passed (+10 over threshold)</strong></td>
                                </tr>
                                <tr>
                                    <td><strong>Noes (Against)</strong></td>
                                    <td><strong>166</strong></td>
                                    <td>31.38% of Ayes/Noes (31.32% of 530)</td>
                                </tr>
                                <tr>
                                    <td><strong>Abstentions</strong></td>
                                    <td><strong>1</strong></td>
                                    <td>0.19% of 530 participating MPs</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>

                <!-- Section 2: Why 353 Votes Were Needed -->
                <section id="why-353-needed" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">2. Why 353 Votes Were Needed (The Special Majority Math)</h2>
                    <p>
                        Unlike ordinary legislation that passes with a simple 50%+1 majority of members present and voting, constitutional amendments in India fall under <strong>Article 368</strong>, which sets a much higher bar—a <strong>special majority</strong>:
                    </p>
                    <ul class="lh-lg">
                        <li><strong>Condition 1 — Majority of Total Membership:</strong> The bill must receive support from more than 50% of the total strength of the House (over 270 votes in the current effective Lok Sabha strength).</li>
                        <li><strong>Condition 2 — Two-Thirds of Members Present &amp; Voting:</strong> At least two-thirds of the MPs voting Ayes or Noes must vote in favour.</li>
                    </ul>
                    <div class="p-4 my-4 rounded-4 bg-primary-subtle border-start border-primary border-4">
                        <p class="fs-5 fw-bold text-primary mb-1">
                            529 &times; (2 / 3) = 352.67 &rarr; 353 votes required
                        </p>
                        <p class="small text-secondary mb-0">
                            With <strong>363 Ayes</strong> against <strong>166 Noes</strong> and <strong>1 abstention</strong>, the government cleared both constitutional conditions—exceeding the majority of total House strength and beating the two-thirds requirement by 10 votes (and even clearing 354 if the 1 abstention is counted in the denominator).
                        </p>
                    </div>
                </section>

                <!-- Section 3: What Is Inside the Delimitation Bill 2026 Package -->
                <section id="what-is-in-the-bill" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">3. What Is Inside the Delimitation Bill 2026 Package?</h2>
                    <p>
                        Following the withdrawal of an earlier proposal in April 2026 (the 131st Amendment Bill), the Union Government introduced a revised, three-bill legislative package in late November 2026:
                    </p>
                    <ol class="lh-lg">
                        <li><strong>The Constitution (132nd Amendment) Bill, 2026</strong></li>
                        <li><strong>The Delimitation (Second) Bill, 2026</strong></li>
                        <li><strong>The Union Territories Laws (Amendment) Second Bill, 2026</strong></li>
                    </ol>

                    <div class="row g-3 my-4">
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 bg-body-tertiary border h-100">
                                <span class="badge bg-primary mb-2">Seat Expansion</span>
                                <h5 class="fw-bold text-dark">50% Uniform Hike</h5>
                                <p class="small text-secondary mb-0">
                                    Raises the maximum strength of the <strong>Lok Sabha from 550 to 850 seats</strong> (815 for States and 35 for Union Territories) and lifts the State Legislative Assembly cap from 500 to <strong>650 seats</strong>.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 bg-body-tertiary border h-100">
                                <span class="badge bg-info text-dark mb-2">Federal Balance</span>
                                <h5 class="fw-bold text-dark">1971 Ratio Frozen to 2051</h5>
                                <p class="small text-secondary mb-0">
                                    Every State and UT gets a uniform 50% increase, keeping each state's relative share of seats anchored to the <strong>1971 Census proportions until 2051</strong> so lower-population-growth states do not lose parliamentary weight.
                                </p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="p-4 rounded-4 bg-body-tertiary border h-100">
                                <span class="badge bg-success mb-2">Redrawing Maps</span>
                                <h5 class="fw-bold text-dark">Fresh Delimitation</h5>
                                <p class="small text-secondary mb-0">
                                    Authorizes a fresh Delimitation Commission exercise within each state based on updated census data to carve out the expanded constituencies and apply seat reservations fairly.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 4: Women's Reservation -->
                <section id="womens-reservation" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">4. How It Unlocks the 33% Women's Reservation Quota</h2>
                    <p>
                        One of the central reasons this bill was fast-tracked in late 2026 is its direct link to the <strong>106th Constitution Amendment Act</strong> (the <em>Nari Shakti Vandan Adhiniyam</em>, passed in 2023), which mandated <strong>33% reservation for women</strong> in the Lok Sabha and State Assemblies—subject to a delimitation exercise.
                    </p>
                    <p>
                        By expanding total Lok Sabha and Assembly seats by 50% across the board, the 2026 package creates room to reserve one-third of all constituencies for women (including within SC/ST reserved seats) <strong>without shrinking the existing number of open/general seats</strong>, aiming to make the quota operational before the <strong>2029 general elections</strong>.
                    </p>
                </section>

                <!-- Section 5: Debate & Perspectives -->
                <section id="debate-perspectives" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">5. Why It's Trending: Key Arguments For &amp; Against</h2>
                    <p>
                        With 363 Ayes against 166 Noes (and 1 abstention), the bill generated fierce debate across political lines, making "delimitation bill" one of the most searched topics of the day:
                    </p>

                    <div class="row g-3 my-4">
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border bg-light h-100">
                                <h5 class="fw-bold text-success mb-3"><i class="bi bi-check2-circle me-2"></i>Arguments in Favor</h5>
                                <ul class="small text-secondary mb-0 ps-3 lh-lg">
                                    <li><strong>Accelerates Women's Reservation:</strong> Provides the legal and seat-capacity pathway to implement 33% women's representation ahead of 2029.</li>
                                    <li><strong>Protects Southern &amp; Smaller States:</strong> Freezing inter-state seat shares at 1971 levels until 2051 ensures states that controlled population growth aren't penalized.</li>
                                    <li><strong>Better Constituent Ratio:</strong> Expands MP numbers to reflect a 1.4-billion+ population, improving representative-to-voter ratios.</li>
                                </ul>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-4 rounded-4 border bg-light h-100">
                                <h5 class="fw-bold text-danger mb-3"><i class="bi bi-exclamation-triangle me-2"></i>Opposition &amp; Criticisms</h5>
                                <ul class="small text-secondary mb-0 ps-3 lh-lg">
                                    <li><strong>Census &amp; Timing Concerns:</strong> Critics questioned using older census baselines for intra-state redrawing rather than waiting for a fresh decennial census.</li>
                                    <li><strong>Federalism &amp; Seat Rotation:</strong> Opposition parties raised objections over how reserved women's seats will be selected and rotated across constituencies.</li>
                                    <li><strong>Procedural Pushback:</strong> Sharp disagreements over parliamentary consultation timelines led to heated protests before and during the division vote.</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 6: What Happens Next -->
                <section id="what-happens-next" class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">6. What Happens Next? The Road to Law Under Article 368</h2>
                    <p>
                        Clearing the Lok Sabha with 363 votes is a decisive milestone, but a constitutional amendment altering state representation does not become law overnight. Here is the remaining legislative roadmap:
                    </p>

                    <div class="p-4 rounded-4 bg-light border my-4">
                        <div class="row text-center g-2 small">
                            <div class="col-md-3 col-6">
                                <div class="p-3 bg-white rounded-3 border border-success shadow-sm h-100">
                                    <span class="badge bg-success mb-2">Step 1: Done</span>
                                    <strong class="d-block mb-1 text-dark">Lok Sabha Vote</strong>
                                    Passed with 363 Ayes vs. 166 Noes (1 abstain)
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 2</span>
                                    <strong class="d-block mb-1 text-dark">Rajya Sabha</strong>
                                    Requires special majority in the Upper House
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-primary mb-2">Step 3</span>
                                    <strong class="d-block mb-1 text-dark">State Ratification</strong>
                                    Approval by at least 50% of State Assemblies
                                </div>
                            </div>
                            <div class="col-md-3 col-6">
                                <div class="p-3 bg-white rounded-3 border shadow-sm h-100">
                                    <span class="badge bg-secondary mb-2">Step 4</span>
                                    <strong class="d-block mb-1 text-dark">Assent &amp; Mapping</strong>
                                    Presidential assent &amp; Delimitation Commission
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Section 7: FAQs -->
                <section id="faqs" class="mb-5">
                    <h2 class="fw-bold mb-4 fs-2 text-dark">7. Frequently Asked Questions (FAQ)</h2>
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH1">
                                <button class="accordion-button fw-semibold text-dark" type="button" data-bs-toggle="collapse" data-bs-target="#faqC1" aria-expanded="true">
                                    Did the Delimitation Bill 2026 pass in the Lok Sabha?
                                </button>
                            </h2>
                            <div id="faqC1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Yes. In the December 1, 2026 Lok Sabha division vote, 530 MPs participated (529 valid Ayes/Noes plus 1 abstention). The bill secured 363 Ayes against 166 Noes and 1 abstention, comfortably clearing the 353-vote two-thirds special majority threshold.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH2">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC2">
                                    Why were 353 votes needed to pass the vote?
                                </button>
                            </h2>
                            <div id="faqC2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Under Article 368 of the Indian Constitution, a constitutional amendment bill requires a special majority: a majority of the total membership of the House plus at least two-thirds of the members present and voting. With 529 members voting Ayes or Noes (excluding the 1 abstention), two-thirds equals 353 votes—and 363 Ayes cleared that bar by 10 votes.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH3">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC3">
                                    How many seats will the Lok Sabha have under the new bill?
                                </button>
                            </h2>
                            <div id="faqC3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    The Constitution (132nd Amendment) Bill, 2026 and Delimitation (Second) Bill, 2026 propose a uniform 50% expansion of seats, raising the maximum ceiling of the Lok Sabha from 550 to 850 seats (up to 815 from States and 35 from Union Territories), while lifting the State Assembly ceiling from 500 to 650 seats.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH4">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC4">
                                    Will southern or low-population-growth states lose seats?
                                </button>
                            </h2>
                            <div id="faqC4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    No. Under the 2026 legislative package, every State and Union Territory receives a uniform 50% increase in seats, and the inter-state proportional allocation based on the 1971 Census is frozen until 2051—preserving each state's relative share of representation.
                                </div>
                            </div>
                        </div>

                        <div class="accordion-item border rounded-3 mb-2">
                            <h2 class="accordion-header" id="faqH5">
                                <button class="accordion-button fw-semibold text-dark collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faqC5">
                                    Is the Delimitation Bill already law after the Lok Sabha vote?
                                </button>
                            </h2>
                            <div id="faqC5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body text-secondary small">
                                    Not yet. After passing the Lok Sabha, the constitutional amendment must pass the Rajya Sabha by a special majority and then be ratified by at least half of India's State Legislative Assemblies under Article 368 before receiving Presidential assent.
                                </div>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Conclusion -->
                <section class="mb-5">
                    <h2 class="fw-bold mb-3 fs-2 text-dark">Conclusion</h2>
                    <p>
                        With <strong>363 Ayes</strong> against <strong>166 Noes</strong> and <strong>1 abstention</strong> (530 MPs participating), the Delimitation Bill 2026 package has cleared its crucial first parliamentary test in the Lok Sabha. Whether you follow the story for its impact on the 33% women's reservation quota, the proposed jump to an 850-seat Parliament, or the federal freeze until 2051, all eyes now shift to the Rajya Sabha and state legislatures in the weeks ahead.
                    </p>
                </section>

            </article>

            <!-- Cross-Link Related Tool Boxes -->
            <div class="p-4 my-4 rounded-4 bg-primary-subtle border border-primary-subtle shadow-sm">
                <div class="d-flex align-items-center gap-3">
                    <div class="bg-primary text-white rounded-3 p-2 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; flex-shrink: 0;">
                        <i class="bi bi-file-earmark-text fs-3"></i>
                    </div>
                    <div class="flex-grow-1">
                        <span class="badge bg-primary text-white mb-1">Free Utility</span>
                        <h5 class="fw-bold mb-1">
                            <a href="{{ url('/tools/word-character-counter') }}" class="text-dark text-decoration-none hover-link">
                                Word &amp; Character Counter
                            </a>
                        </h5>
                        <p class="small text-secondary mb-0">Drafting an editorial, news summary, or UPSC study notes on the Delimitation Bill? Check word counts, reading time, and character limits instantly—or jot down quick notes in our <a href="{{ url('/tools/online-notepad') }}" class="text-primary fw-semibold text-decoration-none">Online Notepad</a>.</p>
                    </div>
                    <a href="{{ url('/tools/word-character-counter') }}" class="btn btn-sm btn-primary rounded-pill px-3 text-nowrap d-none d-md-inline-block">
                        Open Counter <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <!-- Call to Action Card -->
            <div class="p-4 mt-5 bg-light rounded-4 border text-center shadow-sm">
                <h4 class="fw-bold mb-2">Explore All Free Creative &amp; Developer Tools on Toolzy</h4>
                <p class="text-secondary mb-3">From text utilities and PDF tools to developer formatters, Toolzy provides 100% private, free web utilities.</p>
                <a href="{{ url('/tools') }}" class="btn btn-primary rounded-pill px-4 py-2 fw-semibold">
                    Explore All Free Tools <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>

            <!-- Article Navigation -->
            <div class="mt-4 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <a href="{{ url('/blog') }}" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-arrow-left me-1"></i> Back to All Blogs
                </a>
                <a href="{{ url('/blog/what-is-mcp-model-context-protocol-explained') }}" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                    Read: What Is MCP (Model Context Protocol)? <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
