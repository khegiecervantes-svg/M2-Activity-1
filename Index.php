<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Calculator</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f0fdf4;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
        }

        .header {
            background: #10b981;
            color: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px 10px 0 0;
            margin-bottom: 20px;
        }

        .header h1 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .input-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .section-title {
            color: #047857;
            font-size: 1.3rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e2e8f0;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #334155;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .amount-display {
            font-size: 2.8rem;
            font-weight: bold;
            color: #10b981;
            text-align: center;
            margin: 20px 0;
            padding: 15px;
            background: #f0fdf4;
            border-radius: 8px;
            border: 2px solid #d1fae5;
        }

        input[type="range"] {
            width: 100%;
            margin: 15px 0;
            height: 8px;
            border-radius: 4px;
            background: #d1fae5;
        }

        .amount-input-container {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .currency {
            font-size: 1.2rem;
            font-weight: bold;
            color: #047857;
        }

        input[type="number"] {
            flex: 1;
            padding: 12px;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            font-size: 1.1rem;
        }

        input[type="number"]:focus {
            outline: none;
            border-color: #10b981;
        }

        .terms-container {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-top: 15px;
        }

        @media (max-width: 600px) {
            .terms-container {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .term-option {
            padding: 15px 10px;
            background: white;
            border: 2px solid #e2e8f0;
            border-radius: 6px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s;
        }

        .term-option:hover {
            border-color: #10b981;
            transform: translateY(-2px);
        }

        .term-option.selected {
            background: #10b981;
            color: white;
            border-color: #10b981;
            font-weight: bold;
        }

        .calculate-btn {
            width: 100%;
            padding: 16px;
            background: #10b981;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 1.2rem;
            font-weight: bold;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            transition: background 0.3s;
        }

        .calculate-btn:hover {
            background: #0da271;
        }

        .results-section {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }

        .results-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-top: 20px;
        }

        @media (max-width: 600px) {
            .results-grid {
                grid-template-columns: 1fr;
            }
        }

        .result-card {
            background: #f8fafc;
            padding: 20px;
            border-radius: 8px;
            border-left: 4px solid #10b981;
        }

        .result-label {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 8px;
        }

        .result-value {
            font-size: 1.8rem;
            font-weight: bold;
            color: #047857;
        }

        .summary-section {
            background: #d1fae5;
            padding: 20px;
            border-radius: 8px;
            margin-top: 25px;
        }

        .summary-title {
            color: #047857;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .summary-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
        }

        @media (max-width: 600px) {
            .summary-grid {
                grid-template-columns: 1fr;
            }
        }

        .summary-item {
            background: white;
            padding: 15px;
            border-radius: 6px;
            text-align: center;
        }

        .summary-label {
            color: #64748b;
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .summary-value {
            color: #047857;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .placeholder {
            text-align: center;
            padding: 40px 20px;
            color: #64748b;
        }

        .placeholder i {
            font-size: 3.5rem;
            color: #10b981;
            margin-bottom: 15px;
        }

        .placeholder h3 {
            color: #047857;
            margin-bottom: 10px;
        }

        .error-message {
            background: #fee2e2;
            color: #dc2626;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            border-left: 4px solid #dc2626;
        }

        .footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-calculator"></i> Loan Calculator</h1>
            <p>Quick and easy loan payment calculator</p>
        </div>

        <!-- Input Section -->
        <div class="input-section">
            <div class="section-title">
                <i class="fas fa-edit"></i>
                Enter Loan Details
            </div>
            
            <form method="POST" action="">
                <!-- Loan Amount -->
                <div class="form-group">
                    <label for="amount">
                        <i class="fas fa-money-bill-wave"></i>
                        Loan Amount
                    </label>
                    
                    <div class="amount-display" id="amount-display">
                        ₱<?php echo isset($_POST['amount']) ? number_format($_POST['amount']) : '15,000'; ?>
                    </div>
                    
                    <input type="range" 
                           id="amount-slider" 
                           min="500" 
                           max="50000" 
                           step="100"
                           value="<?php echo isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '15000'; ?>">
                    
                    <div class="amount-input-container">
                        <span class="currency">₱</span>
                        <input type="number" 
                               id="amount" 
                               name="amount" 
                               placeholder="Enter amount"
                               min="500" 
                               max="50000"
                               value="<?php echo isset($_POST['amount']) ? htmlspecialchars($_POST['amount']) : '15000'; ?>"
                               required>
                    </div>
                </div>

                <!-- Loan Term -->
                <div class="form-group">
                    <label>
                        <i class="fas fa-calendar-alt"></i>
                        Payment Term (Months)
                    </label>
                    
                    <div class="terms-container">
                        <?php
                        $terms = [
                            '1' => '1 Month',
                            '3' => '3 Months', 
                            '6' => '6 Months',
                            '9' => '9 Months',
                            '12' => '12 Months',
                            '24' => '24 Months'
                        ];
                        
                        $selected_term = isset($_POST['term']) ? $_POST['term'] : '12';
                        
                        foreach ($terms as $months => $label) {
                            $selected = ($selected_term == $months) ? 'selected' : '';
                            echo "
                            <div class='term-option {$selected}' onclick=\"selectTerm({$months})\">
                                {$label}
                                <input type='radio' name='term' value='{$months}' id='term{$months}' 
                                       style='display:none' " . ($selected_term == $months ? 'checked' : '') . ">
                            </div>";
                        }
                        ?>
                    </div>
                </div>

                <!-- Calculate Button -->
                <button type="submit" class="calculate-btn">
                    <i class="fas fa-calculator"></i>
                    Calculate Loan Payments
                </button>
            </form>
        </div>

        <!-- Results Section -->
        <div class="results-section">
            <div class="section-title">
                <i class="fas fa-chart-pie"></i>
                Payment Results
            </div>
            
            <?php
            if ($_SERVER["REQUEST_METHOD"] == "POST") {
                $loan_amount = floatval($_POST['amount']);
                $term_months = intval($_POST['term']);
                
                // Validate loan amount
                if ($loan_amount < 500 || $loan_amount > 50000) {
                    echo "<div class='error-message'>
                            <i class='fas fa-exclamation-triangle'></i>
                            <div>
                                <strong>Invalid Amount</strong>
                                <p style='margin-top: 5px;'>Please enter an amount between ₱500 and ₱50,000</p>
                            </div>
                          </div>";
                } else {
                    // Calculate loan details
                    $monthly_interest_rate = 0.015; // 1.5% per month
                    $monthly_rate = $monthly_interest_rate;
                    $principal = $loan_amount;
                    $n = $term_months;
                    
                    if ($n == 1) {
                        $monthly_payment = $principal * (1 + $monthly_rate);
                    } else {
                        $monthly_payment = ($principal * $monthly_rate * pow(1 + $monthly_rate, $n)) / 
                                          (pow(1 + $monthly_rate, $n) - 1);
                    }
                    
                    $total_payment = $monthly_payment * $n;
                    $total_interest = $total_payment - $principal;
                    $monthly_interest_amount = $total_interest / $n;
                    
                    // Display results
                    echo "<div class='results-grid'>";
                    
                    $results = [
                        ['icon' => 'fas fa-calendar-check', 'label' => 'Monthly Payment', 'value' => number_format($monthly_payment, 2)],
                        ['icon' => 'fas fa-chart-line', 'label' => 'Monthly Interest', 'value' => number_format($monthly_interest_amount, 2)],
                        ['icon' => 'fas fa-chart-pie', 'label' => 'Total Interest', 'value' => number_format($total_interest, 2)],
                        ['icon' => 'fas fa-file-invoice-dollar', 'label' => 'Total Amount', 'value' => number_format($total_payment, 2)]
                    ];
                    
                    foreach ($results as $result) {
                        echo "
                        <div class='result-card'>
                            <div class='result-label'>
                                <i class='{$result['icon']}'></i> {$result['label']}
                            </div>
                            <div class='result-value'>₱{$result['value']}</div>
                        </div>";
                    }
                    
                    echo "</div>";
                    
                    // Summary
                    echo "
                    <div class='summary-section'>
                        <div class='summary-title'>
                            <i class='fas fa-clipboard-list'></i>
                            Loan Summary
                        </div>
                        <div class='summary-grid'>
                            <div class='summary-item'>
                                <div class='summary-label'>Loan Amount</div>
                                <div class='summary-value'>₱" . number_format($loan_amount, 2) . "</div>
                            </div>
                            <div class='summary-item'>
                                <div class='summary-label'>Term</div>
                                <div class='summary-value'>{$term_months} Months</div>
                            </div>
                            <div class='summary-item'>
                                <div class='summary-label'>Interest Rate</div>
                                <div class='summary-value'>1.5% per month</div>
                            </div>
                            <div class='summary-item'>
                                <div class='summary-label'>Total Payments</div>
                                <div class='summary-value'>{$term_months}</div>
                            </div>
                        </div>
                    </div>";
                }
            } else {
                // Default placeholder
                echo "
                <div class='placeholder'>
                    <i class='fas fa-calculator'></i>
                    <h3>Ready to Calculate</h3>
                    <p>Enter your loan details above and click 'Calculate' to see your payment breakdown</p>
                    <div style='margin-top: 20px; padding: 15px; background: #f1f5f9; border-radius: 6px;'>
                        <div style='display: flex; align-items: center; gap: 10px; margin-bottom: 5px;'>
                            <i class='fas fa-lightbulb' style='color: #10b981;'></i>
                            <strong>Tip:</strong>
                        </div>
                        <p style='font-size: 0.9rem;'>Adjust the loan amount using the slider or input field, then choose your payment term.</p>
                    </div>
                </div>";
            }
            ?>
        </div>

    <script>
        // Interactive JavaScript
        const amountInput = document.getElementById('amount');
        const amountSlider = document.getElementById('amount-slider');
        const amountDisplay = document.getElementById('amount-display');
        
        // Format number with commas
        function formatNumber(num) {
            return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        }
        
        // Update amount display
        function updateAmountDisplay(value) {
            amountDisplay.textContent = '₱' + formatNumber(value);
            amountInput.value = value;
            amountSlider.value = value;
        }
        
        // Sync input and slider
        amountInput.addEventListener('input', function() {
            updateAmountDisplay(this.value);
        });
        
        amountSlider.addEventListener('input', function() {
            updateAmountDisplay(this.value);
        });
        
        // Keyboard shortcuts for amount input
        amountInput.addEventListener('keydown', function(e) {
            if (e.key === 'ArrowUp') {
                e.preventDefault();
                let newValue = parseInt(this.value) + 100;
                if (newValue <= 50000) updateAmountDisplay(newValue);
            }
            if (e.key === 'ArrowDown') {
                e.preventDefault();
                let newValue = parseInt(this.value) - 100;
                if (newValue >= 500) updateAmountDisplay(newValue);
            }
        });
        
        // Select term function
        function selectTerm(months) {
            // Remove selected class from all options
            document.querySelectorAll('.term-option').forEach(option => {
                option.classList.remove('selected');
            });
            
            // Add selected class to clicked option
            event.target.closest('.term-option').classList.add('selected');
            
            // Check the corresponding radio button
            document.getElementById('term' + months).checked = true;
        }
        
        // Initialize
        updateAmountDisplay(amountInput.value);
    </script>
</body>
</html>