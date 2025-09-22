<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\ServiceStatus;

class ServiceStatusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $services = [
            [
                'title' => 'Mobile Number Update',
                'slug' => 'mobile-number-update',
                'alert' => 'Mobile number update service is now available! Update your mobile number linked to Aadhaar quickly and securely.',
                'alert_status' => true,
                'hindi_alert' => 'मोबाइल नंबर अपडेट सेवा अब उपलब्ध है! अपना Aadhaar से जुड़ा मोबाइल नंबर तुरंत और सुरक्षित रूप से अपडेट करें।',
                'header_slider' => 'Get your mobile number updated in your Aadhaar card within 24 hours!',
                'header_slider_status' => true,
                'slider' => 'Mobile Number Update Service - Fast, Secure, and Reliable. Our expert team ensures your mobile number is updated in your Aadhaar card quickly and efficiently.',
                'hindi_slider' => 'मोबाइल नंबर अपडेट सेवा - तेज़, सुरक्षित और विश्वसनीय। हमारी विशेषज्ञ टीम सुनिश्चित करती है कि आपका मोबाइल नंबर आपके Aadhaar कार्ड में तुरंत और कुशलता से अपडेट हो जाए।',
                'slider_status' => true,
                'service_status' => true,
                'present_amount' => 50.00,
                'old_amount' => null,
            ],
            // [
            //     'title' => 'PAN Card Application',
            //     'slug' => 'pan-card-application',
            //     'alert' => 'Apply for your PAN card online! Get your PAN card delivered to your doorstep.',
            //     'alert_status' => false,
            //     'hindi_alert' => 'अपना PAN कार्ड ऑनलाइन आवेदन करें! अपना PAN कार्ड अपने दरवाजे पर प्राप्त करें।',
            //     'header_slider' => 'Apply for PAN card online - Quick and easy process!',
            //     'header_slider_status' => false,
            //     'slider' => 'PAN Card Application Service - Complete your PAN card application online with our step-by-step guidance and document verification.',
            //     'hindi_slider' => 'PAN कार्ड आवेदन सेवा - हमारे चरण-दर-चरण मार्गदर्शन और दस्तावेज़ सत्यापन के साथ अपना PAN कार्ड आवेदन ऑनलाइन पूरा करें।',
            //     'slider_status' => false,
            //     'service_status' => true,
            //     'present_amount' => 100.00,
            //     'old_amount' => null,
            // ],
            // [
            //     'title' => 'Aadhaar Card Update',
            //     'slug' => 'aadhaar-card-update',
            //     'alert' => 'Update your Aadhaar card details online! Name, address, mobile number, and more.',
            //     'alert_status' => true,
            //     'hindi_alert' => 'अपने Aadhaar कार्ड की जानकारी ऑनलाइन अपडेट करें! नाम, पता, मोबाइल नंबर और बहुत कुछ।',
            //     'header_slider' => 'Update your Aadhaar card details easily and securely!',
            //     'header_slider_status' => true,
            //     'slider' => 'Aadhaar Card Update Service - Update your personal details in Aadhaar card including name, address, mobile number, and other information.',
            //     'hindi_slider' => 'Aadhaar कार्ड अपडेट सेवा - अपने Aadhaar कार्ड में नाम, पता, मोबाइल नंबर और अन्य जानकारी सहित अपनी व्यक्तिगत जानकारी अपडेट करें।',
            //     'slider_status' => true,
            //     'service_status' => true,
            //     'present_amount' => 75.00,
            //     'old_amount' => null,
            // ],
            // [
            //     'title' => 'Voter ID Card',
            //     'slug' => 'voter-id-card',
            //     'alert' => 'Apply for Voter ID card online! Exercise your democratic right.',
            //     'alert_status' => false,
            //     'hindi_alert' => 'Voter ID कार्ड के लिए ऑनलाइन आवेदन करें! अपने लोकतांत्रिक अधिकार का प्रयोग करें।',
            //     'header_slider' => 'Get your Voter ID card - Your voice matters!',
            //     'header_slider_status' => false,
            //     'slider' => 'Voter ID Card Service - Apply for your Voter ID card online and participate in the democratic process of our country.',
            //     'hindi_slider' => 'Voter ID कार्ड सेवा - अपना Voter ID कार्ड ऑनलाइन आवेदन करें और हमारे देश की लोकतांत्रिक प्रक्रिया में भाग लें।',
            //     'slider_status' => false,
            //     'service_status' => true,
            //     'present_amount' => 25.00,
            //     'old_amount' => null,
            // ],
            // [
            //     'title' => 'Driving License',
            //     'slug' => 'driving-license',
            //     'alert' => 'Apply for Driving License online! Get your license without visiting RTO.',
            //     'alert_status' => false,
            //     'hindi_alert' => 'ड्राइविंग लाइसेंस के लिए ऑनलाइन आवेदन करें! RTO जाए बिना अपना लाइसेंस प्राप्त करें।',
            //     'header_slider' => 'Apply for Driving License online - Skip the RTO queue!',
            //     'header_slider_status' => false,
            //     'slider' => 'Driving License Service - Apply for your driving license online with our comprehensive assistance and document verification.',
            //     'hindi_slider' => 'ड्राइविंग लाइसेंस सेवा - हमारी व्यापक सहायता और दस्तावेज़ सत्यापन के साथ अपना ड्राइविंग लाइसेंस ऑनलाइन आवेदन करें।',
            //     'slider_status' => false,
            //     'service_status' => true,
            //     'present_amount' => 200.00,
            //     'old_amount' => null,
            // ],
            // [
            //     'title' => 'Passport Application',
            //     'slug' => 'passport-application',
            //     'alert' => 'Apply for Passport online! Travel the world with ease.',
            //     'alert_status' => false,
            //     'hindi_alert' => 'पासपोर्ट के लिए ऑनलाइन आवेदन करें! आसानी से दुनिया की यात्रा करें।',
            //     'header_slider' => 'Get your Passport online - Start your journey!',
            //     'header_slider_status' => false,
            //     'slider' => 'Passport Application Service - Complete your passport application online with our expert guidance and document verification.',
            //     'hindi_slider' => 'पासपोर्ट आवेदन सेवा - हमारे विशेषज्ञ मार्गदर्शन और दस्तावेज़ सत्यापन के साथ अपना पासपोर्ट आवेदन ऑनलाइन पूरा करें।',
            //     'slider_status' => false,
            //     'service_status' => true,
            //     'present_amount' => 500.00,
            //     'old_amount' => null,
            // ],
            // [
            //     'title' => 'Birth Certificate',
            //     'slug' => 'birth-certificate',
            //     'alert' => 'Apply for Birth Certificate online! Get official birth records.',
            //     'alert_status' => false,
            //     'hindi_alert' => 'जन्म प्रमाण पत्र के लिए ऑनलाइन आवेदन करें! आधिकारिक जन्म रिकॉर्ड प्राप्त करें।',
            //     'header_slider' => 'Get your Birth Certificate online - Official records!',
            //     'header_slider_status' => false,
            //     'slider' => 'Birth Certificate Service - Apply for your birth certificate online and get official birth records for various purposes.',
            //     'hindi_slider' => 'जन्म प्रमाण पत्र सेवा - अपना जन्म प्रमाण पत्र ऑनलाइन आवेदन करें और विभिन्न उद्देश्यों के लिए आधिकारिक जन्म रिकॉर्ड प्राप्त करें।',
            //     'slider_status' => false,
            //     'service_status' => true,
            //     'present_amount' => 30.00,
            //     'old_amount' => null,
            // ],
            // [
            //     'title' => 'Death Certificate',
            //     'slug' => 'death-certificate',
            //     'alert' => 'Apply for Death Certificate online! Get official death records.',
            //     'alert_status' => false,
            //     'hindi_alert' => 'मृत्यु प्रमाण पत्र के लिए ऑनलाइन आवेदन करें! आधिकारिक मृत्यु रिकॉर्ड प्राप्त करें।',
            //     'header_slider' => 'Get Death Certificate online - Official records!',
            //     'header_slider_status' => false,
            //     'slider' => 'Death Certificate Service - Apply for death certificate online and get official death records for legal purposes.',
            //     'hindi_slider' => 'मृत्यु प्रमाण पत्र सेवा - मृत्यु प्रमाण पत्र के लिए ऑनलाइन आवेदन करें और कानूनी उद्देश्यों के लिए आधिकारिक मृत्यु रिकॉर्ड प्राप्त करें।',
            //     'slider_status' => false,
            //     'service_status' => true,
            //     'present_amount' => 30.00,
            //     'old_amount' => null,
            // ],
            // [
            //     'title' => 'Income Certificate',
            //     'slug' => 'income-certificate',
            //     'alert' => 'Apply for Income Certificate online! Get official income proof.',
            //     'alert_status' => false,
            //     'hindi_alert' => 'आय प्रमाण पत्र के लिए ऑनलाइन आवेदन करें! आधिकारिक आय प्रमाण प्राप्त करें।',
            //     'header_slider' => 'Get Income Certificate online - Official income proof!',
            //     'header_slider_status' => false,
            //     'slider' => 'Income Certificate Service - Apply for your income certificate online and get official income proof for various government schemes.',
            //     'hindi_slider' => 'आय प्रमाण पत्र सेवा - अपना आय प्रमाण पत्र ऑनलाइन आवेदन करें और विभिन्न सरकारी योजनाओं के लिए आधिकारिक आय प्रमाण प्राप्त करें।',
            //     'slider_status' => false,
            //     'service_status' => true,
            //     'present_amount' => 40.00,
            //     'old_amount' => null,
            // ],
            // [
            //     'title' => 'Caste Certificate',
            //     'slug' => 'caste-certificate',
            //     'alert' => 'Apply for Caste Certificate online! Get official caste proof.',
            //     'alert_status' => false,
            //     'hindi_alert' => 'जाति प्रमाण पत्र के लिए ऑनलाइन आवेदन करें! आधिकारिक जाति प्रमाण प्राप्त करें।',
            //     'header_slider' => 'Get Caste Certificate online - Official caste proof!',
            //     'header_slider_status' => false,
            //     'slider' => 'Caste Certificate Service - Apply for your caste certificate online and get official caste proof for reservation benefits.',
            //     'hindi_slider' => 'जाति प्रमाण पत्र सेवा - अपना जाति प्रमाण पत्र ऑनलाइन आवेदन करें और आरक्षण लाभ के लिए आधिकारिक जाति प्रमाण प्राप्त करें।',
            //     'slider_status' => false,
            //     'service_status' => true,
            //     'present_amount' => 40.00,
            //     'old_amount' => null,
            // ],
        ];

        foreach ($services as $service) {
            ServiceStatus::updateOrCreate(
                ['slug' => $service['slug']],
                $service
            );
        }

        $this->command->info('Service statuses seeded successfully!');
        $this->command->info('Created ' . count($services) . ' services.');
    }
}
