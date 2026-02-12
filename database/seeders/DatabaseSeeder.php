<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Employee;
use App\Models\EmployeeContact;
use App\Models\EmployeeJobDetail;
use App\Models\EmployeeLeaveCredits;
use App\Models\Content;
use App\Models\ContentAttachment;
use App\Models\Post;
use App\Models\PostAttachments;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'tangingyaman777@gmail.com'],
            [
                'email' => 'tangingyaman777@gmail.com',
                'password' => Hash::make('fuzmed-qovza6-alpharuby'),
                'role' => 'admin',
                'status' => 'Active',
                'privacyPolicyStatus' => 'Not Accepted'
            ]
        );
        Employee::updateOrCreate(
            ['userID' => 1],
            [
                'userID' => 1,
                'employeeID' => 'EMP-001',
                'firstName' => 'Herold',
                'middleName' => 'E',
                'lastName' => 'Pelonio',
                'dateOfBirth' => '1980-02-07',
                'sex' => 'M',
                'phoneNumber' => '09999999999',
                'homeAddress' => '1 Address',
                'maritalStatus' => 'Single'
            ]
        );

        EmployeeJobDetail::updateOrCreate(
            ['userID' => 1],
            [
                'userID' => 1,
                'employeePosition' => 'Senior Manager',
                'hiredDate' => '2010-02-06',
                'monthlySickLeave' => 1.5,
                'monthlyVacationLeave' => 1.5
            ]
        );
      
        EmployeeContact::updateOrCreate(
            ['userID' => 1],
            [
                'userID' => 1,
                'contactPerson1' => 'Sample Person 1',
                'contactNumber1' => '09111111111'
            ]
        );
       

        EmployeeLeaveCredits::updateOrCreate(
            ['userID' => 1],
            [
                'userID' => 1,
                'sickLeaveCredit' => '10',
                'sickLeaveAvailed' => '0',
                'vacationLeaveCredit' => '10',
                'vacationLeaveAvailed' => '0'
            ]
        );
 

        // Person 2
    
        User::updateOrCreate(
            ['email' => 'tangingyamanprograms@gmail.com'],
            [
                'email' => 'tangingyamanprograms@gmail.com',
                'password' => Hash::make('fuzmed-valorantprotocol-vysCit'),
                'role' => 'admin',
                'status' => 'Active',
                'privacyPolicyStatus' => 'Not Accepted'
            ]
        );

       EmployeeLeaveCredits::updateOrCreate(
            ['userID' => 2],
            [
                'userID' => 2,
                'sickLeaveCredit' => '10',
                'sickLeaveAvailed' => '0',
                'vacationLeaveCredit' => '10',
                'vacationLeaveAvailed' => '0'
            ]
        );
        EmployeeContact::updateOrCreate(
            ['userID' => 2],
            [
                'userID' => 2,
                'contactPerson1' => 'Sample Person 2',
                'contactNumber1' => '09111111111'
            ]
        );
        EmployeeJobDetail::updateOrCreate(
            ['userID' => 2],
            [
                'userID' => 2,
                'employeePosition' => 'Programs Manager',
                'hiredDate' => '2020-02-06',
                'monthlySickLeave' => 1.5,
                'monthlyVacationLeave' => 1.5
            ]
        );
        
        Employee::updateOrCreate(
            ['userID' => 2],
            [
                'userID' => 2,
                'employeeID' => 'EMP-002',
                'firstName' => 'Second',
                'middleName' => '',
                'lastName' => 'Admin',
                'dateOfBirth' => '1990-02-07',
                'sex' => 'F',
                'phoneNumber' => '09123456789',
                'homeAddress' => '1 Address',
                'maritalStatus' => 'Married'
            ]
        );

        // Person 3
        User::updateOrCreate(
            ['email' => 'mbpaderagao@gmail.com'],
            [
                'email' => 'mbpaderagao@gmail.com',
                'password' => Hash::make('omegasapphire-qovza6-vysCit'),
                'role' => 'admin',
                'status' => 'Active',
                'privacyPolicyStatus' => 'Not Accepted'
            ]
        );

       EmployeeLeaveCredits::updateOrCreate(
            ['userID' => 3],
            [
                'userID' => 3,
                'sickLeaveCredit' => '10',
                'sickLeaveAvailed' => '0',
                'vacationLeaveCredit' => '10',
                'vacationLeaveAvailed' => '0'
            ]
        );
        EmployeeContact::updateOrCreate(
            ['userID' => 3],
            [
                'userID' => 3,
                'contactPerson1' => 'Sample Person 2',
                'contactNumber1' => '09111111111'
            ]
        );
        EmployeeJobDetail::updateOrCreate(
            ['userID' => 3],
            [
                'userID' => 3,
                'employeePosition' => 'General Manager',
                'hiredDate' => '2020-02-06',
                'monthlySickLeave' => 1.5,
                'monthlyVacationLeave' => 1.5
            ]
        );
        
        Employee::updateOrCreate(
            ['userID' => 3],
            [
                'userID' => 3,
                'employeeID' => 'EMP-003',
                'firstName' => 'Third',
                'middleName' => '',
                'lastName' => 'Admin',
                'dateOfBirth' => '1990-02-07',
                'sex' => 'F',
                'phoneNumber' => '09123456789',
                'homeAddress' => '1 Address',
                'maritalStatus' => 'Single'
            ]
        );


        // Content ================================================================
        Content::updateOrCreate(
            ['contentID' => 1],
            [
                'contentID' => 1,
                'category' => 'Home',
                'subcategory' => 'How You Can Help',
                'contentBody' => '
                <h1><strong>Volunteer as Christ Bearers</strong></h1>
                <p>Compelled by the ever-increasing need to bridge generous donors to our fellow Filipinos who need help, Tanging Yaman is expanding its operations. You may help realize the dream of Tanging Yaman by giving a few hours of your week to help out in any of the following capacities:</p>
                <ul>
                    <li><strong>An Office Volunteer:</strong> Help in events by lending your skills in organizing, marketing, or hosting.</li>
                    <li><strong>A Tanging Yaman Networker:</strong> Share the mission of Tanging Yaman with your community.</li>
                    <li><strong>A Professional:</strong> Offer your expertise as a doctor, lawyer, accountant, or other specialist to support the foundation&apos;s mission.</li>
                </ul>
                <h1><strong>Bring in Your Friends</strong></h1>
                <p>Please invite your friends to visit our website, and browse through the many different pages where they may want to get involved. You may also subscribe to our regular newsletters.</p>
                <p><br></p>
                <h1><strong>Donations</strong></h1>
                <p>You may deposit your cash or check donations for Tanging Yaman Foundation, Inc. via Metrobank Account: 448-7-44801314-2; BPI Account: 9601-0002-42. Moreover, we also accept donations via our online money transfer options: G-CASH and Paymaya, QR Codes below. For proper acknowledgement and tracking, kindly notify us and send a photo/screenshot of your transaction/deposit slip to tangingyaman777@gmail.com or via Viber 0947-565-9544.</p>'
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 1],
            [
                'contentID' => 1,
                'contentAttachmentID' => 1,
                'attachmentLink' => 'content_images/defaultdonationchannelimage.png',
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 2],
            [
                'contentID' => 1,
                'contentAttachmentID' => 2,
                'attachmentLink' => 'content_images/2defaultdonationchannelimage.png',
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 2],
            [
                'contentID' => 2,
                'category' => 'Who We Are',
                'subcategory' => 'Our History and Purpose - 1',
                'contentBody' =>
                '   <p>
                        Tanging Yaman Foundation, Inc. (Tanging Yaman), a non-profit Philippine organization, was established in 1992 when Fr. Manuel "Manoling" Francisco, SJ first performed his original liturgical music with the Philippine Philharmonic Orchestra (PPO). Almost every year, Fr. Manoling would perform with the PPO or the Manila Philharmonic Orchestra.
                    </p>
                    <p>
                        These concerts, entitled <strong>Tanging Yaman: Himig at Pananalig</strong>, graced the Cultural Center of the Philippines, the Meralco Theatre, the UP Theatre, and other major Philippine theaters. The concerts even went on tour to Batangas, Quezon Province, and Ifugao.
                    </p>'
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 3],
            [
                'contentID' => 2,
                'contentAttachmentID' => 3,
                'attachmentLink' => 'content_images/defaultHistoryAndPurpose1.jpg',
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 3],
            [
                'contentID' => 3,
                'category' => 'Who We Are',
                'subcategory' => 'Our History and Purpose - 2',
                'contentBody' => '            
            <p>
                In addition to the orchestra, these Tanging Yaman concerts featured choirs like Bukas Palad, Hangad, Bungang Himig, Tinig Barangka, the Pansol Choir, and popular artists like Basil Valdez, Dulce, Ogie Alcasid, Ariel Rivera, Jamie Rivera, and Nolyn Cabahug. Apart from celebrating Filipino music and Filipino faith, the concerts also raised funds for institutions that build and nurture local communities.
            </p>
            <p>
                Some of the beneficiaries of the Tanging Yaman concerts have been:
            </p>
            <ul>
                <li>Sibol-Hesus School for gifted public school children of Mr. Onofre Pagsanghan</li>
                <li>The Alagad ni Maria Youth Center in Infanta</li>
                <li>The Quezonians Home for the Aged</li>
                <li>The Kiangan, Ifugao Scholarship Fund</li>
                <li>The Diocesan Seminary in Lipa, Batangas</li>
                <li>Our Lady of the Pentecost Parish in Loyola Heights</li>
                <li>Mary the Queen Parish in San Juan</li>
                <li>The Ateneo de Manila High School Scholarship Fund</li>
                <li>The School of Living Tradition in Benguet</li>
            </ul>
            <p>
                Tanging Yaman Foundation, Inc. has since evolved from being an annual liturgical concert to becoming a conduit foundation, bridging the generosity of countless Filipinos here and abroad to the vital needs of their fellow men and women in the Philippines.
            </p>'
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 4],
            [
                'contentID' => 3,
                'contentAttachmentID' => 4,
                'attachmentLink' => 'content_images/defaultLongImage.jpg',
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 4],
            [
                'contentID' => 4,
                'category' => 'Who We Are',
                'subcategory' => 'Our Philosophy',
                'contentBody' =>
                '<h3><strong>Tanging Yaman Believes in Two Things</strong></h3>
                <p>Tanging Yaman believes in two things: first, the transforming power of the biblical “widow’s mite,” and second, the grace of God who blesses our every effort at helping our brothers and sisters in need.</p>

                <p>A mite is the Roman coin of least value during Jesus’s time. In the parable found in Luke 21:1-4, we find Jesus praising the widow’s act of putting in her two mites in the temple’s treasury, saying that the widow has in fact given more to the temple than anyone who donated there before her.</p>

                <p>Tanging Yaman believes this is true also in our efforts at helping one another. What we can contribute may not be much in the ordinary sense, but when this act is coupled with the belief that God loves and blesses our acts, however materially small they may be, and transforms it to be able to effect significant change in the lives of the least of our fellowmen and women.</p>
                <h3><strong>Our Fundraising Experience</strong></h3>
                <p>Tanging Yaman’s belief is rooted in its experience of raising funds for the typhoon victims in Quezon and Albay provinces in 2004. Small contributions worth 5 or 10 dollars from different communities in the United States as a response to Fr. Manoling’s plea for Filipinos abroad to help their kababayans have generated enough amounts to help in the relief and rehabilitation of the peoples in the said areas.</p>
                <h3><strong>Expansion of Beneficiaries</strong></h3>
                <p>Tanging Yaman belief is also supported by its experience up to now, when the beneficiaries of Tanging Yaman have grown to include scholarships to college and formation studies, children’s basic needs, and environment and livelihood; this expansion made possible by every generous donor who cared to give their 2-mites’-worth of love and compassion to our fellow Filipinos.</p>
                '
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 5],
            [
                'contentID' => 5,
                'category' => 'Who We Are',
                'subcategory' => 'People Behind Tanging Yaman Foundation INC.',
                'contentBody' =>
                '<p>Meet the dedicated individuals and communities that drive our vision forward.</p>
            <h3><strong>Board of Directors</strong></h3>
            <ul>
                <li>Fr. Manuel V. Francisco, SJ</li>
                <li>Mr. Manuel G. Ahyong</li>
                <li>Mr. Paul A. Aquino</li>
                <li>Ms. Katherine J. Bellosillo</li>
                <li>Ms. Marianne R. Gancayco</li>
                <li>Ms. Ma. Suzette H. Gatmaitan</li>
                <li>Ms. Ma. Teresa D. Ingles</li>
                <li>Ms. Monique C. La’O</li>
                <li>Ms. Gemma Rita R. Marin</li>
                <li>Pastor Genesis C. Orillaza</li>
                <li>Ms. Josephine S. Sanares</li>
                <li>Ms. Amelita G. Sison</li>
                <li>Ms. Hilda T. So</li>
                <li>Mr. Manolito T. Tayag</li>
                <li>Atty. Alice Odchigue-Bondoc (Corporate Secretary)</li>
                <li>Atty. Rogelio J. Bondoc, Jr. (Assistant Corporate Secretary)</li>
            </ul>
            <h3><strong>Management Team</strong></h3>
            <ul>
                <li>Maricel B. Paderagao - General Manager</li>
                <li>Herold E. Pelonio - Senior Manager for Programs & Communications</li>
                <li>Reginald G. Valencia - Bookkeeper</li>
                <li>Airene Joy DC. Ayson - Assistant for Admin & Finance</li>
            </ul>
            <h3><strong>Programs and Staff</strong></h3>
            <ul>
                <li>Lowie Glonald DL. Miranda - Programs Assistant (Environment & Livelihood; Relief & Rehabilitation)</li>
                <li>Raquel B. De Leon - Programs Assistant (Children’s Basic Needs; Education & Formation; Care for the Elderly and Infirm)</li>
                <li>Soah Paula A. Uy - Assistant for Communications & Donor Care</li>
                <li>Virgilio Santos - Office Driver & Merchandiser</li>
            </ul>'
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 6],
            [
                'contentID' => 6,
                'category' => 'Whom We Help',
                'subcategory' => 'Children\'s Basic Needs',
                'contentBody' =>
                '<p>
                    We are a conduit foundation, and we aim to help Filipinos help other Filipinos in need--Pinoy para sa Pinoy. We channel resources to worthy and effective programs that nurture and educate the youth, safeguard the environment, enrich culture, and nurture hope. Natatanging yaman natin para sa kinabukasan ang ating kabataan. We have partnered with other institutions who protect our children and provide them with proper nutrition.
                </p>'
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 7],
            [
                'contentID' => 7,
                'category' => 'Whom We Help',
                'subcategory' => 'Children\'s Basic Needs - 2',
                'contentBody' =>
                '    
                <h4><strong style="color: rgb(255, 213, 2);">We have also been involved with...</strong></h4><ul><li>Divine Mercy Mobile Center (Sampaloc, Manila)</li><li>Tutorial for High School Students co Sibol Hesus Foundation (Quezon City)</li><li>Cancer Patients co Project Brave Kids (Pasig City)</li><li>Pag-aalay ng Puso Foundation (Navotas)</li><li>Feeding Program Our Lady of Piat High School (Cagayan Valley)</li><li>Euphrasian Residence co RGS (Quezon City)</li><li>Loyola College of Culion (Palawan)</li><li>Parish of St. Therese of Miarayon (Bukidnon)</li></ul>
                '
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 8],
            [
                'contentID' => 8,
                'category' => 'Whom We Help',
                'subcategory' => 'Education and Formation',
                'contentBody' =>
                '
                '
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 9],
            [
                'contentID' => 9,
                'category' => 'Whom We Help',
                'subcategory' => 'Environment and Livelihood',
                'contentBody' =>
                '<p>
                    Tanging Yaman believes that we must leave the world no worse than we find it. We actively support projects that help conserve and protect our environment. <strong>Natatanging yaman natin ang ating kalikasan</strong>.
                </p>
                <p>
                    Our initiatives span environmental conservation, livelihood projects, and education programs that contribute to a sustainable future for Filipino communities.
                </p>'
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 5],
            [
                'contentID' => 9,
                'contentAttachmentID' => 5,
                'attachmentLink' => 'content_images/defaultenvironmentimage.jpg',
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 10],
            [
                'contentID' => 10,
                'category' => 'Whom We Help',
                'subcategory' => 'Environment and Livelihood - 2',
                'contentBody' =>
                '
                <h4><strong>We have also supported...</strong></h4>
                <ul>
                    <li>Mangrove Planting in Naga, Camarines Sur</li>
                    <li>Reforestation Project in Placer, Surigao del Norte</li>
                    <li>Fishing Boats and Gear for 40 Families in Legazpi, Albay</li>
                    <li>Farming of High-Yielding Crops in Legazpi, Albay</li>
                    <li>Communal Fishpond c/o Bantonan (Albay)</li>
                    <li>Soft Broom Production c/o Shontoug Foundation (Baguio City)</li>
                </ul>'
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 6],
            [
                'contentID' => 10,
                'contentAttachmentID' => 6,
                'attachmentLink' => 'content_images/defaultMangroveImage.jpg',
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 11],
            [
                'contentID' => 11,
                'category' => 'Whom We Help',
                'subcategory' => 'Relief and Rehabilitation',
                'contentBody' =>
                '
            <p>
                Ang ating mga kababayan ay natatanging kayamanan ng ating bansa. Tanging Yaman responds to the challenge of alleviating the effects of disasters on our people by spearheading fundraising and rehabilitation efforts.
            </p>
                '
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 7],
            [
                'contentID' => 11,
                'contentAttachmentID' => 7,
                'attachmentLink' => 'content_images/defaultReliefandRehab.jpg',
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 12],
            [
                'contentID' => 12,
                'category' => 'Whom We Help',
                'subcategory' => 'Relief and Rehabilitation - 2',
                'contentBody' =>
                '<h4><strong style="color: rgb(255, 213, 2)";>We have also helped...</strong></h4>
                <ul>
                    <li>Housing and Chapel Reconstruction in Iling Island, Occidental Mindoro</li>
                    <li>49 Families in Buhi, Camarines Norte c/o RGS</li>
                    <li>Mindanao Conflict Victims in Cagayan de Oro</li>
                    <li>Grant for Strawberry Farmers in Baguio City c/o RGS</li>
                    <li>736 Families in Balubad Settlement, Marikina City</li>
                    <li>30 Families in Kayan, Mt. Province c/o Kayan Parish</li>
                </ul>
                '
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 13],
            [
                'contentID' => 13,
                'category' => 'Whom We Help',
                'subcategory' => 'Care for the Elderly',
                'contentBody' =>
                ''
            ]
        );
        Content::updateOrCreate(
            ['contentID' => 14],
            [
                'contentID' => 14,
                'category' => 'Front Page Banner',
                'subcategory' => 'Banner',
                'contentBody' =>
                ''
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 8],
            [
                'contentID' => 14,
                'contentAttachmentID' => 8,
                'attachmentLink' => 'content_images/bannerOne.png',
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 9],
            [
                'contentID' => 14,
                'contentAttachmentID' => 9,
                'attachmentLink' => 'content_images/bannerTwo.png',
            ]
        );
        ContentAttachment::updateOrCreate(
            ['contentAttachmentID' => 10],
            [
                'contentID' => 14,
                'contentAttachmentID' => 10,
                'attachmentLink' => 'content_images/bannerThree.png',
            ]
        );
        // Content::updateOrCreate(
        //     ['contentID' => 15],
        //     [
        //         'contentID' => 15,
        //         'category' => 'Footer',
        //         'subcategory' => 'Address',
        //         'contentBody' =>
        //         'Room 107, Benigno Mayo, S.J. Hall<br>Social Development Complex<br>Ateneo de Manila University<br>Loyola Heights, Quezon City 1108'
        //     ]
        // );
        // Content::updateOrCreate(
        //     ['contentID' => 16],
        //     [
        //         'contentID' => 16,
        //         'category' => 'Footer',
        //         'subcategory' => 'Telephone Number 1',
        //         'contentBody' =>
        //         '63284266001'
        //     ]
        // );
        // Content::updateOrCreate(
        //     ['contentID' => 17],
        //     [
        //         'contentID' => 17,
        //         'category' => 'Footer',
        //         'subcategory' => 'Telephone Number 2',
        //         'contentBody' =>
        //         '63284265996'
        //     ]
        // );
        // Content::updateOrCreate(
        //     ['contentID' => 18],
        //     [
        //         'contentID' => 18,
        //         'category' => 'Footer',
        //         'subcategory' => 'Viber/Mobile Number',
        //         'contentBody' =>
        //         '+639475659544'
        //     ]
        // );
        // Content::updateOrCreate(
        //     ['contentID' => 19],
        //     [
        //         'contentID' => 19,
        //         'category' => 'Footer',
        //         'subcategory' => 'Short About Us',
        //         'contentBody' =>
        //         '<p>We are a certified NGO, supporting communities and initiatives for a better future.</p>'
        //     ]
        // );  
        Post::updateOrCreate(
            ['postID' => 1],
            [
                'postID' => 1,
                'category' => 'Home',
                'postTitle' => '5 Tons Rice For Distribution To 1000 Families in Batanes',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">5 tons of rice will be delivered to Villamor Airbase by 4 am, Jan 24, 2025. Phil Air Force will airlift the rice to Basco, Batanes, which the Cathedral of the Immaculate Conception under Fr Zenki Manabat will distribute to 1,000 Ivatan families.</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 1],
            [
                'postAttachmentID' => 1,
                'postID' => 1,
                'attachmentLink' => 'storage/post_media/img1.jpg'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 2],
            [
                'postID' => 2,
                'category' => 'Home',
                'postTitle' => '200 Families in Kalookan Received Christmas Rice Packs',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Last December, we also distributed Christmas Rice Packs to urban poor communities. 200 Families in Kalookan, through the Hearts of Mary and Jesus Parish, received P50,000 worth of rice packs. Parochial Vicar Fr Christiane Jocson expressed, "Your support for our parish inspires us to go into the depths of love and reach out to those in need." We thank all our donors and partners for making us a bridge of hope and love.</span></p><p><span style="color: rgb(0, 0, 0);"> </span></p><p><span style="color: rgb(0, 0, 0);">FB post: </span><a href="http://bit.ly/TYFxHJMP-CFORiceDistribution" rel="noopener noreferrer" target="_blank" style="color: rgb(255, 213, 2);">http://bit.ly/TYFxHJMP-CFORiceDistribution</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 2],
            [
                'postAttachmentID' => 2,
                'postID' => 2,
                'attachmentLink' => 'storage/post_media/img2.png'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 3],
            [
                'postID' => 3,
                'category' => 'Home',
                'postTitle' => '500 Davaoeños Received Christmas Noche Buena Packs',
                'postBody' => '<p>Our heartfelt gratitude to the Ateneo de Davao University for helping us reach out to 500 families last December in Davao City. Christmas Noche Buena Packs were distributed to 695 children from 14 Barangays under the Duyog Feeding Initiative of ADDU. TYF sponsored 500 packs while ADDU took care of the remaining 195 packs.</p><p>To our donors and partners, here\'s ADDU President Fr Karel San Juan SJ\'s message: "Your kindness has left an indelible mark on our community, reminding us of the power of collective compassion to uplift the most vulnerable among us. As we journey together in mission, Ateneo de Davao University remains open and eager to partner with the Tanging Yaman Foundation in future projects that advance our shared commitment to serving others."</p><p>More photos: <span style="color: rgb(237, 200, 1);">http://bit.ly/TYFxADDU-CFODavaoCity</span></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 3],
            [
                'postAttachmentID' => 3,
                'postID' => 3,
                'attachmentLink' => 'storage/post_media/img3.jpg'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 4],
            [
                'postID' => 4,
                'category' => 'Home',
                'postTitle' => '400 Families in Agusan Del Sur Received Christmas Noche Buena and Rice Packs',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Last December, we distributed P200,000 worth of Christmas Rice and Noche Buena Packs to various communities in Agusan del Sur. Thanks to Sr Emily, their volunteers, and the Bidlisiw Foundation of the Missionary Sisters of Mary for their assistance and support.</span></p><p><span style="color: rgb(0, 0, 0);">Thank you message from Sr Emily: "The Bidlisiw Foundation of the Missionary Sisters of Mary extends our sincerest gratitude for your invaluable partnership in our 2024 Pamaskong Handog Gift Baskets. We appreciate your kindness, generosity, and support for the mission. Together, we made a meaningful impact in the lives of 400 Indigenous families last Christmas. Thank you so much, Tanging Yaman Foundation, for choosing our Bidlisiw Foundation. God bless."</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYF-CFOAgusandelSur" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYF-CFOAgusandelSur</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 4],
            [
                'postAttachmentID' => 4,
                'postID' => 4,
                'attachmentLink' => 'storage/post_media/img4.png'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 5],
            [
                'postID' => 5,
                'category' => 'Basic Needs',
                'postTitle' => 'TYF funds 2,000 Pairs of Rubber Boots for DepEd Public School Teachers in Tacloban & Palo, Leyte',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Responding to the concern of DepEd Usec Lino Rivera for the plight of Public School Teachers in Tacloban and Palo, Leyte, who daily had the added burden of wading through thick mud left behind by Typhoon Yolanda storm surges; Tanging Yaman Foundation arranged for the timely delivery of 2,000 pairs of rubber boots for said field personnel and teachers.</span></p><p><span style="color: rgb(0, 0, 0);">(As with most relief items sent to the affected regions, the rubber boots also became the subject of pilferage and theft such that the acknowledgement receipt from DepEd Region 8 shows only 1,932 rubber boots received by them. A deficit of 68 pairs).</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 5],
            [
                'postAttachmentID' => 5,
                'postID' => 5,
                'attachmentLink' => 'storage/post_media/img5-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 6],
            [
                'postAttachmentID' => 6,
                'postID' => 5,
                'attachmentLink' => 'storage/post_media/img5-2.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 7],
            [
                'postAttachmentID' => 7,
                'postID' => 5,
                'attachmentLink' => 'storage/post_media/img5-3.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 6],
            [
                'postID' => 6,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'San Jose Tacloban Church Reconstruction After Typhoon Yolanda',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">As though symbolically depicting the strength and resilience of Taclobanons, the seemingly unscathed façade of the San Jose Tacloban church belies the massive internal damage wrought by Typhoon Yolanda’s winds and 20 foot sea storm surges. A mere prelude to the shock and awe of progressively destructive scenarios unfolding as the succeeding photos suggest.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 8],
            [
                'postAttachmentID' => 8,
                'postID' => 6,
                'attachmentLink' => 'storage/post_media/img6-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 9],
            [
                'postAttachmentID' => 9,
                'postID' => 6,
                'attachmentLink' => 'storage/post_media/img6-2.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 10],
            [
                'postAttachmentID' => 10,
                'postID' => 6,
                'attachmentLink' => 'storage/post_media/img6-3.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 7],
            [
                'postID' => 7,
                'category' => 'Environment and Livelihood',
                'postTitle' => 'Singapore Charis & Jesuit Mission Singapore to Mull Reimbursement of TYF “Bag-to-School” Program',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">The “Bag to School” program for children of Bantayan Island who survived Typhoon Yolanda, was almost just an afterthought.</span></p><p><span style="color: rgb(0, 0, 0);">It came amidst the hustling and bustling & the many twist and turns of frustrated efforts to bring shelter relief and rehabilitation to damaged houses and forlorn families on Typhoon-Yolanda-ravaged Bantayan Island.</span></p><p><span style="color: rgb(0, 0, 0);">Midst the struggles that required an unscheduled personal visit from TYF and the many stop and go efforts to finally jump start the housing rehabilitation – there came a call from beleaguered Parish Priest Father Roy Bucag. “School is opening in a week” he implored. “the children need school supplies and schoolbags”. He did not need to say another word.</span></p><p><span style="color: rgb(0, 0, 0);">The “Bag to School” program for children of Bantayan Island who survived Typhoon Yolanda, was almost just an afterthought.</span></p><p><span style="color: rgb(0, 0, 0);">That single cry to help 1,211 schoolchildren with school supplies seemed to strike at the core of every thwarted effort and stymied drive heretofore attempted in housing rehab. It was as if the fates had declared that we had struck it right and promptly marshaled all resources towards providing its success.</span></p><p><span style="color: rgb(0, 0, 0);">A price canvass was ordered from suppliers in Manila and Cebu. Cebu, care of some very good and caring friends of TYF won out. The same friends, relentless in this drive despite the time constraints, arranged for prompt shipping and delivery, packaging and distribution to the children. Throughout, TYF and staff were on their toes scrounging for ample funds. Funds earmarked for other TYF programs were temporarily realigned. A website appeal was urgently posted. Meanwhile, payments to winning suppliers in Cebu were made and deliveries went through. All this to the tune of PhP 364,000 in total costs. Roughly PhP 400 per backpack with complete school supplies that would hopefully bring smiles to these children’s faces.</span></p><p><span style="color: rgb(0, 0, 0);">It was a race of little less than a week played out in Manila, Cebu & Bantayan Island. Midst the turmoil of organizing for damaged housing rehabilitation, this seemed a mere afterthought. It met with resounding success. 1,211 schoolchildren from all 10 barangays including 2 islets of Bantayan Island - all received their school-supply-stuffed-backpacks. These pictures tell the thousand words.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 11],
            [
                'postAttachmentID' => 11,
                'postID' => 7,
                'attachmentLink' => 'storage/post_media/img7-1.JPG',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 12],
            [
                'postAttachmentID' => 12,
                'postID' => 7,
                'attachmentLink' => 'storage/post_media/img7-2.JPG',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 13],
            [
                'postAttachmentID' => 13,
                'postID' => 7,
                'attachmentLink' => 'storage/post_media/img7-3.JPG',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 8],
            [
                'postID' => 8,
                'category' => 'Home',
                'postTitle' => 'HUWAG KANG MANGAMBA Series Concert',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Tomorrow, Saturday, December 7, 2013, at 730pm, we sing in the third of our series of benefit concerts, at the Mary the Queen Parish Church, Madison St., Greenhills, San Juan City, Philippines. It is in front of Xavier School, near the intersection of Ortigas and Santolan. Joining us are Hangad, the Musician Friends of the Jesuits, the Ninoy and Cory Aquino Foundation Music Ministry, the MTQ Childrens Choir, the 29AD Musicionaries, and the MTQ Choir.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 14],
            [
                'postAttachmentID' => 14,
                'postID' => 8,
                'attachmentLink' => 'storage/post_media/img8-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 15],
            [
                'postAttachmentID' => 15,
                'postID' => 8,
                'attachmentLink' => 'storage/post_media/img8-2.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 9],
            [
                'postID' => 9,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'REHABILITATION OF 100 HOUSES IN BANTAYAN ISLAND, CEBU CITY COMPLETED',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">In response to the widespread devastation wrought in Southern Philippines by Typhoon Yolanda (international name: Haiyan) on 8 November 2013 project partners undertook to build and distribute 100 houses in Bantayan Island, Cebu City.</span></p><p><span style="color: rgb(0, 0, 0);">On December 2015, the last phase of the shelter rehabilitation was completed and the last house was turned over to the typhoon survivors. Several of the newly rehabilitated houses were blessed by Tanging Yaman Foundation, Inc. Chairman Fr. Manoling Francisco, SJ. This initiative was funded by Caritas Humanitarian Aid & Relief Initiatives, Singapore (CHARIS), and in cooperation with Jesuit Mission Singapore and the Tanging Yaman Foundation, Inc. in Manila. This project would not be possible with out the assistance of Sto. Niño Catholic Parish Church led by Parish Priest Fr. Roy Bucag and parish workers, Anne Claire, Joanne, and Jai Shane. TYF is also grateful for the generosity of the Hubahib Family, especially Ms. Honeybee Hubahib, Christine Ybañez, Chris Hubahib and Janice Perez.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 16],
            [
                'postAttachmentID' => 16,
                'postID' => 9,
                'attachmentLink' => 'storage/post_media/img9.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 10],
            [
                'postID' => 10,
                'category' => 'Home',
                'postTitle' => 'CHARIS-JMS-Tanging Yaman Mission Trip Report',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">On the long drive to Hagnaya Port, from which we were to catch a ferry to Bantayan Island, Fr Mark shared with us an anecdote that another Jesuit had shared with him. A Filipino town was considered to have “made it” when branches of three establishments had opened in the town – an SM Department Store, a Mercury Drug Store and a Jollibee fast food outlet.</span></p><p><span style="color: rgb(0, 0, 0);">The department store and fast food outlet have yet to reach the shores of Bantayan. Yet this was the precise charm of the place, a pristine oasis of about 110 square kilometers and about a 4-hour journey away from Cebu City. An hour-long ferry from Hagnaya Port, about a 3-hour drive from Cebu City is the main port-of-entry to the island. Home to about 135,000 people, the main economic activities on the island are fishing and poultry, as evidenced by the many chicken farms on the island. It is also an increasingly popular resort destination.</span></p><p><span style="color: rgb(0, 0, 0);">Together with Fr Mark, Fr Gil and two other Jesuit candidates, we travelled to Bantayan for a week-long mission trip. Much changed on the island following the 2013 Typhoon Yolanda, which caused severe damage to many parts of the island. It was a chance for us to contribute in a very small way to the rebuilding of their lives.</span></p><p><span style="color: rgb(0, 0, 0);">Our main mission was to paint several of the houses which had been newly built with funding from CHARIS Singapore, in cooperation with Jesuit Mission Singapore and the Tanging Yaman Foundation in Manila. It was a simple task if not for the fact that most of us in the group had never painted before. After three days of painting, our small team was able to complete 7 houses in two different areas.</span></p><p><span style="color: rgb(0, 0, 0);">However, we did more than just merely painting, and a major part of our trip also was about understanding how Yolanda had affected the people in Bantayan. On one of the afternoons, we paid a visit to some 20 families who had benefited from the rebuilt houses donated by CHARIS, and we were moved by how their spirit remained strong despite all they had gone through, and how they were filled with gratitude for the houses they now had.</span></p><p><span style="color: rgb(0, 0, 0);">Personally hearing and seeing their stories of the people – a child suffering from bad skin rash, a father suffering from cancer, a mother who had lost her husband to illness and who was now running a convenience store out of her home to support herself and her children made real the struggles of the people. We were glad to see that 50 houses had been completed. Although the project sponsored a fixed design, most of the families had taken ownership of the project and built their own extensions in the form of extra rooms or covered kitchens, for example, and some had also painted the houses on their own, one even in a bright green hue.</span></p><p><span style="color: rgb(0, 0, 0);">In addition, our group also participated in other activities together with the local community. On Tuesday, Fr Mark and Fr Gil, together with Fr Roy Bucag, parish priest of Santo Nino Catholic Church, concelebrated the Flores de Mayo mass for children at the church. We also helped to pack hundreds of stationery sets, donated by various donors from the community, meant for children who were about to begin a new school year.</span></p><p><span style="color: rgb(0, 0, 0);">The trip was also an opportunity for spiritual renewal for us, and the tranquil and peaceful environment Kota Beach provided for an ideal place for reflection and for rest. We took time each day for daily mass, as well as sharings and reflections on our experiences during the trip. These added meaning to our work and allowed us to learn from one another on how God has been present during the trip.</span></p><p><span style="color: rgb(0, 0, 0);">After a short 6 days in Bantayan, we left with a heavy heart, sad to be leaving not just the beautiful island, but also the many friends we had made there. Our contributions to the people in Bantayan is perhaps but miniscule, but in many ways our time on the island was a source of great peace and of great encouragement in our faith lives, seeing the piety and devotion of people who lead far simpler lives than ours. As Fr Mark shared during the trip, these all were merely numbers prior to our visit to the Philippines – only dollar amounts of financial aid, a number of houses being built communicated in the many emails sent between Singapore and the Philippines and numbers of people affected by the typhoon. This trip was about turning the focus from those numbers to that of the people, whose lives have been deeply affected and changed by the typhoon. Even if we had done only a little to change Bantayan, it was truly Bantayan that had changed us for the better.</span></p><p><span style="color: rgb(0, 0, 0);">We were glad to be able to make a small contribution to the project, a project not about 100 houses or the amount of money it cost to build them, but a project about the people who live in them and their families.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 18],
            [
                'postAttachmentID' => 18,
                'postID' => 10,
                'attachmentLink' => 'storage/post_media/img10-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 19],
            [
                'postAttachmentID' => 19,
                'postID' => 10,
                'attachmentLink' => 'storage/post_media/img10-2.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 20],
            [
                'postAttachmentID' => 20,
                'postID' => 10,
                'attachmentLink' => 'storage/post_media/img10-3.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 21],
            [
                'postAttachmentID' => 21,
                'postID' => 10,
                'attachmentLink' => 'storage/post_media/img10-4.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 11],
            [
                'postID' => 11,
                'category' => 'Home',
                'postTitle' => 'TYF - Jesuit Mission Singapore - CHARIS Mission Trip',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">The Idyll of picturesque Kota Beach resort in Bantayan Island belies the underlying struggle of its residents to rise above the crushing difficulties wrought by Typhoon Yolanda/Haiyan. Headquarters to a party of 4 from Jesuit Mission Singapore for 6 days from 24 to 31 May 2015; Fr. Mark Aloysius S.J., (Jesuit  candidates) Andre Theng, Perry Yeo, and Jasper Ong, were joined by Fr. Gil Donayre S.J. (who flew in from Zamboanga City); for a community immersion which involved painting houses donated by Charis Singapore, planting fruit trees, repacking bulk school supplies into individual folders for distribution to students, and celebrating Flores-de-mayo mass for the children, concelebrated with Bantayan Island Santa Fe Parish Priest Fr. Roy Bucag. Throughout, Community organizer Anne Claire Ortega was on hand to "put the guests through their paces".</span></p><p><span style="color: rgb(0, 0, 0);">Hosted by Kota Beach Resort owner Honeybee Hubahib with friends Christine Ybañez, Bebot Ramas, Joy Regner and Amado Go; they ensured the Singaporean guests were well fed, (to the point they begged-off from any more food), and amply rewarded with venue for daily mass, good rest, sight-seeing and swimming time.</span></p><p><span style="color: rgb(0, 0, 0);">In Cebu City, enroute (back home) to Singapore after 6 days in Bantayan Island, the party of 4 from Jesuit Mission Singapore were housed at the Sacred Heart, Ateneo de Cebu School thanks to the kindness of  Fr. Manny Uy S.J. and Bro. James Lee S.J.. But before they could rest their weary heads to sleep, they were feted yet again by Sacred Heart Parishioner Ms. Grace Gotiong and Nelson and Emily Uy and family, with Sacred Heart Parish Priest Fr. Vid - Vidal Gornez, S.J. as host.</span></p><p><span style="color: rgb(0, 0, 0);">Now nearly dazed and bewildered from the heady mix of (oftentimes challenging) community immersion and relentless Cebuano hospitality, the party of 4 from Jesuit Mission Singapore lay their weary heads to sleep, relishing, to be certain, their next-day trip back home to Singapore.</span></p><p><span style="color: rgb(0, 0, 0);">It took a thread of 113 group emails, (not counting individual communications) to coordinate this trip from Singapore-Manila-Cebu-Bantayan.  The party of 4 from Jesuit Mission Singapore: Fr. Mark Aloysius S.J., Andre Theng, Perry Yeo, and Jasper Ong; had now to report to Singapore Charis. If their collective thank you email, (in form of the accompanying report from Andre Theng), is anything to go by, it will be a very good report indeed.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 22],
            [
                'postAttachmentID' => 22,
                'postID' => 11,
                'attachmentLink' => 'storage/post_media/img11-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 23],
            [
                'postAttachmentID' => 23,
                'postID' => 11,
                'attachmentLink' => 'storage/post_media/img11-2.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 24],
            [
                'postAttachmentID' => 24,
                'postID' => 11,
                'attachmentLink' => 'storage/post_media/img11-3.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 25],
            [
                'postAttachmentID' => 25,
                'postID' => 11,
                'attachmentLink' => 'storage/post_media/img11-4.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 26],
            [
                'postAttachmentID' => 26,
                'postID' => 11,
                'attachmentLink' => 'storage/post_media/img11-5.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 12],
            [
                'postID' => 12,
                'category' => 'Environment and Livelihood',
                'postTitle' => 'TYF with Help of Mary the Queen Parish Partners with Claretian Missionaries to Rebuild 100 Houses in Ormoc',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">In Typhoon Yolanda ravaged Ormoc City, TYF funded and partnered with the Claret Itenerant Mission Team (CIMT) under the Claretian Missionaries.  In a home building rehabilitation project dubbed “Shelter Housing Assistance for Development and Empowerment (SHADE); the highly skilled and well organized CIMT put all their strength into restoring the dignity of the much damaged community they serve; as these photos will attest.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 27],
            [
                'postAttachmentID' => 27,
                'postID' => 12,
                'attachmentLink' => 'storage/post_media/img12.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 13],
            [
                'postID' => 13,
                'category' => 'Environment and Livelihood',
                'postTitle' => 'Tanging Yaman Foundation and FINEX Funds 52 Boats Built for Leyte-fisherfolk Through the Archdiocese of Palo',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Compared with Tacloban Central, Palo, Leyte, did not take a “dead-center hit” from Typhoon Yolanda but its numerous fisherfolk families lost their sources of food and their livelihood’s treasured “bancas” & larger sea-going craft to 20-foot-high storm surges which destroyed these boats and carried them out to open sea.  Through the very able Chancellor of the Archdiocese of Palo - Fr. Ric Marpa -Tanging Yaman Foundation partnered with the Archdiocese to construct, in the very backyard of the Chancellor’s ancestral home -  a total of 52 boats worth   P 1,330,000; twenty-two units of which were donated by the Financial Executives of the Philippines (FINEX).</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 28],
            [
                'postAttachmentID' => 28,
                'postID' => 13,
                'attachmentLink' => 'storage/post_media/img13-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 29],
            [
                'postAttachmentID' => 29,
                'postID' => 13,
                'attachmentLink' => 'storage/post_media/img13-2.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 14],
            [
                'postID' => 14,
                'category' => 'Home',
                'postTitle' => 'TYF Commissions LEAD to Construct 16 Motorized Deep-sea Fishing Boats with Gear for Typhoon Yolanda Affected Fisherfolk',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">In seeking to build economies-of-scale for greater impact and more cost-effective relief efforts, Tanging Yaman Foundation pooled the funds of various donors and partnered with  LEAD (Labor Empowerment for Alternative Development), to deliver 16 units 33 foot Motorized DEEP SEA FISHING BOATS & DEEP SEA FISHING GEAR totaling PhP 1.2M</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 30],
            [
                'postAttachmentID' => 30,
                'postID' => 14,
                'attachmentLink' => 'storage/post_media/img14-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 31],
            [
                'postAttachmentID' => 31,
                'postID' => 14,
                'attachmentLink' => 'storage/post_media/img14-2.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 32],
            [
                'postAttachmentID' => 32,
                'postID' => 14,
                'attachmentLink' => 'storage/post_media/img14-3.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 33],
            [
                'postAttachmentID' => 33,
                'postID' => 14,
                'attachmentLink' => 'storage/post_media/img14-4.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 34],
            [
                'postAttachmentID' => 34,
                'postID' => 14,
                'attachmentLink' => 'storage/post_media/img14-5.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 15],
            [
                'postID' => 15,
                'category' => 'Home',
                'postTitle' => 'Hapinoy Project Bagong Araw Expands, Thanks to the Support of Sun Life Financial',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Project Bagong Araw (PBA) was launched April 2014 to address the devastating aftermath of Typhoon Yolanda. The project provided Nanay (mother) micro-entrepreneurs the assistance they needed to rebuild what they lost in the typhoon. It included training, access to capital via partner microfinance institutions and a store makeover. January of 2015, our first 354 Nanays from Visayas graduated from the program and 22 of them became Hapinoy Ambassadors.</span></p><p><span style="color: rgb(0, 0, 0);">One and a half years after Yolanda—considered to be the strongest typhoon the Philippines has witnessed, our Nanays are now happily running their stores. Some are even expanding to different businesses. One such Nanay is Nanay Bella Sadongdong. Aside from her sari-sari store, Nanay Bella is now offering new services including airtime loading and money remittance which she acquired with Hapinoy’s assistance.</span></p><p><span style="color: rgb(0, 0, 0);">Read More: </span><a href="https://tangingyaman.org/images/Documents/PBA_2_PR_Article_Tanging_Yaman.pdf" rel="noopener noreferrer" target="_blank" style="color: rgb(255, 213, 2);">https://tangingyaman.org/images/Documents/PBA_2_PR_Article_Tanging_Yaman.pdf</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 35],
            [
                'postAttachmentID' => 35,
                'postID' => 15,
                'attachmentLink' => 'storage/post_media/img15.jpeg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 16],
            [
                'postID' => 16,
                'category' => 'Care for the Elderly',
                'postTitle' => 'TYF Partnered with Hapinoy Project Bagong Araw to Revive the Damaged Sari Sari Store Industry Across Tacloban',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Executive Summary:  Hapinoy Project Bagong Araw began its groundwork last April 2014. Month 1 of the  Program had to be moved one month later to facilitate last minute Donors and to further iron out details with the partner Microfinance Institutions (MFI). Project Bagong Araw Month 1 formally happened on June 2014 where MVF started to train potential beneficiaries. By the start of July 2014, all the slots sponsored by Donors have been filled-up by qualifying beneficiaries, after MVF and the partner Microfinance Institutions’ (MFI) validation process. Towards the end of July 2014, three weeks later than projected completion, all the first tranche of the loans to the beneficiaries have been disbursed.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 36],
            [
                'postAttachmentID' => 36,
                'postID' => 16,
                'attachmentLink' => 'storage/post_media/img16-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 37],
            [
                'postAttachmentID' => 37,
                'postID' => 16,
                'attachmentLink' => 'storage/post_media/img16-2.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 38],
            [
                'postAttachmentID' => 38,
                'postID' => 16,
                'attachmentLink' => 'storage/post_media/img16-3.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 39],
            [
                'postAttachmentID' => 39,
                'postID' => 16,
                'attachmentLink' => 'storage/post_media/img16-4.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 17],
            [
                'postID' => 17,
                'category' => 'Basic Needs',
                'postTitle' => 'Diocese of Gumaca Feeds Dioceses in Greater Metro Manila With 6+ Tons of Kamote',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Through your generous donations, TYFI  rescued 6,449 kilos of Camote from Quezon farmers through the coordination of Fr John Paraon and Fr Christopher Parraba of the Diocese of Gumaca. The Dioceses of Cubao, Pasig, Novaliches, and Antipolo, the Archdiocese of Manila, and the Philippine Jesuit Prison Service will each receive 1 Ton of Camote for distribution to various parishes and the persons deprived of liberty. Thanks to all our donors and mission partners. #TYFLentenAlmsgiving2025</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 40],
            [
                'postAttachmentID' => 40,
                'postID' => 17,
                'attachmentLink' => 'storage/post_media/img17.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 18],
            [
                'postID' => 18,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'Typhoon-Affected Kids and Families in Cam Sur Received Assistance',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">With the successive typhoons that hit Naga City and Camarines Sur in the last quarter of 2024, TYFI collaborated with Ateneo de Naga University in distributing relief packs. For our final tranche of donations, we provided thousands of kids and families in Camarines Sur with Rice Packs, School Bags, School Supplies, and Slippers. We thank ADNU Center for Community Development & Office of Student Affairs, our donors, volunteers, and mission partners.</span></p><p><span style="color: rgb(0, 0, 0);">More Photos: </span><a href="https://bit.ly/CFO-TYFxADNU" rel="noopener noreferrer" target="_blank" style="color: rgb(255, 213, 2);">https://bit.ly/CFO-TYFxADNU</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 41],
            [
                'postAttachmentID' => 41,
                'postID' => 18,
                'attachmentLink' => 'storage/post_media/img18.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 19],
            [
                'postID' => 19,
                'category' => 'Home',
                'postTitle' => 'Tanging Yaman Foundation Donates 10 Solar Lamps to Sarangani Manobo Lumads and B’laan’s',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">The Mother of Perpetual Help,  Redemptorist Davao Mission Community, under the supervision of Bro. Carlito M. Gaspar CSsR, solicited the help of Tanging Yaman Foundation in providing Solar Lamps to Sarangani Manobo Lumads and a few B’laan living in five sitios in two barangays of Davao Occidental. The solar lamps would aid the Manobo-B’laan in pusuing their application for a Certificate of Ancestral Domain Title (CADT); which could somehow hopefully hinder the exploitation and alienation that they have reportedly been encountering in their lands. There being no electricity in their barangays and working the fields to plant in the day time being imperative for survival; their only time to come together and meet as one community is after dark after they would have seen to their families food and living needs.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 42],
            [
                'postAttachmentID' => 42,
                'postID' => 19,
                'attachmentLink' => 'storage/post_media/img19.jpeg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 20],
            [
                'postID' => 20,
                'category' => 'Home',
                'postTitle' => 'Gratitude for Relief Goods Worth P300 Thousand from TYF & Our Lady of Pentecost Parish in Loyola Heights, Quezon City',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);"></span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 43],
            [
                'postAttachmentID' => 43,
                'postID' => 20,
                'attachmentLink' => 'storage/post_media/img20-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 44],
            [
                'postAttachmentID' => 44,
                'postID' => 20,
                'attachmentLink' => 'storage/post_media/img20-2.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 45],
            [
                'postAttachmentID' => 45,
                'postID' => 20,
                'attachmentLink' => 'storage/post_media/img20-3.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 46],
            [
                'postAttachmentID' => 46,
                'postID' => 20,
                'attachmentLink' => 'storage/post_media/img20-4.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 47],
            [
                'postAttachmentID' => 47,
                'postID' => 20,
                'attachmentLink' => 'storage/post_media/img20-5.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 21],
            [
                'postID' => 21,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'With Simbahang Lingkod ng Bayan, TYF Organized & Sent P12 Million Worth of Relief Goods to Typhoon Yolanda Stricken Areas',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">On November 4, 2013 the Tanging Yaman Foundation and the Simbahang Lingkod ng Bayan joined forces to create TASK FORCE BANGON PILIPINAS. This was in response to the pressing needs of the Visayas region devastated by super typhoon Yolanda.</span></p><p><span style="color: rgb(0, 0, 0);">From donations both in cash and in kind, family relief packs totaling 6,000 were distributed to the municipality of Isabel and the city of Ormoc, both in Leyte, to Culion and Coron in Palawan, and Calbayog in Samar between November 11-19. Each family pack contains rice, food products, water, clothing, hygienic kit, laundry soap, and a water pail. Five hundred family packs, extra clothing, and a busload of water were also sent to Villamor Air Base where people who left Leyte are taking refuge.</span></p><p><span style="color: rgb(0, 0, 0);">The logistics of transporting the relief goods posed as the biggest challenge. Generous people have lent their trucks, buses, private and commercial boats and airplanes to help deliver the relief goods. However, moving the goods from the ports to the barangays has been slowed down due to the limited number of trucks on the islands. Nevertheless, in the coming days, the task force is determined to bring aid to Guian and Catbalogan in Samar, to Capiz, and to Tacloban, Leyte.</span></p><p><span style="color: rgb(0, 0, 0);">We are very grateful to those compassionate hearts who have generously given their material, financial, and logistical support. We also thank all the volunteers who patiently waited, sorted, packed, carried, and loaded the relief goods in trucks from 4 a.m. to 2 a.m. the following day. Miracles really happen when we all work together to help one another.</span></p><p><span style="color: rgb(0, 0, 0);">But this is just the start. Lives must be rebuilt. Homes, schools, churches, hospitals, markets, must all rise. Let us all continue to help our brothers and sisters in the Visayas to have their lives bounce back. There is still much to do. There is still much that we can do. Together, let us make the miracles happen. Ad majorem Dei gloriam.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 48],
            [
                'postAttachmentID' => 48,
                'postID' => 21,
                'attachmentLink' => 'storage/post_media/img21-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 49],
            [
                'postAttachmentID' => 49,
                'postID' => 21,
                'attachmentLink' => 'storage/post_media/img21-2.png',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 50],
            [
                'postAttachmentID' => 50,
                'postID' => 21,
                'attachmentLink' => 'storage/post_media/img21-3.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 51],
            [
                'postAttachmentID' => 51,
                'postID' => 21,
                'attachmentLink' => 'storage/post_media/img21-4.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 52],
            [
                'postAttachmentID' => 52,
                'postID' => 21,
                'attachmentLink' => 'storage/post_media/img21-5.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 22],
            [
                'postID' => 22,
                'category' => 'Home',
                'postTitle' => 'TYF & SLB Joint Forces Relief Operations for Yolanda Victims',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Tanging Yaman Foundation, Inc. & Simbahang Lingkod ng Bayan: These are the people giving their TIME & TREASURES for the sake of the needy. They are repacking the relief goods for Yolanda victims at Richie Fernando Covered Court, Ateneo de Manila University, Quezon City.</span></p><p><span style="color: rgb(0, 0, 0);">As what Cardinal Luis Antonio Tagle said that "“If others, cannot see the face of God, be the face of God. If others cannot hear the voice of God, be the voice of God. And if others cannot feel the saving power of God, be their arms and help them to stand again,”</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 53],
            [
                'postAttachmentID' => 53,
                'postID' => 22,
                'attachmentLink' => 'storage/post_media/img22.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 23],
            [
                'postID' => 23,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'P100k Worth of Food Packs Distributed to 200 Typhoon-Affected Families in Northern Samar',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">TYFI responded to the appeal of Sr Lydia Collado, RSCJ, and collaborated with the Sacred Heart Institute for Transformative Education Inc. (SHIFT), the mission of the Society of the Sacred Heart (RSCJ) in Northern Samar, to send assistance to typhoon Pepito-affected families last December. Our Christmas for Others project in Northern Samar covered 200 families in Brgy Dona Lucia, Mondragon, Northern Samar. Thanks to our donors, volunteers, mission partners, and the RSCJ Northern Samar community.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 54],
            [
                'postAttachmentID' => 54,
                'postID' => 23,
                'attachmentLink' => 'storage/post_media/img23.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 24],
            [
                'postID' => 24,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'TYF Team Visited Typhoon Odette Rehabilitation Projects in Bohol',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">After the devastating Super Typhoon Odette (Rai), Tanging Yaman Foundation, Inc. funded P60M in rehabilitation projects in various provinces. Last February 06-09, the TYFI team, led by Chairman Fr. Manoling V. Francisco, SJ, conducted program evaluation and assessment alongside visitation to various rehabilitation projects in Bohol. TYFI allocated P20.8M in rehabilitation projects in Bohol province.</span></p><p><span style="color: rgb(0, 0, 0);">Diocese of Tagbilaran. The team visited the Immaculate Conception Parish, the Baclayon Museum, and the Immaculate High School (IHS) of Baclayon. TYFI supported the sacristy rehabilitation project in Baclayon Church, while the school and the museum received assistance for the reroofing project. School Principal Liza Pangan welcomed and joined TYFI in visiting the church and the museum. She expressed that IHS is beyond grateful for TYFI generosity and support.</span></p><p><span style="color: rgb(0, 0, 0);"></span>Diocese of Talibon. TYFI visited the housing rehabilitation projects in the Diocese of Talibon. Nanay Judy and Tatay Genaro expressed their gratitude while showing their new house. They now enjoy a more comfortable, albeit simple, life. While showing her new house to the team, a teary-eyed Nanay Brenda Fernandez expressed her thanks to Fr. Manoling. Mr. Antonio Balonga, one of the Social Action Coordinators for the housing project, presented a liquidation report printed on Manila paper. The Genaros prepared a simple merienda while Nanay Brenda offered freshly harvested bananas from her garden. Their warm welcome, hospitality, and gratitude make God’s love more palpable.</span></p><p><span style="color: rgb(0, 0, 0);">TYFI is deeply grateful for the warm welcome of Most Reverend Patrick Daniel Y. Parcon, DD, Bishop of Talibon, and for the assistance and coordination of TYFI’s mission partners: Fr. Joel Ruyeras, Ms. Liza Pangan, Ms. Apple Fernandez, Fr. Pepe Gupita, and Fr. Paulito Amplayo.</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 55],
            [
                'postAttachmentID' => 55,
                'postID' => 24,
                'attachmentLink' => 'storage/post_media/img24.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 25],
            [
                'postID' => 25,
                'category' => 'Home',
                'postTitle' => '2024 Programs Report',
                'postBody' => '<p>As we begin the season of Lent in this Jubilee Year of Hope, we humbly share with you the "fruits of our labor" last year. With deep gratitude to all our donors, mission partners, and volunteers, we disbursed almost P80M assistance to more than 500 barangays/communities nationwide covering all our program clusters: Childrens Basic Needs; Education and Formation; Relief and Rehabilitation; Environment and Livelihood; and Care for the Elderly and Infirm. #TYF2024 #TYF28"</p><p>More photos: <span style="color: rgb(237, 200, 1);">bit.ly/TYF2024Report</span></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 56],
            [
                'postAttachmentID' => 56,
                'postID' => 25,
                'attachmentLink' => 'storage/post_media/img25.jpg'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 26],
            [
                'postID' => 26,
                'category' => 'Basic Needs',
                'postTitle' => '600 Families from the Jesuit Novices Apostolate Areas Received Christmas Rice Packs',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Last December, part of the Christmas for Others beneficiaries were the 600 families from the Apostolate Areas of the Jesuit Novices. We thank their respective parishes for helping us distribute the rice packs: Kristong Hari Parish in Commonwealth Ave., St Paul of the Cross Parish in Bagong Silang, and St John Paul II Parish in Camarin."</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="bit.ly/CFO-TYFxSHN" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">bit.ly/CFO-TYFxSHN</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 57],
            [
                'postAttachmentID' => 57,
                'postID' => 26,
                'attachmentLink' => 'storage/post_media/img26.jpg'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 27],
            [
                'postID' => 27,
                'category' => 'Basic Needs',
                'postTitle' => '400 Families in Cebu Received Christmas Noche Buena Packs',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">TYFIs Christmas Project also covered 400 indigent families, including the sick and the elderly in Cebu. We thank the Sacred Heart School - Ateneo de Cebu for their invaluable assistance and partnership in preparing and distributing noche buena packs to indigent families—our deep gratitude to all our donors, partners, and volunteers."</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="bit.ly/CFOCebu-TYFxSHSADC" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">bit.ly/CFOCebu-TYFxSHSADC</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 58],
            [
                'postAttachmentID' => 58,
                'postID' => 27,
                'attachmentLink' => 'storage/post_media/img27.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 28],
            [
                'postID' => 28,
                'category' => 'Basic Needs',
                'postTitle' => '2135 Families in NCR Received P100k Worth of Vegetables',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">TYFI, through our nine mission partners (parishes and feeding centers), distributed P100,000 worth of vegetables and hot meals to over 2000 families/individuals in Metro Manila. Our heartfelt gratitude goes to the parish priests, coordinators, and volunteers who took charge of the distribution last week.</span></p><p><span style="color: rgb(0, 0, 0);"></span>Our first mobile talipapa, last Jan 25-26, provided P324,338.70 in assistance to our Northern and Central Luzon farmers. See you on our 2nd mobile talipapa this weekend, February 01-02, at the Mary the Queen Parish, San Juan City. Maraming salamat po!"</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="bit.ly/TYFJan2025GulayDistribution" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">bit.ly/TYFJan2025GulayDistribution</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 59],
            [
                'postAttachmentID' => 59,
                'postID' => 28,
                'attachmentLink' => 'storage/post_media/img28.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 29],
            [
                'postID' => 29,
                'category' => 'Basic Needs',
                'postTitle' => '400 Families in Zamboanga City Received Christmas Noche Buena & Rice Packs',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Tanging Yaman Foundations Christmas for Others joined forces again with the Ateneo de Zamboanga Universitys Love Drive project last December. We distributed P200,000.00 worth of Christmas Rice and Noche Buena Packs to 400 indigent families in Zamboanga City. ADZU also conducted a medical mission to address community health and well-being in Brgy Salaan. Indeed, it was a more meaningful way of celebrating the Christmas Season. We thank all our donors, partners, and volunteers."</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="bit.ly/TYFxADZU-CFOZamboanga" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">bit.ly/TYFxADZU-CFOZamboanga</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 60],
            [
                'postAttachmentID' => 60,
                'postID' => 29,
                'attachmentLink' => 'storage/post_media/img29.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 30],
            [
                'postID' => 30,
                'category' => 'Basic Needs',
                'postTitle' => '250 Families In Nagtahan, Sta. Mesa Received Christmas Rice Packs',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Some 250 indigent families in Brgy 636 Nagtahan, Sta Mesa, Manila, received Christmas Rice Packs from Tanging Yaman Foundation, Inc., last December. We thank all our donors and partners for supporting our Christmas For Others project.</span></p><p><span style="color: rgb(0, 0, 0);">250 indigent families were helped by your generous donation. Sobrang laking tulong po ng 5kg na bigas na naipamahagi natin sa kanila lalo na noong panahon ng kapaskuhan. Muli, maraming maraming salamat po sa ganitong mga pagkakataon na kami ay nagiging biyaya sa mga kapatid nating nangangailangan sa pamamagitan ng inyong palagiang pagtulong sa mission and advocacy namin." message from community coordinator Eugene Jambalos.</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="bit.ly/TYF-CFONagtahan" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">bit.ly/TYF-CFONagtahan</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 61],
            [
                'postAttachmentID' => 61,
                'postID' => 30,
                'attachmentLink' => 'storage/post_media/img30.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 31],
            [
                'postID' => 31,
                'category' => 'Basic Needs',
                'postTitle' => '412 IP Families in Bukidnon Received Christmas Noche Buena and Rice Packs',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">TYFI, in collaboration with the Bukidnon Mission District (BMD) of the Jesuits, distributed Christmas Rice and Noche Buena Packs to 412 families in Bukidnon. Their IP Scholars assisted in repacking and distributing the P200,000 worth of Christmas gifts last December.</span></p><p><span style="color: rgb(0, 0, 0);">A message from the BMD Superior, Fr Bros Flores SJ: Man does not live by bread alone but by every word that comes from the mouth of God. But Gods Word impels men to bless those who have none for Christmas! That is the essence of Tanging Yaman Foundations Christmas for Others program! TYF & BMD distributed Christmas Rice and Noche Buena Packs to the poorest of the poor in the Jesuit Missions in Bendum, Zamboanguita, Cabanglasan, Pangantucan, and Miarayon, Bukidnon. Maraming salamat sa patuloy na suporta at malasakit!</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFxBMDCFO-Bukidnon" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFxBMDCFO-Bukidnon</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 62],
            [
                'postAttachmentID' => 62,
                'postID' => 31,
                'attachmentLink' => 'storage/post_media/img31.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 32],
            [
                'postID' => 32,
                'category' => 'Environment and Livelihood',
                'postTitle' => 'P10.7M Worth of Assistance to Farmers in Central & Northern Luzon',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Our collective efforts to help the Northern and Central Luzon farmers paid off! For the 2024 Mobile Talipapa (27 runs), we raised P10,703,691.54 worth of assistance to the farmers. Thanks for all your continued support! We also thank our mission partners, Mary the Queen Parish (San Juan City) and St John Bosco Parish (Makati City), for their steadfast commitment and support.</span></p><p><span style="color: rgb(0, 0, 0);">Dear friends, we are opening our 1st mobile talipapa for 2025 this weekend, January 18-19, 2025! See you at the Mary the Queen Parish, San Juan City, and lets all renew our commitment to help the farmers this year!</span></p><p><span style="color: rgb(0, 0, 0);">Facebook Post: </span><a href="http://bit.ly/2024MobileTalipapa" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/2024MobileTalipapa</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 63],
            [
                'postAttachmentID' => 63,
                'postID' => 32,
                'attachmentLink' => 'storage/post_media/img32.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 33],
            [
                'postID' => 33,
                'category' => 'Basic Needs',
                'postTitle' => '355 Families in Bohol Received P200,000 Worth Christmas Packs',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">“Salamat gyud kaayo sa grasya. Dako gyud kaayo ni matabang sa amo” (Thanks very much for the blessings. These are a great help for us), words of gratitude from one of the fisherfolk beneficiaries after receiving our Christmas Rice and Noche Buena Packs. TYFI partnered with the Mercedarian Missionaries of Berriz (c/o Sr Terence and their lay partners) in bringing Christmas joy to farmers, fisherfolk, candle vendors, and indigent families in Dauis and Tagbilaran, Bohol. The 355 families received P200,000.00 worth of Christmas rice and noche buena packs.</span></p><p><span style="color: rgb(0, 0, 0);">In one community, the fisherfolk beneficiaries first initiated a coastal clean-up before receiving their Christmas packs, making this project more meaningful. Sr. Terrence shared, "The merriest  Christmas is when you can share your blessings with the needy. Thank you once again for your love and generosity." Our heartfelt gratitude to all our donors and partners for their continued support.</span></p><p><span style="color: rgb(0, 0, 0);">Facebook Post: </span><a href="http://bit.ly/TYFCFOBohol" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFCFOBohol</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 64],
            [
                'postAttachmentID' => 64,
                'postID' => 33,
                'attachmentLink' => 'storage/post_media/img33.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 34],
            [
                'postID' => 34,
                'category' => 'Basic Needs',
                'postTitle' => 'Gift Giving to 200 Families in Capas, Tarlac',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">We remain committed to helping our Indigenous Peoples. On December 20, TYFI teamed up with the Naval Special Operations Command (NAVSOCOM) to bring Christmas Joy to the Aeta community in Brgy Sta Juliana, Crow Valley, Capas, Tarlac. 200 Families received rice packs and clothes from TYF. Thanks to all our donors, volunteers, and partners.</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFxNavSoComTarlacDistribution" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFxNavSoComTarlacDistribution</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 65],
            [
                'postAttachmentID' => 65,
                'postID' => 34,
                'attachmentLink' => 'storage/post_media/img34.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 35],
            [
                'postID' => 35,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'P1,000,000.00 for the Temporary Shelters Project in Aurora',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">TYFI allocated P1 million to build temporary shelters for 150 IP Families in Aurora through the Project HOPE (Humanitarian Outreach for Pepito Emergency Response) initiated by Fr Joefran Talaban.</span></p><p><span style="color: rgb(0, 0, 0);">According to Fr Joefran: "Malaking tulong din po ang ginawa po ninyo. Feel nila na hindi sila iniwanan ng simbahan. Maipagmamalaki at ramdam nila ang pagtrato sa kanila bilang tao at hindi turing nila na sila ay pulubi at nagmamalimos. Salamat po."</span></p><p><span style="color: rgb(0, 0, 0);">Project HOPE has already turned over temporary shelters to more or less 100 families. We continue to thank all our donors and partners.</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/AuroraTemporaryShelters" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/AuroraTemporaryShelters</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 66],
            [
                'postAttachmentID' => 66,
                'postID' => 35,
                'attachmentLink' => 'storage/post_media/img35.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 36],
            [
                'postID' => 36,
                'category' => 'Basic Needs',
                'postTitle' => 'Gift Giving in Subic, Zambales',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">TYFI once again collaborated with the Fleet-Marine Ready Force on December 19, 2024, to bring Christmas joy to a tribal community in Sitio San Martin, Barangay Cawag, Subic, Zambales. 150 Families received grocery packs, while 586 kids received toys and books, among other things. Thanks to all our donors and mission partners.</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFCFOZambales" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFCFOZambales</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 67],
            [
                'postAttachmentID' => 67,
                'postID' => 36,
                'attachmentLink' => 'storage/post_media/img36.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 37],
            [
                'postID' => 37,
                'category' => 'Basic Needs',
                'postTitle' => '600 CIW Women Received Hot Meals, Snack Packs, & Hygiene Kits',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">TYF and Firstlight held a Christmas gathering for 600 women at the Correctional Institute for Women in Mandaluyong City. Each received hot meals, snack packs, and hygiene kits. The CIW women hosted a simple program that added more fun and meaning to the occasion. Thanks to our donors and our mission partner, Firstlight.</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/600CIW" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/600CIW</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 68],
            [
                'postAttachmentID' => 68,
                'postID' => 37,
                'attachmentLink' => 'storage/post_media/img37.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 38],
            [
                'postID' => 38,
                'category' => 'Basic Needs',
                'postTitle' => '100 PJPS Scholars Received 25kg Sacks of Rice',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">P120,000.00 worth of rice packs were distributed to 100 typhoon-affected scholars of the Philippine Jesuit Prison Service (PJPS). These were distributed too as an early TYF Christmas gift to the Scholars. In a video message, Nanay Lolita, mother of a PJPS Scholar, expressed her gratitude for the rice assistance received. Thanks to all our donors and partners, especially the PJPS.</span></p><p><span style="color: rgb(0, 0, 0);">Video Message: </span><a href="http://bit.ly/RiceDistributionTYFxPJPS1" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/RiceDistributionTYFxPJPS1</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 69],
            [
                'postAttachmentID' => 69,
                'postID' => 38,
                'attachmentLink' => 'storage/post_media/img38.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 39],
            [
                'postID' => 39,
                'category' => 'Basic Needs',
                'postTitle' => 'Season of Hope: Christmas for Others in CDO and Misamis Oriental',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Through the partnership of Xavier Ateneo’s Social Involvement and Advocacy Program (SIAP) and the Tanging Yaman Foundation, 500 families in Cagayan de Oro City and Misamis Oriental received P200,000 worth of  Noche Buena Packs, bringing joy and hope during the Christmas season.</span></p><p><span style="color: rgb(0, 0, 0);">This endeavor was made possible through the support of valued partners: the Archdiocese of Cagayan de Oro, Samdhana Institute, El Gaucho Community Relations, and the Talungan Village Homeowners Association.</span></p><p><span style="color: rgb(0, 0, 0);">The gratitude and smiles of the beneficiaries reflect the true meaning of the season—sharing, kindness, and hope. We extend heartfelt thanks to our mission partner, Xavier University-Ateneo de Cagayans Social Involvement and Advocacy Program, and all who contributed to making this celebration of generosity a meaningful success.</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/CFO2024CagayanDeOro" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/CFO2024CagayanDeOro</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 70],
            [
                'postAttachmentID' => 70,
                'postID' => 39,
                'attachmentLink' => 'storage/post_media/img39.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 40],
            [
                'postID' => 40,
                'category' => 'Basic Needs',
                'postTitle' => 'Christmas Rice Packs for 300 Families in Manila',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Namahagi rin tayo ng Christmas Rice Packs sa 300 pamilya sa Manila. Maraming salamat sa mga donor at sa ating partner, ang Paco Catholic School, sa tulong upang maging organisado ang pamamahagi. AM+DG</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 70],
            [
                'postAttachmentID' => 70,
                'postID' => 40,
                'attachmentLink' => 'storage/post_media/img40.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 41],
            [
                'postID' => 41,
                'category' => 'Basic Needs',
                'postTitle' => 'Rice Packs for 500 Families in Tondo, Manila',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Nagpaabot ng tulong ang Tanging Yaman Foundation sa 500 apektadong pamilya ng sunog sa Isla Puting Bato, Barangay 20, Tondo, Manila sa pamamagitan ng pamamahagi ng rice packs.</span></p><p><span style="color: rgb(0, 0, 0);">Maraming salamat sa ating donors, at mission partners: JJCICSI- John J Carroll Institute of Church and Social Issues at UPA-Urban Poor Associates.</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/ReliefFireSurvivorsTondo" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/ReliefFireSurvivorsTondo</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 71],
            [
                'postAttachmentID' => 71,
                'postID' => 41,
                'attachmentLink' => 'storage/post_media/img41-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 72],
            [
                'postAttachmentID' => 72,
                'postID' => 41,
                'attachmentLink' => 'storage/post_media/img41-2.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 42],
            [
                'postID' => 42,
                'category' => 'Basic Needs',
                'postTitle' => 'Rice Packs for 150 Families in Ilaya, Mandaluyong City',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Tanging Yaman Foundation, in partnership with Rizal Technological University High School Alumni Association distributed 150 packs of 5 kg rice on Dec 7, 2024, to the fire victims of Lions Road, Barangay Ilaya, Mandaluyong City.</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/ReliefFireSurvivorsMandaluyong" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/ReliefFireSurvivorsMandaluyong</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 72],
            [
                'postAttachmentID' => 72,
                'postID' => 42,
                'attachmentLink' => 'storage/post_media/img42.jpg',
            ]
        );

        Post::updateOrCreate(
            ['postID' => 43],
            [
                'postID' => 43,
                'category' => 'Basic Needs',
                'postTitle' => 'Handog Sa’yo ng BDO Foundation with Tanging Yaman Foundation, Inc 2024',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">Today, the BDO Foundation, in partnership with Tanging Yaman Foundation, Inc., celebrates Handog Sa’yo Day by distributing Noche Buena Packs to 15,000 families. We are grateful for the continued support of the BDO Foundation in bringing Christmas Joy to indigent families in NCR. We deeply appreciate the assistance of the BDO volunteers and the many volunteers from the 48 Parishes in NCR who spearheaded the event. Happy Handog Sa’yo Day!</span></p><p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/BDOxTYFHandogSayo1" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/BDOxTYFHandogSayo1</a></p><p><br></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 74],
            [
                'postAttachmentID' => 74,
                'postID' => 43,
                'attachmentLink' => 'storage/post_media/img43-1.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 75],
            [
                'postAttachmentID' => 75,
                'postID' => 43,
                'attachmentLink' => 'storage/post_media/img43-2.jpg',
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 76],
            [
                'postAttachmentID' => 76,
                'postID' => 43,
                'attachmentLink' => 'storage/post_media/img43-3.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 44],
            [
                'postID' => 44,
                'category' => 'Basic Needs',
                'postTitle' => 'P800,000 Assistance for 2000 Families In Catanduanes And Aurora',
                'postBody' =>
                '<p><span style="color: rgb(0, 0, 0);">TYF has provided Ateneo de Naga University P400,000.00 to assemble relief packs for 1,000 families that they will transport to Virac, Catanduanes for distribution by the Social Action Center of the Diocese of Virac</span></p><p><span style="color: rgb(0, 0, 0);">TYF has also provided P400,000.00 to the Prelature of Infanta for them to assemble and distribute relief packs for 1,000 families in Auroraan</span></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 77],
            [
                'postAttachmentID' => 77,
                'postID' => 44,
                'attachmentLink' => 'storage/post_media/img44.jpg',
            ]
        );
        Post::updateOrCreate(
            ['postID' => 45],
            [
                'postID' => 45,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'P2.7M Raised Funds for #KristinePh Relief Ops',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Today, we released 10 Tons of Rice for #KristinePh flood survivors. As of October 25, 2024, we received P2.7M in cash donations. Thank you for your continued support. We acknowledge that there are more underserved typhoon-affected communities. And so, we appeal that you send your donations through our trusted partners: for in-kind donations, please send them to Angat Buhay at 84 Cordillera St. Sta. Mesa Heights Quezon City; for Rescue and Relief Requests, to Tarabangan Bicol, and for monetary donations, through our bank details in the poster.
                Muli, maraming salamat po sa patuloy na suporta para sa ating mga kababayan.</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 78],
            [
                'postAttachmentID' => 78,
                'postID' => 45,
                'attachmentLink' => 'storage/post_media/img78.png'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 46],
            [
                'postID' => 46,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => '1,000 Rice Packs (5 Tons) for Albay Flood Survivors',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Patungo na sa Polangui, Albay ang 1,000 Rice Packs (5 Tons) para sa mga kababayan nating naapektuhan ng Bagyong Kristine</span></p>
                <p><span style="color: rgb(0, 0, 0);">Maraming salamat sa ating distribution and logistics partners, Go Share at R. Nadora 
                Training Center, Inc. (TESDA Training School).</span></p>
                <p><span style="color: rgb(0, 0, 0);">Patuloy pa rin po tayong tumatanggap ng monetary donations para sa mga underserved 
                communities. Salamat sa ating mga donors at partners.</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFAlbayKristinePh" rel="noopener noreferrer" target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFAlbayKristinePh</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 79],
            [
                'postAttachmentID' => 79,
                'postID' => 46,
                'attachmentLink' => 'storage/post_media/img79.jpg'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 47],
            [
                'postID' => 47,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'Additional Rescue Boars and In-kind Donations',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">HELP IS ON THE WAY!</span></p>
                <p><span style="color: rgb(0, 0, 0);">We sent our in-kind donations to the Angat Buhay yesterday. In addition to the sacks of 
                rice, we also sent boxes of instant noodles, coffee, pancit canton, cup noodles, clothes, blankets, slippers, and pillows. 
                To augment rescue efforts, we also sent P200,000 to purchase new rescue boats. Thanks to Phinma Foundation, our generous donors, 
                and partners.</span></p>
                <p><span style="color: rgb(0, 0, 0);">You can send monetary donations for the Bicolano flood victims, bank details are on the 
                poster. Diyos mabalos!</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFKristineRelief2" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFKristineRelief2</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 80],
            [
                'postAttachmentID' => 80,
                'postID' => 47,
                'attachmentLink' => 'storage/post_media/img80.png'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 48],
            [
                'postID' => 48,
                'category' => 'Home',
                'postTitle' => 'Swamped by last years leftover work on top of mountains of Government compliance work in the New Year - these messages of thanks and well-wishing bouys us ever on...',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Swamped by last years leftover work on top of mountains of Government compliance work in the New Year - these messages of thanks 
                and well-wishing bouys us ever on...</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 81],
            [
                'postAttachmentID' => 81,
                'postID' => 48,
                'attachmentLink' => 'storage/post_media/img81.jpg'
            ]
        );
        Post::updateOrCreate(
            ['postID' => 49],
            [
                'postID' => 49,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => '150 Sacks of Rice for Typhoon Evacuees in Naga City and nearby towns',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Tanging Yaman Foundation Inc. sent 150 Sacks of Rice for Typhoon Evacuees in Naga City and 
                nearby towns. We thank our partner, CSS Gives Ph, for delivering the rice packs to the relief operations of Angat Buhay in Naga City. You can 
                course through your in-kind donations to their office at the Museo ng Pag-asa, 84 Cordillera St., Sta Mesa Heights, Quezon City.</span></p>
                <p><span style="color: rgb(0, 0, 0);">Meanwhile, you can send monetary donations through our bank details on the poster. 
                Maraming salamat po!</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 82],
            [
                'postAttachmentID' => 82,
                'postID' => 49,
                'attachmentLink' => 'storage/post_media/img82.png'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 50],
            [
                'postID' => 50,
                'category' => 'Basic Needs',
                'postTitle' => '300 Families in Payatas Received Christmas Rice Packs',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Dear Tanging Yaman Foundation,</span></p>
                <p><span style="color: rgb(0, 0, 0);">Pope Francis in his general audience last December 23 reminded us that “Christmas is the 
                feast of love incarnate, where God comes to dwell among us, drawing near to us to touch our hearts, transform our lives, and 
                inspire us to share His love with others.”</span></p>
                <p><span style="color: rgb(0, 0, 0);">Your generous donation of sacks of rice and Nivea products to the chapel communities in 
                Payatas—San Isidro Labrador Chapel, Sta. Cruz Chapel, and St. Joseph Molave Chapel have truly embodied this message. By reaching 
                out to those in need especially the sick members of our communities, you have brought God’s love and care to life in a profound 
                way, making His presence tangible to those who need it most. These gifts have not only provided nourishment and essential care 
                but have also reminded our communities of the hope and joy that the Christmas season brings. You have been instruments of God’s 
                grace, allowing families to feel valued, loved, and uplifted during this sacred time. On behalf of the communities, I extend my 
                heartfelt gratitude and prayers for the continued success of your mission. May the Lord bless you abundantly for your unwavering 
                generosity and inspire others to follow your example of love in action.</span></p>
                <p><span style="color: rgb(0, 0, 0);">With deep appreciation,</span></p>
                <p><span style="color: rgb(0, 0, 0);">James Santos, SJ<br>Apostolate Senior<br>Loyola House of Studies</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYF-CFOPayatas" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYF-CFOPayatas</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 83],
            [
                'postAttachmentID' => 83,
                'postID' => 50,
                'attachmentLink' => 'storage/post_media/img83.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 51],
            [
                'postID' => 51,
                'category' => 'Basic Needs',
                'postTitle' => 'Christmas Rice Packs for 406 Families in Abra',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Patuloy pa rin ang ating isinasagawang Christmas for Others. Nakuha na ang 
                Christmas Rice Packs na ipapamahagi sa 406 pamilya sa Abra. Maraming salamat sa Army at kay Ms Mely Bersola para sa logistical 
                support.</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFKristineRelief2" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFKristineRelief2</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 84],
            [
                'postAttachmentID' => 84,
                'postID' => 51,
                'attachmentLink' => 'storage/post_media/img84.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 52],
            [
                'postID' => 52,
                'category' => 'Basic Needs',
                'postTitle' => 'Christmas Rice Packs for 200 Families in Bacoor City, Cavite',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Ipinamahagi na rin ang Christmas Rice Packs sa 200 Pamilya sa Gawaran Extension, Molino, Bacoor City, Cavite. Nagpapasalamat tayo sa ating mission partner, ang Our Mother of Perpetual Help Parish, sa pangunguna ni Fr Mark Reyes, namahagi rin sila ng grocery packs dagdag sa ating pamaskong handog. 
                Naway ngayong pasko maliban sa pagkain sa hapag, maipagkaloob rin sana ang disenteng tahanan para sa bawat pamilya.</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFCFO2024Cavite" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFCFO2024Cavite</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 85],
            [
                'postAttachmentID' => 85,
                'postID' => 52,
                'attachmentLink' => 'storage/post_media/img85.png'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 53],
            [
                'postID' => 53,
                'category' => 'Basic Needs',
                'postTitle' => 'Feeding & Christmas Rice Packs Distribution in Manila',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">In celebration of the Solemnity of the Immaculate Conception and the Second 
                Sunday of Advent, Arise for Dignity and FIRSTLIGHT in partnership with Tanging Yaman Foundation, Inc, held a Christmas feeding for 
                the homeless. TYF’s Christmas Rice Packs and Oracare Mouthwash were distributed as well to 300 individuals. Feeding areas were at 
                MOA boardwalk and Malate Church. Thanks to our donors, volunteers, and mission partners.</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFCFO2024Manila" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFCFO2024Manila</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 86],
            [
                'postAttachmentID' => 86,
                'postID' => 53,
                'attachmentLink' => 'storage/post_media/img86.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 54],
            [
                'postID' => 54,
                'category' => 'Home',
                'postTitle' => 'Relief Operations in Catanduanes and Quezon',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Update from Caritas Virac:</span></p>
                <p><span style="color: rgb(0, 0, 0);">"𝟏,𝟎𝟎𝟎 𝐟𝐨𝐨𝐝 𝐩𝐚𝐜𝐤𝐬 𝐟𝐫𝐨𝐦 𝐭𝐡𝐞 𝐓𝐚𝐧𝐠𝐢𝐧𝐠 𝐘𝐚𝐦𝐚𝐧 𝐅𝐨𝐮𝐧𝐝𝐚𝐭𝐢𝐨𝐧 𝐚𝐫𝐫𝐢𝐯𝐞𝐝 𝐥𝐚𝐬𝐭 𝐍𝐨𝐯𝐞𝐦𝐛𝐞𝐫 𝟐𝟓, 𝟐𝟎𝟐𝟒 𝐚𝐧𝐝 
                𝐰𝐞𝐫𝐞 𝐢𝐦𝐦𝐞𝐝𝐢𝐚𝐭𝐞𝐥𝐲 𝐝𝐢𝐬𝐭𝐫𝐢𝐛𝐮𝐭𝐞𝐝 𝐭𝐨 𝐭𝐡𝐞 𝐎𝐮𝐫 𝐋𝐚𝐝𝐲 𝐨𝐟 𝐏𝐞𝐧̃𝐚𝐟𝐫𝐚𝐧𝐜𝐢𝐚 𝐌𝐢𝐬𝐬𝐢𝐨𝐧 𝐂𝐡𝐮𝐫𝐜𝐡 𝐢𝐧 𝐓𝐢𝐧𝐚𝐠𝐨, 𝐕𝐢𝐠𝐚, 𝐂𝐚𝐭𝐚𝐧𝐝𝐮𝐚𝐧𝐞𝐬 𝐚𝐧𝐝 𝐭𝐡𝐞 𝐎𝐮𝐫 𝐋𝐚𝐝𝐲 𝐨𝐟 𝐌𝐭. 
                𝐂𝐚𝐫𝐦𝐞𝐥 𝐏𝐚𝐫𝐢𝐬𝐡 𝐢𝐧 𝐓𝐚𝐦𝐛𝐨𝐧𝐠𝐨𝐧, 𝐕𝐢𝐠𝐚, 𝐂𝐚𝐭𝐚𝐧𝐝𝐮𝐚𝐧𝐞𝐬.</span></p>
                <p><span style="color: rgb(0, 0, 0);">"𝐖𝐞 𝐞𝐱𝐭𝐞𝐧𝐝 𝐨𝐮𝐫 𝐡𝐞𝐚𝐫𝐭𝐟𝐞𝐥𝐭 𝐠𝐫𝐚𝐭𝐢𝐭𝐮𝐝𝐞 𝐭𝐨 𝐭𝐡𝐞 𝐓𝐚𝐧𝐠𝐢𝐧𝐠 𝐘𝐚𝐦𝐚𝐧 𝐅𝐨𝐮𝐧𝐝𝐚𝐭𝐢𝐨𝐧 𝐟𝐨𝐫 𝐭𝐡𝐞𝐢𝐫 𝐜𝐨𝐧𝐭𝐢𝐧𝐮𝐞𝐝 
                 𝐬𝐮𝐩𝐩𝐨𝐫𝐭 𝐚𝐧𝐝 𝐠𝐞𝐧𝐞𝐫𝐨𝐬𝐢𝐭𝐲."</span></p>
                 <p><span style="color: rgb(0, 0, 0);">FB Post: </span><a href="http://bit.ly/TYFCatanduanesRelief2" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFCatanduanesRelief2</a></p>
                <p><span style="color: rgb(0, 0, 0);">Update from Caritas Gumaca:</span></p>
                <p><span style="color: rgb(0, 0, 0);">Muling nagpapatuloy ang pamamahagi ng relief packs sa Gumaca, Quezon. Maraming salamat sa 
                Caritas Gumaca, sa pangunguna ni Fr John Paraon, sa pagdistribute sa Parokya ng San Isidro Labrador, Brgy. San Isidro, 
                Catanauan. Maliban sa Tanging Yaman Foundation, Inc., katuwang rin ng Caritas Gumaca ang Caritas Manila. 
                Maraming salamat po!</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/TYFxCaritasGumacaReliefOps" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/TYFxCaritasGumacaReliefOps</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 87],
            [
                'postAttachmentID' => 87,
                'postID' => 54,
                'attachmentLink' => 'storage/post_media/img87.jpg'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 88],
            [
                'postAttachmentID' => 88,
                'postID' => 54,
                'attachmentLink' => 'storage/post_media/img87-1.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 55],
            [
                'postID' => 55,
                'category' => 'Home',
                'postTitle' => 'Advent Recollection with Fr Manoling Francisco SJ',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">An invitation from Santuario de San Antonio Parish (Makati)</span></p>
                <p><span style="color: rgb(0, 0, 0);">An Advent Recollection about Advent Hope, Advent Love: Opening our Hearts to God’s Love
                with Fr Manoling Francisco, SJ</span></p>
                <p><span style="color: rgb(0, 0, 0);">With the Jubilee Year coming up, let us gather and prepare for the coming of Advent, 
                in HOPE and in LOVE , for the coming of Jesus, in HOPE and in LOVE.</span></p>
                <p><span style="color: rgb(0, 0, 0);">——</span></p>
                <p><span style="color: rgb(0, 0, 0);">“In this year of prayer, as we prepare for the celebration of the Jubilee, let us lift up 
                our hearts to Christ and become singers of HOPE in a world marked by too much despair.”</span></p>
                <p><span style="color: rgb(0, 0, 0);">*Pope Francis*</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 89],
            [
                'postAttachmentID' => 89,
                'postID' => 55,
                'attachmentLink' => 'storage/post_media/img88.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 56],
            [
                'postID' => 56,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => '#KristinePhRelief Ops: Distribution of Pillows, Bedsheets, Blankets, Towels, and Slippers',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">[Oct 23]</span></p>
                <p><span style="color: rgb(0, 0, 0);">We are sending pillows, bedsheets, blankets, towels, and slippers to Naga City typhoon
                evacuees through our partner, Angat Buhay!</span></p>
                <p><span style="color: rgb(0, 0, 0);">Meanwhile, you may send cash donations through our bank details.</span></p>
                <p><span style="color: rgb(0, 0, 0);">Maraming Salamat po!</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 90],
            [
                'postAttachmentID' => 90,
                'postID' => 56,
                'attachmentLink' => 'storage/post_media/img89.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 57],
            [
                'postID' => 57,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'Rescue Boats for Naga City Barangays',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Last September, Tanging Yaman Foundation Inc. and the Ateneo Disaster 
                Response and Management Team responded to the call of Angat Buhay to provide rescue boats to Naga City barangays. On September 
                11, a formal turnover was held in Angat Buhay (Naga City Office) in the presence of all 27 barangays of Naga City and with other
                partners. </span></p>
                <p><span style="color: rgb(0, 0, 0);">We have received news that, as a result of #KristinePh, some barangays are now using rescue
                boats to respond to the affected community members. We pray for the safety of all. (Photos from Angat Buhay)</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="bit.ly/ABRescueBoats" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">bit.ly/ABRescueBoats</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 91],
            [
                'postAttachmentID' => 91,
                'postID' => 57,
                'attachmentLink' => 'storage/post_media/img90.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 58],
            [
                'postID' => 58,
                'category' => 'Environment and Livelihood',
                'postTitle' => 'P1.5M in Assistance to Northern and Central Luzon Farmers',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Our 16th-18th mobile talipapa in Mary the Queen Parish provided almost 
                P1.5M in assistance to Northern and Central Luzon Farmers. We open our 19th weekend talipapa this October 5-6 in Jerusalem Hall, 
                Mary the Queen Parish, San Juan. See you, friends!</span></p>
                <p><span style="color: rgb(0, 0, 0);">We have received news that, as a result of #KristinePh, some barangays are now using rescue
                boats to respond to the affected community members. We pray for the safety of all. (Photos from Angat Buhay)</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="bit.ly/ABRescueBoats" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">bit.ly/ABRescueBoats</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 92],
            [
                'postAttachmentID' => 92,
                'postID' => 58,
                'attachmentLink' => 'storage/post_media/img91.jpg'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 93],
            [
                'postAttachmentID' => 93,
                'postID' => 58,
                'attachmentLink' => 'storage/post_media/img91-1.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 59],
            [
                'postID' => 59,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => '1000 Typhoon-affected Families in Rizal Served with Family Food Packs',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">In Photos | Distribution of Family Food Packs to 1000 Typhoon-affected Families 
                in Pilillia, San Mateo, and Rodriguez, Rizal held last September 7-14. We thank our donors and Parish Mission Partners: Diocesan Shrine 
                and Parish of St Mary Magdalene, Diocesan Shrine and Parish of the Our Lady of Aranzazu, and San Jose Manggagawa Parish. #EntengPh 
                #HabagtPh</span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="http://bit.ly/AntipoloEntengReliefOps" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">http://bit.ly/AntipoloEntengReliefOps</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 94],
            [
                'postAttachmentID' => 94,
                'postID' => 59,
                'attachmentLink' => 'storage/post_media/img92.jpeg'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 95],
            [
                'postAttachmentID' => 95,
                'postID' => 59,
                'attachmentLink' => 'storage/post_media/img92-1.jpeg'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 96],
            [
                'postAttachmentID' => 96,
                'postID' => 59,
                'attachmentLink' => 'storage/post_media/img92-2.jpeg'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 97],
            [
                'postAttachmentID' => 97,
                'postID' => 59,
                'attachmentLink' => 'storage/post_media/img92-3.jpeg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 60],
            [
                'postID' => 60,
                'category' => 'Environment and Livelihood',
                'postTitle' => '8 Tons Kalabasa from Nueva Vizcaya Distributed',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Tanging Yaman Foundation, Inc. once again conducted a rescue buy of 8 
                tons of kalabasa from Nueva Vizcaya farmers. The kalabasa were distributed to Persons Deprived of Liberty (PDLs), scholars of 
                Girlstown and Boystown, street-dwellers, urban poor communities, and various feeding centers. </span></p>
                <p><span style="color: rgb(0, 0, 0);">We thank our donors and the following mission partners: Scholars of Sustenance (SOS) 
                Philippines; Sisters of Mary School (Girlstown & Boystown); the Philippine Jesuit Prison Service; Kalookan Mission Stations; 
                Jesuit Scholastics in Payatas Apostolate Areas; Arnold Janssen Kalinga Foundation; Paco Catholic School; BOSCOSINA St John Bosco 
                Parish (Makati); St Vincent de Paul Parish(Manila); Sacred Heart Parish (Kamuning); Maria Goretti Parish (Manila); Our Lady of 
                Perpetual Help Parish (Cubao); Sacred Heart Parish (Muntinlupa); San Lorenzo Parish (QC); San Guillermo Parish (Pasig); Sto 
                Rosario de Pasig Parish; and the Archdiocesan Shrine of San Jose de Trozo (Tondo).</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 98],
            [
                'postAttachmentID' => 98,
                'postID' => 60,
                'attachmentLink' => 'storage/post_media/img93.png'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 61],
            [
                'postID' => 61,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'Hot Meals for EntengPH Rescue Teams and Rice Packs for Affected Families',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Today, September 03, 2024 group of students from Loyola School of 
                Theology helped in preparing, cooking, and repacking hot meals for 400 rescue teams of Marikina City and Navy Reservists. 
                Their Theology Professor and TYF Founder and Chairman, Fr Manoling Francisco, SJ led the team. </span></p>
                <p><span style="color: rgb(0, 0, 0);">In the afternoon, another group of students helped in the repacking of 2000 Rice Packs. 
                These will be part of the relief packs for distribution to typhoon-affected families. </span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 99],
            [
                'postAttachmentID' => 99,
                'postID' => 61,
                'attachmentLink' => 'storage/post_media/img94.jpg'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 100],
            [
                'postAttachmentID' => 100,
                'postID' => 61,
                'attachmentLink' => 'storage/post_media/img94-1.jpg'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 101],
            [
                'postAttachmentID' => 101,
                'postID' => 61,
                'attachmentLink' => 'storage/post_media/img94-2.jpg'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 102],
            [
                'postAttachmentID' => 102,
                'postID' => 61,
                'attachmentLink' => 'storage/post_media/img94-3.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 62],
            [
                'postID' => 62,
                'category' => 'Basic Needs',
                'postTitle' => 'Hot Meals and Gulay Packs Distributed in Manila',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">Last Sunday, August 18, 2024, 250 individuals were served hot meals by our 
                mission partner, St Vincent de Paul Parish-Archdiocesan Shrine of Our Lady of the Miraculous Medal. And on August 19, 2024, 250 
                families received vegetable packs. The parish supplemented the 150kg Cabbage and 150kg Wombok they received from
                 TYF last Saturday. Thank you, donors and St Vincent de Paul Parish-Archdiocesan Shrine of Our Lady of the 
                 Miraculous Medal! </span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 103],
            [
                'postAttachmentID' => 103,
                'postID' => 62,
                'attachmentLink' => 'storage/post_media/img95.png'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 63],
            [
                'postID' => 63,
                'category' => 'Environment and Livelihood',
                'postTitle' => '1500 Cabbage and Wombok Distributed in NCR',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">1500 kilos of Repolyo and Wombok were distributed on August 17, 
                2024, to 5 Parishes/Feeding Centers: AJ Kalinga Center, Holy Cross Parish-Krus na Ligas, QC, Maria Goretti Parish-Paco,
                Manila, Our Lady of Perpetual Help Parish-Cubao, and St Vincent de Paul Parish-Adamson. </span></p>
                <p><span style="color: rgb(0, 0, 0);">We thank our donors for their continuous support for our Farmers and Feeding Programs. 
                Thanks to Scholars Of Sustenance Philippines - SOS Philippines for the logistical support. </span></p>
                <p><span style="color: rgb(0, 0, 0);">More photos: </span><a href="bit.ly/GulayForParishesAug17" rel="noopener noreferrer" 
                target="_blank" style="color: rgb(237, 200, 1);">bit.ly/GulayForParishesAug17</a></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );
        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 104],
            [
                'postAttachmentID' => 104,
                'postID' => 63,
                'attachmentLink' => 'storage/post_media/img96.jpg'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 105],
            [
                'postAttachmentID' => 105,
                'postID' => 63,
                'attachmentLink' => 'storage/post_media/img96-1.jpg'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 64],
            [
                'postID' => 64,
                'category' => 'Home',
                'postTitle' => 'Summary Report: Tulong Para sa mga Nasalanta Ng Carina Ph',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">On the Solemnity of the Assumption of the Blessed Virgin Mary, we share with you with deep gratitude the fruits of our 
                collaborative efforts for the affected families brought by the onslaught of super typhoon Carina and Habagat. We served 26,638 families 
                from 100+ communities in NCR, Rizal, Bulacan, Cavite, and Zambales. And provided them with immediate food assistance, cases of bottled 
                water, hygiene kits, clothes, bath towels, mattresses, and linens. Some of these families were also fire survivors. </span></p>
                <p><span style="color: rgb(0, 0, 0);">Our 1,653 donors, 717 volunteers, and 100+ mission partners were palpable manifestations of Gods 
                love and compassion during these challenging times. We thank you, dear donors and benefactors, for helping us raise P20.9M in 
                cash and in-kind donations. For another collaboration thats rooted in love and service, we thank the 
                Ateneo DReAM Team and the Angat Buhay. Ad majorem Dei gloriam.</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 106],
            [
                'postAttachmentID' => 106,
                'postID' => 64,
                'attachmentLink' => 'storage/post_media/img97.png'
            ]
        );

        Post::updateOrCreate(
            ['postID' => 65],
            [
                'postID' => 65,
                'category' => 'Relief and Rehabilitation',
                'postTitle' => 'P1M Worth of Food Packs Distributed in Partnership with Metrobank Foundation',
                'postBody' => '<p><span style="color: rgb(0, 0, 0);">In solidarity with families affected by super typhoon Carina and Habagat, 
                the Metrobank Foundation partnered with the Tanging Yaman Foundation to deliver food packs in Manila, Quezon City, and Rizal 
                through their Helping Hands advocacy program. </span></p>
                <p><span style="color: rgb(0, 0, 0);">P1M worth of relief packs distributed to 2,000 families in Sta Mesa, Manila; Brgy Damayan, Pasong Tamo, Urban 
                Payatas B, Lower Violago-Payatas, and San Francisco Del Monte, Quezon City; and Brgy Manggahan, Rodriguez, Rizal. Metrobank 
                Foundation Executive Vice-President Philip Dy led the distribution in Payatas, Quezon City, with the assistance of Fr 
                Bong Sarabia, CM and the Ina ng Lupang Pangako Parish.</span></p>
                <p><span style="color: rgb(0, 0, 0);">We are grateful for the logistical support provided by GoShare and the Ph Marines.
                 Maraming Salamat po, Metrobank Foundation!</span></p><p><br></p>',
                'createdBy' => 1,
                'createdAt' => '2025-04-01 00:00:01',
                'postStatus' => 'Posted'
            ]
        );

        PostAttachments::updateOrCreate(
            ['postAttachmentID' => 107],
            [
                'postAttachmentID' => 107,
                'postID' => 65,
                'attachmentLink' => 'storage/post_media/img98.png'
            ]
        );
    }
}
