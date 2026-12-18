# Erzeugt ruhepol-helix-einstellungen.json aus der options.json von Helix Ultimate 2.2.11
# Aufruf: python3 einstellungen-erzeugen.py <helix>/templates/shaper_helixultimate/options.json ruhepol-helix-einstellungen.json
import json, sys
base = json.load(open(sys.argv[1]))
colors = {
 "text_color":"#000000","bg_color":"#D9D9D9","link_color":"#274E13","link_hover_color":"#D5A6BD",
 "header_bg_color":"#D9D9D9","logo_text_color":"#274E13","topbar_bg_color":"#D9D9D9","topbar_text_color":"#000000",
 "menu_text_color":"#000000","menu_text_hover_color":"#D5A6BD","menu_text_active_color":"#D5A6BD",
 "menu_dropdown_bg_color":"#D9D9D9","menu_dropdown_text_color":"#000000","menu_dropdown_text_hover_color":"#D5A6BD","menu_dropdown_text_active_color":"#D5A6BD",
 "offcanvas_menu_icon_color":"#000000","offcanvas_menu_bg_color":"#D9D9D9","offcanvas_menu_items_and_items_color":"#000000","offcanvas_menu_active_menu_item_color":"#D5A6BD",
 "footer_bg_color":"#434343","footer_text_color":"#FFFFFF","footer_link_color":"#FFFFFF","footer_link_hover_color":"#D5A6BD"}
p = dict(base)
p.update(colors)
p["custom_style"] = "1"
p["preset"] = json.dumps(dict(colors, preset="preset1"))
p.update({
 "logo_type":"text","logo_text":"","logo_slogan":"","logo_image":"",
 "logo_height":"96","logo_height_sm":"76","logo_height_xs":"76",
 "header_height":"125px","header_height_sm":"106px","header_height_xs":"106px",
 "container_max_width":"1130",
 "enable_search":"0","enable_login":"0","sticky_header":"0",
 "show_social_icons":"0","contactinfo":"0","goto_top":"0","preloader":"0",
 "copyright":"© {year} Studio Name","enabled_copyright":"1","social_share":"0",
 "enable_body_font":"0","enable_h1_font":"0","enable_h2_font":"0","enable_h3_font":"0","enable_h4_font":"0","enable_h5_font":"0","enable_h6_font":"0",
 "enable_navigation_font":"0","enable_custom_font":"0","error_font_load":"0",
 "before_head":'<link rel="stylesheet" href="/media/ruhepol_helix/css/ruhepol-helix.css?v=0.1.0">',
})
json.dump(p, open(sys.argv[2],"w"), ensure_ascii=False, indent=1)
print(len(p))
