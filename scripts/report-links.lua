function Pandoc(doc)
  local chapters = {}
  local current
  local chapter_id
  for _, block in ipairs(doc.blocks) do
    if block.t == 'Header' then
      if block.level == 1 then
        current = nil
        chapter_id = block.identifier
        if not block.classes:includes('unlisted') then
          current = {}
          chapters[block.identifier] = current
        end
      elseif current then
        current[block.identifier] = true
        if chapter_id == 'diccionario-de-datos' and block.level >= 3 then
          block.classes:insert('unlisted')
        end
      end
    end
  end

  return doc:walk({
    Link = function(link)
      local chapter, section = link.target:match('^([%w%-]+)%.md#(.+)$')
      if not chapter then
        chapter = link.target:match('^([%w%-]+)%.md$')
      end
      if chapter and chapters[chapter] then
        if section and not chapters[chapter][section] then
          error('Sección inexistente en el trabajo final: ' .. link.target)
        end
        link.target = '#' .. (section or chapter)
        return link
      end
    end,
  })
end
