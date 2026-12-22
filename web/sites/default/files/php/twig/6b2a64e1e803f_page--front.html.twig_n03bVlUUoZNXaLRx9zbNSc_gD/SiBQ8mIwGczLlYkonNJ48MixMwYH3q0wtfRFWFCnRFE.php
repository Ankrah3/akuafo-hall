<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\MacroNamespace;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Sandbox\SecurityNotAllowedTestError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* themes/custom/hall/templates/layout/page--front.html.twig */
class __TwigTemplate_b3973625c7e12b7b9194e55e4c20cb7d extends Template
{
    private Source $source;
    /**
     * @var array<string, MacroNamespace>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        $this->sandbox = $env->getExtension(SandboxExtension::class)->getChecker();
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 1
        yield "
<section class=\"firstnav-area\">
    <nav class=\"navbar navbar-light navbar-expand-md\">
        <div class=\"container-fluid \">
            <div style=\"display: flex; align-items: center; gap: 1rem;\">
                <button data-toggle=\"collapse\" class=\"navbar-toggler collapsed\" data-target=\"#navcol-1\" aria-expanded=\"false\">
                    <span class=\"sr-only\">Toggle navigation</span><span class=\"navbar-toggler-icon\"></span>
                </button>
                <p class=\"ug-link\"><a href=\"https://www.ug.edu.gh\" target=\"_blank\">  University of Ghana </a></p>

                
            </div>

            <div class=\"navbar-collapse d-lg-flex justify-content-lg-end collapse\" id=\"navcol-1\" style=\"\">   
                ";
        // line 15
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "top_header_nav", [], "any", false, false, true, 15), "html", null, true);
        yield "
            </div>
           
        </div>
    </nav>
</section>


<section class=\"secondnav-area\">
    <nav class=\"navbar navbar-light navbar-expand-md\" id=\"secondnav\">
        <div class=\"container-fluid\">
            <ul class=\"navbar-nav\">
                    <li class=\"nav-item\" style=\"margin-left: 0;\">";
        // line 27
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "nav_branding", [], "any", false, false, true, 27), "html", null, true);
        yield "</li>
            </ul>

            <button data-toggle=\"collapse\" data-target=\".search-bar\" class=\"search-bar-toggler\"><span class=\"search-bar-toggler-icon\"></span></button>
                
            <button data-toggle=\"collapse\" class=\"navbar-toggler\" data-target=\"#navcol-2\"><span class=\"sr-only\">Toggle navigation</span><span class=\"navbar-toggler-icon\"></span></button>


            <div class=\"collapse navbar-collapse\" id=\"navcol-2\">
                
                ";
        // line 37
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "header", [], "any", false, false, true, 37), "html", null, true);
        yield "
                
            </div>
            
               
            
        
        </div>
    </nav>
</section>

<div class=\"search-bar collapse\">
    ";
        // line 49
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "search_section", [], "any", false, false, true, 49), "html", null, true);
        yield "
</div>


<section data-aos=\"fade-up\" data-aos-duration=\"600\" data-aos-delay=\"400\" data-aos-once=\"true\" >
";
        // line 54
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "hero", [], "any", false, false, true, 54), "html", null, true);
        yield "
</section>

<section data-aos=\"fade-up\" data-aos-duration=\"850\" data-aos-delay=\"150\" data-aos-once=\"true\" >
   <div class=\"container-content\">
    ";
        // line 59
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "news_header", [], "any", false, false, true, 59), "html", null, true);
        yield "
    <div class=\"row\">  
    ";
        // line 61
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "news_region", [], "any", false, false, true, 61), "html", null, true);
        yield "   

    </div>
   </div>    
  
</section>



<section id=\"second-section\" style=\"background: rgba(185, 157, 100, 0.1);\">
     
    ";
        // line 72
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "events_region", [], "any", false, false, true, 72), "html", null, true);
        yield "      
  
</section>


<section data-aos=\"fade-up\" data-aos-duration=\"850\" data-aos-delay=\"150\" data-aos-once=\"true\">
     
    ";
        // line 79
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "spotlight_region", [], "any", false, false, true, 79), "html", null, true);
        yield "      
  
</section>


<section data-aos=\"fade-up\" data-aos-duration=\"850\" data-aos-delay=\"150\" data-aos-once=\"true\" id=\"news-section\">
    <div class=\"container-content\"> 
        <div class=\"row\">                              
            ";
        // line 87
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "content", [], "any", false, false, true, 87), "html", null, true);
        yield "
        </div>   
    </div>
</section>




<section data-aos=\"fade-up\" data-aos-duration=\"850\" data-aos-delay=\"150\" data-aos-once=\"true\">

    <div class=\"container-content\">       
        ";
        // line 98
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "publications_header", [], "any", false, false, true, 98), "html", null, true);
        yield "
    </div>   
    <div class=\"publication-contents\"> 
        ";
        // line 101
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "publications_region", [], "any", false, false, true, 101), "html", null, true);
        yield " 
    </div>    
    
</section>

<section data-aos=\"\" data-aos-duration=\"\" data-aos-delay=\"0\" id=\"\" style=\"background: #FAFAFE;\">
     
    ";
        // line 108
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "top_footer", [], "any", false, false, true, 108), "html", null, true);
        yield "      
  
</section>

<footer class=\"footer-clean\" style=\"background: rgb(21,61,108);\">
    <div class=\"container-content\">
        <div class=\"row\">
            <div class=\"col-sm-12 col-md-4 col-lg-3 text-left item\" style=\"color: rgb(255,255,255);\">
                ";
        // line 117
        yield "                ";
        if ((($tmp = ($context["school_logo_url"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 118
            yield "                    <img class=\"whiteLogo mb-3\" src=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["school_logo_url"] ?? null), "html", null, true);
            yield "\" alt=\"";
            yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->renderVar(t("School logo"));
            yield "\">
                ";
        }
        // line 120
        yield "
                <ul>
                    <li class=\"mb-2\">  ";
        // line 122
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["school_address"] ?? null), "html", null, true);
        yield " </li>
                    <li><a href=\"tel:";
        // line 123
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["school_phone"] ?? null), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["school_phone"] ?? null), "html", null, true);
        yield "</a></li>
                    <li><a href=\"mailto:";
        // line 124
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["school_email"] ?? null), "html", null, true);
        yield "\">";
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["school_email"] ?? null), "html", null, true);
        yield "</a></li>
                </ul> 

                ";
        // line 127
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_region_one", [], "any", false, false, true, 127), "html", null, true);
        yield "
            </div>
            <div class=\"col-sm-12 col-md-8 col-lg-6 text-left item\" style=\"color: rgb(255,255,255);\">
                <div class=\"row\">
                    <div class=\"col-sm-6 col-md-6 col-lg-6 text-left item\" style=\"color: rgb(255,255,255);\">
                        
                        ";
        // line 133
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_region_two", [], "any", false, false, true, 133), "html", null, true);
        yield "
                    </div> 

                    <div class=\"col-sm-6 col-md-6 col-lg-6 text-left item\" style=\"color: rgb(255,255,255);\">
                        ";
        // line 137
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_region_three", [], "any", false, false, true, 137), "html", null, true);
        yield "
                    </div> 

                    <div class=\"col-sm-6 col-md-6 col-lg-6 text-left item\" style=\"color: rgb(255,255,255);\">
                        ";
        // line 141
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_region_four", [], "any", false, false, true, 141), "html", null, true);
        yield "
                    </div> 

                    <div class=\"col-sm-6 col-md-6 col-lg-6 text-left item\" style=\"color: rgb(255,255,255);\">
                        ";
        // line 145
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_region_five", [], "any", false, false, true, 145), "html", null, true);
        yield "
                    </div> 
                </div>    
            </div>
            
            <div class=\"col-sm-6 col-md-4 col-lg-3 item social\" style=\"color: rgb(255,255,255);\">
                <div class=\"footer-give-social\">
                    ";
        // line 152
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_give", [], "any", false, false, true, 152), "html", null, true);
        yield " 
                    <div class=\"socialIcons\">
                        ";
        // line 154
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, CoreExtension::getAttribute($this->env, $this->source, ($context["page"] ?? null), "footer_social", [], "any", false, false, true, 154), "html", null, true);
        yield "
                    </div>
                </div>   
            </div>
        </div>
    </div>
    
    <div class=\"container-content\">
        <div class=\"row\" id=\"copyright\">
            <div class=\"col-sm-6 col-md-6\">
                <p id=\"developer-signature\"><br><strong>Copyright © ";
        // line 164
        yield (string) $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["calendar_year"] ?? null), "html", null, true);
        yield ", University of Ghana</strong><br><br><br></p>
            </div>
            <div class=\"col-sm-6 col-md-6\">
                <p id=\"developer-signature\" style=\"float: right;\"><br><strong>Developed by University of Ghana Computing Systems</strong><br><br></p>
            </div>
        </div>
    </div>
</footer>




   

    ";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["page", "school_logo_url", "school_address", "school_phone", "school_email", "calendar_year"]);        return; yield;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/hall/templates/layout/page--front.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDefaultEscapeStrategy(): string|false
    {
        return "html";
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  292 => 164,  279 => 154,  274 => 152,  264 => 145,  257 => 141,  250 => 137,  243 => 133,  234 => 127,  226 => 124,  220 => 123,  216 => 122,  212 => 120,  204 => 118,  201 => 117,  190 => 108,  180 => 101,  174 => 98,  160 => 87,  149 => 79,  139 => 72,  125 => 61,  120 => 59,  112 => 54,  104 => 49,  89 => 37,  76 => 27,  61 => 15,  45 => 1,);
    }

    public function getSourceContext(): Source
    {
        return Source::createWithLazyPath("", "themes/custom/hall/templates/layout/page--front.html.twig", $this->getSourcePath(...));
    }
    
    public function ensureSecurityChecked(): void
    {
        if ($this->sandbox->isSandboxed($this->source)) {
            $this->checkSecurity();
        }
    }
    
    public function checkSecurity()
    {
        static $tags = ["if" => 117];
        static $filters = ["escape" => 15, "t" => 118];
        static $functions = [];
        static $tests = [];

        try {
            $this->sandbox->checkSecurity(
                [0 => "if"],
                [0 => "escape", 1 => "t"],
                [],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            } elseif ($e instanceof SecurityNotAllowedTestError && isset($tests[$e->getTestName()])) {
                $e->setTemplateLine($tests[$e->getTestName()]);
            }

            throw $e;
        }

    }
}
