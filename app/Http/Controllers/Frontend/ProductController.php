<?php

namespace App\Http\Controllers\Frontend;

use Auth;
use Illuminate\Support\Facades\App;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Products;

class ProductController extends Controller
{
  
  /**
   * Create a new controller instance.
   *
   * @return void
   */
  public function __construct()
  {
  }

  /**
   * Show the application dashboard.
   *
   * @return \Illuminate\Contracts\Support\Renderable
   */
  public function index()
  {
    $arrSkincare = [
      [ 'name'=> 'PBU Facial Wash for<br /> Normal to Dry Skin',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'PBU Facial Wash<br /> for Oily Skin',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'PBU Skin Toner',
        'photo'=> 'PBU Skin Toner.png'
      ],
      [ 'name'=> 'PBU Milk Cleanser',
        'photo'=> 'PBU Milk Cleanser.png'
      ],
      [ 'name'=> 'PBU BB Cream',
        'photo'=> 'PBU BB Cream.png'
      ],
      [ 'name'=> 'PBU Secret<br /> Whitening Cream',
        'photo'=> 'PBU Sunscreen Acne.png'
      ]
    ];

    $arrCleaner = [
      [ 'name'=> 'DFA Moisturizing<br /> Micellar Water',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Moisturizing<br /> Skin Toner',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Extra Refreshing<br /> Facial Wash for Oily Skin',
        'photo'=> 'PBU Skin Toner.png'
      ],
      [ 'name'=> 'DFA Extra Moisturizing<br /> Facial Wash for<br /> Normal to Dry Skin',
        'photo'=> 'PBU Milk Cleanser.png'
      ],
      [ 'name'=> 'DFA Moist Acne<br /> Facial Wash',
        'photo'=> 'PBU BB Cream.png'
      ],
      [ 'name'=> 'DFA Argan BHA<br /> Face Scrub',
        'photo'=> 'PBU Sunscreen Acne.png'
      ]
    ];
    
    $arrWhitening = [
      [ 'name'=> 'DFA Vit C<br /> Serum',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Lightening<br /> Moist Serum',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Lightening<br /> Moist Cream',
        'photo'=> 'PBU Skin Toner.png'
      ],
      [ 'name'=> 'DFA AHA<br /> White Cream',
        'photo'=> 'PBU Milk Cleanser.png'
      ],
      [ 'name'=> 'DFA AHA<br /> Cream',
        'photo'=> 'PBU BB Cream.png'
      ],
      [ 'name'=> 'DFA Ret Like<br /> 5 White Serum',
        'photo'=> 'PBU Sunscreen Acne.png'
      ]
    ];
    
    $arrBodycare = [
      [ 'name'=> 'PBU Body Day<br /> Lotion',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'PBU Body Whitening<br /> Lotion',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'PBU Brightening<br /> Body Scrub',
        'photo'=> 'PBU Skin Toner.png'
      ]
    ];

    $arrAntiAging = [
      [ 'name'=> 'DFA Lacto Cream',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Mandelic<br /> Cream',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA DNA Salmon',
        'photo'=> 'PBU Skin Toner.png'
      ]
    ];

    $arrSunscreen = [
      [ 'name'=> 'DFA Physical<br /> Sunscreen SPF 50+, PA++++ (White)',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Physical<br /> Sunscreen SPF 50+, PA++++ (White)',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Moist<br /> Sunscreen SPF 50+, PA++++ (Beige)',
        'photo'=> 'PBU Skin Toner.png'
      ], 
      [ 'name'=> 'DFA Moist Acne<br /> Physical SPF 50+, PA++++ (Beige)',
        'photo'=> 'PBU Skin Toner.png'
      ], 
      [ 'name'=> 'DFA Sunscreen<br /> Creamy Gel SPF 30+, PA++++',
        'photo'=> 'PBU Skin Toner.png'
      ]
    ];

    $arrAcne = [
      [ 'name'=> 'DFA Azelo Serum',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Moist<br /> Acne Serum',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
    ];

    $arrBody = [
      [ 'name'=> 'DFA Body Day<br /> Lightening Cream<br /> SPF 50+, PA++++',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Body Day<br /> Lightening Cream<br /> SPF 50+, PA++++',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Dermavita DHC',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
    ];

    $arrPeeling = [
      [ 'name'=> 'DFA MJP Feel',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Neutalizer',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA AHA Cream 10%',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ],  
      [ 'name'=> 'DFA Yellow Peel',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ],   
      [ 'name'=> 'DFA Mandelic White',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
    ];

    $arrHair = [
      [ 'name'=> 'DFA Hair Growth Serum',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Anti Hairloss Shampoo',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Anti Dandruff Nourishing Shampoo',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ],
    ];

    $arrMoisturizer = [
      [ 'name'=> 'DFA Moisturizer Peptide Serum',
        'photo'=> 'PBU Facial Wash for Normal to Dry Skin.png'
      ], 
      [ 'name'=> 'DFA Urea<br /> Cream 20%',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Moisturizing Calming Cream',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Most Skin Barrier',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Most Skin Barrier With Aquaporin',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ], 
      [ 'name'=> 'DFA Ceradion',
        'photo'=> 'PBU Facial Wash for Oily Skin.png'
      ],
    ];

    // $product_skincare_main  = Products::where('category', 'Skincare')->where('is_highlight', 1)->orderBy('id', 'ASC')->first();
    // $product_skincare_all   = Products::where('category', 'Skincare')->where('is_highlight', 0)->orderBy('id', 'ASC')->get();
    

    $product_skincare         = $this->getProducts('Skincare');
    $data['skincare_main']    = $product_skincare[0];
    $data['skincare_all']     = $product_skincare[1];

    // dd($data['skincare_main']);
    
    $product_cleaner          = $this->getProducts('Cleaner');
    $data['cleaner_main']     = $product_cleaner[0];
    $data['cleaner_all']      = $product_cleaner[1];

    // dd($data['cleaner_main']);

    $product_whitening        = $this->getProducts('Whitening');
    $data['whitening_main']   = $product_whitening[0];
    $data['whitening_all']    = $product_whitening[1];

    $product_bodycare         = $this->getProducts('Bodycare');
    $data['bodycare_main']    = $product_bodycare[0];
    $data['bodycare_all']     = $product_bodycare[1];

    $product_antiaging        = $this->getProducts('Anti Aging');
    $data['antiaging_main']   = $product_antiaging[0];
    $data['antiaging_all']    = $product_antiaging[1];

    $product_sunscreen        = $this->getProducts('Sunscreen');
    $data['sunscreen_main']   = $product_sunscreen[0];
    $data['sunscreen_all']    = $product_sunscreen[1];

    $product_acne             = $this->getProducts('Acne');
    $data['acne_main']        = $product_acne[0];
    $data['acne_all']         = $product_acne[1];

    $product_body             = $this->getProducts('Body');
    $data['body_main']        = $product_body[0];
    $data['body_all']         = $product_body[1];

    $product_peeling          = $this->getProducts('Peeling');
    $data['peeling_main']     = $product_peeling[0];
    $data['peeling_all']      = $product_peeling[1];

    $product_hair             = $this->getProducts('Hair');
    $data['hair_main']        = $product_hair[0];
    $data['hair_all']         = $product_hair[1];

    $product_moisturizer        = $this->getProducts('Moisturizer');
    $data['moisturizer_main']   = $product_moisturizer[0];
    $data['moisturizer_all']    = $product_moisturizer[1];

    // dd($data['skincare_all']);

    // $data['skincare']     = json_encode($arrSkincare);
    // $data['cleaner']      = json_encode($arrCleaner);
    // $data['whitening']    = json_encode($arrWhitening);
    // $data['bodycare']     = json_encode($arrBodycare);
    // $data['antiaging']    = json_encode($arrAntiAging);
    // $data['sunscreen']    = json_encode($arrSunscreen);
    // $data['acne']         = json_encode($arrAcne);
    // $data['body']         = json_encode($arrBody);
    // $data['peeling']      = json_encode($arrPeeling);
    // $data['hair']         = json_encode($arrHair);
    // $data['moisturizer']  = json_encode($arrMoisturizer);


    return view('frontend/product/index', $data);
  }
  

  protected function getProducts($param) {
    
    $product_main   = Products::where('category', $param)->where('is_highlight', 1)->where('status', 1)->orderBy('id', 'ASC')->first();
    $product_all    = Products::where('category', $param)->where('is_highlight', 0)->where('status', 1)->orderBy('id', 'ASC')->get();

    $json_main      = json_encode($product_main);
    $json_all       = json_encode($product_all);

    // dd($json_personal);

    return array($json_main, $json_all);
  }
}
